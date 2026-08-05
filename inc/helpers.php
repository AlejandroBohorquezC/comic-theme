<?php
/**
 * Shared helper functions.
 *
 * @package comic-theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Get the current theme version.
 *
 * @return string
 */
function comic_theme_version() {
	$theme = wp_get_theme( get_template() );

	return $theme->get( 'Version' ) ? $theme->get( 'Version' ) : COMIC_THEME_VERSION;
}

/**
 * Print a sanitized attribute value.
 *
 * @param string $value Raw value.
 */
function comic_theme_attr( $value ) {
	echo esc_attr( $value );
}