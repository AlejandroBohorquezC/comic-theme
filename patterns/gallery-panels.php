<?php
/**
 * Pattern: Gallery Panels
 *
 * @package comic-theme
 */

return array(
	'title'         => esc_html__( 'Gallery Panels', 'comic-theme' ),
	'description'   => esc_html__( 'A comic-style gallery laid out as a grid of caption panels.', 'comic-theme' ),
	'categories'    => array( 'comic-cards', 'comic-effects' ),
	'viewportWidth' => 1300,
	'blockTypes'    => array( 'core/post-content' ),
	'content'       => '<!-- wp:group {"tagName":"section","className":"gallery-panels","layout":{"type":"constrained"}} -->
<section class="wp-block-group gallery-panels">
	<!-- wp:paragraph {"className":"ct-eyebrow","fontSize":"small"} -->
	<p class="ct-eyebrow has-small-font-size">The Gallery</p>
	<!-- /wp:paragraph -->

	<!-- wp:columns {"className":"gallery-panels__grid"} -->
	<div class="wp-block-columns gallery-panels__grid">
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"ct-panel ct-panel--shadow ct-panel--tilt","layout":{"type":"default"}} -->
			<div class="wp-block-group ct-panel ct-panel--shadow ct-panel--tilt">
				<!-- wp:image {"sizeSlug":"large","className":"ct-panel__frame"} -->
				<figure class="wp-block-image ct-panel__frame size-large"><img src="https://placehold.co/800x600" alt="Gallery panel one" /></figure>
				<!-- /wp:image -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"ct-panel ct-panel--shadow ct-panel--tilt","layout":{"type":"default"}} -->
			<div class="wp-block-group ct-panel ct-panel--shadow ct-panel--tilt">
				<!-- wp:image {"sizeSlug":"large","className":"ct-panel__frame"} -->
				<figure class="wp-block-image ct-panel__frame size-large"><img src="https://placehold.co/800x600" alt="Gallery panel two" /></figure>
				<!-- /wp:image -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"ct-panel ct-panel--shadow ct-panel--tilt","layout":{"type":"default"}} -->
			<div class="wp-block-group ct-panel ct-panel--shadow ct-panel--tilt">
				<!-- wp:image {"sizeSlug":"large","className":"ct-panel__frame"} -->
				<figure class="wp-block-image ct-panel__frame size-large"><img src="https://placehold.co/800x600" alt="Gallery panel three" /></figure>
				<!-- /wp:image -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</section>
<!-- /wp:group -->',
);