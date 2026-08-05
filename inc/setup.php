<?php
/**
 * Theme setup routines.
 *
 * @package comic-theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'comic_theme_setup' ) ) {
	/**
	 * Sets up theme defaults and registers support for various WordPress features.
	 */
	function comic_theme_setup() {
		load_theme_textdomain( 'comic-theme', get_template_directory() . '/languages' );

		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'align-wide' );
		add_theme_support( 'wp-block-styles' );
		add_theme_support( 'custom-line-height' );
		add_theme_support( 'custom-units' );
		add_theme_support( 'appearance-tools' );
		add_theme_support( 'editor-styles' );

		add_editor_style( 'assets/dist/css/theme.min.css' );
	}
}
add_action( 'after_setup_theme', 'comic_theme_setup' );