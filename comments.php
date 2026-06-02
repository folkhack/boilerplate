<?php if( post_type_supports( get_post_type(), 'comments' ) ): ?>

    <div id="comments">

        <?php do_action( 'bp_comments_prepend' ); ?>

        <?php get_template_part( 'partials/comments/print_heading' ); ?>

        <?php if( comments_open() ): ?>

            <?php get_template_part( 'partials/comments/form' ); ?>

        <?php elseif( ! is_page() ): ?>

            <?php get_template_part( 'partials/comments/alert_disabled' ); ?>

        <?php endif; ?>

        <?php get_template_part( 'partials/comments/list' ); ?>

        <?php do_action( 'bp_comments_append' ); ?>

    </div>

<?php endif; ?>