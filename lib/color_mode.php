<?php

if( ! defined( 'ABSPATH' ) ) exit( 'No direct access allowed.' );

//
//  Color mode support
//  - Uses Bootstrap 5 data-bs-theme for Bootstrap component theming
//  - Defaults to browser preference when no visitor preference has been stored
//  - Stores visitor light/dark override in localStorage when BP_COLOR_MODE is system
//

if( ! function_exists( 'bp_color_mode_config' ) ) :
function bp_color_mode_config() {

    $mode = defined( 'BP_COLOR_MODE' ) ? BP_COLOR_MODE : 'system';
    $mode = in_array( $mode, [ 'system', 'light', 'dark' ], true ) ? $mode : 'system';

    return [
        'mode'        => $mode,
        'forced'      => in_array( $mode, [ 'light', 'dark' ], true ),
        'storage_key' => defined( 'BP_COLOR_MODE_STORAGE_KEY' ) ? BP_COLOR_MODE_STORAGE_KEY : 'bp_color_mode',
    ];
}
endif;

if( ! function_exists( 'bp_color_mode_html_attributes' ) ) :
function bp_color_mode_html_attributes() {

    $config        = bp_color_mode_config();
    $mode          = $config['mode'];
    $resolved_mode = $config['forced'] ? $mode : 'light';
    $classes       = [
        'bp_theme_' . $mode,
        'bp_theme_resolved_' . $resolved_mode,
    ];

    return sprintf(
        ' class="%1$s" data-bp-color-mode="%2$s" data-bp-color-mode-resolved="%3$s" data-bs-theme="%3$s"',
        esc_attr( implode( ' ', $classes ) ),
        esc_attr( $mode ),
        esc_attr( $resolved_mode )
    );
}
endif;

if( ! function_exists( 'bp_color_mode_head_script' ) ) :
function bp_color_mode_head_script() {

    $config = bp_color_mode_config();

    $script_config = [
        'mode'       => $config['mode'],
        'forced'     => $config['forced'],
        'storageKey' => $config['storage_key'],
    ];

    ?>

<script>
window.BP_COLOR_MODE_CONFIG = <?php echo wp_json_encode( $script_config ); ?>;
(function() {
    var config = window.BP_COLOR_MODE_CONFIG || {};
    var root = document.documentElement;
    var configured_mode = [ 'system', 'light', 'dark' ].indexOf( config.mode ) >= 0 ? config.mode : 'system';
    var mode = configured_mode;

    function is_stored_mode( stored_mode ) {
        return stored_mode === 'light' || stored_mode === 'dark';
    }

    function read_stored_mode() {
        if( config.forced ) return '';

        try {
            var stored = window.localStorage.getItem( config.storageKey || 'bp_color_mode' );
            return is_stored_mode( stored ) ? stored : '';
        } catch( e ) {
            return '';
        }
    }

    function resolve_mode( requested_mode ) {
        if( requested_mode === 'light' || requested_mode === 'dark' ) return requested_mode;

        if( window.matchMedia && window.matchMedia( '(prefers-color-scheme: dark)' ).matches ) {
            return 'dark';
        }

        return 'light';
    }

    if( ! config.forced ) {
        mode = read_stored_mode() || configured_mode;
    }

    var resolved_mode = resolve_mode( mode );

    root.classList.remove(
        'bp_theme_system',
        'bp_theme_light',
        'bp_theme_dark',
        'bp_theme_resolved_light',
        'bp_theme_resolved_dark'
    );

    root.classList.add( 'bp_theme_' + mode );
    root.classList.add( 'bp_theme_resolved_' + resolved_mode );
    root.setAttribute( 'data-bp-color-mode', mode );
    root.setAttribute( 'data-bp-color-mode-resolved', resolved_mode );
    root.setAttribute( 'data-bs-theme', resolved_mode );
    root.style.colorScheme = resolved_mode;
})();
</script>

    <?php
}
endif;
