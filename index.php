<?php get_template_part( 'partials/layout/top' ); ?>

<?php if( ! empty( BP_BLOG_TITLE ) && is_home() ): ?>
    <h1><?php echo BP_BLOG_TITLE; ?></h1>
<?php endif; ?>

<?php get_template_part( 'partials/posts/loop' ); ?>

<?php get_template_part( 'partials/layout/bottom' ); ?>