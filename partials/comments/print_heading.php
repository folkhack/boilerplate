<?php
/**
 *  Print-only comments heading.
 */
?>
<?php if( get_comments_number() ): ?>

    <p id="comments_print_heading" class="print_hide">
        <?php comments_number(); ?>
        <?php esc_html_e( 'on', BP_TEXT_DOMAIN ); ?>
        <strong><?php the_title(); ?></strong>
    </p>

<?php endif; ?>
