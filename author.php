<?php get_template_part( 'partials/layout/top' ); ?>

<?php if( have_posts() ): ?>

    <?php the_post(); ?>

    <h1><?php esc_html_e( 'Author', BP_TEXT_DOMAIN ); ?>: <?php the_author_link(); ?></h1>

    <?php if( get_query_var( 'paged' ) === 0 ): ?>

        <?php if( ! empty( get_the_author_meta( 'user_description' ) ) ): ?>

            <div class="author_bio">
                <?php echo wpautop( esc_html( get_the_author_meta( 'user_description' ) ) ); ?>
            </div>

        <?php endif; ?>

        <?php if( get_the_author_meta( 'user_url' ) ): ?>

            <div class="author_website">
                <a target="_blank" rel="noopener noreferrer" href="<?php echo esc_url( get_the_author_meta( 'user_url' ) ); ?>"><?php esc_html_e( 'Website', BP_TEXT_DOMAIN ); ?></a>
            </div>

        <?php endif; ?>

        <?php if( ! empty( get_the_author_meta( 'user_description' ) ) || get_the_author_meta( 'user_url' ) ): ?>
            <hr>
        <?php endif; ?>

    <?php endif; ?>

    <?php rewind_posts(); ?>

    <?php get_template_part( 'partials/posts/loop' ); ?>

<?php endif; ?>

<?php get_template_part( 'partials/layout/bottom' ); ?>
