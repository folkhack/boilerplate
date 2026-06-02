<?php get_template_part( 'partials/layout/top' ); ?>

<?php do_action( 'bp_page_before' ); ?>

<?php if( have_posts() ): ?>

    <?php the_post(); ?>

    <?php do_action( 'bp_page_article_before' ); ?>

    <article id="page-<?php the_ID(); ?>" <?php post_class(); ?>>

        <?php do_action( 'bp_page_article_inside_prepend' ); ?>

        <h1>
            <a href="<?php the_permalink(); ?>" title="<?php the_title_attribute(); ?>" rel="bookmark"><?php the_title(); ?></a>
        </h1>

        <div class="inner_content">

            <?php do_action( 'bp_page_content_prepend' ); ?>

            <?php the_content(); ?>

            <?php do_action( 'bp_page_content_append' ); ?>

        </div>

        <?php if( BP_SHARING_ENABLED && BP_PAGE_SHARING_ENABLED && function_exists( 'bp_get_enabled_sharing_services' ) && ! empty( bp_get_enabled_sharing_services() ) ): ?>

            <div id="page_tools">

                <?php get_template_part( 'partials/posts/tools' ); ?>

            </div>

        <?php endif; ?>

        <?php do_action( 'bp_page_article_inside_append' ); ?>

    </article>

    <?php do_action( 'bp_page_article_after' ); ?>

    <?php if( BP_COMMENTS_ENABLED && BP_PAGE_COMMENTS_ENABLED ) { comments_template( '', true ); } ?>

<?php endif; ?>

<?php do_action( 'bp_page_after' ); ?>

<?php get_template_part( 'partials/layout/bottom' ); ?>
