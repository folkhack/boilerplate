<?php get_template_part( 'partials/layout/top' ); ?>

<div id="search_page_form_wrap">
    <?php get_search_form(); ?>
</div>

<?php if( have_posts() ): ?>

    <?php
        global $wp_query;
        $num_results = $wp_query->found_posts;
    ?>

    <p class="text-center">
        <?php
            echo esc_html(
                sprintf(
                    __( '%s results for "%s"', BP_TEXT_DOMAIN ),
                    number_format_i18n( $num_results ),
                    get_search_query()
                )
            );
        ?>
    </p>

    <hr />

    <?php get_template_part( 'partials/posts/loop' ); ?>

<?php else: ?>

    <h4>
        <?php
            echo esc_html(
                sprintf(
                    __( 'No results for "%s"', BP_TEXT_DOMAIN ),
                    get_search_query()
                )
            );
        ?>
    </h4>

    <p class="text-center"><?php esc_html_e( 'Sorry, nothing matched your search. Please try a different search term.', BP_TEXT_DOMAIN ); ?></p>

<?php endif; ?>

<?php get_template_part( 'partials/layout/bottom' ); ?>
