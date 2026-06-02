<?php do_action( 'bp_article_single_before' ); ?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'single' ); ?>>

    <?php do_action( 'bp_article_single_inside_prepend' ); ?>

    <h1>
        <a href="<?php the_permalink(); ?>" title="<?php the_title_attribute(); ?>" rel="bookmark"><?php the_title(); ?></a>
    </h1>

    <div class="inner_content">

        <?php do_action( 'bp_article_content_inside_prepend' ); ?>

        <?php if( post_password_required() ): ?>

            <?php get_template_part( 'partials/posts/password' ); ?>

        <?php endif; ?>

        <?php do_action( 'bp_article_content_before' ); ?>

        <?php the_content(); ?>

        <?php do_action( 'bp_article_content_after' ); ?>

        <?php get_template_part( 'partials/posts/page_links' ); ?>

        <?php do_action( 'bp_article_content_inside_append' ); ?>

    </div>

    <div class="post_meta single">

        <?php do_action( 'bp_article_single_meta_prepend' ); ?>

        <?php get_template_part( 'partials/posts/meta_author_time' ); ?>

        <div class="items">

            <div class="items_sub_wrap">

                <?php do_action( 'bp_article_single_meta_items_prepend' ); ?>

                <?php if( BP_SINGLE_META_CATEGORIES_ENABLED ): ?>
                    <?php get_template_part( 'partials/posts/meta_categories' ); ?>
                <?php endif; ?>

                <?php if( BP_SINGLE_META_TAGS_ENABLED ): ?>
                    <?php get_template_part( 'partials/posts/meta_tags' ); ?>
                <?php endif; ?>

                <?php if( BP_SINGLE_META_COMMENT_COUNT_ENABLED && BP_POST_COMMENTS_ENABLED ): ?>
                    <?php get_template_part( 'partials/posts/meta_comments' ); ?>
                <?php endif; ?>

                <?php do_action( 'bp_article_single_meta_items_append' ); ?>

            </div>

        </div>

        <?php do_action( 'bp_article_single_meta_append' ); ?>

    </div>

    <div class="print_hide text-center">
        <hr />
        <?php the_time( 'n/j/Y' ); ?> - <?php the_author_meta( 'user_nicename' ); ?>
    </div>

    <?php do_action( 'bp_article_single_inside_append' ); ?>

</article>

<?php do_action( 'bp_article_single_after' ); ?>
