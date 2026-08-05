<?php
/**
 * Pattern: Impact Banner
 *
 * @package comic-theme
 */

return array(
	'title'         => esc_html__( 'Impact Banner', 'comic-theme' ),
	'description'   => esc_html__( 'A high-contrast action strip with an onomatopoeia accent and call to action.', 'comic-theme' ),
	'categories'    => array( 'comic-hero', 'comic-sections' ),
	'viewportWidth' => 1300,
	'blockTypes'    => array( 'core/post-content' ),
	'content'       => '<!-- wp:group {"tagName":"div","className":"comic-section comic-section--plain","layout":{"type":"default"}} -->
<div class="wp-block-group comic-section comic-section--plain">
	<!-- wp:group {"className":"comic-section__content","layout":{"type":"default"}} -->
	<div class="wp-block-group comic-section__content">
	<!-- wp:group {"tagName":"section","className":"comic-banner comic-banner--primary comic-banner--split ct-panel ct-panel--shadow","layout":{"type":"default"}} -->
	<section class="wp-block-group comic-banner comic-banner--primary comic-banner--split ct-panel ct-panel--shadow">
	<!-- wp:paragraph {"className":"ct-onomatopoeia"} -->
	<p class="ct-onomatopoeia">Pow!</p>
	<!-- /wp:paragraph -->

	<!-- wp:group {"className":"comic-banner__content","layout":{"type":"default"}} -->
	<div class="wp-block-group comic-banner__content">
		<!-- wp:heading {"level":2} -->
		<h2 class="wp-block-heading">Big News Hits Hard</h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"className":"comic-banner__text"} -->
		<p class="comic-banner__text">Season one is complete. Pick up where you left off or jump straight into the action.</p>
		<!-- /wp:paragraph -->

		<!-- wp:buttons {"className":"comic-banner__actions"} -->
		<div class="wp-block-buttons comic-banner__actions">
			<!-- wp:button {"className":"comic-button comic-button--outline"} -->
			<div class="wp-block-button"><a class="wp-block-button__link wp-element-button comic-button comic-button--outline">Read the Story</a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->
	</section>
	<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->',
);