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
// Ensure visibility.
if (empty($product) || !$product->is_visible()) {
	return;
}
?>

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
// Ensure visibility.
if (empty($product) || !$product->is_visible()) {
	return;
}

$product_id = $product->get_ID();
$thumbnail = get_the_post_thumbnail_url($product->get_ID(), 'medium');
?>

<div class="product-item">
	<?php do_action('woocommerce_show_product_loop_sale_flash'); ?>

	<a class="product-item__thumbnail" href="<?= $product->get_permalink() ?>">
		<?php
		if (has_post_thumbnail($product->get_ID())) {
		?>
			<img src="<?= $thumbnail ?>" alt="<?= $product->get_title(); ?>" width="300" height="300" />
		<?php
		} else {
			echo wc_placeholder_img();
		}
		?>
	</a>

	<div class="product-item__body">
		<a class="product-item__title"><?= $product->get_title(); ?></a>

		<?php do_action('woocommerce_after_shop_loop_item_title'); ?>

		<form class="product-item__form">
			<?php if ($product->is_type('variable')) { ?>
				<input type="hidden" name="variation_id" class="variation_id" value="<?= $variation_id_default ?>">
			<?php } ?>

			<input type="hidden" name="product_id" value="<?= $product->get_ID() ?>">
			<input type="hidden" name="add-to-cart" value="<?= $product->get_ID() ?>">
			<input type="hidden" name="quantity" value="1">

			<div class="product-item__actions">

			<!--
				<a href="<?= $product->get_permalink() ?>" class="btn btn-primary">Подробнее</a>
			-->
				<!--
				<?php if (!$product->is_type('variable')) { ?>
					<button type="submit" name="add-to-cart" value="<?php echo esc_attr($product->get_id()); ?>"
						class="single_add_to_cart_button btn btn-primary msp-3">
						<i class="icon-basket"></i>
					</button>
				<?php } ?>
				-->
			</div>
		</form>
	</div>
</div>