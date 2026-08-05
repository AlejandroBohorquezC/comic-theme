<?php
/**
 * Enqueue styles and scripts.
 *
 * @package comic-theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Enqueue theme styles and scripts.
 */
function comic_theme_enqueue_assets() {
	$theme     = wp_get_theme( get_template() );
	$dist_css  = get_template_directory() . '/assets/dist/css/theme.min.css';
	$dist_js   = get_template_directory() . '/assets/dist/js/theme.min.js';

	if ( file_exists( $dist_css ) ) {
		wp_enqueue_style(
			'comic-theme',
			get_template_directory_uri() . '/assets/dist/css/theme.min.css',
			array(),
			( $theme->get( 'Version' ) ? $theme->get( 'Version' ) : COMIC_THEME_VERSION )
		);
	}

	if ( file_exists( $dist_js ) ) {
		wp_enqueue_script(
			'comic-theme',
			get_template_directory_uri() . '/assets/dist/js/theme.min.js',
			array(),
			( $theme->get( 'Version' ) ? $theme->get( 'Version' ) : COMIC_THEME_VERSION ),
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
	}
}
add_action( 'wp_enqueue_scripts', 'comic_theme_enqueue_assets' );