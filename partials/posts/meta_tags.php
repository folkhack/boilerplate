<?php

    $terms = wp_get_post_terms( get_the_ID(), 'post_tag' );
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

        <div class="tags">
            <span class="title"><?php esc_html_e( 'Tags', BP_TEXT_DOMAIN ); ?>:</span>
            <?php echo implode( ', ', $terms_html_arr ); ?>
        </div>

    <?php endif; ?>

<?php endif; ?>
