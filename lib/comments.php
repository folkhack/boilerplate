<?php

if( ! defined( 'ABSPATH' ) ) exit( 'No direct access allowed.' );

// Don't auto-link URLs
if( BP_COMMENTS_AUTO_LINK_URLS_ENABLED === false ) {

    remove_filter( 'comment_text', 'make_clickable', 9 );
}

if( ! function_exists( '_bp_remove_allowed_tags' ) ) :
/**
 *  Replace WordPress comment HTML allow-list with the theme-configured allow-list.
 *
 *  @return void
 */
function _bp_remove_allowed_tags() {

    global $allowedtags;
    $allowedtags = BP_COMMENTS_ALLOWED_TAGS_AND_ATTRS;
}

add_action( 'init', '_bp_remove_allowed_tags', 11 );
endif;
