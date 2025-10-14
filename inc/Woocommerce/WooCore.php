<?php

namespace ArkMoto\Woocommerce;

use Error;

include_once ABSPATH . 'wp-includes/pluggable.php';

class WooCore
{
    public $userId = '1255820024';
    public $token = '123';

    /**
     * Регистрация хуков и фильтров для сервиса
     * @return
     */
    public function register()
    {
        remove_action('woocommerce_sidebar', 'woocommerce_get_sidebar', 10); // Убрать стандартный сайдбар
        remove_action('woocommerce_before_main_content', 'woocommerce_breadcrumb', 20); // Убрать стандартные крошки

        remove_action('woocommerce_before_shop_loop', 'wc_print_notices', 10); // Убрать полоски с оповещениями из станадратного места..
        add_action('woocommerce_before_main_content', 'wc_print_notices', 30); // .. в самый вверх каталог
        add_filter('woocommerce_sale_flash', array($this, 'badge_flash'), 10, 3);

        add_filter('intermediate_image_sizes',  array($this, 'remove_default_image_sizes'), 10, 1);
        add_action('wpcf7_mail_sent', array($this, 'cf7_sended'), 10, 3);
        add_action('before_delete_post',  array($this, 'delete_product_images'), 10, 1);

        // Скрыть все черновики из выдачи
        add_filter('views_edit-product', array($this, 'remove_draft_all_mine_products'));

        add_filter('posts_search', array($this, 'true_poisk_po_sku'), 25, 2);

        add_filter('woocommerce_product_get_image', array($this, 'filter_woocommerce_product_get_image'), 10, 5);

        add_filter('wp_calculate_image_srcset', '__return_false');
        add_filter('post_thumbnail_size', function ($size) {
            return 'full';
        });
        add_filter('admin_post_thumbnail_size', function ($size) {
            return 'full';
        });
        add_filter('woocommerce_gallery_thumbnail_size', function ($size) {
            return 'full';
        });
        add_filter('woocommerce_gallery_image_size', function ($size) {
            return 'full';
        });

        add_action('admin_head', array($this, 'hide_category_buttons'));
        add_filter('woocommerce_placeholder_img', array($this, 'custom_woocommerce_placeholder_img'), 10, 3);
        // Меняет изображение в карточке товара
        add_filter('woocommerce_single_product_image_thumbnail_html', array($this, 'custom_single_product_image_html'), 10, 2);

        // Добавляем сортировку по алфавиту
        add_filter('woocommerce_catalog_orderby', array($this, 'add_alphabetical_sorting'));
        add_filter('woocommerce_get_catalog_ordering_args', array($this, 'alphabetical_sorting_args'));

        add_filter('loop_shop_per_page', function ($per_page) {
            return 30;
        });

        remove_action('woocommerce_before_shop_loop_item_title', 'woocommerce_show_product_loop_sale_flash', 10);
        add_action('woocommerce_show_product_loop_sale_flash', 'woocommerce_show_product_loop_sale_flash');
    }
 
    function custom_woocommerce_placeholder_img($html)
    {
        return '<img src="' . get_assets('images/placeholder.png') . '" alt="Placeholder" width="300" height="300" />';
    }


    function custom_single_product_image_html($html, $post_id)
    {
        if (!has_post_thumbnail($post_id)) { 
            $html = '<img src="' . get_assets('images/placeholder.png') . '" alt="' . esc_attr__('Placeholder', 'woocommerce') . '" class="wp-post-image" />';
        }
        return $html;
    }

    function hide_category_buttons()
    {
        $action = isset($_REQUEST['action']) ? $_GET['action'] : "";
        if ($action == 'edit') {
            echo '<script>
            jQuery(document).ready(function () {
                console.log(11)

                const container = jQuery("#product_cat-tabs")
                if (!container) {
                    return
                }

                container.find("li").first()?.click()
            })
            </script>';
        }
    }

    function filter_woocommerce_product_get_image($image, $_this, $size, $attr, $placeholder)
    {
        $size = "full";

        if (has_post_thumbnail($_this->get_id())) {
            $image = get_the_post_thumbnail($_this->get_id(), $size, $attr);
        } elseif (($parent_id = wp_get_post_parent_id($_this->get_id())) && has_post_thumbnail($parent_id)) {
            $image = get_the_post_thumbnail($parent_id, $size, $attr);
        } elseif ($placeholder) {
            $image = wc_placeholder_img($size);
        } else {
            $image = '';
        }
        return $image;
    }

    function default_catalog_orderby_modified_date($default_orderby)
    {
        return 'date';
    }

    function enable_catalog_ordering($args)
    {
        if (isset($_GET['orderby'])) {
            if ('modified_date' == $_GET['orderby']) {
                return array(
                    'orderby'  => 'modified',
                    'order'    => 'DESC',
                );
            }
        }
        if (isset($_GET['orderby'])) {
            if ('expire_date' == $_GET['orderby']) {
                return array(
                    'orderby'  => 'meta_value',
                    'order'    => 'ASC',
                    'meta_key' => 'woo_expiry_date'
                );
            }
        }
        return $args;
    }

    function true_poisk_po_sku($search, $wp_query)
    {
        global $wpdb;
        // ничего не делаем в админке
        if (is_admin()) {
            return $search;
        }
        // ничего не делаем, если не страница поиска
        if (! is_search()) {
            return $search;
        }
        // чекаем наличие строки поиска и тип поста
        if (
            ! isset($wp_query->query_vars['s'])
            || (! is_array($wp_query->query_vars['post_type']) && 'product' !== $wp_query->query_vars['post_type'])
            || (is_array($wp_query->query_vars['post_type']) && ! in_array('product', $wp_query->query_vars['post_type']))
        ) {
            return $search;
        }
        // получаем ID товара по точному соответствию артикула в поиске
        $product_id = wc_get_product_id_by_sku($wp_query->query_vars['s']);
        if (! $product_id) {
            return $search;
        }

        // получаем сам товар
        $product = wc_get_product($product_id);
        // если это вариативный товар, то нам нужен ID родительского
        if ($product->is_type('variation')) {
            $product_id = $product->get_parent_id();
        }


        // делаем замены в SQL запросе
        return str_replace(
            "AND (((",
            "AND (({$wpdb->posts}.ID IN ({$product_id})) OR ((",
            $search
        );
    }


    function remove_draft_all_mine_products($views)
    {
        unset($views['draft']);
        return $views;
    }

    function delete_product_images($post_id)
    {
        if (!current_user_can('delete_products')) {
            return;
        }
        $product = wc_get_product($post_id);

        if (!$product) {
            return;
        }

        $featured_image_id = $product->get_image_id();
        $image_galleries_id = $product->get_gallery_image_ids();

        if (!empty($featured_image_id)) {
            $is_featured_image_used = $this->is_image_used($featured_image_id, $post_id);
            if (!$is_featured_image_used) {
                wp_delete_attachment($featured_image_id, true);
            }
        }

        if (!empty($image_galleries_id)) {
            foreach ($image_galleries_id as $single_image_id) {
                $is_image_used = $this->is_image_used($single_image_id, $post_id);
                if (!$is_image_used) {
                    wp_delete_attachment($single_image_id, true);
                }
            }
        }
    }

    function is_image_used($image_id, $current_product_id)
    {
        $query = new \WP_Query(array(
            'post_type' => 'product',
            'post_status' => 'publish',
            'meta_query' => array(
                'relation' => 'OR',
                array(
                    'key' => '_thumbnail_id',
                    'value' => $image_id,
                    'compare' => '='
                ),
                array(
                    'key' => '_product_image_gallery',
                    'value' => '"' . $image_id . '"',
                    'compare' => 'LIKE'
                )
            ),
            'post__not_in' => array($current_product_id),
            'fields' => 'ids',
            'posts_per_page' => -1
        ));

        return ($query->have_posts());
    }

    function cf7_sended($contact_form) {}

    function remove_default_image_sizes_init()
    {
        remove_image_size('thumbnail');
        //remove_image_size('medium');
        remove_image_size('medium_large');
        remove_image_size('large');
        remove_image_size('1536x1536');
        remove_image_size('2048x2048');
    }

    function remove_default_image_sizes($sizes)
    {
        $targets = [
            'thumbnail',
            //'medium',
            'medium_large',
            'large',
            '1536x1536',
            '2048x2048',
            'shop_thumbnail',
            'shop_catalog',
            'shop_single',
            'woocommerce_gallery_thumbnail',
            'woocommerce_single',
            'woocommerce_thumbnail'
        ];

        foreach ($sizes as $size_index => $size) {
            if (in_array($size, $targets)) {
                unset($sizes[$size_index]);
            }
        }

        return $sizes;
    }

    function badge_flash($html, $post, $product)
    {
        $html = "<div class='products-badge'>";
        $html .= "<span>Распродажа</span>";
        $html .= "</div>";
        return $html;
    }

    public function add_alphabetical_sorting($options)
    {
        $options['alphabetical'] = 'По алфавиту (А-Я)';
        $options['alphabetical-desc'] = 'По алфавиту (Я-А)';
        return $options;
    }

    public function alphabetical_sorting_args($args)
    {
        if (isset($_GET['orderby'])) {
            if ('alphabetical' === $_GET['orderby']) {
                $args['orderby'] = 'title';
                $args['order'] = 'ASC';
            }
            if ('alphabetical-desc' === $_GET['orderby']) {
                $args['orderby'] = 'title';
                $args['order'] = 'DESC';
            }
        }
        return $args;
    }
}
