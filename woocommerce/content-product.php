<?php

/**
 * The template for displaying product content within loops
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/content-product.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 3.6.0
 */
defined('ABSPATH') || exit;

global $product;
if (empty($product) || !$product->is_visible()) {
	return;
}

$col = 'col-6 col-lg-4 mb-4';
if (is_product()) {
	$col = 'col-6 col-lg-2 mb-4';
}
?>

<div class="<?php echo $col; ?>">
	<?php wc_get_template_part('content', 'product-base'); ?>
</div>