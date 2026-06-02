<?php

    // Remove the default the_content() password form in lieu of our own template
    // - Due to issues with wpautop
    add_filter( 'the_password_form', '__return_empty_string' );
?>

<form id="post_password" action="<?php echo esc_url( site_url( 'wp-login.php?action=postpass', 'login_post' ) ); ?>" method="post">
    <h4><?php esc_html_e( 'Content Password Required', BP_TEXT_DOMAIN ); ?> &nbsp;<i class="bi bi-lock" aria-hidden="true"></i></h4>

    <div class="alert alert-danger"><?php esc_html_e( 'This content is password protected. To view it please enter the content\'s password:', BP_TEXT_DOMAIN ); ?></div>

    <label for="post_password_input" class="visually-hidden"><?php esc_html_e( 'Password:', BP_TEXT_DOMAIN ); ?></label>

    <div class="input-group">

        <input name="post_password" id="post_password_input" type="password" class="form-control">

        <button type="submit" class="btn btn-secondary">
                <?php esc_html_e( 'Submit', BP_TEXT_DOMAIN ); ?>
                &nbsp;<i class="bi bi-chevron-right" aria-hidden="true"></i>
            </button>

    </div>
</form>
