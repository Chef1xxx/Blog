<?php

namespace ArkMoto\Woocommerce;

class WooSingle
{
    /**
     * Регистрация хуков и фильтров для сервиса
     * @return
     */
    public function register()
    {
        add_filter('woocommerce_product_tabs', [$this, 'remove_descrip_product_tab'], 98);
        // add_action('woocommerce_before_add_to_cart_button', [$this, 'additional_info_under_add_to_cart'], 30);
    }

    function additional_info_under_add_to_cart()
    {
        global $product;

        if ($product && ($product->has_attributes())) {
            wc_display_product_attributes($product);
        }
    }

    function remove_descrip_product_tab($tabs)
    {
        // unset($tabs['description']);
        unset($tabs['reviews']);
        // unset($tabs['additional_information']);

        $tabs['additional_information']['title'] = 'Характеристики';
        return $tabs;
    }
}
