<?php
/**
 * Pattern: Statistics
 *
 * @package comic-theme
 */

return array(
	'title'         => esc_html__( 'Statistics', 'comic-theme' ),
	'description'   => esc_html__( 'A row of standout numbers presented as comic stat blocks.', 'comic-theme' ),
	'categories'    => array( 'comic-sections' ),
	'viewportWidth' => 1300,
	'blockTypes'    => array( 'core/post-content' ),
	'content'       => '<!-- wp:group {"tagName":"section","className":"comic-stats","layout":{"type":"constrained"}} -->
<section class="wp-block-group comic-stats">
	<!-- wp:group {"className":"comic-stats__header","layout":{"type":"default"}} -->
	<div class="wp-block-group comic-stats__header">
		<!-- wp:heading {"level":2} -->
		<h2 class="wp-block-heading">By The Numbers</h2>
		<!-- /wp:heading -->
	</div>
	<!-- /wp:group -->

	<!-- wp:columns {"className":"comic-stats__grid"} -->
	<div class="wp-block-columns comic-stats__grid">
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"comic-stat","layout":{"type":"default"}} -->
			<div class="wp-block-group comic-stat">
				<!-- wp:paragraph {"className":"comic-stat__value"} -->
				<p class="comic-stat__value">120+</p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"className":"comic-stat__label"} -->
				<p class="comic-stat__label">Issues Released</p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"comic-stat","layout":{"type":"default"}} -->
			<div class="wp-block-group comic-stat">
				<!-- wp:paragraph {"className":"comic-stat__value"} -->
				<p class="comic-stat__value">48</p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"className":"comic-stat__label"} -->
				<p class="comic-stat__label">Creative Studios</p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"comic-stat","layout":{"type":"default"}} -->
			<div class="wp-block-group comic-stat">
				<!-- wp:paragraph {"className":"comic-stat__value"} -->
				<p class="comic-stat__value">2M</p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"className":"comic-stat__label"} -->
				<p class="comic-stat__label">Readers Monthly</p>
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