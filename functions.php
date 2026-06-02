<?php
/**
 *  Boilerplate theme bootstrap.
 *
 *  Loads theme configuration first, then loads each theme subsystem in the
 *  order required by dependent hooks/templates.
 */

if( ! defined( 'ABSPATH' ) ) exit( 'No direct access allowed.' );

if( ! defined( 'BP_CONFIG_SET' ) ) {

    require get_template_directory() . '/config.php';
}

require get_template_directory() . '/lib/wordpress_setup.php';
require get_template_directory() . '/lib/utilities.php';
require get_template_directory() . '/lib/sharing.php';
require get_template_directory() . '/lib/color_mode.php';
require get_template_directory() . '/lib/navbar_special_items.php';
require get_template_directory() . '/lib/js_css_enqueue.php';
require get_template_directory() . '/lib/bootstrap_navwalker.php';
require get_template_directory() . '/lib/bootstrap_loop_pagination.php';
require get_template_directory() . '/lib/image_sizes.php';
require get_template_directory() . '/lib/menus.php';
require get_template_directory() . '/lib/widgets.php';
require get_template_directory() . '/lib/comments.php';
require get_template_directory() . '/lib/breadcrumbs.php';
require get_template_directory() . '/lib/smart_excerpt.php';
