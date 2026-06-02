(function() {

    function on_ready( callback ) {

        if( document.readyState === 'loading' ) {

            document.addEventListener( 'DOMContentLoaded', callback );
            return;
        }

        callback();
    }

    function copy_with_fallback( text ) {

        var textarea;

        if( navigator.clipboard && typeof navigator.clipboard.writeText === 'function' ) {

            return navigator.clipboard.writeText( text );
        }

        textarea = document.createElement( 'textarea' );
        textarea.value = text;
        textarea.setAttribute( 'readonly', 'readonly' );
        textarea.style.position = 'fixed';
        textarea.style.top = '-9999px';
        textarea.style.left = '-9999px';

        document.body.appendChild( textarea );
        textarea.select();

        return new Promise( function( resolve, reject ) {

            try {

                if( document.execCommand( 'copy' ) ) {

                    resolve();

                } else {

                    reject();
                }

            } catch( e ) {

                reject( e );

            } finally {

                document.body.removeChild( textarea );
            }
        });
    }

    function set_copy_state( link, copied ) {

        var label         = link.getAttribute( 'data-bp-copy-label' ) || link.getAttribute( 'aria-label' ) || 'Copy link';
        var success_label = link.getAttribute( 'data-bp-copy-success-label' ) || 'Link copied';
        var visible_label = copied ? success_label : label;
        var sr_text       = link.querySelector( '.visually-hidden' );

        link.classList.toggle( 'bp_share_link_copied', copied );
        link.setAttribute( 'aria-label', visible_label );
        link.setAttribute( 'title', visible_label );

        if( sr_text ) {

            sr_text.textContent = visible_label;
        }
    }

    function bind_copy_links() {

        document.querySelectorAll( '[data-bp-copy-link]' ).forEach( function( link ) {

            link.addEventListener( 'click', function( e ) {

                var url = link.getAttribute( 'data-bp-share-url' ) || window.location.href;

                e.preventDefault();

                copy_with_fallback( url ).then( function() {

                    set_copy_state( link, true );

                    window.setTimeout( function() {

                        set_copy_state( link, false );
                    }, 1800 );

                }).catch( function() {

                    set_copy_state( link, false );
                });
            });
        });
    }

    function bind_native_share_links() {

        document.querySelectorAll( '[data-bp-native-share]' ).forEach( function( link ) {

            if( ! navigator.share || typeof navigator.share !== 'function' ) {

                link.hidden = true;
                return;
            }

            link.hidden = false;

            link.addEventListener( 'click', function( e ) {

                var share_data = {
                    title : link.getAttribute( 'data-bp-share-title' ) || document.title,
                    text  : link.getAttribute( 'data-bp-share-text' ) || '',
                    url   : link.getAttribute( 'data-bp-share-url' ) || window.location.href
                };

                e.preventDefault();

                navigator.share( share_data ).catch( function() {} );
            });
        });
    }

    on_ready( function() {

        bind_copy_links();
        bind_native_share_links();
    });
})();
