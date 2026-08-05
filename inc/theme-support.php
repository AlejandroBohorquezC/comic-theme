<?php
/**
 * Additional theme support declarations.
 *
 * @package comic-theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register navigation menus.
 */
function comic_theme_register_menus() {
	register_nav_menus(
		array(
			'primary'  => __( 'Primary Menu', 'comic-theme' ),
			'footer'   => __( 'Footer Menu', 'comic-theme' ),
			'social'   => __( 'Social Menu', 'comic-theme' ),
		)
	);
}
add_action( 'after_setup_theme', 'comic_theme_register_menus' );

/**
 * Register block pattern categories.
 */
function comic_theme_register_pattern_categories() {
	register_block_pattern_category(
		'comic-hero',
		array(
			'label'       => __( 'Comic Hero', 'comic-theme' ),
			'description' => __( 'Hero sections for Comic Theme.', 'comic-theme' ),
		)
	);
	register_block_pattern_category(
		'comic-sections',
		array(
			'label'       => __( 'Comic Sections', 'comic-theme' ),
			'description' => __( 'Modular sections for Comic Theme.', 'comic-theme' ),
		)
	);
	register_block_pattern_category(
		'comic-cards',
		array(
			'label'       => __( 'Comic Cards', 'comic-theme' ),
			'description' => __( 'Card layouts for Comic Theme.', 'comic-theme' ),
		)
	);
	register_block_pattern_category(
		'comic-effects',
		array(
			'label'       => __( 'Comic Effects', 'comic-theme' ),
			'description' => __( 'Decorative comic effects.', 'comic-theme' ),
		)
	);
}
add_action( 'init', 'comic_theme_register_pattern_categories' );

/**
 * Define block styles registered by the theme.
 */
function comic_theme_register_block_styles() {
	$styles = array(
		'core/button' => array(
			'comic-impact'  => __( 'Impact', 'comic-theme' ),
			'comic-outline' => __( 'Outline', 'comic-theme' ),
		),
		'core/heading' => array(
			'comic-burst' => __( 'Comic Burst', 'comic-theme' ),
		),
	);

	foreach ( $styles as $block => $block_styles ) {
		foreach ( $block_styles as $name => $label ) {
			register_block_style( $block, array(
				'name'  => $name,
				'label' => $label,
			) );
		}
	}
}
add_action( 'init', 'comic_theme_register_block_styles' );