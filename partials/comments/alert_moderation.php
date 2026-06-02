<?php
/**
 *  Unapproved comment moderation message.
 *
 *  Shows when WordPress redirects back with moderation query parameters.
 *  The comments JS jumps directly to this element when it is present.
 */
?>
<?php if( isset( $_GET['unapproved'] ) && isset( $_GET['moderation-hash'] ) ): ?>

    <div id="comment_moderation_message" class="alert alert-info alert-dismissible fade show" role="alert">

        <?php esc_html_e( 'Your comment is awaiting moderation.', BP_TEXT_DOMAIN ); ?>

        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="<?php echo esc_attr__( 'Close', BP_TEXT_DOMAIN ); ?>"></button>

    </div>

<?php endif; ?>
