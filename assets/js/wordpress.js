(function() {

    function on_ready( callback ) {

        if( document.readyState === 'loading' ) {

            document.addEventListener( 'DOMContentLoaded', callback );
            return;
        }

        callback();
    }

    function disable_smooth_scroll() {

        document.documentElement.style.scrollBehavior = 'auto';

        if( document.body ) {

            document.body.style.scrollBehavior = 'auto';
        }
    }

    function get_scroll_top_for_element( element ) {

        var admin_bar  = document.getElementById( 'wpadminbar' );
        var scroll_top = element.getBoundingClientRect().top + window.pageYOffset;

        if( admin_bar ) {

            scroll_top -= admin_bar.offsetHeight;
        }

        return Math.max( 0, scroll_top );
    }

    function instant_scroll_to_element( element ) {

        var main_nav;
        var scroll_top;

        if( ! element ) {

            return;
        }

        scroll_top = get_scroll_top_for_element( element );

        disable_smooth_scroll();
        window.scrollTo( 0, scroll_top );

        document.documentElement.scrollTop = scroll_top;

        if( document.body ) {

            document.body.scrollTop = scroll_top;
        }

        main_nav = document.getElementById( 'main_nav' );

        if( main_nav ) {

            main_nav.classList.add( 'offscreen' );
        }
    }

    function get_comment_hash_target() {

        var hash = window.location.hash || '';
        var id;

        if( ! /^#(comment-[0-9]+|comment_moderation_message)$/.test( hash ) ) {

            return null;
        }

        id = hash.replace( '#', '' );

        return document.getElementById( id );
    }

    function get_closest_comment( element ) {

        return element.closest ? element.closest( 'li.comment' ) : null;
    }

    function replace_comment_form_ids( html, count ) {

        return html.replace(
            /((id|for)="[a-zA-Z0-9\-_]+)"/g,
            '$1_' + count + '"'
        );
    }

    on_ready( function() {

        ////////////////////////////////////////////////////////////////////////////////////////////////////

        //
        //  Comments
        //
        var comment_form_count = 1;

        disable_smooth_scroll();

        // Create new comment forms on reply click.
        document.querySelectorAll( '.comment_reply_link' ).forEach( function( link ) {

            link.addEventListener( 'click', function( e ) {

                var replying_li;
                var respond;
                var form_target;
                var comment_form_html;
                var replying_to_id;
                var replying_to_name_el;
                var replying_to_name;
                var comment_parent_input;
                var reply_to_name_el;
                var textarea;

                e.preventDefault();

                replying_li = get_closest_comment( link );

                if( ! replying_li ) {

                    return false;
                }

                if( replying_li.classList.contains( 'replying' ) ) {

                    // Already replying - canceling reply.
                    replying_li.classList.remove( 'replying' );
                    return false;
                }

                respond = document.getElementById( 'respond' );

                if( ! respond ) {

                    return false;
                }

                form_target = replying_li.querySelector( '.comment_form_target' );

                if( ! form_target ) {

                    return false;
                }

                // Add the replying class to the parent LI for styling.
                replying_li.classList.add( 'replying' );

                // Grab the base comment form's HTML and replace all IDs with unique instances.
                comment_form_html   = replace_comment_form_ids( respond.outerHTML, comment_form_count );
                form_target.innerHTML = comment_form_html;

                // Add the replying to comment_parent ID / replying to name.
                replying_to_id      = replying_li.getAttribute( 'data-id' );
                replying_to_name_el = replying_li.querySelector( '.comment_author' );
                replying_to_name    = replying_to_name_el ? replying_to_name_el.textContent.trim() : '';

                comment_parent_input = form_target.querySelector( '.comment-respond input[name="comment_parent"]' );
                reply_to_name_el     = form_target.querySelector( '.comment-respond .reply_to_name' );
                textarea             = form_target.querySelector( 'textarea' );

                if( comment_parent_input ) {

                    comment_parent_input.value = replying_to_id || '';
                }

                if( reply_to_name_el ) {

                    reply_to_name_el.textContent = replying_to_name;
                }

                // Focus on textarea for comment typing.
                if( textarea ) {

                    textarea.focus();
                }

                // Increment the comment form count to ensure unique IDs on next generation.
                comment_form_count++;

                return false;
            });
        });

        // If a comment moderation message is showing, jump to it immediately.
        var moderation_message = document.getElementById( 'comment_moderation_message' );

        if( moderation_message ) {

            if( window.history && window.history.replaceState ) {

                window.history.replaceState( null, document.title, '#comment_moderation_message' );
            }

            instant_scroll_to_element( moderation_message );
            return;
        }

        // If WordPress redirects to #comment-123, force the final position without animation.
        instant_scroll_to_element( get_comment_hash_target() );
    });
})();
