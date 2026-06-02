<?php

if( ! defined( 'ABSPATH' ) ) exit( 'No direct access allowed.' );

//
//  Adds Bootstrap 5 pagination support at end of blog pages.
//  - Accepts "$custom_query" for custom WP_Query support. If $custom_query
//    is passed it uses that for pagination, else it uses the $wp_query global
//    object.
//

if( ! function_exists( '_bp_paginate' ) ) :
function _bp_paginate( $custom_query = false ) {

    global $wp_query, $wp_rewrite;

    $use_query = ( $custom_query ) ? $custom_query : $wp_query;
    $current   = ( $use_query->query_vars['paged'] > 1 ) ? (int) $use_query->query_vars['paged'] : 1;

    $pagination = [
        'base'      => @add_query_arg( 'paged', '%#%' ),
        'format'    => '',
        'total'     => $use_query->max_num_pages,
        'current'   => $current,
        'show_all'  => true,
        'next_text' => esc_html__( 'Next Page', BP_TEXT_DOMAIN ),
        'prev_text' => esc_html__( 'Previous Page', BP_TEXT_DOMAIN ),
        'type'      => 'array'
    ];

    if( $wp_rewrite->using_permalinks() ) {

        $pagination['base'] = user_trailingslashit( trailingslashit( remove_query_arg( 's', get_pagenum_link( 1 ) ) ) . 'page/%#%/', 'paged' );
    }

    if( ! empty( $use_query->query_vars['s'] ) ) {

        $pagination['add_args'] = [ 's' => urlencode( get_query_var( 's' ) ) ];
    }

    $pagination_arr = paginate_links( $pagination );

    // Only process the pagination if there's more than one page
    if( $pagination_arr && sizeof( $pagination_arr ) >= 1 ) {

        $pages       = [];   // Base urls/page numbers of pages ripped from pagination array
        $current_idx = null; // Current page index

        // URLs for rendering prev/next page links (if exist)
        $render_prev_url = null;
        $render_next_url = null;

        // Settings for how many previous/next page links to show
        $desktop_prev_limit = 5;
        $desktop_next_limit = 5;
        $mobile_prev_limit  = 2;
        $mobile_next_limit  = 2;

        // Flags for rendering first/last page links
        $desktop_render_first_page = true;
        $desktop_render_last_page  = true;
        $mobile_render_first_page  = true;
        $mobile_render_last_page   = true;

        foreach( $pagination_arr as $idx => $a_ele ) {

            // Match and push page URL onto array
            // - NOTE: Supports single/double quotes which will change matching index
            $url_matched  = preg_match( '/href=(\'|\")(.+)(\'|\")/', $a_ele, $url_match );
            $page_matched = preg_match( '/>(\d+)</', $a_ele, $page_match );

            // Set render prev/next page links flags if appropriate classes found
            if( strpos( $a_ele, 'prev page-numbers' ) ) {

                $render_prev_url = $url_match[2];
                continue;
            }

            if( strpos( $a_ele, 'next page-numbers' ) ) {

                // URL will be at array index 2 because of quote matching above in preg_match
                $render_next_url = $url_match[2];
                continue;
            }

            if( $url_matched ) {

                array_push( $pages, [ 'url' => $url_match[2], 'num' => intval( $page_match[1] ) ] );

            } else {

                // If no URL is matched then we know what the current page index is
                // NOTE: Ensure not -1 (on first page, so index 0)
                $current_idx = ( $idx - 1 ) < 0 ? 0 : ( $idx - 1 );

                // No URL for current page; but still want to keep indicies intact
                array_push( $pages, [ 'url' => null, 'num' => intval( $page_match[1] ) ] );
            }
        }

        // Split two arrays of previous page URLs and next page URLs
        // NOTE: Due to array_splice removing the subset of elements we can trust $pages is the current page
        // NOTE: Suspends the original full URL array to "$full_pages" for use with the first/last page
        $full_pages     = $pages;
        $prev_pages     = array_splice( $pages, 0, $current_idx );
        $next_pages     = array_splice( $pages, 1 );
        $cur_page_tuple = $pages;

        // Pad the prev/next limits if we're near the first/last page and need additional
        //    pages on the left or right of the current page
        if( sizeof( $prev_pages ) <= $desktop_prev_limit ) {

            $desktop_render_first_page = false;
            $desktop_next_limit += $desktop_prev_limit - sizeof( $prev_pages );
        }

        if( sizeof( $next_pages ) <= $desktop_next_limit ) {

            $desktop_render_last_page = false;
            $desktop_prev_limit += $desktop_next_limit - sizeof( $next_pages );
        }

        if( sizeof( $prev_pages ) <= $mobile_prev_limit ) {

            $mobile_render_first_page = false;
            $mobile_next_limit += $mobile_prev_limit - sizeof( $prev_pages );
        }

        if( sizeof( $next_pages ) <= $mobile_next_limit ) {

            $mobile_render_last_page = false;
            $mobile_prev_limit += $mobile_next_limit - sizeof( $next_pages );
        }

        // Construct arrays of URLs with desktop/mobile previous/next boundries
        $desktop_pages = array_merge( array_slice( $prev_pages, -( $desktop_prev_limit ) ), $cur_page_tuple, array_slice( $next_pages, 0, $desktop_next_limit ) );
        $mobile_pages  = array_merge( array_slice( $prev_pages, -( $mobile_prev_limit ) ), $cur_page_tuple, array_slice( $next_pages, 0, $mobile_next_limit ) );

        // Render the HTML for the desktop/mobile pagination
        $desktop_html = '';
        $mobile_html  = '';

        // Render the pages
        foreach( $desktop_pages as $page ) {

            if( $page['url'] ) {

                $desktop_html .= '<li class="page-item"><a class="page-link" href="' . esc_url( $page['url'] ) . '">' . esc_html( $page['num'] ) . '</a></li>' . "
";

            } else {

                $desktop_html .= '<li class="active page-item"><a class="page-link">' . esc_html( $page['num'] ) . '</a></li>' . "
";
            }
        }

        foreach( $mobile_pages as $page ) {

            if( $page['url'] ) {

                $mobile_html .= '<li class="page-item"><a class="page-link" href="' . esc_url( $page['url'] ) . '">' . esc_html( $page['num'] ) . '</a></li>' . "
";

            } else {

                $mobile_html .= '<li class="active page-item"><a class="page-link">' . esc_html( $page['num'] ) . '</a></li>' . "
";
            }
        }

        // Add the next/previous page link if needed
        if( $render_prev_url !== null ) {

            $icon_html = '<i class="bi bi-chevron-left" aria-hidden="true"></i><span class="visually-hidden">' . esc_html__( 'Previous Page', BP_TEXT_DOMAIN ) . '</span>';

            $desktop_html = '<li class="page-item"><a class="page-link" href="' . esc_url( $render_prev_url ) . '">' . $icon_html . '</a></li>' . "
" . $desktop_html;
            $mobile_html  = '<li class="page-item"><a class="page-link" href="' . esc_url( $render_prev_url ) . '">' . $icon_html . '</a></li>' . "
" . $mobile_html;
        }

        if( $render_next_url !== null ) {

            $icon_html = '<i class="bi bi-chevron-right" aria-hidden="true"></i><span class="visually-hidden">' . esc_html__( 'Next Page', BP_TEXT_DOMAIN ) . '</span>';

            $desktop_html .= "
" . '<li class="page-item"><a class="page-link" href="' . esc_url( $render_next_url ) . '">' . $icon_html . '</a></li>';
            $mobile_html  .= "
" . '<li class="page-item"><a class="page-link" href="' . esc_url( $render_next_url ) . '">' . $icon_html . '</a></li>';
        }

        // Add the first/last pages if needed
        if( $desktop_render_first_page ) {

            $desktop_html = '<li class="page-item"><a class="page-link" href="' . esc_url( $full_pages[0]['url'] ) . '"><i class="bi bi-chevron-double-left" aria-hidden="true"></i><span class="visually-hidden">' . esc_html__( 'First Page', BP_TEXT_DOMAIN ) . '</span></a></li>' . $desktop_html;
        }

        if( $desktop_render_last_page ) {

            $desktop_html .= '<li class="page-item"><a class="page-link" href="' . esc_url( $full_pages[( sizeof( $full_pages ) - 1 )]['url'] ) . '"><i class="bi bi-chevron-double-right" aria-hidden="true"></i><span class="visually-hidden">' . esc_html__( 'Last Page', BP_TEXT_DOMAIN ) . '</span></a></li>';
        }

        if( $mobile_render_first_page ) {

            $mobile_html = '<li class="page-item"><a class="page-link" href="' . esc_url( $full_pages[0]['url'] ) . '"><i class="bi bi-chevron-double-left" aria-hidden="true"></i><span class="visually-hidden">' . esc_html__( 'First Page', BP_TEXT_DOMAIN ) . '</span></a></li>' . $mobile_html;
        }

        if( $mobile_render_last_page ) {

            $mobile_html .= '<li class="page-item"><a class="page-link" href="' . esc_url( $full_pages[( sizeof( $full_pages ) - 1 )]['url'] ) . '"><i class="bi bi-chevron-double-right" aria-hidden="true"></i><span class="visually-hidden">' . esc_html__( 'Last Page', BP_TEXT_DOMAIN ) . '</span></a></li>';
        }

        $desktop_html = '<div id="paginate_wrap_desktop"><ul class="pagination justify-content-center">' . $desktop_html . '</ul></div>';
        $mobile_html  = '<div id="paginate_wrap_mobile"><ul class="pagination justify-content-center">' . $mobile_html . '</ul></div>';

        echo $desktop_html;
        echo $mobile_html;
    }
}
endif;
