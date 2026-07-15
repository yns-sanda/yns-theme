<?php

add_filter('should_load_remote_block_patterns', '__return_false');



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

function enqueue_scrollreveal_assets() {
    // ScrollRevealのScriptを読み込む
    wp_enqueue_script('scrollreveal-js', 'https://unpkg.com/scrollreveal', array(), null, true);

    // ScrollRevealの初期化Scriptを読み込む
    wp_enqueue_script('scrollreveal-init', get_theme_file_uri('/assets/js/scrollreveal-init.js'), array('scrollreveal-js'), '1.0.0', true);
}
add_action('wp_enqueue_scripts', 'enqueue_scrollreveal_assets');