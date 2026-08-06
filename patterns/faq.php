<?php
/**
 * Pattern: FAQ
 *
 * @package comic-theme
 */

return array(
	'title'         => esc_html__( 'FAQ', 'comic-theme' ),
	'description'   => esc_html__( 'Frequently asked questions in a comic-styled accordion.', 'comic-theme' ),
	'categories'    => array( 'comic-sections' ),
	'viewportWidth' => 1000,
	'blockTypes'    => array( 'core/post-content' ),
	'content'       => '<!-- wp:group {"tagName":"section","className":"comic-faq","layout":{"type":"constrained"}} -->
<section class="wp-block-group comic-faq">
	<!-- wp:paragraph {"className":"ct-eyebrow","fontSize":"small"} -->
	<p class="ct-eyebrow has-small-font-size">Good to Know</p>
	<!-- /wp:paragraph -->

	<!-- wp:heading {"level":2} -->
	<h2 class="wp-block-heading">Frequently Asked Questions</h2>
	<!-- /wp:heading -->

	<!-- wp:group {"className":"comic-accordion","layout":{"type":"default"}} -->
	<div class="wp-block-group comic-accordion">
		<!-- wp:group {"className":"comic-accordion__item","layout":{"type":"default"}} -->
		<div class="wp-block-group comic-accordion__item">
			<!-- wp:heading {"level":3,"className":"comic-accordion__header"} -->
			<h3 class="wp-block-heading comic-accordion__header">
				<!-- wp:html -->
				<button class="comic-accordion__button" type="button" data-bs-toggle="collapse" data-bs-target="#faq-1" aria-expanded="false" aria-controls="faq-1">How often is new content released?<span class="comic-accordion__icon"></span></button>
				<!-- /wp:html -->
			</h3>
			<!-- /wp:heading -->
			<!-- wp:group {"anchor":"faq-1","className":"collapse","metadata":{"name":"FAQ 1 Content"},"layout":{"type":"default"}} -->
			<div class="wp-block-group collapse" id="faq-1">
				<!-- wp:paragraph {"className":"comic-accordion__content"} -->
				<p class="comic-accordion__content">New issues drop every Friday, with occasional bonus shorts between main releases.</p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"comic-accordion__item","layout":{"type":"default"}} -->
		<div class="wp-block-group comic-accordion__item">
			<!-- wp:heading {"level":3,"className":"comic-accordion__header"} -->
			<h3 class="wp-block-heading comic-accordion__header">
				<!-- wp:html -->
				<button class="comic-accordion__button" type="button" data-bs-toggle="collapse" data-bs-target="#faq-2" aria-expanded="false" aria-controls="faq-2">Can I read offline?<span class="comic-accordion__icon"></span></button>
				<!-- /wp:html -->
			</h3>
			<!-- /wp:heading -->
			<!-- wp:group {"anchor":"faq-2","className":"collapse","metadata":{"name":"FAQ 2 Content"},"layout":{"type":"default"}} -->
			<div class="wp-block-group collapse" id="faq-2">
				<!-- wp:paragraph {"className":"comic-accordion__content"} -->
				<p class="comic-accordion__content">Yes. Subscribers can download issues for offline reading on mobile and tablet.</p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"comic-accordion__item","layout":{"type":"default"}} -->
		<div class="wp-block-group comic-accordion__item">
			<!-- wp:heading {"level":3,"className":"comic-accordion__header"} -->
			<h3 class="wp-block-heading comic-accordion__header">
				<!-- wp:html -->
				<button class="comic-accordion__button" type="button" data-bs-toggle="collapse" data-bs-target="#faq-3" aria-expanded="false" aria-controls="faq-3">How do I cancel?<span class="comic-accordion__icon"></span></button>
				<!-- /wp:html -->
			</h3>
			<!-- /wp:heading -->
			<!-- wp:group {"anchor":"faq-3","className":"collapse","metadata":{"name":"FAQ 3 Content"},"layout":{"type":"default"}} -->
			<div class="wp-block-group collapse" id="faq-3">
				<!-- wp:paragraph {"className":"comic-accordion__content"} -->
				<p class="comic-accordion__content">Cancellation takes one click from your account settings and takes effect at the end of the billing cycle.</p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->',
);