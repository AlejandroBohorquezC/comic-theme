<?php
/**
 * Pattern: About Section
 *
 * @package comic-theme
 */

return array(
	'title'         => esc_html__( 'About Section', 'comic-theme' ),
	'description'   => esc_html__( 'A split layout introducing the studio with an image and narrative copy.', 'comic-theme' ),
	'categories'    => array( 'comic-sections' ),
	'viewportWidth' => 1300,
	'blockTypes'    => array( 'core/post-content' ),
	'content'       => '<!-- wp:group {"tagName":"section","className":"comic-about","layout":{"type":"constrained"}} -->
<section class="wp-block-group comic-about">
	<!-- wp:columns {"className":"comic-about__columns"} -->
	<div class="wp-block-columns comic-about__columns">
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"ct-panel ct-panel--shadow","layout":{"type":"default"}} -->
			<div class="wp-block-group ct-panel ct-panel--shadow">
				<!-- wp:image {"sizeSlug":"large","className":"comic-about__image"} -->
				<figure class="wp-block-image comic-about__image size-large"><img src="https://placehold.co/800x800" alt="The studio behind the comics" /></figure>
				<!-- /wp:image -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:paragraph {"className":"ct-eyebrow","fontSize":"small"} -->
			<p class="ct-eyebrow has-small-font-size">Who We Are</p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":2} -->
			<h2 class="wp-block-heading">Ink, Panels &amp; Stories</h2>
			<!-- /wp:heading -->

			<!-- wp:paragraph -->
			<p>We are a small studio making bold, hand-drawn stories with a modern block-theme twist. Every page balances expressive art with clean structure.</p>
			<!-- /wp:paragraph -->

			<!-- wp:buttons -->
			<div class="wp-block-buttons">
				<!-- wp:button {"className":"comic-button comic-button--secondary"} -->
<div class="wp-block-button comic-button comic-button--secondary"><a class="wp-block-button__link wp-element-button">Our Story</a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</section>
<!-- /wp:group -->',
);