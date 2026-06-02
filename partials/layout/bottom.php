<?php do_action( 'the_content_append' ); ?>

</div><?php /* div.the_content */ ?>

<?php do_action( 'bp_main_append' ); ?>

</main><?php /* main.bp_content */ ?>

<?php if( BP_FOOTER_POSITION === 'APPEND_BP_PAGE' ) get_footer(); ?>

<?php do_action( 'bp_page_append' ); ?>

</div><?php /* div.bp_page */ ?>

<?php get_sidebar(); ?>

<?php do_action( 'bp_cols_wrap_append' ); ?>

</div><?php /* div.bp_cols_wrap */ ?>

<?php if( BP_FOOTER_POSITION === 'APPEND_BP_GLOBAL_WRAP' ) get_footer(); ?>

<?php do_action( 'bp_global_wrap_append' ); ?>

</div><?php /* div.bp_global_wrap */ ?>

<div id="bp_aside_override"></div>

<?php wp_footer(); ?>

</body>
</html>