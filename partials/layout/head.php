<head>

<?php do_action( 'bp_head_prepend' ); ?>

<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

<?php

    $bp_open_sans_font_uri = get_template_directory_uri() . '/dist/font/open_sans/';
?>

<link rel="preload" href="<?php echo esc_url( $bp_open_sans_font_uri . 'opensans.woff2' ); ?>" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="<?php echo esc_url( $bp_open_sans_font_uri . 'opensanssemibold.woff2' ); ?>" as="font" type="font/woff2" crossorigin>

<?php

    if( function_exists( 'bp_color_mode_head_script' ) ) {

        bp_color_mode_head_script();
    }
?>

<script>
    document.documentElement.style.scrollBehavior = 'auto';
</script>

<?php

    wp_head();
?>

<?php do_action( 'bp_head_append' ); ?>

</head>
