<?php
/**
 *  Comment template callback.
 *
 *  Generates a single `li.comment` block for `wp_list_comments()`.
 *  Shows reply/edit tools when appropriate and exposes hooks for child themes.
 *
 *  @param WP_Comment $comment Comment object.
 *  @param array      $args    Comment list arguments.
 *  @param int        $depth   Current comment depth.
 */
?>
<?php function _bp_comment_template( $comment, $args, $depth ) { ?>

    <?php

        global $post;

        //
        //  Is by post author/comment tools setup:
        //

        // Is the comment by the post author?
        $is_by_author       = $post->post_author === $comment->user_id;
        $is_by_author_class = $is_by_author ? 'bypostauthor' : '';

        // Setup the tools array, used to build edit and reply links for comment
        $tools = [];

        // Display the editing link for moderation if needed
        $edit_url = get_edit_comment_link();

        if( $edit_url && ! empty( $edit_url ) ) {

            $edit_link_html = sprintf(
                '<a href="%1$s">%2$s</a>',
                esc_url( $edit_url ),
                esc_html__( 'Edit', BP_TEXT_DOMAIN )
            );

            array_unshift( $tools, $edit_link_html );
        }

        // Display the reply link
        if( comments_open() ) {

            $reply_link_html = sprintf( '
                    <a href="#" class="comment_reply_link">
                        <span class="cancel">%1$s</span>
                        <span class="reply">%2$s</span>
                    </a>
                ',
                esc_html__( 'Cancel Reply', BP_TEXT_DOMAIN ),
                esc_html__( 'Reply', BP_TEXT_DOMAIN )
            );

            array_unshift( $tools, $reply_link_html );
        }
    ?>

    <li id="comment-<?php comment_ID() ?>" class="comment <?php echo esc_attr( $is_by_author_class ); ?>" data-id="<?php comment_ID() ?>">

        <?php do_action( 'bp_comment_prepend' ); ?>

        <div class="comment_meta">

            <?php
            /*
            *   Comment author Gravatar
            */
            ?>
            <?php if( BP_GLOBAL_GRAVATAR_ENABLED && BP_COMMENT_GRAVATAR_ENABLED ): ?>
                <div class="gravatar">
                    <?php echo get_avatar( $comment, 48 ); ?>
                </div>
            <?php endif; ?>

            <div class="comment_author_time">

                <?php
                /*
                *   Comment author name & optional website link
                *   - Small is by post author element for responsive display
                */
                ?>
                <div class="comment_author_link">

                    <span class="comment_author">
                        <?php if( BP_COMMENT_AUTHOR_WEBSITE_LINK_ENABLED ): ?>
                            <?php comment_author_link() ?>
                        <?php else: ?>
                            <?php comment_author() ?>
                        <?php endif; ?>
                    </span>

                    <span class="post_author_small">
                        <?php esc_html_e( '(author)', BP_TEXT_DOMAIN ); ?>
                    </span>
                </div>

                <?php
                /*
                *   Comment date/time
                */
                ?>
                <time>
                    <a href="#comment-<?php comment_ID() ?>" pubdate>
                        <?php comment_date() ?>,
                        <?php comment_time() ?>
                    </a>
                </time>

            </div>

            <?php
            /*
            *   Is post author badge
            */
            ?>
            <?php if( $is_by_author ): ?>
                <span class="post_author_large">
                    <?php esc_html_e( 'Post Author', BP_TEXT_DOMAIN ); ?>
                </span>
            <?php endif; ?>

        </div>

        <div class="comment_content">

            <?php
            /*
            *   Comment needs moderation notification
            */
            ?>
            <?php if( isset( $_GET['unapproved'] ) && $_GET['unapproved'] === $comment->comment_ID ): ?>
                <?php get_template_part( 'partials/comments/alert_moderation' ); ?>
            <?php endif; ?>

            <?php
            /*
            *   Comment text
            */
            ?>
            <div class="comment_text">

                <?php do_action( 'bp_comment_text_prepend' ); ?>

                <?php comment_text() ?>

                <?php do_action( 'bp_comment_text_append' ); ?>

            </div>

            <?php
            /*
            *   Comment tools (edit/reply links)
            */
            ?>
            <?php if( ! empty( $tools ) ): ?>

                <ul class="comment_tools list-unstyled list-inline">

                    <?php foreach( $tools as $tool_html ): ?>
                        <li class="list-inline-item"><?php echo $tool_html; ?></li>
                    <?php endforeach; ?>
                </ul>

            <?php endif; ?>

        </div>

        <?php
        /*
        *   Target for contact form for use with inline reply-to
        */
        ?>
        <div class="comment_form_target"></div>

        <?php do_action( 'bp_comment_append' ); ?>

    <?php
        /**
         *  IMPORTANT NOTICE:
         *  - No closing <li> due to https://digwp.com/2010/02/custom-comments-html-output/
         *  - Adding a closing </li> will directly nest child <ul> under parent <ul>
         */
    ?>

<?php } // Closing bracket for "_bp_comment_template" ?>
