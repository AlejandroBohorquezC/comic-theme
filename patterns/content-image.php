<?php
/**
 * Pattern: Content + Image
 *
 * @package comic-theme
 */

return array(
	'title'         => esc_html__( 'Content + Image', 'comic-theme' ),
	'description'   => esc_html__( 'A flexible content block with text beside an image, framed as a comic panel.', 'comic-theme' ),
	'categories'    => array( 'comic-sections' ),
	'viewportWidth' => 1300,
	'blockTypes'    => array( 'core/post-content' ),
	'content'       => '<!-- wp:group {"tagName":"section","className":"content-image","layout":{"type":"constrained"}} -->
<section class="wp-block-group content-image">
	<!-- wp:columns {"className":"content-image__columns"} -->
	<div class="wp-block-columns content-image__columns">
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:heading {"level":2} -->
			<h2 class="wp-block-heading">A Closer Look</h2>
			<!-- /wp:heading -->
			<!-- wp:paragraph -->
			<p>Pair supporting copy with a striking image. This layout keeps the text readable and the visual framed like a printed panel.</p>
			<!-- /wp:paragraph -->
			<!-- wp:buttons -->
			<div class="wp-block-buttons">
				<!-- wp:button {"className":"comic-button comic-button--tertiary"} -->
<div class="wp-block-button comic-button comic-button--tertiary"><a class="wp-block-button__link wp-element-button">See More</a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"ct-panel ct-panel--shadow","layout":{"type":"default"}} -->
			<div class="wp-block-group ct-panel ct-panel--shadow">
				<!-- wp:image {"sizeSlug":"large","className":"ct-panel__frame"} -->
				<figure class="wp-block-image ct-panel__frame size-large"><img src="https://placehold.co/800x1000" alt="A closer look at the artwork" /></figure>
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