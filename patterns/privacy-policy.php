<?php
/**
 * Pattern: Privacy Policy
 *
 * @package comic-theme
 */

return array(
	'title'         => esc_html__( 'Privacy Policy', 'comic-theme' ),
	'description'   => esc_html__( 'Readable privacy policy reading content with eyebrow, headings, and paragraphs.', 'comic-theme' ),
	'categories'    => array( 'comic-sections' ),
	'viewportWidth' => 1300,
	'blockTypes'    => array( 'core/post-content' ),
	'content'       => '<!-- wp:group {"tagName":"section","className":"comic-privacy","layout":{"type":"constrained"}} -->
<section class="wp-block-group comic-privacy">
	<!-- wp:group {"className":"comic-privacy__content","layout":{"type":"constrained"}} -->
	<div class="wp-block-group comic-privacy__content">

		<!-- wp:paragraph {"className":"ct-eyebrow","fontSize":"small"} -->
		<p class="ct-eyebrow has-small-font-size">Your Privacy</p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"level":2} -->
		<h2 class="wp-block-heading">How We Handle Your Data</h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph -->
		<p>This privacy policy explains what Comic Theme collects, why we collect it, and the choices you have. It is written to be readable, not just compliant.</p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"level":3} -->
		<h3 class="wp-block-heading">What We Collect</h3>
		<!-- /wp:heading -->

		<!-- wp:paragraph -->
		<p>We may collect basic information you provide directly, such as your name and email address when you contact us, subscribe, or leave a comment. Like most sites, we also collect limited technical data such as browser type and pages visited.</p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"level":3} -->
		<h3 class="wp-block-heading">How We Use It</h3>
		<!-- /wp:heading -->

		<!-- wp:paragraph -->
		<p>Your information is used to respond to messages, publish comments, and improve the experience of the site. We do not sell your personal data.</p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"level":3} -->
		<h3 class="wp-block-heading">Your Choices</h3>
		<!-- /wp:heading -->

		<!-- wp:paragraph -->
		<p>You can ask us to access, correct, or delete your personal information at any time by using the contact page. Comments you publish remain public, so consider what you share.</p>
		<!-- /wp:paragraph -->

	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->',
);