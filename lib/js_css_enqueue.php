<?php

if( ! defined( 'ABSPATH' ) ) exit( 'No direct access allowed.' );

//
//  JavaScript / CSS Site Asset Loading (wp_enqueue_scripts)
//  - Uses get_template_directory_uri() for non-child-theme-override-able dist and get_stylesheet_directory_uri() otherwise
//
if( ! function_exists( '_bp_site_includes' ) ) :
function _bp_site_includes() {

    // Theme JS/CSS
    // - Includes Bootstrap JS/CSS.
    wp_register_script( 'theme_js', get_stylesheet_directory_uri() . '/dist/js/theme.js', [], BP_BUILD_VERSION );

    wp_add_inline_script(
        'theme_js',
        'window.BP_FANCYBOX_CONFIG = ' . wp_json_encode([
            'enabled' => defined( 'BP_FANCYBOX_ENABLED' ) ? (bool) BP_FANCYBOX_ENABLED : true,
        ]) . ';',
        'before'
    );

    wp_enqueue_script( 'theme_js' );

    wp_register_style( 'theme_css', get_stylesheet_directory_uri() . '/dist/css/theme.css', '', BP_BUILD_VERSION, 'all' );
    wp_enqueue_style( 'theme_css' );
}

add_action( 'wp_enqueue_scripts', '_bp_site_includes', 0 );
endif;

if( ! function_exists( '_bp_admin_includes' ) ) :
function _bp_admin_includes() {

    wp_register_style(
        'bp_admin_css',
        get_stylesheet_directory_uri() . '/dist/css/admin.css',
        [],
        BP_BUILD_VERSION,
        'all'
    );

    wp_enqueue_style( 'bp_admin_css' );
}

add_action( 'admin_enqueue_scripts', '_bp_admin_includes', 0 );
add_action( 'login_enqueue_scripts', '_bp_admin_includes', 0 );

endif;

if( ! function_exists( '_bp_editor_style_support' ) ) :
function _bp_editor_style_support() {

    add_theme_support( 'editor-styles' );
    add_editor_style( 'dist/css/editor.css' );
}

add_action( 'after_setup_theme', '_bp_editor_style_support' );
endif;

if( ! function_exists( '_bp_block_editor_includes' ) ) :
function _bp_block_editor_includes() {

    wp_enqueue_style(
        'bp_editor_css',
        get_stylesheet_directory_uri() . '/dist/css/editor.css',
        [],
        BP_BUILD_VERSION,
        'all'
    );
}

add_action( 'enqueue_block_editor_assets', '_bp_block_editor_includes', 0 );
endif;
