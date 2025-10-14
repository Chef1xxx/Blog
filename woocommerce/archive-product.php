<?php

/**
 * The Template for displaying product archives, including the main shop page which is a post type archive
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/archive-product.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 3.6.0
 */

defined('ABSPATH') || exit;

get_header('shop');

/**
 * Hook: woocommerce_before_main_content.
 *
 * @hooked woocommerce_output_content_wrapper - 10 (outputs opening divs for the content)
 * @hooked woocommerce_breadcrumb - 20
 * @hooked WC_Structured_Data::generate_website_data() - 30
 */
do_action('woocommerce_before_main_content');
?>

<div class="row">
  <div class="col-md-3-half woocommerce-sidebar">
    <?php
    if (function_exists('dynamic_sidebar')) {
      dynamic_sidebar('woocommerce-sidebar');
    }
    ?>
  </div>
  <div class="col-12 col-lg-8-half">
    <?php
    if (woocommerce_product_loop()) {
      echo '<div class="woocommerce-products-header">';
      do_action('woocommerce_before_shop_loop');
      echo '</div>';

      if (wc_get_loop_prop('total')) {

        echo '<div class="row">';
        while (have_posts()) {
          the_post();
          do_action('woocommerce_shop_loop');
          wc_get_template_part('content', 'product');
        }
        echo '</div>';
      }


      do_action('woocommerce_after_shop_loop');
    } else {
      do_action('woocommerce_no_products_found');
    }
    ?>
  </div>
</div>

<?php
do_action('woocommerce_after_main_content');
get_footer('shop');
