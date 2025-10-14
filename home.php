<?php get_header(); ?>

<div class="container">
    <div style="margin-bottom: 40px;" class="row">
        <div class="top-trending d-flex col-md-8">TRENDING NOW: <?php echo do_shortcode('[popular_news count="1"]'); ?>
        </div>
        <div class="col-md-4">
            <form role="search" method="get" id="searchform" action="<?php echo home_url('/'); ?>" class="search-form">
                <input type="text" value="<?php echo get_search_query(); ?>" name="s" id="s" placeholder="Search"
                    class="search-input" />
                <span class="search-icon "><i class="fa-solid fa-magnifying-glass"></i>
                </span>
            </form>
        </div>
    </div>
    <?php echo do_shortcode('[last_news_mainblocks]'); ?>
    <div class="row">
        <div class="col-md-8">
            <?php echo do_shortcode('[news_variation category="entertainment"]'); ?>
            <?php echo do_shortcode('[news_variation category="business"]'); ?>
            <?php echo do_shortcode('[news_variation category="travel"]'); ?>
        </div>
        <div class="col-md-4">
            <div class="mostpopular_block">
                <div class="title title_mostpopular">
                    Most Popular
                </div>
                <?php echo do_shortcode('[popular_news count="5"]'); ?>
            </div>
            <div class="d-none d-md-flex ad_block">
                <p>Тут могла быть ваша реклама:(</p>
            </div>
            <div class="title">Stay Connected</div>
            <ul class="links-sidebar">
                <li class="links">
                    <div class="d-flex align-items-center"><i class="fa-brands fa-square-facebook"></i> facebook </div><a href="">like</a>
                </li>
                <li class="links">
                    <div class="d-flex align-items-center"><i class="fa-brands fa-square-twitter"></i> twitter</div> <a href="">follow</a>
                </li>
                <li class="links">
                    <div class="d-flex align-items-center"><i class="fa-brands fa-square-youtube"></i> youtube</div> <a href="">subscribe</a>
                </li>
            </ul>
        </div>
    </div>
    <div class="row">
        <div class="col-md-8">
            <div class="title title__latest_news">
                Latest Articles
            </div>
            <?php echo do_shortcode('[latest_news count="6"]'); ?>
        </div>
        <div class="col-md-4">
            <div class="title title__featured-video">
                Featured Video
            </div>
            <?php echo do_shortcode('[news_with_video count="1"]'); ?>

            <div class="subscribe_form">
                <h2 class="title">Subscribe</h2>
                <div class="content">Get all latest content delivered to your
                    email a few times a month
                </div>
                <input type="email" name="" placeholder="Subscribe">
            </div>
            <div class="title">Tags</div>
            <?php echo do_shortcode('[categories_list]'); ?>
        </div>
    </div>
</div>
</div>


<?php get_footer(); ?>