<div class="estimate">

    <?php
    /*
     *  Only link to permalink if not on single.php
     */
    ?>

    <?php if( ! is_single() ): ?>
        <a href="<?php the_permalink(); ?>">
    <?php endif; ?>

        <?php

            $word = str_word_count( strip_tags( $post->post_content ) );
            $m    = floor( $word / 200 );

            echo $m ? ( $m + 1 ) : '&lt; 1';

        ?><span class="short">m &nbsp;<i class="bi bi-clock" aria-hidden="true"></i></span>
        <span class="full"> <?php esc_html_e( 'minute read', BP_TEXT_DOMAIN ); ?></span>

    <?php if( ! is_single() ): ?>
        </a>
    <?php endif; ?>

</div>
