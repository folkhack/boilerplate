<?php

    $header_image_url = '';
    $header_style     = '';
    $header_classes   = [];
    $featured_src     = '';
    $featured_focus   = '';
    $blog_description = '';
    $disable_images   = false;
    $disable_desc     = false;
    $is_home_header   = is_front_page();

    if( BP_HEADER_ENABLED ) {

        $header_classes[] = 'bp_header';
        $header_classes[] = $is_home_header ? 'bp_header_home' : 'bp_header_inner';

        if( is_front_page() ) {

            $header_classes[] = 'bp_header_front_page';

        } elseif( is_home() ) {

            $header_classes[] = 'bp_header_blog';

        } elseif( is_single() ) {

            $header_classes[] = 'bp_header_single';

        } elseif( is_page() ) {

            $header_classes[] = 'bp_header_page';

        } elseif( is_archive() ) {

            $header_classes[] = 'bp_header_archive';

        } elseif( is_search() ) {

            $header_classes[] = 'bp_header_search';

        } elseif( is_404() ) {

            $header_classes[] = 'bp_header_404';
        }

        $header_height_desktop = $is_home_header ?
            BP_HEADER_HOME_MIN_HEIGHT_DESKTOP :
            BP_HEADER_INNER_MIN_HEIGHT_DESKTOP;

        $header_height_responsive_2 = $is_home_header ?
            BP_HEADER_HOME_MIN_HEIGHT_RESPONSIVE_2 :
            BP_HEADER_INNER_MIN_HEIGHT_RESPONSIVE_2;

        $header_style .= '--bp-header-min-height-desktop: ' . esc_attr( $header_height_desktop ) . '; ';
        $header_style .= '--bp-header-min-height-responsive-2: ' . esc_attr( $header_height_responsive_2 ) . '; ';
    }

    if( BP_HEADER_ENABLED && BP_HEADER_POST_FEATURED_IMAGE_ENABLED && is_single() && ! is_attachment() && has_post_thumbnail() ) {

        $featured_src     = wp_get_attachment_image_src( get_post_thumbnail_id( $post->ID ), 'header-image', false );
        $header_image_url = esc_url( $featured_src[0] );

        // Grab the "featured_image_focus" custom property and apply if needed
        $featured_focus = get_metadata( 'post', $post->ID, 'featured_img_bg_position' );
        $featured_focus = isset( $featured_focus[0] ) && ! empty( $featured_focus[0] ) ? 'background-position: ' . $featured_focus[0] . '; ' : '';
    }

    if( BP_HEADER_ENABLED && BP_HEADER_IMAGES_ENABLED && empty( $header_image_url ) ) {

        $header_image_data = get_theme_mod( 'header_image_data' );
        $header_is_random  = is_random_header_image();
        $header_image_id   = null;

        if( $header_is_random ) {

            $header_image_id = attachment_url_to_postid( get_header_image() );
        }

        if( is_object( $header_image_data ) && isset( $header_image_data->attachment_id ) ) {

            $header_image_id = $header_image_data->attachment_id;
        }

        if( is_array( $header_image_data ) && isset( $header_image_data['attachment_id'] ) ) {

            $header_image_id = $header_image_data['attachment_id'];
        }

        $header_image_url = $header_image_id ?
            wp_get_attachment_image_url( $header_image_id, 'header-image', false ) :
            get_stylesheet_directory_uri() . '/dist/img/header.jpg';
    }

    if( BP_HEADER_ENABLED && ! empty( $header_image_url ) ) {

        $featured_src      = 'background-image: url( ' . esc_url( $header_image_url ) . ' ); ';
        $header_style      = $featured_src . $featured_focus . $header_style;
        $header_classes[]  = 'cover';
        $header_classes[]  = 'full';
        $header_classes[]  = 'lazy';
    }

    // Grab the blog description
    if( BP_HEADER_ENABLED && is_front_page() ) {

        $blog_description = get_bloginfo( 'description', 'display' );
        $blog_description = $blog_description ? esc_html( $blog_description ) : '';
        $header_classes   = array_merge( $header_classes, [ 'cover', 'full' ] );
    }

    // If header is disabled on subpages and on subpages remove all classes and manual disable
    //    image/filter/description support
    if( BP_HEADER_ON_SUB_PAGES_ENABLED === false && ( ! is_front_page() ) ) {

        $header_style   = '';
        $header_classes = [];
        $disable_images = true;
        $disable_desc   = true;
    }

    $header_class = implode( ' ', array_unique( array_filter( $header_classes ) ) );
?>

<?php do_action( 'bp_header_before' ); ?>

<header class="<?php echo esc_attr( $header_class ); ?>" style="<?php echo esc_attr( $header_style ); ?>">

    <?php do_action( 'bp_header_inside_prepend' ); ?>

    <?php if( BP_HEADER_ENABLED ): ?>

        <?php if( BP_HEADER_IMAGES_ENABLED && ! $disable_images ): ?>

            <div class="filter"></div>

        <?php endif; ?>

        <?php if( BP_HEADER_DESCRIPTION_ENABLED && ! $disable_desc && ! empty( $blog_description ) ): ?>

            <div class="description" style="color : #<?php echo esc_attr( get_header_textcolor() ); ?>;">

                <?php do_action( 'bp_header_description_prepend' ); ?>

                <?php echo $blog_description; ?>

                <?php do_action( 'bp_header_description_append' ); ?>

            </div>

        <?php endif; ?>

    <?php endif; ?>

    <?php do_action( 'bp_header_inside_append' ); ?>

</header>

<?php do_action( 'bp_header_after' ); ?>
