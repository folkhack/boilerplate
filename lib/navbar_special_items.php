<?php

if( ! defined( 'ABSPATH' ) ) exit( 'No direct access allowed.' );

//
//  Special navbar menu items
//  - Uses WordPress Custom Link menu items as admin-placeable theme controls
//  - Supported custom URLs:
//      #bp-color-mode-toggle
//      #bp-color-mode-toggle-with-text
//      #bp-navbar-search
//      #bp-navbar-search-with-text
//

if( ! function_exists( 'bp_navbar_special_item_classes' ) ) :
function bp_navbar_special_item_classes( $item ) {

    return empty( $item->classes ) ? [] : array_filter( (array) $item->classes );
}
endif;

if( ! function_exists( 'bp_navbar_special_item_url' ) ) :
function bp_navbar_special_item_url( $item ) {

    return isset( $item->url ) ? trim( $item->url ) : '';
}
endif;

if( ! function_exists( 'bp_navbar_special_is_color_mode_toggle_item' ) ) :
function bp_navbar_special_is_color_mode_toggle_item( $item ) {

    $classes = bp_navbar_special_item_classes( $item );
    $url     = bp_navbar_special_item_url( $item );

    return in_array( $url, [ '#bp-color-mode-toggle', '#bp-color-mode-toggle-with-text' ], true )
        || in_array( 'bp-color-mode-toggle', $classes, true )
        || in_array( 'bp_color_mode_toggle', $classes, true );
}
endif;

if( ! function_exists( 'bp_navbar_special_color_mode_toggle_has_text' ) ) :
function bp_navbar_special_color_mode_toggle_has_text( $item ) {

    $classes = bp_navbar_special_item_classes( $item );
    $url     = bp_navbar_special_item_url( $item );

    return '#bp-color-mode-toggle-with-text' === $url
        || in_array( 'bp-color-mode-toggle-with-text', $classes, true )
        || in_array( 'bp_color_mode_toggle_with_text', $classes, true )
        || in_array( 'bp-color-mode-toggle-show-text', $classes, true )
        || in_array( 'bp_color_mode_toggle_show_text', $classes, true );
}
endif;

if( ! function_exists( 'bp_navbar_special_is_search_item' ) ) :
function bp_navbar_special_is_search_item( $item ) {

    $classes = bp_navbar_special_item_classes( $item );
    $url     = bp_navbar_special_item_url( $item );

    return in_array( $url, [ '#bp-navbar-search', '#bp-navbar-search-with-text' ], true )
        || in_array( 'bp-navbar-search', $classes, true )
        || in_array( 'bp_navbar_search', $classes, true );
}
endif;

if( ! function_exists( 'bp_navbar_special_search_has_text' ) ) :
function bp_navbar_special_search_has_text( $item ) {

    $classes = bp_navbar_special_item_classes( $item );
    $url     = bp_navbar_special_item_url( $item );

    return '#bp-navbar-search-with-text' === $url
        || in_array( 'bp-navbar-search-with-text', $classes, true )
        || in_array( 'bp_navbar_search_with_text', $classes, true )
        || in_array( 'bp-navbar-search-show-text', $classes, true )
        || in_array( 'bp_navbar_search_show_text', $classes, true );
}
endif;

if( ! function_exists( 'bp_navbar_special_color_mode_toggle_enabled' ) ) :
function bp_navbar_special_color_mode_toggle_enabled() {

    $config = function_exists( 'bp_color_mode_config' ) ? bp_color_mode_config() : [ 'forced' => true ];

    return defined( 'BP_COLOR_MODE_TOGGLE_ENABLED' )
        && BP_COLOR_MODE_TOGGLE_ENABLED
        && empty( $config['forced'] );
}
endif;

if( ! function_exists( 'bp_navbar_special_search_item_found' ) ) :
function bp_navbar_special_search_item_found() {

    return ! empty( $GLOBALS['bp_navbar_special_search_item_found'] );
}
endif;

if( ! function_exists( 'bp_navbar_search_form' ) ) :
function bp_navbar_search_form( $args = [] ) {

    $args = wp_parse_args( $args, [
        'id'                => wp_unique_id( 'bp_navbar_search_input_' ),
        'button_text'       => false,
        'form_class'        => 'search_form bp_navbar_search_form d-flex',
        'input_group_class' => 'input-group input-group-sm',
        'button_class'      => 'btn btn-secondary btn-sm bp_navbar_search_button',
        'icon_class'        => 'bi bi-search bp_navbar_search_icon',
    ]);

    return get_search_form([
        'echo'              => false,
        'aria_label'        => __( 'Search Website', BP_TEXT_DOMAIN ),

        // Theme-specific args consumed by searchform.php.
        'bp_search_form_id'          => $args['id'],
        'bp_search_form_class'       => $args['form_class'],
        'bp_search_input_group_class'=> $args['input_group_class'],
        'bp_search_button_class'     => $args['button_class'],
        'bp_search_icon_class'       => $args['icon_class'],
        'bp_search_button_text'      => $args['button_text'],
    ]);
}
endif;

if( ! function_exists( 'bp_navbar_special_nav_menu_objects' ) ) :
function bp_navbar_special_nav_menu_objects( $items, $args ) {

    foreach( $items as $key => $item ) {

        if( bp_navbar_special_is_search_item( $item ) ) {

            $GLOBALS['bp_navbar_special_search_item_found'] = true;
        }

        if( bp_navbar_special_is_color_mode_toggle_item( $item ) && ! bp_navbar_special_color_mode_toggle_enabled() ) {

            unset( $items[ $key ] );
        }
    }

    return $items;
}
add_filter( 'wp_nav_menu_objects', 'bp_navbar_special_nav_menu_objects', 20, 2 );
endif;

if( ! function_exists( 'bp_navbar_special_nav_menu_css_class' ) ) :
function bp_navbar_special_nav_menu_css_class( $classes, $item, $args, $depth ) {

    if( bp_navbar_special_is_color_mode_toggle_item( $item ) ) {

        $classes[] = 'bp_color_mode_toggle_item';
        $classes[] = bp_navbar_special_color_mode_toggle_has_text( $item ) ? 'bp_color_mode_toggle_item_with_text' : 'bp_color_mode_toggle_item_icon_only';
    }

    if( bp_navbar_special_is_search_item( $item ) ) {

        $classes[] = 'bp_navbar_search_item';
        $classes[] = bp_navbar_special_search_has_text( $item ) ? 'bp_navbar_search_item_with_text' : 'bp_navbar_search_item_icon_only';
    }

    return $classes;
}
add_filter( 'nav_menu_css_class', 'bp_navbar_special_nav_menu_css_class', 20, 4 );
endif;

if( ! function_exists( 'bp_navbar_special_nav_menu_link_attributes' ) ) :
function bp_navbar_special_nav_menu_link_attributes( $atts, $item, $args, $depth ) {

    if( ! bp_navbar_special_is_color_mode_toggle_item( $item ) ) {

        return $atts;
    }

    $has_text = bp_navbar_special_color_mode_toggle_has_text( $item );
    $class    = empty( $atts['class'] ) ? '' : $atts['class'] . ' ';
    $label    = esc_attr__( 'Toggle color mode', BP_TEXT_DOMAIN );

    $atts['href']                      = '#';
    $atts['role']                      = 'button';
    $atts['class']                     = $class . 'bp_color_mode_toggle ' . ( $has_text ? 'bp_color_mode_toggle_with_text' : 'bp_color_mode_toggle_icon_only' );
    $atts['data-bp-color-mode-toggle'] = 'true';
    $atts['aria-label']                = $label;
    $atts['title']                     = $label;

    return $atts;
}
add_filter( 'nav_menu_link_attributes', 'bp_navbar_special_nav_menu_link_attributes', 20, 4 );
endif;

if( ! function_exists( 'bp_navbar_special_nav_menu_item_title' ) ) :
function bp_navbar_special_nav_menu_item_title( $title, $item, $args, $depth ) {

    if( ! bp_navbar_special_is_color_mode_toggle_item( $item ) ) {

        return $title;
    }

    $has_text = bp_navbar_special_color_mode_toggle_has_text( $item );
    $output   = '<i class="bi bi-moon-stars-fill bp_color_mode_toggle_icon" aria-hidden="true"></i>';

    if( $has_text ) {

        $output .= '<span class="bp_color_mode_toggle_text">' . esc_html__( 'Dark', BP_TEXT_DOMAIN ) . '</span>';

    } else {

        $output .= '<span class="bp_color_mode_toggle_text visually-hidden">' . esc_html__( 'Toggle color mode', BP_TEXT_DOMAIN ) . '</span>';
    }

    return $output;
}
add_filter( 'nav_menu_item_title', 'bp_navbar_special_nav_menu_item_title', 20, 4 );
endif;

if( ! function_exists( 'bp_navbar_special_walker_nav_menu_start_el' ) ) :
function bp_navbar_special_walker_nav_menu_start_el( $item_output, $item, $depth, $args ) {

    if( ! bp_navbar_special_is_search_item( $item ) ) {

        return $item_output;
    }

    return bp_navbar_search_form([
        'id'          => 'bp_navbar_search_input_' . (int) $item->ID,
        'button_text' => bp_navbar_special_search_has_text( $item ),
    ]);
}
add_filter( 'walker_nav_menu_start_el', 'bp_navbar_special_walker_nav_menu_start_el', 20, 4 );
endif;
