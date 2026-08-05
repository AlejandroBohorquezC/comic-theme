<?php
/**
 * Pattern: Testimonials
 *
 * @package comic-theme
 */

return array(
	'title'         => esc_html__( 'Testimonials', 'comic-theme' ),
	'description'   => esc_html__( 'Reader quotes presented in comic speech bubbles.', 'comic-theme' ),
	'categories'    => array( 'comic-sections' ),
	'viewportWidth' => 1300,
	'blockTypes'    => array( 'core/post-content' ),
	'content'       => '<!-- wp:group {"tagName":"section","className":"comic-testimonials","layout":{"type":"constrained"}} -->
<section class="wp-block-group comic-testimonials">
	<!-- wp:paragraph {"className":"ct-eyebrow","fontSize":"small"} -->
	<p class="ct-eyebrow has-small-font-size">Reader Reviews</p>
	<!-- /wp:paragraph -->

	<!-- wp:heading {"level":2} -->
	<h2 class="wp-block-heading">What Readers Are Saying</h2>
	<!-- /wp:heading -->

	<!-- wp:columns {"className":"comic-testimonials__grid"} -->
	<div class="wp-block-columns comic-testimonials__grid">
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"comic-speech-bubble","layout":{"type":"default"}} -->
			<div class="wp-block-group comic-speech-bubble">
				<!-- wp:paragraph -->
				<p>&ldquo;The boldest redesign I have read this year. Panels and pacing are superb.&rdquo;</p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"className":"comic-testimonials__meta","fontSize":"small"} -->
				<p class="comic-testimonials__meta has-small-font-size">— Mira K.</p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"comic-speech-bubble comic-speech-bubble--secondary","layout":{"type":"default"}} -->
			<div class="wp-block-group comic-speech-bubble comic-speech-bubble--secondary">
				<!-- wp:paragraph -->
				<p>&ldquo;High contrast, sharp dialogue, and a layout that never feels samey.&rdquo;</p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"className":"comic-testimonials__meta","fontSize":"small"} -->
				<p class="comic-testimonials__meta has-small-font-size">— Tariq L.</p>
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