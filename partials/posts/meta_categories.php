<?php

    $terms = wp_get_post_terms( get_the_ID(), 'category' );
?>

<?php if( $terms && ! is_wp_error( $terms ) ): ?>

    <?php

        $terms_html_arr = [];

        foreach( $terms as $term ) {

            $terms_html_arr[] = sprintf(
                '<a href="%1$s">%2$s</a>',
                esc_url( get_term_link( $term ) ),
                esc_html( $term->name )
            );
        }
    ?>

    <?php if( ! empty( $terms_html_arr ) ): ?>

        <div class="categories">
            <span class="title"><?php esc_html_e( 'Categories', BP_TEXT_DOMAIN ); ?>:</span>
            <?php echo implode( ', ', $terms_html_arr ); ?>
        </div>

    <?php endif; ?>

<?php endif; ?>
