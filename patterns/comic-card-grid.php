<?php
/**
 * Pattern: Comic Card Grid
 *
 * @package comic-theme
 */

return array(
	'title'         => esc_html__( 'Comic Card Grid', 'comic-theme' ),
	'description'   => esc_html__( 'A three-column grid of comic-styled cards for features or content highlights.', 'comic-theme' ),
	'categories'    => array( 'comic-cards' ),
	'viewportWidth' => 1300,
	'blockTypes'    => array( 'core/post-content' ),
	'content'       => '<!-- wp:group {"tagName":"section","className":"comic-card-grid","layout":{"type":"constrained"}} -->
<section class="wp-block-group comic-card-grid">
	<!-- wp:group {"className":"comic-card-grid__header","layout":{"type":"default"}} -->
	<div class="wp-block-group comic-card-grid__header">
		<!-- wp:paragraph {"className":"ct-eyebrow","fontSize":"small"} -->
		<p class="ct-eyebrow has-small-font-size">Featured Features</p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"level":2} -->
		<h2 class="wp-block-heading">Pick Your Panel</h2>
		<!-- /wp:heading -->
	</div>
	<!-- /wp:group -->

	<!-- wp:columns {"className":"comic-card-grid__columns"} -->
	<div class="wp-block-columns comic-card-grid__columns">
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"comic-card comic-card--featured","layout":{"type":"default"}} -->
			<div class="wp-block-group comic-card comic-card--featured">
				<!-- wp:image {"sizeSlug":"large","className":"comic-card__image comic-card__image--fill"} -->
				<figure class="wp-block-image comic-card__image comic-card__image--fill size-large"><img src="https://placehold.co/800x450" alt="" /></figure>
				<!-- /wp:image -->
				<!-- wp:heading {"level":3,"className":"comic-card__title"} -->
				<h3 class="wp-block-heading comic-card__title">The Feature Story</h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"className":"comic-card__body"} -->
				<p class="comic-card__body">A longer featured card that leads the grid and carries the main story.</p>
				<!-- /wp:paragraph -->
				<!-- wp:buttons {"className":"comic-card__action"} -->
				<div class="wp-block-buttons comic-card__action">
					<!-- wp:button {"className":"comic-button"} -->
<div class="wp-block-button comic-button"><a class="wp-block-button__link wp-element-button">Read More</a></div>
					<!-- /wp:button -->
				</div>
				<!-- /wp:buttons -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"comic-card","layout":{"type":"default"}} -->
			<div class="wp-block-group comic-card">
				<!-- wp:heading {"level":3,"className":"comic-card__title"} -->
				<h3 class="wp-block-heading comic-card__title">Issue #02</h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"className":"comic-card__body"} -->
				<p class="comic-card__body">The plot thickens with new rivals and unexpected allies.</p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"comic-card comic-card--secondary","layout":{"type":"default"}} -->
			<div class="wp-block-group comic-card comic-card--secondary">
				<!-- wp:heading {"level":3,"className":"comic-card__title"} -->
				<h3 class="wp-block-heading comic-card__title">Bonus Shorts</h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"className":"comic-card__body"} -->
				<p class="comic-card__body">Quick one-pagers for the morning commute.</p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</section>
<!-- /wp:group -->',
);