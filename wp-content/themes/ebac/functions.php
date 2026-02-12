<?php
function domestika_setup_theme(){
    $supports = [
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ];
    add_theme_support( 'html5', $supports );
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'automatic-feed-links' );
    add_theme_support( 'widgets' );

    $GLOBALS['content_width'] = 1130;
    load_theme_textdomain('domestika', get_template_directory() . '/languages');
    add_image_size('featured-medium',870,500,true);
    add_image_size('featured-page',1920,400,true);
}

add_action( 'after_setup_theme', 'domestika_setup_theme' );
function domestika_enqueue_scripts(){
    // Adicionando filemtime para atualizar o cache automaticamente sempre que salvar o arquivo
    wp_enqueue_style(
        'domestika-style',
        get_stylesheet_uri(),
        array(),
        filemtime( get_template_directory() . '/style.css' )
    );
}
add_action( 'wp_enqueue_scripts', 'domestika_enqueue_scripts' );

function domestika_setup_widgets(){
    register_sidebar([
        'id'            => 'sidebar-widgets',
        'name'          => __('Sidebar Widgets', 'domestika'),
        'description'   => __('Drag widgets here.', 'domestika'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h4 class="widget-title h5">',
        'after_title'   => '</h4>',
    ]);
    register_sidebar([
        'id'            => 'footer-widgets',
        'name'          => __('Footer Widgets', 'domestika'),
        'description'   => __('Drag widgets here.', 'domestika'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h4 class="widget-title h5">',
        'after_title'   => '</h4>',
    ]);
}
add_action( 'widgets_init', 'domestika_setup_widgets' );

// Força o aparecimento do menu Aparência > Widgets clássico
add_filter( 'use_widgets_block_editor', '__return_false' );

function domestika_register_menus(){
    register_nav_menu('main-menu', __( 'Main menu', 'domestika'));
    register_nav_menu( 'mobile-menu', __( 'Mobile menu', 'domestika'));
}
add_action( 'after_setup_theme', 'domestika_register_menus' );
