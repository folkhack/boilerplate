<?php do_action( 'bp_navbar_before' ); ?>

<nav id="main_nav" class="navbar <?php echo BP_NAVBAR_CLASSES; ?>" role="navigation">

    <?php /* Optional Bootstrap 5 container wrap if non-full-width nav desired */ ?>
    <?php if( BP_NAVBAR_INNER_BS5_CONTAINER_ENABLED ): ?>

        <div class="container">

    <?php endif; ?>

    <?php if( BP_NAVBAR_BRAND_IMAGE_ENABLED || BP_NAVBAR_BRAND_TEXT_ENABLED ): ?>

        <a class="navbar-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">

            <?php do_action( 'bp_navbar_brand_prepend' ); ?>

            <?php if( BP_NAVBAR_BRAND_IMAGE_ENABLED ): ?>

                <?php if( BP_NAVBAR_BRAND_IMAGE_H1_ENABLED ): ?>

                    <h1 class="logo">

                <?php endif; ?>

                    <?php echo bp_get_brand_logo_img( 'logo' ); ?>

                <?php if( BP_NAVBAR_BRAND_IMAGE_H1_ENABLED ): ?>

                    </h1>

                <?php endif; ?>

            <?php endif; ?>

            <?php if( BP_NAVBAR_BRAND_TEXT_ENABLED ): ?>

                <?php if( BP_NAVBAR_BRAND_TEXT_H1_ENABLED ): ?>

                    <h1 class="text"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></h1>

                <?php else: ?>

                    <span class="text"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></span>

                <?php endif; ?>

            <?php endif; ?>

            <?php do_action( 'bp_navbar_brand_append' ); ?>

        </a>

    <?php endif; ?>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#bp_navbar" aria-controls="bp_navbar" aria-expanded="false" aria-label="<?php echo esc_attr__( 'Toggle navigation', BP_TEXT_DOMAIN ); ?>">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-between" id="bp_navbar">

        <?php

            do_action( 'bp_navbar_collapse_prepend' );

            if( BP_NAVBAR_LEFT_MENU_ENABLED ) {

                wp_nav_menu([
                    'theme_location'  => 'bp-navbar-left',
                    'depth'           => BP_NAVBAR_DROPDOWNS_ENABLED ? 2 : 1,
                    'container'       => '',
                    'menu_class'      => 'navbar-nav me-auto',
                    'fallback_cb'     => 'WP_Bootstrap_Navwalker::fallback',
                    'walker'          => new WP_Bootstrap_Navwalker(),
                    'items_wrap'      => '<ul id="%1$s" class="%2$s">%3$s</ul>'
                ]);
            }

            if( BP_NAVBAR_RIGHT_MENU_ENABLED ) {

                wp_nav_menu([
                    'theme_location'  => 'bp-navbar-right',
                    'depth'           => BP_NAVBAR_DROPDOWNS_ENABLED ? 2 : 1,
                    'container'       => '',
                    'menu_class'      => 'navbar-nav ms-auto',
                    'fallback_cb'     => 'WP_Bootstrap_Navwalker::fallback',
                    'walker'          => new WP_Bootstrap_Navwalker(),
                    'items_wrap'      => '<ul id="%1$s" class="%2$s">%3$s</ul>'
                ]);
            }

            // Navbar search is admin-placeable via special menu items.
            // Add a Custom Link with #bp-navbar-search or #bp-navbar-search-with-text.
            // BP_NAVBAR_SEARCH_ENABLED keeps legacy appended search support available
            // when no admin-placeable search item has already rendered.
            if(
                defined( 'BP_NAVBAR_SEARCH_ENABLED' )
                && BP_NAVBAR_SEARCH_ENABLED
                && function_exists( 'bp_navbar_search_form' )
                && ( ! function_exists( 'bp_navbar_special_search_item_found' ) || ! bp_navbar_special_search_item_found() )
            ) {

                echo bp_navbar_search_form();
            }

            do_action( 'bp_navbar_collapse_append' );
        ?>
    </div>

    <?php if( BP_NAVBAR_INNER_BS5_CONTAINER_ENABLED ): ?>

        </div>

    <?php endif; ?>

</nav>

<?php do_action( 'bp_navbar_after' ); ?>
