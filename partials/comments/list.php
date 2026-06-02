<?php
/**
 *  Comment list.
 *
 *  The kebab-case `#comments-root` ID is intentional because it is used as
 *  the public anchor for jumping to the comments section.
 *
 *  The included `partials/comments/comment` template part defines the
 *  `_bp_comment_template()` callback used by `wp_list_comments()`.
 */
?>

<?php if( have_comments() ) : ?>

    <?php do_action( 'bp_comment_list_before' ); ?>

    <ul id="comments-root">

        <?php get_template_part( 'partials/comments/comment' ); ?>

        <?php wp_list_comments([
            'callback'    => '_bp_comment_template',
            'type'        => 'all',
            'style'       => 'ul',
            'short_ping'  => true
        ]); ?>

    </ul>

    <?php do_action( 'bp_comment_list_after' ); ?>

<?php endif; ?>
