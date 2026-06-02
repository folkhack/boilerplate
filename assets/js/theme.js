(function() {

    function on_ready( callback ) {

        if( document.readyState === 'loading' ) {

            document.addEventListener( 'DOMContentLoaded', callback );
            return;
        }

        callback();
    }

    function get_scroll_top() {

        return window.pageYOffset || document.documentElement.scrollTop || document.body.scrollTop || 0;
    }

    function disable_smooth_scroll() {

        document.documentElement.style.scrollBehavior = 'auto';

        if( document.body ) {

            document.body.style.scrollBehavior = 'auto';
        }
    }

    function instant_scroll_to( scroll_top ) {

        scroll_top = Math.max( 0, scroll_top );

        disable_smooth_scroll();
        window.scrollTo( 0, scroll_top );

        document.documentElement.scrollTop = scroll_top;

        if( document.body ) {

            document.body.scrollTop = scroll_top;
        }
    }

    function get_hash_target() {

        var hash = window.location.hash || '';
        var id;

        if( ! hash.length || hash === '#' ) {

            return null;
        }

        id = hash.slice( 1 );

        try {

            id = decodeURIComponent( id );

        } catch( e ) {}

        return document.getElementById( id );
    }

    function force_nav_reflow( nav ) {

        if( ! nav ) {

            return;
        }

        nav.style.display = 'none';
        nav.offsetHeight;
        nav.style.display = '';
    }

    on_ready( function() {

        //
        //  Ensure only one sidebar displayed at a time
        //
        var body       = document.body;
        var aside_chks = Array.prototype.slice.call( document.querySelectorAll( '.bp_aside_chk' ) );
        var main_nav   = document.getElementById( 'main_nav' );

        function update_aside_override() {

            if( aside_chks.some( function( checkbox ) { return checkbox.checked; } ) ) {

                body.classList.add( 'bp_aside_override' );

            } else {

                body.classList.remove( 'bp_aside_override' );
            }
        }

        function update_aside_state( checkbox ) {

            var this_side  = checkbox.getAttribute( 'data-side' );
            var other_side = this_side === 'right' ? 'left' : 'right';
            var icon       = document.getElementById( 'bp_' + this_side + '_icon' );
            var other_chk  = document.getElementById( 'bp_' + other_side + '_chk' );

            if( ! checkbox.checked ) {

                checkbox.classList.remove( 'active' );

                if( icon ) {

                    icon.classList.remove( 'active' );
                }

            } else {

                checkbox.classList.add( 'active' );

                if( icon ) {

                    icon.classList.add( 'active' );
                }

                if( other_chk && other_chk.checked ) {

                    other_chk.checked = false;
                    update_aside_state( other_chk );
                }
            }

            update_aside_override();
        }

        aside_chks.forEach( function( checkbox ) {

            checkbox.addEventListener( 'change', function() {

                update_aside_state( checkbox );
            });
        });

        //
        //  Disable default action for clicking on the label due to scroll to top bug
        //
        document.querySelectorAll( '.bp_aside_label' ).forEach( function( label ) {

            label.addEventListener( 'click', function( e ) {

                var target = document.getElementById( label.htmlFor );

                if( ! target ) {

                    return;
                }

                target.checked = ! target.checked;
                update_aside_state( target );

                e.preventDefault();
            });
        });

        //
        //  Close sidebars on override click
        //
        var aside_override = document.getElementById( 'bp_aside_override' );

        if( aside_override ) {

            aside_override.addEventListener( 'click', function() {

                aside_chks.forEach( function( checkbox ) {

                    checkbox.checked = false;
                    update_aside_state( checkbox );
                });
            });
        }

        ////////////////////////////////////////////////////////////////////////////////////////////////////

        //
        //  Hiding navigation on scrolling down
        //
        var sense_speed                = 5;
        var previous_window_scroll_pos = get_scroll_top();

        function on_scroll() {

            var window_scroll_pos = get_scroll_top();

            if( window_scroll_pos - sense_speed > previous_window_scroll_pos ) {

                // Only hide the menu if nothing is expanded - keys off of ARIA accessibility tags.
                if(
                    main_nav &&
                    ! main_nav.querySelector( 'button[aria-expanded="true"], a[aria-expanded="true"]' )
                ) {

                    main_nav.classList.add( 'offscreen' );
                    force_nav_reflow( main_nav );
                }

            } else if( ( window_scroll_pos + sense_speed < previous_window_scroll_pos ) || window_scroll_pos === 0 ) {

                if( main_nav ) {

                    main_nav.classList.remove( 'offscreen' );
                    force_nav_reflow( main_nav );
                }
            }

            previous_window_scroll_pos = window_scroll_pos;
        }

        window.addEventListener( 'scroll', on_scroll, { passive: true } );

        ////////////////////////////////////////////////////////////////////////////////////////////////////

        //
        //  Accommodate for sticky nav on hashchange/window.location.hash
        //
        if( window.location.hash ) {

            nav_compensate();
        }

        if( 'onhashchange' in window ) {

            window.addEventListener( 'hashchange', nav_compensate );
        }

        function nav_compensate() {

            var target       = get_hash_target();
            var admin_bar    = document.getElementById( 'wpadminbar' );
            var admin_offset = admin_bar ? admin_bar.offsetHeight : 0;

            // Ensure we actually need to hide/scroll compensate.
            if( target ) {

                if( admin_offset ) {

                    instant_scroll_to( get_scroll_top() - admin_offset );
                }

                if( main_nav ) {

                    main_nav.classList.add( 'offscreen' );
                }

                previous_window_scroll_pos = get_scroll_top();
            }
        }
    });
})();
