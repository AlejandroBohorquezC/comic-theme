<?php
/**
 * Pattern: Call to Action
 *
 * @package comic-theme
 */

return array(
	'title'         => esc_html__( 'Call to Action', 'comic-theme' ),
	'description'   => esc_html__( 'A centered, full-width call to action with a strong headline and buttons.', 'comic-theme' ),
	'categories'    => array( 'comic-hero', 'comic-sections' ),
	'viewportWidth' => 1300,
	'blockTypes'    => array( 'core/post-content' ),
	'content'       => '<!-- wp:group {"tagName":"div","className":"comic-section comic-section--muted","layout":{"type":"default"}} -->
<div class="wp-block-group comic-section comic-section--muted">
	<!-- wp:group {"className":"comic-section__content","layout":{"type":"default"}} -->
	<div class="wp-block-group comic-section__content">
	<!-- wp:group {"tagName":"section","className":"comic-cta ct-panel ct-panel--shadow","layout":{"type":"default"}} -->
	<section class="wp-block-group comic-cta ct-panel ct-panel--shadow">
	<!-- wp:group {"className":"comic-cta__inner comic-banner--secondary","layout":{"type":"default"}} -->
	<div class="wp-block-group comic-cta__inner comic-banner--secondary">
		<!-- wp:heading {"textAlign":"center","level":2} -->
		<h2 class="wp-block-heading has-text-align-center">Ready To Jump In?</h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"align":"center"} -->
		<p class="has-text-align-center">Join thousands of readers building a new comic universe, panel by panel.</p>
		<!-- /wp:paragraph -->

		<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"},"className":"comic-cta__actions"} -->
		<div class="wp-block-buttons comic-cta__actions">
			<!-- wp:button {"className":"comic-button comic-button--impact"} -->
			<div class="wp-block-button"><a class="wp-block-button__link wp-element-button comic-button comic-button--impact">Get Started Free</a></div>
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