<?php

if( ! defined( 'ABSPATH' ) ) exit( 'No direct access allowed.' );

if( ! function_exists( '_bp_register_nav_menus' ) ) :
function _bp_register_nav_menus() {

    $menus = [];

    if( defined( 'BP_NAVBAR_LEFT_MENU_ENABLED' ) && BP_NAVBAR_LEFT_MENU_ENABLED ) {

        $menus['bp-navbar-left'] = esc_html__( 'Navbar Left Menu', BP_TEXT_DOMAIN );
    }

    if( defined( 'BP_NAVBAR_RIGHT_MENU_ENABLED' ) && BP_NAVBAR_RIGHT_MENU_ENABLED ) {

        $menus['bp-navbar-right'] = esc_html__( 'Navbar Right Menu', BP_TEXT_DOMAIN );
    }

    if( ! empty( $menus ) ) {

        register_nav_menus( $menus );
    }
}

add_action( 'after_setup_theme', '_bp_register_nav_menus' );
endif;
