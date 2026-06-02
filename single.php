<?php get_template_part( 'partials/layout/top' ); ?>

<?php do_action( 'bp_single_before' ); ?>

<?php if( have_posts() ) : the_post(); ?>

    <?php get_template_part( 'partials/posts/article_single' ); ?>
    <?php get_template_part( 'partials/posts/tools' ); ?>

    <?php if( BP_COMMENTS_ENABLED && BP_POST_COMMENTS_ENABLED ): ?>

        <?php comments_template( '', true ); ?>

    <?php endif; ?>

<?php endif; ?>

<?php do_action( 'bp_single_after' ); ?>

<?php get_template_part( 'partials/layout/bottom' ); ?>
