<?php
/**
 * Block pattern registration.
 *
 * @package comic-theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register patterns from the patterns directory.
 */
function comic_theme_register_patterns() {
	$pattern_dir = get_template_directory() . '/patterns';

	if ( ! is_dir( $pattern_dir ) ) {
		return;
	}

	$files = glob( $pattern_dir . '/*.php' );

	if ( empty( $files ) ) {
		return;
	}

	foreach ( $files as $file ) {
		$pattern = include $file;

		if ( ! is_array( $pattern ) || empty( $pattern['title'] ) ) {
			continue;
		}

		// Derive a theme-scoped slug from the filename (e.g. `hero-comic.php`).
		$slug = ! empty( $pattern['slug'] )
			? $pattern['slug']
			: 'comic-theme/' . str_replace( '.php', '', basename( $file ) );

		unset( $pattern['slug'] );

		$pattern['file'] = $file;

		register_block_pattern( $slug, $pattern );
	}
}
add_action( 'init', 'comic_theme_register_patterns' );