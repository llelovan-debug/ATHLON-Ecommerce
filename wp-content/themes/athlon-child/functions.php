
<?php

/**
 * Funções principais do tema Athlon Child.
 */

if (!defined('ABSPATH')) {
    exit;
}

function athlon_enqueue_assets() {

    $theme_uri = get_stylesheet_directory_uri();
    $version = wp_get_theme()->get('Version');

    wp_enqueue_style(
        'athlon-style',
        get_stylesheet_uri(),
        array(),
        $version
    );

    wp_enqueue_style(
        'athlon-main',
        $theme_uri . '/assets/css/main.css',
        array('athlon-style'),
        $version
    );

    wp_enqueue_script(
        'athlon-main',
        $theme_uri . '/assets/js/main.js',
        array(),
        $version,
        true
    );
}

add_action('wp_enqueue_scripts', 'athlon_enqueue_assets');

