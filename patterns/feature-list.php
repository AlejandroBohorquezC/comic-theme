<?php
/**
 * Pattern: Feature List
 *
 * @package comic-theme
 */

return array(
	'title'         => esc_html__( 'Feature List', 'comic-theme' ),
	'description'   => esc_html__( 'A two-column list of features with badges and short descriptions.', 'comic-theme' ),
	'categories'    => array( 'comic-cards' ),
	'viewportWidth' => 1300,
	'blockTypes'    => array( 'core/post-content' ),
	'content'       => '<!-- wp:group {"tagName":"section","className":"feature-list","layout":{"type":"constrained"}} -->
<section class="wp-block-group feature-list">
	<!-- wp:heading {"level":2} -->
	<h2 class="wp-block-heading">What You Get</h2>
	<!-- /wp:heading -->

	<!-- wp:columns {"className":"feature-list__grid"} -->
	<div class="wp-block-columns feature-list__grid">
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"comic-card ct-stack","layout":{"type":"default"}} -->
			<div class="wp-block-group comic-card ct-stack">
				<!-- wp:paragraph {"className":"comic-badge comic-badge--burst"} -->
				<p class="comic-badge comic-badge--burst">New</p>
				<!-- /wp:paragraph -->
				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading">Weekly Issues</h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph -->
				<p>Fresh comics every single week, delivered to your reading list.</p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"comic-card ct-stack","layout":{"type":"default"}} -->
			<div class="wp-block-group comic-card ct-stack">
				<!-- wp:paragraph {"className":"comic-badge"} -->
				<p class="comic-badge">Pro</p>
				<!-- /wp:paragraph -->
				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading">Offline Reading</h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph -->
				<p>Download issues and read anywhere, even without a connection.</p>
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