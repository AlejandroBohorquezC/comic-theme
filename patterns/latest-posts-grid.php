<?php
/**
 * Pattern: Latest Posts Grid
 *
 * @package comic-theme
 */

return array(
	'title'         => esc_html__( 'Latest Posts Grid', 'comic-theme' ),
	'description'   => esc_html__( 'A dynamic grid of the latest posts using the native WordPress query loop.', 'comic-theme' ),
	'categories'    => array( 'comic-cards' ),
	'viewportWidth' => 1300,
	'blockTypes'    => array( 'core/query' ),
	'content'       => '<!-- wp:group {"tagName":"section","className":"latest-posts-grid comic-section comic-section--tertiary","layout":{"type":"default"}} -->
<section class="wp-block-group latest-posts-grid comic-section comic-section--tertiary">
	<!-- wp:group {"className":"comic-section__content comic-section__content--framed","layout":{"type":"default"}} -->
	<div class="wp-block-group comic-section__content comic-section__content--framed">
	<!-- wp:group {"className":"latest-posts-grid__header","layout":{"type":"default"}} -->
	<div class="wp-block-group latest-posts-grid__header">
		<!-- wp:paragraph {"className":"ct-eyebrow","fontSize":"small"} -->
		<p class="ct-eyebrow has-small-font-size">Fresh Off The Press</p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"level":2} -->
		<h2 class="wp-block-heading">Latest Posts</h2>
		<!-- /wp:heading -->
	</div>
	<!-- /wp:group -->

	<!-- wp:query {"queryId":1,"query":{"perPage":6,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false},"className":"latest-posts-grid__query"} -->
	<div class="wp-block-query latest-posts-grid__query">
		<!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} -->
			<!-- wp:group {"className":"comic-card","layout":{"type":"default"}} -->
			<div class="wp-block-group comic-card">
				<!-- wp:post-featured-image {"isLink":true,"className":"comic-card__image comic-card__image--fill"} /-->
				<!-- wp:post-title {"level":3,"isLink":true,"className":"comic-card__title"} /-->
				<!-- wp:post-excerpt {"moreText":"","className":"comic-card__body"} /-->
				<!-- wp:post-date {"format":"M j, Y","fontSize":"small","className":"comic-card__date"} /-->
			</div>
			<!-- /wp:group -->
		<!-- /wp:post-template -->

		<!-- wp:query-pagination {"layout":{"type":"flex","justifyContent":"center"}} -->
		<!-- wp:query-pagination-previous /-->
		<!-- wp:query-pagination-numbers /-->
		<!-- wp:query-pagination-next /-->
		<!-- /wp:query-pagination -->

		<!-- wp:query-no-results -->
		<!-- wp:paragraph -->
		<p>No posts found. Check back soon.</p>
		<!-- /wp:paragraph -->
		<!-- /wp:query-no-results -->
	</div>
	<!-- /wp:query -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->',
);