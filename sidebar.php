<?php do_action( 'bp_sidebar_before' ); ?>

<?php if( BP_ASIDE_LEFT_ENABLED && is_active_sidebar( 'aside_left' ) ) : ?>

    <label id="bp_left_icon" class="bp_aside_label" for="bp_left_chk"></label>
    <input id="bp_left_chk" class="bp_aside_chk" type="checkbox" data-side="left">

    <aside class="bp_left">

        <?php do_action( 'bp_aside_left_prepend' ); ?>

        <?php dynamic_sidebar( 'aside_left' ); ?>

        <?php do_action( 'bp_aside_left_append' ); ?>

    </aside>

<?php endif; ?>

<?php if( BP_ASIDE_RIGHT_ENABLED && is_active_sidebar( 'aside_right' ) ) : ?>

    <label id="bp_right_icon" class="bp_aside_label" for="bp_right_chk"></label>
    <input id="bp_right_chk" class="bp_aside_chk" type="checkbox" data-side="right">

    <aside class="bp_right">

        <?php do_action( 'bp_aside_right_prepend' ); ?>

        <?php dynamic_sidebar( 'aside_right' ); ?>

        <?php do_action( 'bp_aside_right_append' ); ?>

    </aside>

<?php endif; ?>

<?php do_action( 'bp_sidebar_after' ); ?>