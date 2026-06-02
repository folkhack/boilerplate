
<div class="author_time">

    <?php if( BP_GLOBAL_GRAVATAR_ENABLED && BP_POST_AUTHOR_GRAVATAR_ENABLED ): ?>
        <div class="gravatar">
            <a href="<?php echo esc_url( get_author_posts_url( $post->post_author ) ); ?>">
                <?php echo get_avatar( $post->post_author, 54 ); ?>
            </a>
        </div>
    <?php endif; ?>

    <div class="author">
        <div class="meta">
            <span class="name"><?php the_author_posts_link(); ?></span><br>
            <span class="post_date">
                <span class="full">
                    <?php the_time( get_option( 'date_format' ) ); ?>
                </span>
                <span class="short">
                    <?php the_time( 'n/j/Y' ); ?>
                </span>
            </span>
        </div>
    </div>

</div>
