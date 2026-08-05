<?php
/**
 * Pattern: Latest Posts Featured
 *
 * @package comic-theme
 */

return array(
	'title'         => esc_html__( 'Latest Posts Featured', 'comic-theme' ),
	'description'   => esc_html__( 'A featured-first dynamic listing with the newest post highlighted in a large panel.', 'comic-theme' ),
	'categories'    => array( 'comic-cards' ),
	'viewportWidth' => 1300,
	'blockTypes'    => array( 'core/query' ),
	'content'       => '<!-- wp:group {"tagName":"section","className":"latest-posts-featured","layout":{"type":"constrained"}} -->
<section class="wp-block-group latest-posts-featured">
	<!-- wp:paragraph {"className":"ct-eyebrow","fontSize":"small"} -->
	<p class="ct-eyebrow has-small-font-size">Main Feature</p>
	<!-- /wp:paragraph -->

	<!-- wp:query {"queryId":2,"query":{"perPage":1,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false},"className":"latest-posts-featured__query"} -->
	<div class="wp-block-query latest-posts-featured__query">
		<!-- wp:post-template -->
			<!-- wp:group {"className":"comic-banner comic-banner--split comic-cards ct-panel ct-panel--shadow","layout":{"type":"default"}} -->
			<div class="wp-block-group comic-banner comic-banner--split ct-panel ct-panel--shadow">
				<!-- wp:post-featured-image {"sizeSlug":"large","className":"comic-card__image"} /-->
				<!-- wp:group {"layout":{"type":"default"}} -->
				<div class="wp-block-group">
					<!-- wp:heading {"level":2,"className":"comic-card__title"} -->
					<h2 class="wp-block-heading comic-card__title"></h2>
					<!-- /wp:heading -->
					<!-- wp:post-excerpt {"moreText":"Read the story","className":"comic-banner__text"} /-->
					<!-- wp:post-date {"format":"F j, Y","fontSize":"small"} /-->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->
		<!-- /wp:post-template -->
	</div>
	<!-- /wp:query -->
</section>
<!-- /wp:group -->',
);