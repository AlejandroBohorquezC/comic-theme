<?php
/**
 * Pattern: Comic Hero
 *
 * @package comic-theme
 */

return array(
	'title'         => esc_html__( 'Comic Hero', 'comic-theme' ),
	'description'   => esc_html__( 'A bold landing hero with eyebrow, heading, description, optional image, and call-to-action buttons.', 'comic-theme' ),
	'categories'    => array( 'comic-hero' ),
	'viewportWidth' => 1300,
	'blockTypes'    => array( 'core/post-content' ),
	'content'       => '<!-- wp:group {"tagName":"section","className":"comic-hero comic-section comic-section--burst comic-section--speed-lines","layout":{"type":"default"}} -->
<section class="wp-block-group comic-hero comic-section comic-section--burst comic-section--speed-lines">
	<!-- wp:group {"className":"comic-section__content","layout":{"type":"default"}} -->
	<div class="wp-block-group comic-section__content">
	<!-- wp:group {"className":"comic-hero__grid","layout":{"type":"default"}} -->
	<div class="wp-block-group comic-hero__grid">
		<!-- wp:group {"className":"comic-hero__content","layout":{"type":"default"}} -->
		<div class="wp-block-group comic-hero__content">
			<!-- wp:paragraph {"className":"ct-eyebrow","fontSize":"small"} -->
			<p class="ct-eyebrow has-small-font-size">New Releases Weekly</p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":1,"className":"comic-hero__title"} -->
			<h1 class="wp-block-heading comic-hero__title">Step Into Your Next Adventure</h1>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"className":"comic-hero__description","fontSize":"large"} -->
			<p class="comic-hero__description has-large-font-size">Bold stories, sharp panels, and a classic comic spirit — all in one place.</p>
			<!-- /wp:paragraph -->

			<!-- wp:buttons {"className":"comic-hero__actions"} -->
			<div class="wp-block-buttons comic-hero__actions">
				<!-- wp:button {"className":"comic-button comic-button--impact"} -->
<div class="wp-block-button comic-button comic-button--impact"><a class="wp-block-button__link wp-element-button">Start Reading</a></div>
				<!-- /wp:button -->

				<!-- wp:button {"className":"comic-button comic-button--outline"} -->
<div class="wp-block-button comic-button comic-button--outline"><a class="wp-block-button__link wp-element-button">Learn More</a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"comic-hero__visual ct-panel","layout":{"type":"default"}} -->
		<div class="wp-block-group comic-hero__visual ct-panel">
			<!-- wp:image {"sizeSlug":"large","className":"comic-hero__image"} -->
			<figure class="wp-block-image comic-hero__image size-large"><img src="https://placehold.co/1200x900" alt="Featured comic cover art" /></figure>
			<!-- /wp:image -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->',
);