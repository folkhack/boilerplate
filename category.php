<?php get_template_part( 'partials/layout/top' ); ?>

<h1 class="page_title"><?php esc_html_e( 'Category', BP_TEXT_DOMAIN ); ?>: <?php single_term_title(); ?></h1>

<?php if( get_query_var( 'paged' ) === 0 ): ?>

    <?php $archive_description = get_the_archive_description(); ?>

    <?php if( ! empty( $archive_description ) ): ?>

        <div class="category_description">

            <?php echo wp_kses_post( wpautop( $archive_description ) ); ?>

        </div>

        <hr>

    <?php endif; ?>

<?php endif; ?>

<?php get_template_part( 'partials/posts/loop' ); ?>

<?php get_template_part( 'partials/layout/bottom' ); ?>
