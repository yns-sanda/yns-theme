<?php

add_filter('should_load_remote_block_patterns', '__return_false');


function my_theme_setup() {
    // テーマがエディタスタイルをサポートすることを宣言
    add_theme_support( 'editor-styles' );

    // 読み込むエディタ用CSSのパスを指定（テーマフォルダからの相対パス）
    add_editor_style( 'assets/css/editor-style.css' );
}
// add_action( 'after_setup_theme', 'my_theme_setup' );


function enqueue_swiper_assets() {
    // SwiperのStyleを読み込む
    wp_enqueue_style('swiper-css', 'https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css', array(), '11.0.0');

    // SwiperのScriptを読み込む
    wp_enqueue_script('swiper-js', 'https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js', array(), '11.0.0', true);

    // Swiperの初期化Scriptを読み込む
    wp_enqueue_script('swiper-init', get_theme_file_uri('/assets/js/swiper-init.js'), array('swiper-js'), '1.0.0', true);

    // Swiperのカスタムスタイルを読み込む
    wp_enqueue_style('swiper-custom-css', get_theme_file_uri('/assets/css/swiper-custom-style.css'), array('swiper-css'), '1.0.0');
}
add_action('wp_enqueue_scripts', 'enqueue_swiper_assets');


function enqueue_aos_assets() {
    // Animate.cssのStyleを読み込む
    wp_enqueue_style('animate-css', 'https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css', array(), '4.1.1', true);

    // Scroll AnimateのStyleを読み込む
    wp_enqueue_style('scroll-animate-init', get_theme_file_uri('/assets/css/scroll-animate-init.css'), array('animate-css'), '1.0.0', true);

    // Scroll AnimateのScriptを読み込む
    wp_enqueue_script('scroll-animate', get_theme_file_uri('/assets/js/scroll-animate.js'), array(), '1.0.0', true);
}
add_action('wp_enqueue_scripts', 'enqueue_aos_assets');