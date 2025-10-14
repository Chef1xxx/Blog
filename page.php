<?php get_header(); ?>

<section class="page-top">
  <div class="container">
    <div class="row">
      <div class="col-lg-12">
        <div class="page-title-wrap">
          <h1 class="page-title"><?= get_the_title(); ?></h1>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="page-content">
  <div class="container">
    <div class="row">
      <div class="col-lg-12">
        <?= the_content(); ?>
      </div>
    </div>
  </div>
</section>

<?php get_footer(); ?>