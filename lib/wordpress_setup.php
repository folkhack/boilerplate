<?php

if( ! defined( 'ABSPATH' ) ) exit( 'No direct access allowed.' );

//
//  Basic WP features setup - body_class, post-thumbnails, post-formats, etc.
//

//
//  Theme branding helpers
//
if( ! function_exists( 'bp_get_theme_asset_url' ) ) :
/**
 *  Return a theme asset URL, allowing child themes to override parent assets.
 *
 *  @param string $relative_path Path relative to the theme root.
 *  @return string Theme asset URL.
 */
function bp_get_theme_asset_url( $relative_path ) {

    $relative_path = '/' . ltrim( $relative_path, '/' );

    if(
        get_stylesheet_directory() !== get_template_directory() &&
        file_exists( get_stylesheet_directory() . $relative_path )
    ) {

        return get_stylesheet_directory_uri() . $relative_path;
    }

    return get_template_directory_uri() . $relative_path;
}
endif;

if( ! function_exists( 'bp_get_default_logo_url' ) ) :
/**
 *  Return the bundled Boilerplate logo URL.
 *
 *  @return string Default logo URL.
 */
function bp_get_default_logo_url() {

    return bp_get_theme_asset_url( 'dist/img/logo_navbar.svg' );
}
endif;

if( ! function_exists( 'bp_get_default_site_icon_url' ) ) :
/**
 *  Return the bundled Boilerplate Site Icon fallback URL.
 *
 *  @return string Default Site Icon URL.
 */
function bp_get_default_site_icon_url() {

    return bp_get_default_logo_url();
}
endif;

if( ! function_exists( 'bp_get_brand_logo_img' ) ) :
/**
 *  Return the selected Customizer logo image, falling back to the bundled logo.
 *
 *  @param string $class Image class attribute.
 *  @return string Logo image HTML.
 */
function bp_get_brand_logo_img( $class = 'logo' ) {

    $custom_logo_id = get_theme_mod( 'custom_logo' );
    $site_name      = get_bloginfo( 'name', 'display' );
    $logo_html      = '';

    if( $custom_logo_id ) {

        $logo_html = wp_get_attachment_image(
            $custom_logo_id,
            'full',
            false,
            [
                'class' => $class,
                'alt'   => $site_name,
            ]
        );
    }

    if( ! $logo_html ) {

        $logo_html = sprintf(
            '<img class="%1$s" src="%2$s" alt="%3$s">',
            esc_attr( $class ),
            esc_url( bp_get_default_logo_url() ),
            esc_attr( $site_name )
        );
    }

    return $logo_html;
}
endif;

if( ! function_exists( '_bp_after_setup_theme' ) ) :
function _bp_after_setup_theme() {

    //  Adds a class to the body based off of page name
    add_filter( 'body_class', function( $classes ) {

        global $post;

        if( is_page() ) {

            $classes[] = sanitize_html_class( $post->post_name . '-bp-page' );

        } elseif( is_singular() ) {

            $classes[] = sanitize_html_class( $post->post_name . '-bp-single' );
        }

        return $classes;
    });

    // Enable support for Post Thumbnails on posts and pages.
    // - @link http://codex.wordpress.org/Function_Reference/add_theme_support#Post_Thumbnails
    add_theme_support( 'post-thumbnails' );

    // Enable post formats
    add_theme_support( 'post-formats', BP_ENABLED_POST_TYPES );

    // Enable title tag support
    add_theme_support( 'title-tag' );

    // Enable custom logo support
    add_theme_support( 'custom-logo', [
        'height'      => 48,
        'width'       => 48,
        'flex-height' => true,
        'flex-width'  => true,
    ] );

    // Enable header image support
    add_theme_support( 'custom-header', [ 'uploads' => true ] );

    // Remove the REST API lines from the HTML Header
    remove_action( 'wp_head', 'rest_output_link_wp_head', 10 );

    // Enable core block frontend styles
    add_theme_support( 'wp-block-styles' );

    // Allow wide/full block alignment where templates support it
    add_theme_support( 'align-wide' );

    if( BP_OEMBEDS_ENABLED ) {

        // Enable responsive embed blocks.
        add_theme_support( 'responsive-embeds' );

    } else {

        remove_action( 'wp_head', 'wp_oembed_add_discovery_links', 10 );

        // Remove the REST API endpoint.
        remove_action( 'rest_api_init', 'wp_oembed_register_route' );

        // Turn off oEmbed auto discovery.
        add_filter( 'embed_oembed_discover', '__return_false' );

        // Don't filter oEmbed results.
        remove_filter( 'oembed_dataparse', 'wp_filter_oembed_result', 10 );

        // Remove oEmbed discovery links.
        remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );

        // Remove oEmbed-specific JavaScript from the front-end and back-end.
        remove_action( 'wp_head', 'wp_oembed_add_host_js' );
    }
}

add_action( 'after_setup_theme', '_bp_after_setup_theme' );
endif;

//
// Init and cleanup items
//
if( ! function_exists( '_bp_init' ) ) :
function _bp_init() {

    // Edit URI link
    remove_action( 'wp_head', 'rsd_link' );

    // Windows live writer
    remove_action( 'wp_head', 'wlwmanifest_link' );

    // Index link
    remove_action( 'wp_head', 'index_rel_link' );

    // Previous link
    remove_action( 'wp_head', 'parent_post_rel_link', 10, 0 );

    // Start link
    remove_action( 'wp_head', 'start_post_rel_link', 10, 0 );

    // Links for adjacent posts
    remove_action( 'wp_head', 'adjacent_posts_rel_link_wp_head', 10, 0 );

    // WP version
    remove_action( 'wp_head', 'wp_generator' );

    // Remove WP version from RSS
    add_filter( 'the_generator', function() { return ''; } );

    // Remove DNS-prefetch
    remove_action( 'wp_head', 'wp_resource_hints', 2 );

    // Remove RSS feed links from head
    remove_action( 'wp_head', 'feed_links', 2 );
    remove_action( 'wp_head', 'feed_links_extra', 3 );

    // Remove injected css for recent comments widget
    add_filter( 'wp_head', function() {

        if( has_filter( 'wp_head', 'wp_widget_recent_comments_style' ) ) {

            remove_filter( 'wp_head', 'wp_widget_recent_comments_style' );
        }

    }, 1 );

    // Clean WP comment styles in the head
    add_action( 'wp_head', function() {

        global $wp_widget_factory;

        if( isset( $wp_widget_factory->widgets['WP_Widget_Recent_Comments'] ) ) {

            remove_action( 'wp_head', [ $wp_widget_factory->widgets['WP_Widget_Recent_Comments'], 'recent_comments_style' ] );
        }

    }, 1 );

    //
    //  Disable emojis
    //
    if( BP_WP_EMOJI_SUPPORT_ENABLED === false ) {

        remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
        remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
        remove_action( 'wp_print_styles', 'print_emoji_styles' );
        remove_action( 'admin_print_styles', 'print_emoji_styles' );
        remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
        remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
        remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );

        // Removes the TinyMCE Emoji plugin
        add_filter( 'tiny_mce_plugins', function( $plugins ) {

            if( is_array( $plugins ) ) {

                return array_diff( $plugins, [ 'wpemoji' ] );

            } else {

                return [];
            }
        });
    }
}

add_action( 'init', '_bp_init' );
endif;


//
//  Default Site Icon fallback
//  - WordPress owns Site Icon output when a user chooses one in the Customizer.
//  - If none is selected, emit the bundled Boilerplate icon as a conservative fallback.
//
if( ! function_exists( '_bp_site_icon_fallback' ) ) :
function _bp_site_icon_fallback() {

    if( has_site_icon() || is_customize_preview() ) {

        return;
    }

    $site_icon_url = bp_get_default_site_icon_url();

    if( ! $site_icon_url ) {

        return;
    }

    $type_attr = preg_match( '/\.svg(\?.*)?$/i', $site_icon_url ) ? ' type="image/svg+xml" sizes="any"' : '';

    printf(
        '<link rel="icon" href="%1$s"%2$s>' . "\n",
        esc_url( $site_icon_url ),
        $type_attr
    );
}

add_action( 'wp_head', '_bp_site_icon_fallback', 99 );
endif;


//
//  Change the default excerpt length
//
if( ! function_exists( '_bp_excerpt_length' ) ) :
function _bp_excerpt_length( $length ) {

    return BP_EXCERPT_WORD_LENGTH;
}

add_filter( 'excerpt_length', '_bp_excerpt_length', 999 );
endif;


//
//  Change the default excerpt ending
//
if( ! function_exists( '_bp_excerpt_ending' ) ) :
function _bp_excerpt_ending( $more ) {

    return BP_EXCERPT_ENDING;
}

add_filter( 'excerpt_more', '_bp_excerpt_ending' );
endif;

//
//  Set custom image quality
//  - Adapted from https://wordpress.stackexchange.com/a/165241
//
add_filter( 'wp_image_editors', function( $editors ) {

    if( ! class_exists( 'WPSE_Image_Editor_GD' ) ) {

        class WPSE_Image_Editor_GD extends WP_Image_Editor_GD {

            protected function make_image( $filename, $function, $arguments ) {

                // Only target jpeg cases, i.e. with the quality set in $arguments[2]
                if(
                    $function !== 'imagejpeg' ||
                    ! isset( $this->size['height'] ) ||
                    ! isset( $this->size['width'] ) ||
                    ! isset( $arguments[2] )
                ) return parent::make_image( $filename, $function, $arguments );

                // Set default quality
                $arguments[2] = BP_JPEG_DEFAULT_QUALITY;

                // Only set lower quality if image is larger than bounds
                if( $this->size['height'] >= BP_JPEG_TRIGGER_LARGE_H || $this->size['width'] >= BP_JPEG_TRIGGER_LARGE_W ) {

                    $arguments[2] = BP_JPEG_LARGE_QUALITY;
                }

                return parent::make_image( $filename, $function, $arguments );
            }
        }
    }

    // Prepend the extended class to the array of image editors:
    array_unshift( $editors, 'WPSE_Image_Editor_GD' );

    return $editors;
});

//
//  Disable admin bar "push-down" inline CSS
//  - http://wordpress.org/support/topic/31-update-causing-28px-top-spacing-in-html-body
//  - http://discourse.roots.io/t/override-admin-bar-css/755/6
//
if( ! function_exists( '_bp_remove_adminbar_inline_css' ) ) :

function _bp_remove_adminbar_inline_css() {

    remove_action( 'wp_head', '_admin_bar_bump_cb' );
}

add_action( 'admin_bar_init', '_bp_remove_adminbar_inline_css', 9999 );
endif;

//
//  Remove capital_P_dangit filter for content, comments, and titles
//  - http://codex.wordpress.org/Function_Reference/capital_P_dangit
//
remove_filter( 'the_title', 'capital_P_dangit', 11 );
remove_filter( 'the_content', 'capital_P_dangit', 11 );
remove_filter( 'comment_text', 'capital_P_dangit', 31 );


//
//  Add theme support for HTML galleries and captions
//  - NOTE: comment-form should not be in this due to adding the novalidate tag
//
add_theme_support( 'html5', [ 'comment-list', 'search-form', 'gallery', 'caption' ] );


//
//  Email headers fix
//  - based on (http://abdussamad.com/archives/567-Fixing-the-WordPress-Email-Return-Path-Header.html)
//
if( ! function_exists( '_bp_fix_email_headers' ) ) :
function _bp_fix_email_headers( $phpmailer ) {

    $phpmailer->From     = BP_MAIL_FROM_SENDER;
    $phpmailer->FromName = BP_MAIL_FROM_SENDER_NAME;
    $phpmailer->Sender   = $phpmailer->From;
}

add_action( 'phpmailer_init', '_bp_fix_email_headers' );
endif;


//
//  Don't return everything in the blog for an empty search
//
if( BP_MIN_SEARCH_CHARS && ! function_exists( '_bp_search_min_characters' ) ) :
function _bp_search_min_characters( $search, \WP_Query $q ) {

    if(
        // Don't limit admin
        ! is_admin() &&

        // Ensure is a search query
        $q->is_search() &&
        $q->is_main_query() &&

        // Don't allow empty/not set search and/or search terms with less than configured characters
        ( empty( $search ) || ! isset( $q->query['s'] ) || strlen( $q->query['s'] ) < BP_MIN_SEARCH_CHARS )
    ) {

        // Invalidate search by adding impossible SQL condition
        $search .= ' AND 0=1 ';
    }

    return $search;
}

add_filter( 'posts_search', '_bp_search_min_characters', 10, 2 );
endif;


//
//  Normalize tag cloud font sizes
//  - WordPress defaults to pt-based tag cloud sizes, which gets visually ridiculous.
//  - Keep tag clouds readable by mapping counts between a sane rem min/max.
//
if( ! function_exists( '_bp_tag_cloud_count_scale' ) ) :
function _bp_tag_cloud_count_scale( $count ) {

    $count = absint( $count );

    if( $count <= 1 ) {

        return $count;
    }

    // Log scale prevents one massively-used tag from making the whole cloud useless.
    return log( $count + 1 );
}
endif;


if( ! function_exists( '_bp_tag_cloud_args' ) ) :
function _bp_tag_cloud_args( $args ) {

    $args['smallest']                   = 0.8;
    $args['largest']                    = 1.3;
    $args['unit']                       = 'rem';
    $args['topic_count_scale_callback'] = '_bp_tag_cloud_count_scale';

    return $args;
}

add_filter( 'widget_tag_cloud_args', '_bp_tag_cloud_args' );
add_filter( 'wp_tag_cloud_args', '_bp_tag_cloud_args' );
endif;


//
//  Load the text domain for translation support
//
load_theme_textdomain( BP_TEXT_DOMAIN, get_template_directory() . '/languages' );
