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

//
//  Block Widget Search Form Normalization
//  - WordPress core/search block markup does not use searchform.php.
//  - In widget areas, replace a standalone Search block with Boilerplate's
//    theme-owned searchform.php markup so widget search matches navbar/search UI.
//
if( ! function_exists( 'bp_widget_search_form' ) ) :
function bp_widget_search_form() {

    return get_search_form( [
        'echo'                        => false,
        'bp_search_form_class'        => 'search_form bp_widget_search_form',
        'bp_search_input_group_class' => 'input-group',
        'bp_search_button_class'      => 'btn btn-secondary',
        'bp_search_icon_class'        => 'bi bi-search',
        'bp_search_button_text'       => false,
    ] );
}
endif;

if( ! function_exists( 'bp_block_widget_content' ) ) :
function bp_block_widget_content( $content, $instance, $widget ) {

    $raw_content = is_array( $instance ) && isset( $instance['content'] )
        ? (string) $instance['content']
        : '';

    if( $raw_content === '' ) {
        return $content;
    }

    $blocks = parse_blocks( $raw_content );

    $blocks = array_values( array_filter( $blocks, function( $block ) {

        return ! empty( $block['blockName'] ) || trim( $block['innerHTML'] ?? '' ) !== '';
    }));

    if(
        count( $blocks ) === 1 &&
        isset( $blocks[0]['blockName'] ) &&
        $blocks[0]['blockName'] === 'core/search'
    ) {

        return bp_widget_search_form();
    }

    return $content;
}

add_filter( 'widget_block_content', 'bp_block_widget_content', 10, 3 );
endif;

//
//  Block Widget Wrapper Classes
//  - WordPress block widgets all arrive as widget_block.
//  - Add classic-equivalent widget classes based on contained block type so
//    sidebar spacing/styling can stay classic and predictable.
//
if( ! function_exists( 'bp_block_widget_class_map' ) ) :
function bp_block_widget_class_map() {

    return [
        'core/archives'        => 'bp_widget_archive',
        'core/calendar'        => 'bp_widget_calendar',
        'core/categories'      => 'bp_widget_categories',
        'core/latest-posts'    => 'bp_widget_recent_entries',
        'core/latest-comments' => 'bp_widget_recent_comments',
        'core/page-list'       => 'bp_widget_pages',
        'core/rss'             => 'bp_widget_rss',
        'core/search'          => 'bp_widget_search',
        'core/tag-cloud'       => 'bp_widget_tag_cloud',

        'core/navigation'      => 'bp_widget_nav_menu',
        'core/paragraph'       => 'bp_widget_text',
        'core/list'            => 'bp_widget_text',
        'core/html'            => 'bp_widget_custom_html',

        'core/image'           => 'bp_widget_media_image',
        'core/gallery'         => 'bp_widget_media_gallery',
        'core/audio'           => 'bp_widget_media_audio',
        'core/video'           => 'bp_widget_media_video',

        'core/group'           => 'bp_widget_block_group',
        'core/columns'         => 'bp_widget_block_columns',

        'core/heading'         => 'bp_widget_heading',
    ];
}
endif;

if( ! function_exists( 'bp_collect_block_names' ) ) :
function bp_collect_block_names( array $blocks ) {

    $block_names = [];

    foreach( $blocks as $block ) {

        if( ! empty( $block['blockName'] ) ) {
            $block_names[] = $block['blockName'];
        }

        if( ! empty( $block['innerBlocks'] ) && is_array( $block['innerBlocks'] ) ) {
            $block_names = array_merge( $block_names, bp_collect_block_names( $block['innerBlocks'] ) );
        }
    }

    return array_values( array_unique( $block_names ) );
}
endif;

if( ! function_exists( 'bp_block_widget_container_classes' ) ) :
function bp_block_widget_container_classes( $params ) {

    if(
        empty( $params[0]['widget_id'] ) ||
        ! is_string( $params[0]['widget_id'] ) ||
        strpos( $params[0]['widget_id'], 'block-' ) !== 0 ||
        empty( $params[0]['before_widget'] )
    ) {
        return $params;
    }

    $widget_number = (int) substr( $params[0]['widget_id'], strlen( 'block-' ) );

    if( $widget_number <= 0 ) {
        return $params;
    }

    $block_widgets = get_option( 'widget_block', [] );

    if(
        ! is_array( $block_widgets ) ||
        empty( $block_widgets[ $widget_number ]['content'] )
    ) {
        return $params;
    }

    $blocks      = parse_blocks( (string) $block_widgets[ $widget_number ]['content'] );
    $block_names = bp_collect_block_names( $blocks );
    $class_map   = bp_block_widget_class_map();
    $classes     = [];

    foreach( $block_names as $block_name ) {

        if( isset( $class_map[ $block_name ] ) ) {
            $classes[] = $class_map[ $block_name ];
        }
    }

    if( ! $classes ) {
        return $params;
    }

    $classes = array_values( array_unique( array_map( 'sanitize_html_class', $classes ) ) );

    $params[0]['before_widget'] = preg_replace(
        '/class="/',
        'class="' . implode( ' ', $classes ) . ' ',
        $params[0]['before_widget'],
        1
    );

    return $params;
}

add_filter( 'dynamic_sidebar_params', 'bp_block_widget_container_classes' );
endif;
