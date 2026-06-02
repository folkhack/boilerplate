<?php if( have_posts() ): ?>

    <?php do_action( 'bp_loop_before' ); ?>

    <?php while( have_posts() ): ?>

        <?php do_action( 'bp_loop_before_post' ); ?>

        <?php the_post(); ?>

        <?php get_template_part( 'partials/posts/article_summary' ); ?>

        <?php do_action( 'bp_loop_after_post' ); ?>

    <?php endwhile; ?>

    <?php do_action( 'bp_loop_after' ); ?>

    <?php echo _bp_paginate(); ?>

    <?php do_action( 'bp_loop_after_pagination' ); ?>

<?php endif; ?>
