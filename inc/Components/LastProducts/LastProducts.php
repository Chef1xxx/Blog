<?php

namespace ArkMoto\Components\LastProducts;

use WP_Query;

class LastProducts
{
    public function register()
    {
        add_shortcode('last-products', array($this, 'output'));
    }

    public function output($attr)
    {
        extract(shortcode_atts(array(
            "count" => 4
        ), $attr));
        $html = "";

        $id = rand();
        $args = array(
            'post_type' => 'product',
            'meta_query' => array(
                array(
                    'key' => '_stock_status',
                    'value' => 'instock'
                ),
                array(
                    'key' => '_backorders',
                    'value' => 'no'
                ),
            ),
            'posts_per_page' => $count,
            'numberposts' => $count,
            'post_status' => 'publish'
        );

        $html = '';
        $id = rand();

        $query = new WP_Query($args);
        if ($query->have_posts()) {
            $html = '<div class="splide splide-last-products" id="splide-last-products-' . $id . '">';
            $html .= '<div class="splide__track">';
            $html .= '<ul class="splide__list">';
            while ($query->have_posts()) {
                $query->the_post();
                $html .= ' <li class="splide__slide">';
                $html .= '<div class="splide-last-products__item">';
                $html .= wc_load_template_part('content', 'product-base');
                $html .= '</div>';
                $html .= '</li>';
            }
            $html .= '</div>';
            $html .= '</div>';
        }
        wp_reset_postdata();
        wp_reset_query();

        add_action('wp_footer', function () use ($id) {
            echo <<<END
            <script>
            jQuery(document).ready(function($) {
                new Splide('#splide-last-products-$id', {
                    type: 'loop',
                    pagination: false,
                    perPage: 5,
                    gap: 15,
                    arrows: 0,
                    drag: 1,
                    breakpoints: {
                      500: {
                        perPage: 1
                      },
                      900: {
                        perPage: 2
                      },
                      1100: {
                        perPage: 2
                      }
                    }
                  } ).mount();
            });
            </script>
            END;
        }, 100);

        return $html;
    }
}
