<?php
/*
Plugin Name: News Blocks
Description: Плагин для вывода блоков новостей и категорий! 
Version: 1.0
Author: chef1x
*/


function get_post_primary_category($post_id) {
    $categories = get_the_category($post_id);
    if (!empty($categories)) {
        return $categories[0]->name;
    }
    return 'Без категории';
}

function news_mainblocks_shortcode($atts) {
    ob_start();

    $args = array(
        'posts_per_page' => 4,
        'orderby' => 'date',
        'order' => 'DESC',
        'post_type' => 'post',
    );

    $query = new WP_Query($args);

    if ($query->have_posts()) {
        $posts = $query->posts;
        $left_post = isset($posts[0]) ? $posts[0] : null;
        $right_top_post = isset($posts[1]) ? $posts[1] : null;
        $right_bottom_left = isset($posts[2]) ? $posts[2] : null;
        $right_bottom_right = isset($posts[3]) ? $posts[3] : null;
?>
<div class="container news-mainblock">
    <div class="row">
        <div class="col-md-6">
            <?php if ($left_post) : ?>
                <div class="post post-large">
                    <div class="post-thumb">
                        <?php echo get_the_post_thumbnail($left_post->ID, 'large', array('class' => 'img-fluid')); ?>
                    </div>
                    <div class="post-content">
                        <span class="post-category badge bg-primary"><?php echo get_post_primary_category($left_post->ID); ?></span>
                        <h2 class="post-title"><a href="<?php echo get_permalink($left_post->ID); ?>"><?php echo get_the_title($left_post->ID); ?></a></h2>
                        <div class="post-meta">
                            <span><?php echo get_the_author_meta('display_name', $left_post->post_author); ?> - <?php echo get_the_date('M j', $left_post->ID); ?></span>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <div class="col-md-6">
            <?php if ($right_top_post) : ?>
                <div class="post post-medium">
                    <div class="post-thumb">
                        <?php echo get_the_post_thumbnail($right_top_post->ID, 'medium_large', array('class' => 'img-fluid')); ?>
                    </div>
                    <div class="post-content">
                        <span class="post-category badge bg-secondary"><?php echo get_post_primary_category($right_top_post->ID); ?></span>
                        <h4 class="post-title"><a href="<?php echo get_permalink($right_top_post->ID); ?>"><?php echo get_the_title($right_top_post->ID); ?></a></h4>
                    </div>
                </div>
            <?php endif; ?>

            <div class="row">
                <?php if ($right_bottom_left) : ?>
                    <div class="col-12 col-sm-6" id="post3">
                        <div class="post post-small">
                            <div class="post-thumb">
                                <?php echo get_the_post_thumbnail($right_bottom_left->ID, 'medium', array('class' => 'img-fluid')); ?>
                            </div>
                            <div class="post-content">
                                <span class="post-category badge bg-info"><?php echo get_post_primary_category($right_bottom_left->ID); ?></span>
                                <h5 class="post-title"><a href="<?php echo get_permalink($right_bottom_left->ID); ?>"><?php echo get_the_title($right_bottom_left->ID); ?></a></h5>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
                <?php if ($right_bottom_right) : ?>
                    <div class="col-12 col-sm-6" id="post4">
                        <div class="post post-small">
                            <div class="post-thumb">
                                <?php echo get_the_post_thumbnail($right_bottom_right->ID, 'medium', array('class' => 'img-fluid')); ?>
                            </div>
                            <div class="post-content">
                                <span class="post-category badge bg-success"><?php echo get_post_primary_category($right_bottom_right->ID); ?></span>
                                <h5 class="post-title"><a href="<?php echo get_permalink($right_bottom_right->ID); ?>"><?php echo get_the_title($right_bottom_right->ID); ?></a></h5>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php
    } else {
        echo '<p>Нет новостей для отображения.</p>';
    }

    wp_reset_postdata();
    return ob_get_clean();
}

add_shortcode('last_news_mainblocks', 'news_mainblocks_shortcode');


function news_variation_shortcode($atts) {
    $atts = shortcode_atts(array(
        'category' => 'trending',
    ), $atts);

    ob_start();

    $category_slug = sanitize_text_field($atts['category']);

    $args = array(
        'posts_per_page' => 4,
        'orderby' => 'date',
        'order' => 'DESC',
        'post_type' => 'post',
        'category_name' => $category_slug,
    );

    $query = new WP_Query($args);

    if ($query->have_posts()) {
        $posts = $query->posts;
        $main_post = isset($posts[0]) ? $posts[0] : null;
        $small_posts = array_filter(array_slice($posts, 1, 3), function($post) {
            return $post !== null;
        });

        $subcategories = get_categories(array('child_of' => get_cat_ID($category_slug), 'hide_empty' => false));
        $category_name = get_cat_name(get_cat_ID($category_slug));
?>
<div id="news-variation-<?php echo $category_slug; ?>" class="news-section <?php echo $category_slug; ?>-section mt-4">
    <div class="section-header">
        <h3 class="section-title"><span class="category-badge"> <?php echo $category_name; ?></span></h3>
        <ul class="category-tabs d-none d-md-flex desktop-tabs">
            <li><a href="#all-<?php echo $category_slug; ?>"style="text-decoration:none; color:black;" class="active category-tab">All</a></li>
            <?php foreach ($subcategories as $subcat) : ?>
                <li><a href="#<?php echo $subcat->slug; ?>" style="text-decoration:none; color:black;" class="category-tab" data-subcat="<?php echo $subcat->slug; ?>"><?php echo $subcat->name; ?></a></li>
            <?php endforeach; ?>
            <li><a href="<?php echo get_category_link(get_cat_ID($category_slug)); ?>"style="text-decoration:none; color:black;" class="category-tab">View all</a></li>
        </ul>

        <div class="mobile-dropdown d-block d-md-none">
            <button class="dropdown-btn">Категории</button>
            <ul class="dropdown-list">
                <li><a href="#all-<?php echo $category_slug; ?>" class="active category-tab">All</a></li>
                <?php foreach ($subcategories as $subcat) : ?>
                    <li><a href="#<?php echo $subcat->slug; ?>" class="category-tab" data-subcat="<?php echo $subcat->slug; ?>"><?php echo $subcat->name; ?></a></li>
                <?php endforeach; ?>
                <li><a href="<?php echo get_category_link(get_cat_ID($category_slug)); ?>" class="category-tab">View all</a></li>
            </ul>
        </div>
    </div>
    <div class="tab-content">
        <div class="tab-pane active" id="all-<?php echo $category_slug; ?>">
            <div class="row">
                <div class="col-md-6">
                    <?php if ($main_post) : ?>
                        <div class="post post-large">
                            <div class="post-thumb">
                                <?php echo get_the_post_thumbnail($main_post->ID, 'large', array('class' => 'img-fluid')); ?>
                            </div>
                            <div class="post-content">
                                <h2 class="post-title"><a href="<?php echo get_permalink($main_post->ID); ?>"><?php echo get_the_title($main_post->ID); ?></a></h2>
                                <div class="post-meta">
                                    <span><?php echo get_the_author_meta('display_name', $main_post->post_author); ?> - <?php echo get_the_date('M j', $main_post->ID); ?></span>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
 
                <div class="col-md-6">
                    <?php for ($i = 0; $i < 3; $i++) : ?>
                        <?php if (isset($small_posts[$i])) : ?>
                            <div class="post post-small mb-3">
                                <div class="row">
                                    <div class="col-md-6">
                                <div class="post-thumb">
                                    <?php echo get_the_post_thumbnail($small_posts[$i]->ID, 'medium', array('class' => 'img-fluid')); ?>
                                </div>
                                </div>
                                <div class="col-md-6">
                                <div class="post-content">
                                    <h5 class="post-title"><a href="<?php echo get_permalink($small_posts[$i]->ID); ?>"><?php echo get_the_title($small_posts[$i]->ID); ?></a></h5>
                                    <div class="post-meta">
                                        <span><?php echo get_post_primary_category($small_posts[$i]->ID); ?> - <?php echo get_the_date('M j', $small_posts[$i]->ID); ?></span>
                                    </div>
                                </div>
                                </div>
                                </div>
                            </div>
                        <?php else : ?>
                            <div class="post post-small mb-3" style="visibility: hidden;"></div>
                        <?php endif; ?>
                    <?php endfor; ?>
                </div>
            </div>
        </div>

    </div>
</div>
<script>
jQuery(document).ready(function($) {

    $('.dropdown-btn').on('click', function() {
        $(this).next('.dropdown-list').toggle();
    });


    $('.category-tab').on('click', function(e) {
        e.preventDefault();
        var target = $(this).attr('href');
        var subcat = $(this).data('subcat');
        $('.category-tab').removeClass('active');
        $(this).addClass('active');

        if (subcat) {
            $.ajax({
                url: "<?php echo admin_url('admin-ajax.php'); ?>",
                type: "POST",
                data: {
                    action: "load_subcat_posts",
                    subcat: subcat
                },
                success: function(response) {
                    $(target).html(response);
                    $('.tab-pane').removeClass('active');
                    $(target).addClass('active');
                }
            });
        } else if (target.startsWith('#')) {
            $('.tab-pane').removeClass('active');
            $(target).addClass('active');
        }

        $('.dropdown-list').hide();
    });
});
</script>
<?php
    } else {
        echo '<p>Нет постов в категории</p>';
    }

    wp_reset_postdata();
    return ob_get_clean();
}

add_shortcode('news_variation', 'news_variation_shortcode');


function get_category_color($category_slug) {
    $colors = array(
        'trending' => '#007bff', 
        'entertainment' => '#dc3545', 
        'business' => '#28a745', 
        'lifestyle' => '#ffc107', 
    );
    return $colors[$category_slug] ?? '#6c757d';
}


function enqueue_news_scripts() {
    wp_enqueue_script('jquery');
    wp_add_inline_script('jquery', '
        jQuery(document).ready(function($) {
            $(".nav-tabs a[data-toggle=\"tab\"]").on("shown.bs.tab", function(e) {
                var target = $(e.target).attr("href");
                var subcat = $(e.target).data("subcat");
                if (subcat) {
                    $.ajax({
                        url: "' . admin_url('admin-ajax.php') . '",
                        type: "POST",
                        data: {
                            action: "load_subcat_posts",
                            subcat: subcat
                        },
                        success: function(response) {
                            $(target).html(response);
                        }
                    });
                }
            });
        });
    ');
}
add_action('wp_enqueue_scripts', 'enqueue_news_scripts');

function load_subcat_posts() {
    $subcat = sanitize_text_field($_POST['subcat']);
    $args = array(
        'posts_per_page' => 4,
        'category_name' => $subcat,
    );
    $query = new WP_Query($args);
    if ($query->have_posts()) {
        while ($query->have_posts()) { $query->the_post();
            echo '<div class="post post-small mb-3">';
            echo '<div class="post-thumb">';
            echo get_the_post_thumbnail(get_the_ID(), 'medium', array('class' => 'img-fluid'));
            echo '<span class="post-category">' . get_post_primary_category(get_the_ID()) . '</span>';
            echo '</div>';
            echo '<div class="post-content">';
            echo '<h5 class="post-title"><a href="' . get_permalink() . '">' . get_the_title() . '</a></h5>';
            echo '<div class="post-meta"><span>' . get_the_category_list(', ')[0] . ' - ' . get_the_date('M j') . '</span></div>';
            echo '</div>';
            echo '</div>';
        }
    }
    wp_die();
}
add_action('wp_ajax_load_subcat_posts', 'load_subcat_posts');
add_action('wp_ajax_nopriv_load_subcat_posts', 'load_subcat_posts');

function popular_news_shortcode($atts) {
    ob_start();

    $atts = shortcode_atts(array(
        'count' => 5,
    ), $atts);

 
    $args_popular = array(
        'posts_per_page' => intval($atts['count']),
        'post_type' => 'post',
        'meta_key' => 'post_views_count',
        'orderby' => 'meta_value_num',
        'order' => 'DESC',
        'meta_query' => array(
            array(
                'key' => 'post_views_count',
                'compare' => 'EXISTS',
                'type' => 'NUMERIC',
            ),
        ),
    );

    $query_popular = new WP_Query($args_popular);

    $args_latest = array(
        'posts_per_page' => intval($atts['count']),
        'post_type' => 'post',
        'orderby' => 'date',
        'order' => 'DESC',
    );

    $query_latest = new WP_Query($args_latest);

    if ($query_popular->have_posts()) {
        $query = $query_popular;
    } else {
        $query = $query_latest;
    }

    if ($query->have_posts()) {
?>
<ul class="popular-news-list">
    <?php $num = 1; ?>
    <?php while ($query->have_posts()) : $query->the_post(); ?>
        <li>
            <?php echo '<div class="number">'. $num. '</div>' ; ?>
            <a href="<?php echo get_permalink(); ?>"><?php echo get_the_title(); ?></a>
            <?php if ($query === $query_popular) : ?>
                <small>(<?php echo get_post_views(get_the_ID()); ?> просмотров)</small>
            <?php endif; ?>
        </li>
        <?php $num++; ?>
    <?php endwhile; ?>
</ul>
<?php
    } else {
        echo '<p>Нет новостей для отображения.</p>';
    }

    wp_reset_postdata();
    return ob_get_clean();
}

add_shortcode('popular_news', 'popular_news_shortcode');


function get_post_views($post_id) {
    $count = get_post_meta($post_id, 'post_views_count', true);
    return $count ? intval($count) : 0;
}


function set_post_view() {
    if (is_single()) {
        global $post;
        $post_id = $post->ID;
        $count_key = 'post_views_count';
        $count = get_post_meta($post_id, $count_key, true);

        $user_ip = $_SERVER['REMOTE_ADDR'];
        $transient_key = 'viewed_' . $post_id . '_' . md5($user_ip);
        if (get_transient($transient_key)) {
            return;
        }

        if ($count == '') {
            delete_post_meta($post_id, $count_key);
            add_post_meta($post_id, $count_key, '0');
        } else {
            $count++;
            update_post_meta($post_id, $count_key, $count);
        }

        set_transient($transient_key, true, DAY_IN_SECONDS);
    }
}

add_action('wp_head', 'set_post_view');
remove_action('wp_head', 'adjacent_posts_rel_link_wp_head', 10);


function latest_news_shortcode($atts) {
    $atts = shortcode_atts(array(
        'count' => 6,
    ), $atts);

    ob_start();

    $args = array(
        'posts_per_page' => intval($atts['count']),
        'orderby' => 'date',
        'order' => 'DESC',
        'post_type' => 'post',
    );

    $query = new WP_Query($args);

    if ($query->have_posts()) {
?>
<div class="latest-news-container">
    <div class="row">
        <?php while ($query->have_posts()) : $query->the_post(); ?>
            <div class="col-md-6">
                <div class="latest-news-item">
                    <div class="post-thumb">
                        <?php echo get_the_post_thumbnail(get_the_ID(), 'medium', array('class' => 'img-fluid')); ?>
                    </div>
                    <div class="post-content">
                        <h5 class="post-title"><a href="<?php echo get_permalink(); ?>"><?php echo get_the_title(); ?></a></h5>
                        <div class="post-meta">
                            <span>by <?php echo get_the_author()?> - <?php echo get_the_date('M j, Y'); ?></span>
                        </div>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</div>
<?php
    } else {
        echo '<p>Нет последних новостей для отображения.</p>';
    }

    wp_reset_postdata();
    return ob_get_clean();
}

add_shortcode('latest_news', 'latest_news_shortcode');

function news_with_video_shortcode($atts) {
    $atts = shortcode_atts(array(
        'count' => 4,
    ), $atts);

    ob_start();

    $args = array(
        'posts_per_page' => intval($atts['count']),
        'orderby' => 'date',
        'order' => 'DESC',
        'post_type' => 'post',
        'category_name' => 'video'
    );

    $query = new WP_Query($args);

    if ($query->have_posts()) {
?>
<div class="news-with-video-container">
    <div class="row">
        <?php while ($query->have_posts()) : $query->the_post(); ?>
            <div class="col-md-12 news-item">
                <div class="post-media">
                    <?php

                    $content = get_the_content();

                    if (preg_match('/<iframe.*src=[\'"](.+?)[\'"].*?<\/iframe>/i', $content, $iframe_match) ||
                        preg_match('/<video.*src=[\'"](.+?)[\'"].*?<\/video>/i', $content, $video_match)) {
                        if (!empty($iframe_match[0])) {
                            echo $iframe_match[0]; 
                        } elseif (!empty($video_match[0])) {
                            echo $video_match[0];
                        }
                    } else {

                        echo get_the_post_thumbnail(get_the_ID(), 'large', array('class' => 'img-fluid'));
                    }
                    ?>
                <div class="post-content">
                    <h2 class="post-title"><a href="<?php echo get_permalink(); ?>"><?php echo get_the_title(); ?></a></h2>
                    <div class="post-meta">
                        <span><?php echo get_the_author(); ?> - <?php echo get_the_date('M j, Y'); ?></span>
                    </div>
                </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</div>
<?php
    } else {
        echo '<p>Нет новостей для отображения.</p>';
    }

    wp_reset_postdata();
    return ob_get_clean();
}

add_shortcode('news_with_video', 'news_with_video_shortcode');

function categories_list_shortcode($atts) {
    ob_start();

    $args = array(
        'hide_empty' => false,
        'hierarchical' => false, 
    );

    $categories = get_categories($args);

    if ($categories) {
?>
<div class="categories-list">
    <?php
    foreach ($categories as $category) {
        echo '<div class="category-item">';
        echo '<a href="' . get_category_link($category->term_id) . '" class="category-link">' . $category->name . '</a>';
        display_subcategories($category->term_id, 1);
        echo '</div>';
    }
    ?>
</div>
<?php
    } else {
        echo '<p>Категорий нет.</p>';
    }

    return ob_get_clean();
}

function display_subcategories($parent_id, $level) {
    $subcategories = get_categories(array(
        'parent' => $parent_id,
        'hide_empty' => false,
    ));

    if ($subcategories) {
        foreach ($subcategories as $subcategory) {
            echo '<div class="category-item">';
            echo '<a href="' . get_category_link($subcategory->term_id) . '" class="category-link">' . $subcategory->name . '</a>';
            display_subcategories($subcategory->term_id, $level + 1);
            echo '</div>';
        }
    }
}

add_shortcode('categories_list', 'categories_list_shortcode');

function top_categories_shortcode($atts) {
    $atts = shortcode_atts(array(
        'count' => 5, 
    ), $atts);

    ob_start();

    $args = array(
        'taxonomy' => 'category',
        'hide_empty' => true,
        'number' => intval($atts['count']),
        'orderby' => 'count',
        'order' => 'DESC',
    );

    $categories = get_terms($args);

    if (!empty($categories) && !is_wp_error($categories)) {
?>
<div class="top-categories-menu">
    <?php foreach ($categories as $category) : ?>
        <div class="category-item">
            <a href="<?php echo get_category_link($category->term_id); ?>">
                <?php echo $category->name; ?> (<?php echo $category->count; ?>)
            </a>
        </div>
    <?php endforeach; ?>
</div>
<?php
    } else {
        echo '<p>Категорий нет.</p>';
    }

    return ob_get_clean();
}

add_shortcode('top_categories', 'top_categories_shortcode');
function popular_news_footer_shortcode($atts) {
    $atts = shortcode_atts(array(
        'count' => 3,
    ), $atts);

    ob_start();


    $args_popular = array(
        'posts_per_page' => intval($atts['count']),
        'post_type' => 'post',
        'meta_key' => 'post_views_count',
        'orderby' => 'meta_value_num',
        'order' => 'DESC',
        'meta_query' => array(
            array(
                'key' => 'post_views_count',
                'compare' => 'EXISTS',
                'type' => 'NUMERIC',
            ),
        ),
    );

    $query_popular = new WP_Query($args_popular);


    $args_latest = array(
        'posts_per_page' => intval($atts['count']),
        'post_type' => 'post',
        'orderby' => 'date',
        'order' => 'DESC',
    );

    $query = $query_popular->have_posts() ? $query_popular : new WP_Query($args_latest);

    if ($query->have_posts()) {
?>
<div class="popular-news-footer">
    <?php while ($query->have_posts()) : $query->the_post(); ?>
        <div class="popular-news-item">
            <div class="row">
                <div class="col-md-4">
                    <div class="post-thumb">
                        <?php echo get_the_post_thumbnail(get_the_ID(), 'medium', array('class' => 'img-fluid')); ?>
                    </div>
                </div>
                <div class="col-md-8">
                     <div class="post-content">
                        <h5 class="post-title"><a href="<?php echo get_permalink(); ?>"><?php echo get_the_title(); ?></a></h5>
                        <div class="post-meta">
                            <span><?php echo get_the_date('M j, Y'); ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endwhile; ?>
</div>
<?php
    } else {
        echo '<p>Нет новостей.</p>';
    }

    wp_reset_postdata();
    return ob_get_clean();
}

add_shortcode('popular_news_footer', 'popular_news_footer_shortcode');

add_action('wp_head', 'set_post_view');
remove_action('wp_head', 'adjacent_posts_rel_link_wp_head', 10);

function enqueue_bootstrap_scripts() {
    wp_enqueue_script('bootstrap-js', 'https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js', array('jquery'), '4.5.2', true);
}
add_action('wp_enqueue_scripts', 'enqueue_bootstrap_scripts');

function enqueue_custom_scripts() {
    wp_add_inline_script('bootstrap-js', '
        jQuery(document).ready(function($) {
            $(".dropdown-toggle").dropdown();
        });
    ');
}
add_action('wp_enqueue_scripts', 'enqueue_custom_scripts');

function main_categories_shortcode($atts) {
    ob_start();

    $args = array(
        'hide_empty' => true, 
        'hierarchical' => false,
        'parent' => 0,
    );

    $categories = get_categories($args);

    if ($categories) {
?>
<div class="main-categories">
    <div class="category-item">
            <a href="/home.php">
                Home
            </a>
        </div>
            <div class="category-item">
            <a href="/home.php">
                News
            </a>
        </div>
    <?php foreach ($categories as $category) : ?>
        <div class="category-item">
            <a href="<?php echo get_category_link($category->term_id); ?>">
                <?php echo $category->name; ?>
            </a>
        </div>
    <?php endforeach; ?>
</div>
<?php
    } else {
        echo '<p>Основных категорий нет.</p>';
    }

    return ob_get_clean();
}

add_shortcode('main_categories', 'main_categories_shortcode');