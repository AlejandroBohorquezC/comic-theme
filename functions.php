<?php
/**
 * Comic Theme functions and definitions.
 *
 * @package comic-theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'COMIC_THEME_VERSION', '0.1.0' );

require get_template_directory() . '/inc/setup.php';
require get_template_directory() . '/inc/theme-support.php';
require get_template_directory() . '/inc/enqueue.php';
require get_template_directory() . '/inc/patterns.php';
require get_template_directory() . '/inc/helpers.php';