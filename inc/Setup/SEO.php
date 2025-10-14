<?php

namespace ArkMoto\Setup;

// Класс для работы с SEO оптимизацией
class SEO
{
    /**
     * Регистрация хуков и фильтров для сервиса
     * @return
     */
    public function register()
    {
        add_action('after_setup_theme', array($this, 'setup'));
    }

    public function setup()
    {
        add_filter('disable_wpseo_json_ld_search', '__return_true');

        add_action('wp_head', array($this, 'rel_next_prev'));
        add_filter('wpseo_title', array($this, 'wpseo_title'), 10, 2);
        add_filter('wpseo_opengraph_title', array($this, 'wpseo_title'), 10, 2);
        add_filter('wpseo_metadesc', array($this, 'wpseo_desc'), 10, 2);
        add_filter('wpseo_opengraph_desc', array($this, 'wpseo_desc'), 10, 2);
        add_filter('language_attributes', array($this, 'opengraph_fix'), 20, 1);
    }

    public function opengraph_fix($lang)
    {
        $lang_prefix = 'prefix="og: http://ogp.me/ns# article: http://ogp.me/ns/article#  profile: http://ogp.me/ns/profile# fb: http://ogp.me/ns/fb#"';
        $lang_fix = preg_replace('!prefix="(.*?)"!si', $lang_prefix, $lang);
        return $lang_fix;
    }

    public function wpseo_title($title, $presentation)
    {
        if ($presentation->model->object_sub_type == 'product') {
            $id = $presentation->model->object_id;
            $product = wc_get_product($id);
            if ($product) {
                $title = $product->get_name();
                $title .= ' в ArkMoto';
            }
        }
        return $title;
    }

    public function wpseo_desc($desc, $presentation)
    {
        if ($presentation->model->object_sub_type == 'product') {
            $id = $presentation->model->object_id;
            $product = wc_get_product($id);
            if ($product) {
                $desc = 'Купить ' . $product->get_name();

                $desc .= ' в ArkMoto';
            }
        }

        if ($presentation->model->object_sub_type == 'product_cat') {
            $id = $presentation->model->object_id;
            $term = get_term_by('id', $id, 'product_cat');
            $desc = 'Купить ' . $term->name;
            $desc .= ' в ArkMoto';
        }

        return $desc;
    }

    public function rel_next_prev()
    {
        global $paged;

        if (get_previous_posts_link()) { ?>
            <link rel="prev" href="<?php echo get_pagenum_link($paged - 1); ?>" /><?php
                                                                                }

                                                                                if (get_next_posts_link()) { ?>
            <link rel="next" href="<?php echo get_pagenum_link($paged + 1); ?>" /><?php
                                                                                }
                                                                            }
                                                                        }
