<?php

namespace ArkMoto\Woocommerce;

class WooCheckout
{
    public function register()
    {
        add_filter('woocommerce_checkout_fields', array($this, 'custom_override_checkout_fields'));
        add_filter('woocommerce_billing_fields', array($this, 'custom_billing_fields'));
        add_filter('woocommerce_default_address_fields', array($this, 'custom_override_default_address_fields'));
        add_filter('woocommerce_checkout_fields', array($this, 'custom_override_checkout_fields2'));
        add_filter('woocommerce_form_field_args', array($this, 'lv2_add_bootstrap_input_classes'), 10, 3);
        add_filter('woocommerce_get_order_item_totals', array($this, 'adjust_woocommerce_get_order_item_totals'));
        add_filter('woocommerce_cart_ready_to_calc_shipping', array($this, 'disable_shipping_calc_on_cart'), 99);
        add_filter('woocommerce_package_rates', array($this, 'truemisha_remove_shipping_method'), 20, 2);
        add_action('woocommerce_after_checkout_form', array($this, 'bbloomer_disable_shipping_local_pickup'));
    }

    function bbloomer_disable_shipping_local_pickup($available_gateways)
    {
        // Part 1: Hide shipping on checkout load
        $chosen_methods = WC()->session->get('chosen_shipping_methods');
        if (empty($chosen_methods) || !is_array($chosen_methods)) {
            return $available_gateways;
        }
        $chosen_shipping = $chosen_methods[0];
        if (0 === strpos($chosen_shipping, 'local_pickup')) {
            wc_enqueue_js("
             $('#billing_state_field').closest('.woocommerce-billing__fieldset').hide();
             
             $('.woocommerce-billing__fieldset:visible').each(function (idx, item) {
                 var title = $(item).find('h2 span').html((idx + 1) + '.')
             })
          ");
        }

        // Part 2: Hide shipping on checkout shipping change 
        wc_enqueue_js("
          $('form.checkout').on('change','input[name^=\"shipping_method\"]',function() {
             var val = $( this ).val();
             if (val.match('^local_pickup')) {
                $('#billing_state_field').closest('.woocommerce-billing__fieldset').hide();
             } else {
                $('#billing_state_field').closest('.woocommerce-billing__fieldset').show();
             }
             
             $('.woocommerce-billing__fieldset:visible').each(function (idx, item) {
                 var title = $(item).find('h2 span').html((idx + 1) + '.')
             })
          });
          
    
       ");
    }

    function truemisha_remove_shipping_method($rates, $package)
    {
        if (isset($rates['free_shipping:2'])) {
            unset($rates['flat_rate:1']);
        }

        return $rates;
    }

    function disable_shipping_calc_on_cart($show_shipping)
    {
        if (is_cart()) {
            return false;
        }
        return $show_shipping;
    }

    function adjust_woocommerce_get_order_item_totals($totals)
    {
        unset($totals['cart_subtotal']);
        return $totals;
    }

    function lv2_add_bootstrap_input_classes($args, $key, $value = null)
    {
        switch ($args['type']) {
            case "select":
                $args['class'][] = 'form-group';
                $args['input_class'] = array('form-control');
                $args['label_class'] = array('control-label');
                $args['custom_attributes'] = array('data-plugin' => 'select2', 'data-allow-clear' => 'true', 'aria-hidden' => 'true',);
                break;
            case "password":
            case "text":
            case "email":
            case "tel":
            case "number":
                $args['class'][] = 'form-group';
                $args['input_class'] = array('form-control');
                $args['label_class'] = array('control-label');
                break;
            case 'textarea':
                $args['input_class'] = array('form-control');
                $args['label_class'] = array('control-label');
                break;
            case 'checkbox':
                break;
            case 'radio':
                break;
            default:
                $args['class'][] = 'form-group';
                $args['input_class'] = array('form-control');
                $args['label_class'] = array('control-label');
                break;
        }

        return $args;
    }

    function current_shipping_method_requires_address() {
        $chosen_methods = WC()->session->get('chosen_shipping_methods');
        if(!is_array($chosen_methods) || empty($chosen_methods)) {
            return true;
        }
        $chosen_shipping_method = $chosen_methods[0];
     
        // Don't require address when "Local pickup" method is chosen.
        if(strpos($chosen_shipping_method, 'local_pickup') !== false) {
            return false;
        }
    
        return true;
    }

    function custom_override_checkout_fields2($fields)
    {
        if ($this->current_shipping_method_requires_address()) {
            $fields['billing']['billing_address_1']['required'] = true;
            $fields['billing']['billing_city']['required'] = true;
        }

        $fields['billing']['billing_city']['priority'] = 10;
        $fields['billing']['billing_last_name']['required'] = true;
        // $fields['billing']['billing_email']['required'] = false;

        $fields['billing']['billing_first_name']['placeholder'] = 'Укажите имя';
        $fields['billing']['billing_last_name']['placeholder'] = 'Укажите фамилию';
        $fields['billing']['billing_email']['placeholder'] = 'Укажите e-mail';
        $fields['billing']['billing_phone']['placeholder'] = 'Укажите номер телефона';
        return $fields;
    }

    function custom_override_default_address_fields($address_fields)
    {
        $address_fields['address_1']['label'] = 'Улица, номер дома, квартира';
        $address_fields['address_1']['placeholder'] = 'Укажите улицу, номер дома, квартиру';

        $address_fields['city']['label'] = 'Город';
        $address_fields['city']['placeholder'] = 'Укажите город';
        $address_fields['city']['class'] = array('form-row-last');


        $address_fields['state']['class'] = array('form-row-first', 'update_totals_on_change');
        $address_fields['state']['required'] = true;
        $address_fields['state']['label'] = 'Регион/область';
        $address_fields['state']['placeholder'] = 'Укажите область';
        $address_fields['state']['priority'] = 10;
        $address_fields['state']['default'] = '';
        $address_fields['state']['options'] = array(
            1 => 'Республика Адыгея',
            2 => 'Республика Алтай',
            3 => 'Республика Башкортостан',
            4 => 'Республика Бурятия',
            5 => 'Республика Дагестан',
            6 => 'Республика Ингушетия',
            7 => 'Кабардино-Балкарская Республика',
            8 => 'Республика Калмыкия',
            9 => 'Карачаево-Черкесская Республика',
            10 => 'Республика Карелия',
            11 => 'Республика Коми',
            12 => 'Республика Крым',
            13 => 'Республика Марий Эл',
            14 => 'Республика Мордовия',
            15 => 'Республика Саха (Якутия)',
            16 => 'Республика Северная Осетия — Алания',
            17 => 'Республика Татарстан',
            18 => 'Республика Тыва',
            19 => 'Удмуртская Республика',
            20 => 'Республика Хакасия',
            21 => 'Чеченская Республика',
            22 => 'Чувашская Республика — Чувашия',
            23 => 'Алтайский край',
            24 => 'Забайкальский край',
            25 => 'Камчатский край',
            26 => 'Краснодарский край',
            27 => 'Красноярский край',
            28 => 'Пермский край',
            29 => 'Приморский край',
            30 => 'Ставропольский край',
            31 => 'Хабаровский край',
            32 => 'Амурская область',
            33 => 'Архангельская область',
            34 => 'Астраханская область',
            35 => 'Белгородская область',
            36 => 'Брянская область',
            37 => 'Владимирская область',
            38 => 'Волгоградская область',
            39 => 'Вологодская область',
            40 => 'Воронежская область',
            41 => 'Ивановская область',
            42 => 'Иркутская область',
            43 => 'Калининградская область',
            44 => 'Калужская область',
            45 => 'Кемеровская область — Кузбасс',
            46 => 'Кировская область',
            47 => 'Костромская область',
            48 => 'Курганская область',
            49 => 'Курская область',
            50 => 'Ленинградская область',
            51 => 'Липецкая область',
            52 => 'Магаданская область',
            53 => 'Московская область',
            54 => 'Мурманская область',
            55 => 'Нижегородская область',
            56 => 'Новгородская область',
            57 => 'Новосибирская область',
            58 => 'Омская область',
            59 => 'Оренбургская область',
            60 => 'Орловская область',
            61 => 'Пензенская область',
            62 => 'Псковская область',
            63 => 'Ростовская область',
            64 => 'Рязанская область',
            65 => 'Самарская область',
            66 => 'Саратовская область',
            67 => 'Сахалинская область',
            68 => 'Свердловская область',
            69 => 'Смоленская область',
            70 => 'Тамбовская область',
            71 => 'Тверская область',
            72 => 'Томская область',
            73 => 'Тульская область',
            74 => 'Тюменская область',
            75 => 'Ульяновская область',
            76 => 'Челябинская область',
            77 => 'Ярославская область',
            78 => 'Москва',
            79 => 'Санкт-Петербург',
            80 => 'Севастополь',
            81 => 'Еврейская АО',
            82 => 'Ненецкий АО',
            83 => 'Ханты-Мансийский АО — Югра',
            84 => 'Чукотский АО',
            85 => 'Ямало-Ненецкий АО'
        );

        return $address_fields;
    }

    function custom_billing_fields($fields)
    {
        if (!$this->current_shipping_method_requires_address()) {
            foreach (
                [
                    'billing_address_1',
                    'billing_address_2',
                    'billing_postcode',
                    'billing_city',
                    'billing_state',
                ] as $field
            ) {
                $fields[$field]['required'] = false;
            }
        }

        return $fields;
    }


    function custom_override_checkout_fields($fields)
    {
        unset($fields['billing']['billing_company']);
        unset($fields['billing']['billing_address_2']);
        unset($fields['billing']['billing_postcode']);
        // unset($fields['billing']['billing_country']);
        // unset($fields['billing']['billing_state']);
        unset($fields['billing']['billing_address_2']);
        unset($fields['billing']['billing_postcode']);
        unset($fields['billing']['billing_company']);
        unset($fields['shipping']['shipping_country']);

        if (!$this->current_shipping_method_requires_address()) {
            foreach (
                [
                    'billing_address_1',
                    'billing_address_2',
                    'billing_postcode',
                    'billing_city',
                    'billing_state',
                ] as $field
            ) {
                $fields['billing'][$field]['required'] = false;
            }
        }

        //echo current_shipping_method_requires_address() ? 't' : 'f';
        // получаем выбранные методы доставки.
        /*
        if(!current_shipping_method_requires_address()) {
            unset($fields['billing']['billing_country']);
            unset($fields['billing']['billing_state']);
            unset($fields['billing']['billing_city']);
            unset($fields['billing']['billing_address_1']);
        }
        */


        return $fields;
    }
}
