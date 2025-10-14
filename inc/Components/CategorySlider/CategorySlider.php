<?php

namespace ArkMoto\Components\CategorySlider;

class CategorySlider
{
  public function register()
  {
    add_shortcode('category-slider', array($this, 'output'));
  }

  public function output($attr)
  {
    $args = array(
      'taxonomy'   => "product_cat",
      'hide_empty' => false,
      'parent' => 0
    );

    $id = rand();
    $categories = get_terms($args);
    $html = load_template_part('/inc/Components/CategorySlider/CategorySlider-Display', [
      'id' => $id,
      'product_categories' => $categories
    ]);

    add_action('wp_footer', function ()  use ($id) {
      echo <<<END
            <script>
            jQuery(document).ready(function($) {
              new Splide('#splide-category-$id', {
                type: 'loop',
                pagination: false,
                perPage: 6,
                gap: 15,
                arrows: 0,
                drag: 1,
                breakpoints: {
                  720: {
                    perPage: 2
                  },
                  991: {
                    perPage: 3
                  }
                }
              } ).mount();
            });
            </script>
            END;
    }, 30);


    return $html;
  }
}
