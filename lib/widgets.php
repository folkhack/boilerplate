<?php

if( ! defined( 'ABSPATH' ) ) exit( 'No direct access allowed.' );

if( ! function_exists( '_bp_widgets_init' ) ) :
function _bp_widgets_init() {

    if( BP_ASIDE_LEFT_ENABLED ) {

        register_sidebar([
            'name'          => esc_html__( 'Aside Left', BP_TEXT_DOMAIN ),
            'id'            => 'aside_left',
            'before_widget' => '<div id="%1$s" class="widget_container %2$s">',
            'after_widget'  => '</div>',
            'before_title'  => '<h5>',
            'after_title'   => '</h5>',
        ]);
    }

    if( BP_ASIDE_RIGHT_ENABLED ) {

        register_sidebar([
            'name'          => esc_html__( 'Aside Right', BP_TEXT_DOMAIN ),
            'id'            => 'aside_right',
            'before_widget' => '<div id="%1$s" class="widget_container %2$s">',
            'after_widget'  => '</div>',
            'before_title'  => '<h5>',
            'after_title'   => '</h5>',
        ]);
    }
}

add_action( 'widgets_init', '_bp_widgets_init' );
endif;
