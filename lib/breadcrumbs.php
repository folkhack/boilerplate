<?php

if( ! function_exists( '_bp_breadcrumbs' ) ) :
function _bp_breadcrumbs( $disable_echo = false ) {

    global $post;

    $root_url  = BP_BREADCRUMBS_ROOT_URL === null ? home_url( '/' ) : BP_BREADCRUMBS_ROOT_URL;
    $links_arr = [];

    $current_id         = get_queried_object_id();
    $articles_id        = (int) get_option( 'page_for_posts' );
    $articles_root_link = null;

    if( BP_BREADCRUMBS_ARTICLES_SHOWN && $articles_id && $current_id === $articles_id ) {

        $articles_name      = get_the_title( $articles_id );
        $articles_root_link = BP_BREADCRUMBS_CURRENT_PRE . esc_html( $articles_name ) . BP_BREADCRUMBS_CURRENT_POST;

    } elseif( BP_BREADCRUMBS_ARTICLES_SHOWN && $articles_id !== 0 ) {

        $articles_name = get_the_title( $articles_id );

        $articles_root_link =
            BP_BREADCRUMBS_CRUMB_PRE .
            '<a href="' . esc_url( get_permalink( $articles_id ) ) . '">' . esc_html( $articles_name ) . '</a>' .
            BP_BREADCRUMBS_CRUMB_POST;
    }

    if(
        BP_BREADCRUMBS_CURRENT_SHOWN &&
        BP_BREADCRUMBS_ON_HOME &&
        BP_BREADCRUMBS_ROOT_SHOWN &&
        ( ( ! $articles_id && is_home() ) || is_front_page() )
    ) {

        //
        //  ON HOME CURRENTLY (ROOT CRUMB)
        //
        $links_arr[] =
            BP_BREADCRUMBS_CURRENT_PRE .
            esc_html( BP_BREADCRUMBS_ROOT_NAME ) .
            BP_BREADCRUMBS_CURRENT_POST;

    } else {

        //
        //  HOME (ROOT CRUMB)
        //

        if( BP_BREADCRUMBS_ROOT_SHOWN && ! ( ( ! $articles_id && is_home() ) || is_front_page() ) ) {

            $links_arr[] =
                BP_BREADCRUMBS_CRUMB_PRE .
                '<a href="' . esc_url( $root_url ) . '">' . esc_html( BP_BREADCRUMBS_ROOT_NAME ) . '</a>' .
                BP_BREADCRUMBS_CRUMB_POST;
        }

        //
        //  ARTICLES ROOT
        //

        if( BP_BREADCRUMBS_CURRENT_SHOWN && $current_id === $articles_id ) $links_arr[] = $articles_root_link;

        if( is_category() ) {

            //
            //  CATEGORY
            //

            // Add articles page if exists
            if( $articles_root_link ) $links_arr[] = $articles_root_link;

            if( BP_BREADCRUMBS_CURRENT_SHOWN ) {

                $category = get_category( get_query_var( 'cat' ), false );

                if( $category->parent !== 0 ) {

                    if( BP_BREADCRUMBS_LABELS_SHOWN ) $links_arr[] = esc_html__( 'Categories', BP_TEXT_DOMAIN );

                    $parent_term_ids = get_ancestors( $category->term_id, 'category', 'taxonomy' );

                    foreach( array_reverse( $parent_term_ids ) as $term_id ) {

                        $term = get_term( $term_id, 'category' );

                        $links_arr[] =
                            BP_BREADCRUMBS_CRUMB_PRE .
                            '<a href="' . esc_url( get_term_link( $term_id, 'category' ) ) . '">' . esc_html( $term->name ) . '</a>' .
                            BP_BREADCRUMBS_CRUMB_POST;
                    }

                } else {

                    if( BP_BREADCRUMBS_LABELS_SHOWN ) $links_arr[] = esc_html__( 'Category', BP_TEXT_DOMAIN );
                }

                $links_arr[] =
                    BP_BREADCRUMBS_CURRENT_PRE .
                    esc_html( single_cat_title( '', false ) ) .
                    BP_BREADCRUMBS_CURRENT_POST;
            }

        } elseif( is_tag() ) {

            //
            //  TAG
            //

            // Add articles page if exists
            if( $articles_root_link ) $links_arr[] = $articles_root_link;

            if( BP_BREADCRUMBS_CURRENT_SHOWN ) {

                if( BP_BREADCRUMBS_LABELS_SHOWN ) $links_arr[] = esc_html__( 'Tag', BP_TEXT_DOMAIN );

                $links_arr[] =
                    BP_BREADCRUMBS_CURRENT_PRE .
                    esc_html( single_tag_title( '', false ) ) .
                    BP_BREADCRUMBS_CURRENT_POST;
            }

        } elseif( is_search() ) {

            //
            //  SEARCH
            //

            if( BP_BREADCRUMBS_CURRENT_SHOWN ) {

                if( BP_BREADCRUMBS_LABELS_SHOWN ) $links_arr[] = esc_html__( 'Search', BP_TEXT_DOMAIN );

                $links_arr[] =
                    BP_BREADCRUMBS_CURRENT_PRE .
                    '"' . esc_html( get_search_query() ) . '"' .
                    BP_BREADCRUMBS_CURRENT_POST;
            }

        } elseif( is_day() ) {

            //
            //  TIME : DAY
            //

            // Add articles page if exists
            if( $articles_root_link ) $links_arr[] = $articles_root_link;

            if( BP_BREADCRUMBS_CURRENT_SHOWN ) {

                if( BP_BREADCRUMBS_LABELS_SHOWN ) $links_arr[] = esc_html__( 'Archives', BP_TEXT_DOMAIN );

                $links_arr[] =
                    BP_BREADCRUMBS_CURRENT_PRE .
                    esc_html( get_the_time( 'F jS, Y' ) ) .
                    BP_BREADCRUMBS_CURRENT_POST;
            }

        } elseif( is_month() ) {

            //
            //  TIME : MONTH
            //

            // Add articles page if exists
            if( $articles_root_link ) $links_arr[] = $articles_root_link;

            if( BP_BREADCRUMBS_CURRENT_SHOWN ) {

                if( BP_BREADCRUMBS_LABELS_SHOWN ) $links_arr[] = esc_html__( 'Archives', BP_TEXT_DOMAIN );

                $links_arr[] =
                    BP_BREADCRUMBS_CURRENT_PRE .
                    esc_html( get_the_time( 'F Y' ) ) .
                    BP_BREADCRUMBS_CURRENT_POST;
            }

        } elseif( is_year() ) {

            //
            //  TIME : YEAR
            //

            // Add articles page if exists
            if( $articles_root_link ) $links_arr[] = $articles_root_link;

            if( BP_BREADCRUMBS_CURRENT_SHOWN ) {

                if( BP_BREADCRUMBS_LABELS_SHOWN ) $links_arr[] = esc_html__( 'Archives', BP_TEXT_DOMAIN );

                $links_arr[] =
                    BP_BREADCRUMBS_CURRENT_PRE .
                    esc_html( get_the_time( 'Y' ) ) .
                    BP_BREADCRUMBS_CURRENT_POST;
            }

        } elseif( is_single() && ! is_attachment() ) {

            //
            //  SINGLE POST
            //

            $post_type  = get_post_type();
            $categories = get_the_category();

            // Add custom post type if needed
            if( BP_BREADCRUMBS_CUSTOM_POST_TYPES_SHOWN && $post_type !== 'post' ) {

                $post_type_obj = get_post_type_object( $post_type );
                $slug          = $post_type_obj->rewrite;

                $links_arr[] =
                    BP_BREADCRUMBS_CRUMB_PRE .
                    '<a href="' . esc_url( trailingslashit( $root_url ) . $slug['slug'] . '/' ) . '">' . esc_html( $post_type_obj->labels->singular_name ) . '</a>' .
                    BP_BREADCRUMBS_CRUMB_POST;

            } else {

                // Add basic articles page if exists
                if( $articles_root_link ) $links_arr[] = $articles_root_link;
            }

            if( BP_BREADCRUMBS_POST_CATEGORIES_SHOWN && ! empty( $categories ) ) {

                if( BP_BREADCRUMBS_POST_CATEGORY_LIMIT_ONE || sizeof( $categories ) === 1 ) {

                    if( BP_BREADCRUMBS_LABELS_SHOWN ) $links_arr[] = esc_html__( 'Category', BP_TEXT_DOMAIN );

                } elseif( sizeof( $categories ) ) {

                    if( BP_BREADCRUMBS_LABELS_SHOWN ) $links_arr[] = esc_html__( 'Categories', BP_TEXT_DOMAIN );
                }

                $category_links_arr = [];

                foreach( $categories as $category ) {

                    $category_links_arr[] = '<a href="' . esc_url( get_term_link( $category->term_id, 'category' ) ) . '">' . esc_html( $category->name ) . '</a>';

                    if( BP_BREADCRUMBS_POST_CATEGORY_LIMIT_ONE ) break;
                }

                if( ! empty( $category_links_arr ) ) {

                    $links_arr[] =
                        BP_BREADCRUMBS_CRUMB_PRE .
                        implode( ', ', $category_links_arr ) .
                        BP_BREADCRUMBS_CRUMB_POST;
                }
            }

            if( BP_BREADCRUMBS_CURRENT_SHOWN ) {

                $links_arr[] =
                    BP_BREADCRUMBS_CURRENT_PRE .
                    esc_html( get_the_title() ) .
                    BP_BREADCRUMBS_CURRENT_POST;
            }

        } elseif( BP_BREADCRUMBS_CURRENT_SHOWN && ! is_single() && ! is_page() && ! is_home() && get_post_type() !== 'post' && ! is_404() ) {

            //
            //  CUSTOM POST TYPE BROWSING
            //

            $post_type_obj = get_post_type_object( get_post_type() );

            if ( $post_type_obj ) {
                $links_arr[] =
                    BP_BREADCRUMBS_CURRENT_PRE .
                    esc_html( $post_type_obj->labels->singular_name ) .
                    BP_BREADCRUMBS_CURRENT_POST;
            }

        } elseif( BP_BREADCRUMBS_CURRENT_SHOWN && is_attachment() ) {

            //
            //  ATTACHMENT
            //

            if( BP_BREADCRUMBS_LABELS_SHOWN ) $links_arr[] = esc_html__( 'Attachment', BP_TEXT_DOMAIN );

            $links_arr[] =
                BP_BREADCRUMBS_CURRENT_PRE .
                esc_html( get_the_title() ) .
                BP_BREADCRUMBS_CURRENT_POST;

        } elseif( is_page() && ! ( is_home() || is_front_page() ) ) {

            //
            //  PAGE
            //

            // Has parents
            if( $post->post_parent ) {

                $parent_id     = $post->post_parent;
                $parent_crumbs = [];

                while( $parent_id ) {

                    $parent_page = get_page( $parent_id );

                    // Append the crumb
                    $parent_crumbs[] =
                        BP_BREADCRUMBS_CRUMB_PRE .
                        '<a href="' . esc_url( get_permalink( $parent_page->ID ) ) . '">' . esc_html( get_the_title( $parent_page->ID ) ) . '</a>' .
                        BP_BREADCRUMBS_CRUMB_POST;

                    $parent_id = $parent_page->post_parent;
                }

                $parent_crumbs = array_reverse( $parent_crumbs );

                $links_arr = array_merge( $links_arr, $parent_crumbs );
            }

            if( BP_BREADCRUMBS_CURRENT_SHOWN ) {

                $links_arr[] =
                    BP_BREADCRUMBS_CURRENT_PRE .
                    esc_html( get_the_title() ) .
                    BP_BREADCRUMBS_CURRENT_POST;
            }

        } elseif( is_author() ) {

            //
            //  AUTHOR
            //

            // Add articles page if exists
            if( $articles_root_link ) $links_arr[] = $articles_root_link;

            if( BP_BREADCRUMBS_CURRENT_SHOWN ) {

                global $author;

                if( BP_BREADCRUMBS_LABELS_SHOWN ) $links_arr[] = esc_html__( 'Author', BP_TEXT_DOMAIN );

                $user_data = get_userdata( $author );

                $links_arr[] =
                    BP_BREADCRUMBS_CURRENT_PRE .
                    esc_html( $user_data->display_name ) .
                    BP_BREADCRUMBS_CURRENT_POST;
            }

        } elseif( BP_BREADCRUMBS_CURRENT_SHOWN && is_404() ) {

            //
            //  404
            //

            $links_arr[] =
                BP_BREADCRUMBS_CURRENT_PRE .
                esc_html__( '404 Not Found', BP_TEXT_DOMAIN ) .
                BP_BREADCRUMBS_CURRENT_POST;
        }

        //
        //  PAGE #'s
        //

        if( BP_BREADCRUMBS_PAGES_SHOWN && get_query_var( 'paged' ) && (int) get_query_var( 'paged' ) > 1 ) {

            $page_prepend = BP_BREADCRUMBS_LABELS_SHOWN ? esc_html__( 'Page', BP_TEXT_DOMAIN ) . ' ' : '';

            $links_arr[] =
                BP_BREADCRUMBS_PAGE_PRE .
                $page_prepend . (int) get_query_var( 'paged' ) .
                BP_BREADCRUMBS_PAGE_POST;
        }
    }

    // If no breadcrumbs return empty string
    $html = '';

    // Prepend/append breadcrumbs wrapper
    if( ! empty( $links_arr ) ) $html = BP_BREADCRUMBS_PRE . implode( BP_BREADCRUMBS_DELIMITER, $links_arr ) . BP_BREADCRUMBS_POST;

    // Echo if needed
    if( $disable_echo !== true && ! empty( $html ) ) echo wp_kses_post( $html );

    return $html;
}

if( BP_BREADCRUMBS_ENABLED ) {

    add_action( 'the_content_prepend', '_bp_breadcrumbs' );
}
endif;
