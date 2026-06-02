<?php do_action( 'bp_post_tools_before' ); ?>

<?php
    $post_type_sharing_enabled = is_page() ? BP_PAGE_SHARING_ENABLED : BP_SINGLE_SHARING_ENABLED;
    $sharing_enabled           = BP_SHARING_ENABLED && $post_type_sharing_enabled && function_exists( 'bp_get_enabled_sharing_services' ) && ! empty( bp_get_enabled_sharing_services() );
    $prev_next_enabled         = BP_SINGLE_PREV_NEXT_ENABLED && is_single();
?>

<?php if( $sharing_enabled || $prev_next_enabled ): ?>

    <div id="post_tools">

        <?php do_action( 'bp_post_tools_inside_prepend' ); ?>

        <?php if( $sharing_enabled ): ?>
            <?php bp_the_social_sharing(); ?>
        <?php endif; ?>

        <?php if( $prev_next_enabled ): ?>

            <div class="prev_post">

                <?php

                    // Prev post:
                    $prev_post = get_previous_post();
                    if( ! empty( $prev_post ) ):

                        $prev_post_title = ( BP_SINGLE_PREV_NEXT_TITLES_ENABLED && ! empty( $prev_post->post_title ) ) ?
                            $prev_post->post_title :
                            __( 'Previous Post', BP_TEXT_DOMAIN );

                        $prev_post_title = strlen( $prev_post_title ) > BP_SINGLE_PREV_NEXT_MAX_LEN ?
                            substr( $prev_post_title, 0, BP_SINGLE_PREV_NEXT_MAX_LEN ) . ' [...]' :
                            $prev_post_title;

                ?>

                    <a href="<?php echo esc_url( get_permalink( $prev_post->ID ) ); ?>">
                        <i class="bi bi-chevron-left" aria-hidden="true"></i>
                        <span class="post_title"><?php echo esc_html( $prev_post_title ); ?></span>
                    </a>

                <?php endif; ?>

            </div>

            <div class="next_post">

                <?php

                    // Next post:
                    $next_post = get_next_post();
                    if( ! empty( $next_post ) ):

                        $next_post_title = ( BP_SINGLE_PREV_NEXT_TITLES_ENABLED && ! empty( $next_post->post_title ) ) ?
                            $next_post->post_title :
                            __( 'Next Post', BP_TEXT_DOMAIN );

                        $next_post_title = strlen( $next_post_title ) > BP_SINGLE_PREV_NEXT_MAX_LEN ?
                            substr( $next_post_title, 0, BP_SINGLE_PREV_NEXT_MAX_LEN ) . ' [...]' :
                            $next_post_title;
                ?>

                    <a href="<?php echo esc_url( get_permalink( $next_post->ID ) ); ?>">
                        <span class="post_title"><?php echo esc_html( $next_post_title ); ?></span>
                        <i class="bi bi-chevron-right" aria-hidden="true"></i>
                    </a>

                <?php endif; ?>

            </div>

        <?php endif; ?>

        <?php do_action( 'bp_post_tools_inside_append' ); ?>

    </div>

<?php endif; ?>

<?php do_action( 'bp_post_tools_after' ); ?>
