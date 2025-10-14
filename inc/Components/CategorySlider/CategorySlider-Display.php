<?php
$product_categories = $args['product_categories'];
$id = $args['id'];
?>

<div class="splide splide-category" id="splide-category-<?= $id ?>">
    <div class="splide__track">
        <ul class="splide__list">
            <?php foreach ($product_categories as $product_cat) {
                $thumbnail_id = get_term_meta($product_cat->term_id, 'thumbnail_id', true);
                if ($thumbnail_id) {
                    $image_url = wp_get_attachment_url($thumbnail_id);
                } else {
                    $image_url = wc_placeholder_img_src();
                }
            ?>
                <li class="splide__slide">
                    <a href="<?= get_term_link($product_cat) ?>" class="splide-category__item">
                        <div class="splide-category__image">
                            <img src="<?= $image_url ?>" width="200" height="200" alt="<?= $product_cat->name ?>" />
                        </div>
                        <div class="splide-category__title"><?= $product_cat->name ?></div>
                    </a>
                </li>
            <?php  } ?>
        </ul>
    </div>
</div>