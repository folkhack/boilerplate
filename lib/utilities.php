<?php

if( ! defined( 'ABSPATH' ) ) exit( 'No direct access allowed.' );

if( ! function_exists( 'bp_get_current_url' ) ) :
/**
 *  Get the current frontend URL.
 *
 *  @return string Current URL for the active request.
 */
function bp_get_current_url() {

    global $wp;
    return home_url( add_query_arg( [], $wp->request ) );
}
endif;
