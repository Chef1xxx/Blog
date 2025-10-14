<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
  <meta charset="utf-8">
  <meta content="telephone=no" name="format-detection">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="yandex-verification" content="35f44f9ad31acf8e" />

  <?php wp_head(); ?>
</head>

<body <?php body_class('page__body'); ?>>


  <header class="header">
    <div class="header__top-content">
      <div class="container">
        <nav class="main-nav">
          <?php
          wp_nav_menu(array(
            'theme_location' => 'primary',
            'menu_class' => 'nav-menu',
            'container' => false,
          ));
          ?>
        </nav>
        <nav class="links">
          <li><a href="https://vk.com" target="_blank"><i class="fa-brands fa-vk"></i></a></li>
          <li><a href="https://facebook.com" target="_blank"><i class="fa-brands fa-facebook"></i></a></li>
          <li><a href="https://instagram.com" target="_blank"><i class="fa-brands fa-instagram"></i></a></li>
          <li><a href="https://twitter.com" target="_blank"><i class="fa-brands fa-twitter"></i></a></li>
          <li><a href="https://t.me"><i class="fa-brands fa-telegram"></i></a></li>
        </nav>
      </div>
    </div>
    <div class="header__main-content">
      <div class="container">
        <div class="row">
          <div class="col-md-4">
            <div class="title-logo">
              <h1 class="logo"><span class="green">MAG</span>NEWS</h1>
            </div>
          </div>
          <div class="col-md-8">
            <div class="header_ad">
              <div class="ad">Тут могла быть ваша реклама</div>
            </div>
          </div>
        </div>
        <?php echo do_shortcode('[main_categories]'); ?>
      </div>
    </div>


  </header>

  <div class="main">