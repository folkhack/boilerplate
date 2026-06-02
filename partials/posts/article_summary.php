<?php

    $summary_header_tag = defined( 'BP_PAGED_POSTS_HEADER_TAG' ) ? BP_PAGED_POSTS_HEADER_TAG : 'h3';
    $summary_header_tag = in_array( $summary_header_tag, [ 'h2', 'h3', 'h4', 'h5', 'h6' ], true ) ? $summary_header_tag : 'h3';

    $post_type_label = '';

    if( BP_SEARCH_POST_TYPE_BADGES_ENABLED && is_search() ) {

        $post_type_obj = get_post_type_object( get_post_type() );

        if( $post_type_obj && isset( $post_type_obj->labels->singular_name ) ) {

            $post_type_label = $post_type_obj->labels->singular_name;
        }
    }

    // Fetch and trim the excerpt before outputting any HTML
    $the_excerpt = trim( get_the_excerpt() );

    // Build up the header classes based on page context and if we have badges (badges show on search only)
    $header_classes_arr = array();

    if( is_search() && empty( $the_excerpt ) ) {

        $header_classes_arr[] = 'mb-0';
    }

    if( ! empty( $post_type_label ) ) {

        $header_classes_arr[] = 'has_post_type_label';
    }

    $header_classes_str = esc_attr( implode( ' ', $header_classes_arr ) );

?>

<?php do_action( 'bp_article_summary_before' ); ?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'summary' ); ?>>

    <?php do_action( 'bp_article_summary_inside_prepend' ); ?>

    <?php if( BP_THUMBNAILS_ENABLED && has_post_thumbnail() ): ?>

        <div class="thumb_wrap">

            <a href="<?php the_permalink(); ?>" title="<?php the_title_attribute(); ?>"><?php the_post_thumbnail( 'medium_large' ); ?></a>

        </div>

    <?php endif; ?>

    <div class="summary_wrap">

        <div class="summary_text">

            <?php do_action( 'bp_article_summary_prepend' ); ?>

            <<?php echo esc_html( $summary_header_tag ); ?> class="summary_title <?php echo $header_classes_str; ?>">
                <?php if( $post_type_label ): ?>

                    <span class="summary_post_type_label badge rounded-pill border bg-transparent text-body-secondary fw-semibold float-end ms-2 mb-1">
                        <?php echo esc_html( $post_type_label ); ?>
                    </span>

                <?php endif; ?>

                <a href="<?php the_permalink(); ?>" title="<?php the_title_attribute(); ?>" rel="bookmark">
                    <?php the_title(); ?>
                </a>

            </<?php echo esc_html( $summary_header_tag ); ?>>

            <?php

            // Only output the paragraph if the excerpt has content
            if ( ! empty( $the_excerpt ) ) :
            ?>

                <p>

                    <?php do_action( 'bp_article_excerpt_before' ); ?>

                    <?php echo $the_excerpt; ?>

                    <?php do_action( 'bp_article_excerpt_after' ); ?>

                    <small class="bp_read_more">
                        &nbsp;<a class="read_more" href="<?php the_permalink(); ?>" title="<?php the_title_attribute(); ?>"><?php esc_html_e( 'Read More', BP_TEXT_DOMAIN ); ?>&nbsp;&raquo;</a>
                    </small>

                </p>

            <?php endif; ?>

            <?php do_action( 'bp_article_summary_append' ); ?>

        </div>

        <?php if( ! is_search() ): ?>

            <div class="post_meta summary <?php echo esc_attr( empty( $the_excerpt ) ? 'no_excerpt' : '' ); ?>">

                <?php do_action( 'bp_article_summary_meta_prepend' ); ?>

                <?php get_template_part( 'partials/posts/meta_author_time' ); ?>

                <div class="items">

                    <div class="items_sub_wrap">

                        <?php do_action( 'bp_article_summary_meta_items_prepend' ); ?>

                        <?php if( BP_SUMMARY_META_READ_ESTIMATE_ENABLED ): ?>
                            <?php get_template_part( 'partials/posts/meta_reading_estimate' ); ?>
                        <?php endif; ?>

                        <?php if( BP_SUMMARY_META_CATEGORIES_ENABLED ): ?>
                            <?php get_template_part( 'partials/posts/meta_categories' ); ?>
                        <?php endif; ?>

                        <?php if( BP_SUMMARY_META_TAGS_ENABLED ): ?>
                            <?php get_template_part( 'partials/posts/meta_tags' ); ?>
                        <?php endif; ?>

                        <?php if( BP_SUMMARY_META_COMMENT_COUNT_ENABLED && BP_POST_COMMENTS_ENABLED ): ?>
                            <?php get_template_part( 'partials/posts/meta_comments' ); ?>
                        <?php endif; ?>

                        <?php do_action( 'bp_article_summary_meta_items_append' ); ?>

                    </div>

                </div>

                <?php do_action( 'bp_article_summary_meta_append' ); ?>

            </div>

        <?php endif; ?>

    </div>

    <?php do_action( 'bp_article_summary_inside_append' ); ?>

</article>

<?php do_action( 'bp_article_summary_after' ); ?>
