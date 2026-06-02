<?php do_action( 'bp_footer_before' ); ?>

<footer class="bp_footer">

    <?php do_action( 'bp_footer_inside_prepend' ); ?>

    <?php if( BP_COPYRIGHT_IN_FOOTER_ENABLED ): ?>

        <div class="copyright">

            <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
                &copy; <?php echo esc_html( date_i18n( esc_html__( 'Y', BP_TEXT_DOMAIN ) ) ); ?> <?php echo esc_html( get_bloginfo( 'name' ) ); ?>
            </a>

        </div>

    <?php endif; ?>

    <?php if( BP_BUILD_IN_FOOTER_ENABLED ): ?>

        <div class="build_version">

            <small class="bp_build"><?php echo BP_BUILD_VERSION; ?></small>

        </div>

    <?php endif; ?>

    <?php do_action( 'bp_footer_inside_append' ); ?>

</footer>

<?php do_action( 'bp_footer_after' ); ?>

<?php
/**
 *  Add a very basic copyright footer for the print version
 */
?>
<div class="print_hide text-center">

    &copy; <?php echo esc_html( date_i18n( esc_html__( 'Y', BP_TEXT_DOMAIN ) ) ); ?> <?php echo esc_html( get_bloginfo( 'name' ) ); ?>

</div>
