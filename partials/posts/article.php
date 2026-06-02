<?php do_action( 'bp_article_before' ); ?>

<?php if( is_single() ): ?>

    <?php get_template_part( 'partials/posts/article_single' ); ?>

<?php else: ?>

    <?php get_template_part( 'partials/posts/article_summary' ); ?>

<?php endif; ?>

<?php do_action( 'bp_article_after' ); ?>