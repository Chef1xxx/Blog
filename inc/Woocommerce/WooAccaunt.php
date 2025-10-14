<?php

namespace ArkMoto\Woocommerce;

class WooAccaunt
{
    /**
     * Регистрация хуков и фильтров для сервиса
     * @return
     */
    public function register()
    {
        add_filter('woocommerce_account_menu_items', array($this, 'menu_items'), 25);
        // add_filter('woocommerce_account_orders_columns', array($this, 'remove_actions_orders'));

        add_action('wp_ajax_nopriv_wc-auth', array($this, 'wc_auth'));
        add_action('wp_ajax_nopriv_wc-register', array($this, 'wc_register'));
        add_action('wp_ajax_nopriv_wc-forgot', array($this, 'wc_forgot'));

        add_action('woocommerce_register_form_start', array($this, 'bbloomer_add_name_woo_account_registration'));
        add_filter('woocommerce_registration_errors', array($this, 'bbloomer_validate_name_fields'), 10, 3);
        add_action('woocommerce_created_customer', array($this, 'bbloomer_save_name_fields'));
    }
 
    function bbloomer_add_name_woo_account_registration()
    {
?>
        <p class="form-row">
            <label for="reg_billing_first_name"><?php _e('First name', 'woocommerce'); ?> <span class="required">*</span></label>
            <input type="text" class="input-text" name="billing_first_name" id="reg_billing_first_name" required value="<?php if (! empty($_POST['billing_first_name'])) esc_attr_e($_POST['billing_first_name']); ?>" />
        </p>
        <p class="form-row">
            <label for="reg_billing_phone"><?php _e('Phone', 'woocommerce'); ?> <span class="required">*</span></label>
            <input type="tel" class="input-text" name="billing_phone" id="reg_billing_phone" required value="<?php if (! empty($_POST['billing_phone'])) esc_attr_e($_POST['billing_phone']); ?>" />
        </p>
<?php
    }
    function bbloomer_validate_name_fields($errors, $username, $email)
    {
        if (isset($_POST['billing_first_name']) && empty($_POST['billing_first_name'])) {
            $errors->add('billing_first_name_error', __('<strong>Ошибка</strong>: Заполните имя', 'woocommerce'));
        }
        if (isset($_POST['billing_phone']) && empty($_POST['billing_phone'])) {
            $errors->add('billing_phone_name_error', __('<strong>Ошибка</strong>: Заполните номер телефона', 'woocommerce'));
        }
        return $errors;
    }

    function bbloomer_save_name_fields($customer_id)
    {
        if (isset($_POST['billing_first_name'])) {
            update_user_meta($customer_id, 'billing_first_name', sanitize_text_field($_POST['billing_first_name']));
            update_user_meta($customer_id, 'first_name', sanitize_text_field($_POST['billing_first_name']));
            update_user_meta($customer_id, 'account_display_name', sanitize_text_field($_POST['billing_first_name']));
        }
        if (isset($_POST['billing_phone'])) {
            update_user_meta($customer_id, 'billing_phone', sanitize_text_field($_POST['billing_phone']));
        }
    }
 

    function wc_forgot()
    {
        try {
            $info = array();
            $info['user_login'] = sanitize_email($_POST['email'], ENT_QUOTES);
            $info['remember'] = true;

            $user = get_user_by('email', $info['user_login']);
            if ($user && $user->data) {
                $results = retrieve_password($user->data->user_login);

                if ($results) {
                    echo wp_send_json(array('loggedin' => true, 'error' => false, 'message' => __('Пароль был отправлен на электронную почту.')));
                } else {
                    echo wp_send_json(array('loggedin' => false, 'error' => true, 'message' => __('Возникла ошибка. Попробуйте позже.')));
                }
            } else {
                echo wp_send_json(array('loggedin' => false, 'error' => true, 'message' => __('Пользователя не существует.')));
            }
        } catch (\Error) {
            echo wp_send_json(array('loggedin' => false, 'error' => true, 'message' => __('Ошибка сервера.')));
        }
    }

    function wc_register()
    {
        try {
            $info = array();
            $info['user_nicename'] = $info['nickname'] = $info['display_name'] = $info['first_name'] = $info['user_login'] = sanitize_user($_POST['username']);
            $info['user_pass'] = sanitize_text_field($_POST['password']);
            $info['user_email'] = sanitize_email($_POST['email']);

            // echo print_r($info);
            $user_register = wp_insert_user($info);
            if (is_wp_error($user_register)) {
                $error  = $user_register->get_error_codes();

                if (in_array('empty_user_login', $error))
                    echo json_encode(array('loggedin' => false, 'error' => true, 'message' => __($user_register->get_error_message('empty_user_login'))));
                elseif (in_array('existing_user_login', $error))
                    echo json_encode(array('loggedin' => false, 'error' => true, 'message' => __('This username is already registered.')));
                elseif (in_array('existing_user_email', $error))
                    echo json_encode(array('loggedin' => false, 'error' => true, 'message' => __('This email address is already registered.')));
            } else {
                wp_set_current_user($user_register, $info['user_email']);
                wp_set_auth_cookie($user_register);

                echo wp_send_json(array('loggedin' => true, 'error' => false, 'message' => __('Добро пожаловать, переадресация...')));
            }
        } catch (\Error) {
            echo wp_send_json(array('loggedin' => false, 'error' => true, 'message' => __('Ошибка сервера.')));
        }

        wp_die();
    }

    function wc_auth()
    {
        try {
            $info = array();
            $info['user_login'] = sanitize_text_field($_POST['email'], ENT_QUOTES);
            $info['user_password'] = sanitize_text_field($_POST['password'], ENT_QUOTES);
            $info['remember'] = true;

            $user = get_user_by('login', $info['user_login']);
            if (!$user) {
                $user = get_user_by('email', $info['user_login']);
            }

            if ($user && $user->data) {
                $result = wp_check_password($info['user_password'], $user->data->user_pass, $user->data->ID);

                if ($result) {
                    if (!is_user_logged_in()) {
                        $user_id = $user->data->ID;
                        wp_set_current_user($user_id, $user->data->user_login);
                        wp_set_auth_cookie($user_id);
                    }
                    echo wp_send_json(array('loggedin' => true, 'error' => false, 'message' => __('Добро пожаловать, переадресация...')));
                } else {
                    echo wp_send_json(array('loggedin' => false, 'error' => true, 'message' => __('Не правильный логин или пароль')));
                }
            } else {
                echo wp_send_json(array('loggedin' => false, 'error' => true, 'message' => __('Не правильный логин или пароль')));
            }
        } catch (\Error) {
            echo wp_send_json(array('loggedin' => false, 'error' => true, 'message' => __('Ошибка сервера.')));
        }

        wp_die();
    }

    function remove_actions_orders($columns)
    {
        unset($columns['order-number']);
        unset($columns['order_total']);
        unset($columns['order-actions']);

        return $columns;
    }

    function menu_items($menu_links)
    {
        unset($menu_links['downloads']);
        // unset($menu_links['cart']);
        unset($menu_links['edit-address']);

        $menu_links['dashboard'] = 'Аккаунт';
        // $menu_links['orders'] = 'Заявки';
        return $menu_links;
    }
}
