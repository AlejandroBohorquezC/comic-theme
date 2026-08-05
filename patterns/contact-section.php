<?php
/**
 * Pattern: Contact Section
 *
 * @package comic-theme
 */

return array(
	'title'         => esc_html__( 'Contact Section', 'comic-theme' ),
	'description'   => esc_html__( 'A contact area with heading, intro, contact details, hours, and a form-compatible block.', 'comic-theme' ),
	'categories'    => array( 'comic-sections' ),
	'viewportWidth' => 1300,
	'blockTypes'    => array( 'core/post-content' ),
	'content'       => '<!-- wp:group {"tagName":"section","className":"comic-contact","layout":{"type":"constrained"}} -->
<section class="wp-block-group comic-contact">
	<!-- wp:columns {"className":"comic-contact__columns"} -->
	<div class="wp-block-columns comic-contact__columns">
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:paragraph {"className":"ct-eyebrow","fontSize":"small"} -->
			<p class="ct-eyebrow has-small-font-size">Talk To Us</p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":2} -->
			<h2 class="wp-block-heading">Contact The Studio</h2>
			<!-- /wp:heading -->

			<!-- wp:paragraph -->
			<p>Questions, submissions, or press inquiries — drop us a line and we will reply within two working days.</p>
			<!-- /wp:paragraph -->

			<!-- wp:group {"className":"comic-contact__details ct-stack","layout":{"type":"default"}} -->
			<div class="wp-block-group comic-contact__details ct-stack">
				<!-- wp:paragraph -->
				<p><strong>Email:</strong> hello@comictheme.test</p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph -->
				<p><strong>Hours:</strong> Mon–Fri, 9:00–17:00</p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"comic-contact__form ct-panel","layout":{"type":"default"}} -->
			<div class="wp-block-group comic-contact__form ct-panel">
				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading">Send A Message</h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph -->
				<p>Add your form plugin block here, or replace this text.</p>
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