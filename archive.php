<?php get_template_part( 'partials/layout/top' ); ?>

<?php if( have_posts() ): ?>

    <?php

        $archive_date = '';

        if( is_day() ) {

            $archive_date = get_the_date( 'F jS, Y' );

        } elseif( is_month() ) {

            $archive_date = get_the_date( 'F Y' );

        } elseif( is_year() ) {

            $archive_date = get_the_date( 'Y' );
        }
    ?>

    <h1><?php echo esc_html( $archive_date ); ?></h1>

<?php endif; ?>

<?php get_template_part( 'partials/posts/loop' ); ?>

<?php get_template_part( 'partials/layout/bottom' ); ?>
