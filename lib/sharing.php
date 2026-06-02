<?php

if( ! defined( 'ABSPATH' ) ) exit( 'No direct access allowed.' );

if( ! function_exists( 'bp_get_sharing_context' ) ) :
/**
 *  Build the current post/page sharing context.
 *
 *  @param int|null $post_id Optional post ID. Defaults to current global post.
 *  @return array Sharing context with raw and URL-encoded values.
 */
function bp_get_sharing_context( $post_id = null ) {

    $post_id = $post_id ? absint( $post_id ) : get_the_ID();
    $url     = $post_id ? get_permalink( $post_id ) : bp_get_current_url();
    $url     = $url ? $url : bp_get_current_url();
    $title   = $post_id ? get_the_title( $post_id ) : get_bloginfo( 'name' );
    $excerpt = '';
    $image   = '';

    if( $post_id ) {

        $excerpt = has_excerpt( $post_id ) ? get_the_excerpt( $post_id ) : '';
        $image   = has_post_thumbnail( $post_id ) ? get_the_post_thumbnail_url( $post_id, 'medium_large' ) : '';
    }

    $title          = is_string( $title ) ? wp_strip_all_tags( $title ) : '';
    $excerpt        = is_string( $excerpt ) ? wp_strip_all_tags( $excerpt ) : '';
    $title_url      = trim( $title . ' ' . $url );
    $title_newline_url = trim( $title . "\n" . $url );

    return [
        'post_id'                   => $post_id,
        'url'                       => $url,
        'title'                     => $title,
        'excerpt'                   => $excerpt,
        'image'                     => $image,
        'site_name'                 => get_bloginfo( 'name' ),
        'title_url'                 => $title_url,
        'title_newline_url'         => $title_newline_url,
        'url_encoded'               => rawurlencode( $url ),
        'title_encoded'             => rawurlencode( $title ),
        'excerpt_encoded'           => rawurlencode( $excerpt ),
        'image_encoded'             => rawurlencode( $image ),
        'site_name_encoded'         => rawurlencode( get_bloginfo( 'name' ) ),
        'title_url_encoded'         => rawurlencode( $title_url ),
        'title_newline_url_encoded' => rawurlencode( $title_newline_url ),
    ];
}
endif;

if( ! function_exists( 'bp_get_sharing_services_config' ) ) :
/**
 *  Get configured sharing services.
 *
 *  @return array Sharing service configuration.
 */
function bp_get_sharing_services_config() {

    $services = ( defined( 'BP_SHARING_SERVICES' ) && is_array( BP_SHARING_SERVICES ) ) ? BP_SHARING_SERVICES : [];

    /**
     *  Filter the configured social sharing services.
     *
     *  @param array $services Sharing services keyed by service slug.
     */
    return apply_filters( 'bp_sharing_services_config', $services );
}
endif;

if( ! function_exists( 'bp_get_enabled_sharing_services' ) ) :
/**
 *  Return enabled, renderable sharing services for the current context.
 *
 *  @param array|null $context Optional sharing context.
 *  @return array Enabled sharing services.
 */
function bp_get_enabled_sharing_services( $context = null ) {

    $context  = is_array( $context ) ? $context : bp_get_sharing_context();
    $services = bp_get_sharing_services_config();
    $enabled  = [];

    if( empty( $services ) || ! is_array( $services ) ) {

        return $enabled;
    }

    foreach( $services as $key => $service ) {

        if( ! is_array( $service ) ) {

            continue;
        }

        $key = sanitize_key( $key );

        if( ! $key || empty( $service['enabled'] ) ) {

            continue;
        }

        if( ! empty( $service['requires_image'] ) && empty( $context['image'] ) ) {

            continue;
        }

        $service['key'] = $key;
        $enabled[ $key ] = $service;
    }

    return $enabled;
}
endif;

if( ! function_exists( 'bp_get_sharing_url_tokens' ) ) :
/**
 *  Get URL-template replacement tokens for a sharing context.
 *
 *  @param array $context Sharing context.
 *  @return array URL-template replacement tokens.
 */
function bp_get_sharing_url_tokens( $context ) {

    return [
        '{url}'               => $context['url_encoded'],
        '{title}'             => $context['title_encoded'],
        '{excerpt}'           => $context['excerpt_encoded'],
        '{image}'             => $context['image_encoded'],
        '{site_name}'         => $context['site_name_encoded'],
        '{title_url}'         => $context['title_url_encoded'],
        '{title_newline_url}' => $context['title_newline_url_encoded'],
    ];
}
endif;

if( ! function_exists( 'bp_get_sharing_service_url' ) ) :
/**
 *  Build the final share URL for a service.
 *
 *  @param array $service Sharing service config.
 *  @param array $context Sharing context.
 *  @return string Final URL.
 */
function bp_get_sharing_service_url( $service, $context ) {

    if( empty( $service['url'] ) || ! is_string( $service['url'] ) ) {

        return '';
    }

    return strtr( $service['url'], bp_get_sharing_url_tokens( $context ) );
}
endif;

if( ! function_exists( 'bp_sanitize_sharing_color' ) ) :
/**
 *  Sanitize a config-provided sharing color.
 *
 *  @param string $color    Candidate color.
 *  @param string $fallback Fallback color.
 *  @return string Sanitized hex color.
 */
function bp_sanitize_sharing_color( $color, $fallback ) {

    $color = is_string( $color ) ? sanitize_hex_color( $color ) : '';

    return $color ? $color : $fallback;
}
endif;

if( ! function_exists( 'bp_sanitize_icon_class_string' ) ) :
/**
 *  Sanitize a space-separated icon class string.
 *
 *  @param string $classes Icon classes.
 *  @return string Sanitized icon classes.
 */
function bp_sanitize_icon_class_string( $classes ) {

    $classes = is_string( $classes ) ? preg_split( '/\s+/', trim( $classes ) ) : [];
    $classes = array_filter( array_map( 'sanitize_html_class', $classes ) );

    return implode( ' ', $classes );
}
endif;

if( ! function_exists( 'bp_get_sharing_link_style' ) ) :
/**
 *  Build per-service CSS custom properties.
 *
 *  @param array $service Sharing service config.
 *  @return string Inline CSS custom property declarations.
 */
function bp_get_sharing_link_style( $service ) {

    $color       = bp_sanitize_sharing_color( $service['color'] ?? '', '#495057' );
    $hover_color = bp_sanitize_sharing_color( $service['hover_color'] ?? '', $color );
    $text_color  = bp_sanitize_sharing_color( $service['text_color'] ?? '', '#ffffff' );

    return sprintf(
        '--bp-share-bg:%1$s;--bp-share-hover-bg:%2$s;--bp-share-color:%3$s;',
        $color,
        $hover_color,
        $text_color
    );
}
endif;

if( ! function_exists( 'bp_render_sharing_link' ) ) :
/**
 *  Render one sharing link.
 *
 *  @param array $service Sharing service config.
 *  @param array $context Sharing context.
 *  @return void
 */
function bp_render_sharing_link( $service, $context ) {

    $key           = sanitize_key( $service['key'] ?? '' );
    $type          = sanitize_key( $service['type'] ?? 'link' );
    $label         = ! empty( $service['share_label'] ) ? $service['share_label'] : ( $service['label'] ?? '' );
    $success_label = ! empty( $service['success_label'] ) ? $service['success_label'] : __( 'Link copied', BP_TEXT_DOMAIN );
    $icon          = bp_sanitize_icon_class_string( $service['icon'] ?? 'bi bi-share' );
    $url           = bp_get_sharing_service_url( $service, $context );
    $classes       = [ 'bp_share_link', 'bp_share_link_' . $key ];
    $attrs         = [];

    if( ! $key || ! $label ) {

        return;
    }

    if( ! in_array( $type, [ 'link', 'email', 'copy', 'native' ], true ) ) {

        $type = 'link';
    }

    if( in_array( $type, [ 'link', 'email' ], true ) && ! $url ) {

        return;
    }

    if( $type === 'copy' ) {

        $url = '#';
        $attrs['data-bp-copy-link'] = '1';
        $attrs['data-bp-share-url'] = $context['url'];
        $attrs['data-bp-copy-label'] = $label;
        $attrs['data-bp-copy-success-label'] = $success_label;

    } elseif( $type === 'native' ) {

        $url = '#';
        $attrs['hidden'] = 'hidden';
        $attrs['data-bp-native-share'] = '1';
        $attrs['data-bp-share-url'] = $context['url'];
        $attrs['data-bp-share-title'] = $context['title'];
        $attrs['data-bp-share-text'] = $context['excerpt'];

    } elseif( $type === 'link' ) {

        $attrs['target'] = '_blank';
        $attrs['rel'] = 'noopener noreferrer';
    }

    $attrs['href'] = $url;
    $attrs['title'] = $label;
    $attrs['aria-label'] = $label;
    $attrs['class'] = implode( ' ', array_map( 'sanitize_html_class', $classes ) );
    $attrs['style'] = bp_get_sharing_link_style( $service );

    echo '<a';

    foreach( $attrs as $attr => $value ) {

        if( $attr === 'href' ) {

            echo ' href="' . esc_url( $value ) . '"';
            continue;
        }

        echo ' ' . esc_attr( $attr ) . '="' . esc_attr( $value ) . '"';
    }

    echo '>';
    echo '<i class="' . esc_attr( $icon ) . '" aria-hidden="true"></i>';
    echo '<span class="visually-hidden">' . esc_html( $label ) . '</span>';
    echo '</a>';
}
endif;

if( ! function_exists( 'bp_the_social_sharing' ) ) :
/**
 *  Render the social sharing button group.
 *
 *  @return void
 */
function bp_the_social_sharing() {

    $context  = bp_get_sharing_context();
    $services = bp_get_enabled_sharing_services( $context );

    if( empty( $services ) ) {

        return;
    }

    ?>

    <div id="social_sharing" class="bp_social_sharing" data-bp-social-sharing>
        <span class="text"><?php esc_html_e( 'Share', BP_TEXT_DOMAIN ); ?>:</span>

        <?php foreach( $services as $service ) : ?>
            <?php bp_render_sharing_link( $service, $context ); ?>
        <?php endforeach; ?>
    </div>

    <?php
}
endif;
