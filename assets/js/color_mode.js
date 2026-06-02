(function() {

    var stored_modes  = [ 'light', 'dark' ];
    var config        = window.BP_COLOR_MODE_CONFIG || {};
    var storage_key   = config.storageKey || 'bp_color_mode';
    var forced        = !! config.forced;
    var default_mode  = [ 'system', 'light', 'dark' ].indexOf( config.mode ) >= 0 ? config.mode : 'system';
    var root          = document.documentElement;
    var media_query   = window.matchMedia ? window.matchMedia( '(prefers-color-scheme: dark)' ) : null;

    function is_stored_mode( mode ) {

        return stored_modes.indexOf( mode ) >= 0;
    }

    function read_stored_mode() {

        if( forced ) return '';

        try {

            var stored_mode = window.localStorage.getItem( storage_key );
            return is_stored_mode( stored_mode ) ? stored_mode : '';

        } catch( e ) {

            return '';
        }
    }

    function write_stored_mode( mode ) {

        if( forced || ! is_stored_mode( mode ) ) return;

        try {

            window.localStorage.setItem( storage_key, mode );

        } catch( e ) {}
    }

    function get_mode() {

        return forced ? default_mode : ( read_stored_mode() || default_mode );
    }

    function resolve_mode( mode ) {

        if( mode === 'light' || mode === 'dark' ) return mode;
        return media_query && media_query.matches ? 'dark' : 'light';
    }

    function get_next_mode( resolved_mode ) {

        return resolved_mode === 'dark' ? 'light' : 'dark';
    }

    function get_target_icon_class( target_mode ) {

        return target_mode === 'dark' ? 'bi bi-moon-stars-fill bp_color_mode_toggle_icon' : 'bi bi-sun-fill bp_color_mode_toggle_icon';
    }

    function get_target_label( target_mode ) {

        return target_mode === 'dark' ? 'Switch to dark mode' : 'Switch to light mode';
    }

    function get_target_text( target_mode ) {

        return target_mode === 'dark' ? 'Dark' : 'Light';
    }

    function apply_mode( mode ) {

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

        update_toggles( mode, resolved_mode );
    }

    function update_toggles( mode, resolved_mode ) {

        var target_mode = get_next_mode( resolved_mode );
        var label      = get_target_label( target_mode );
        var text       = get_target_text( target_mode );

        document.querySelectorAll( '[data-bp-color-mode-toggle]' ).forEach( function( toggle ) {

            var icon = toggle.querySelector( '.bp_color_mode_toggle_icon' );
            var span = toggle.querySelector( '.bp_color_mode_toggle_text' );

            toggle.setAttribute( 'aria-label', label );
            toggle.setAttribute( 'title', label );
            toggle.setAttribute( 'data-bp-color-mode-target', target_mode );

            if( icon ) icon.className = get_target_icon_class( target_mode );
            if( span ) span.textContent = text;
        });
    }

    function bind_toggles() {

        if( forced ) return;

        document.querySelectorAll( '[data-bp-color-mode-toggle]' ).forEach( function( toggle ) {

            toggle.addEventListener( 'click', function( e ) {

                e.preventDefault();

                var resolved_mode = resolve_mode( get_mode() );
                var next_mode     = get_next_mode( resolved_mode );

                write_stored_mode( next_mode );
                apply_mode( next_mode );
            });
        });
    }

    function bind_system_preference() {

        if( ! media_query ) return;

        var handler = function() {

            if( ! read_stored_mode() ) apply_mode( 'system' );
        };

        if( media_query.addEventListener ) {

            media_query.addEventListener( 'change', handler );

        } else if( media_query.addListener ) {

            media_query.addListener( handler );
        }
    }

    function init() {

        apply_mode( get_mode() );
        bind_toggles();
        bind_system_preference();
    }

    if( document.readyState === 'loading' ) {

        document.addEventListener( 'DOMContentLoaded', init );

    } else {

        init();
    }
})();
