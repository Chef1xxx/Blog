<?php

namespace ArkMoto\Setup;

// Класс для регистрации областей меню и виджетов
class Menus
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
        register_nav_menus(array('top' => 'Верхнее меню'));
        
        register_sidebar(array(
            'name' => 'Сайтбар woocommerce',
            'id' => 'woocommerce-sidebar',
            'before_widget' => '<div id="%1$s" class="woocommerce-widget %2$s">',
            'after_widget' => '</div>',
            'before_title' => '<div class="woocommerce-widget__title">',
            'after_title' => '</div>',
        ));
    }
}
