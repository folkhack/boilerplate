import { Fancybox } from '@fancyapps/ui/dist/fancybox/fancybox.js';

(function() {

    function on_ready( callback ) {

        if( document.readyState === 'loading' ) {

            document.addEventListener( 'DOMContentLoaded', callback );
            return;
        }

        callback();
    }

    function is_image_url( url ) {

        return /\.(avif|bmp|gif|jpe?g|png|svg|webp)(\?.*)?(#.*)?$/i.test( url || '' );
    }

    function get_lightbox_src( link ) {

        var image      = link.querySelector( 'img' );
        var candidates = [
            link.getAttribute( 'data-src' ),
            link.getAttribute( 'href' ),
            image && image.getAttribute( 'data-full-url' ),
            image && image.getAttribute( 'data-orig-file' ),
            image && image.getAttribute( 'data-large-file' ),
            image && image.currentSrc,
            image && image.getAttribute( 'src' )
        ];
        var i;

        for( i = 0; i < candidates.length; i++ ) {

            if( is_image_url( candidates[ i ] ) ) {

                return candidates[ i ];
            }
        }

        return link.getAttribute( 'data-src' ) || link.getAttribute( 'href' ) || '';
    }

    function get_caption_text( link ) {

        var figure  = link.closest( 'figure, .gallery-item, .blocks-gallery-item' );
        var caption = figure && figure.querySelector( 'figcaption, .gallery-caption, .wp-caption-text, .blocks-gallery-item__caption' );
        var image;

        if( caption && caption.textContent ) {

            return caption.textContent.trim();
        }

        image = link.querySelector( 'img' );

        if( image ) {

            return image.getAttribute( 'data-caption' ) || image.getAttribute( 'title' ) || image.getAttribute( 'alt' ) || '';
        }

        return link.getAttribute( 'title' ) || '';
    }

    function prepare_fancybox_links() {

        var standalone_index = 0;
        var selector = [
            '.gallery-item a[href]',
            '.blocks-gallery-item a[href]',
            '.wp-block-gallery a[href]',
            '.wp-block-image a[href]',
            'a.lightbox[href]',
            'a[data-fancybox][href]',
            'a[data-src][data-fancybox]'
        ].join( ', ' );

        document.querySelectorAll( selector ).forEach( function( link ) {

            var is_gallery_link      = !! link.closest( '.gallery, .wp-block-gallery, .blocks-gallery-grid' );
            var is_explicit_lightbox = link.classList.contains( 'lightbox' ) || link.hasAttribute( 'data-fancybox' );
            var lightbox_src         = get_lightbox_src( link );
            var caption;

            if( ! is_explicit_lightbox && ! is_image_url( lightbox_src ) ) {

                return;
            }

            if( is_image_url( lightbox_src ) ) {

                link.setAttribute( 'data-src', lightbox_src );
                link.setAttribute( 'data-type', 'image' );

                // Use the full image as the thumb source so the filmstrip thumb is
                // crisp. The classic thumb carousel sizes each slide to a uniform
                // box from --f-thumb-width / --f-thumb-height; the image inside is
                // fit per --f-thumb-img-fit (theme default: contain).
                link.setAttribute( 'data-thumb-src', lightbox_src );
            }

            if( ! link.hasAttribute( 'data-caption' ) ) {

                caption = get_caption_text( link );

                if( caption ) {

                    link.setAttribute( 'data-caption', caption );
                }
            }

            if( is_gallery_link ) {

                // Let the documented Fancybox group/item binding own gallery
                // grouping. This avoids stale/bad data-fancybox values like
                // gallery-NaN and prevents the one-thumb-only failure mode.
                link.removeAttribute( 'data-fancybox' );
                link.setAttribute( 'data-bp-fancybox-gallery', '1' );
                return;
            }

            link.setAttribute( 'data-bp-fancybox-standalone', '1' );

            if( ! link.hasAttribute( 'data-fancybox' ) ) {

                standalone_index += 1;
                link.setAttribute( 'data-fancybox', 'lightbox-' + standalone_index );
            }
        });
    }

    function get_fancybox_options() {

        return {
            mainClass   : 'bp_fancybox_media',
            theme       : 'dark',
            compact     : false,
            zoomEffect  : false,
            fadeEffect  : false,
            showClass   : false,
            hideClass   : false,
            dragToClose : true,
            Carousel    : {
                Thumbs : {
                    type        : 'classic',
                    showOnStart : true
                }
            }
        };
    }

    on_ready( function() {

        var gallery_options;
        var config = window.BP_FANCYBOX_CONFIG || {};

        if( config.enabled === false ) {

            return;
        }

        prepare_fancybox_links();

        if( ! Fancybox || typeof Fancybox.bind !== 'function' ) {

            return;
        }

        gallery_options = get_fancybox_options();
        gallery_options.groupAll = true;

        // Official Fancybox group/item binding: parent + child selector + options.
        // Verified against the v6 source - this signature parses correctly.
        Fancybox.bind(
            '.gallery, .wp-block-gallery, .blocks-gallery-grid',
            'a[data-bp-fancybox-gallery="1"]',
            gallery_options
        );

        // Standalone explicit lightbox links use their own data-fancybox grouping.
        Fancybox.bind( 'a[data-bp-fancybox-standalone="1"]', get_fancybox_options() );
    });
})();
