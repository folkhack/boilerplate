<?php if( BP_COMMENTS_ENABLED && get_comments_number() ): ?>

    <div class="comments">

        <a href="<?php echo esc_url( get_the_permalink() . '#comments-root' ); ?>">
            <?php

                $num_comments = get_comments_number();

                $label_str = ( $num_comments > 1 ) ?
                    esc_html__( 'Comments', BP_TEXT_DOMAIN ) :
                    esc_html__( 'Comment', BP_TEXT_DOMAIN );
            ?>

            <?php echo esc_html( $num_comments ); ?>

            <span class="short">
                &nbsp;<i class="bi bi-chat-left-text" aria-hidden="true"></i>
            </span>

            <span class="full">
                <?php echo esc_html( $label_str ); ?>
            </span>

        </a>

    </div>

<?php endif; ?>
