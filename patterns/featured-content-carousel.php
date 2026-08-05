<?php
/**
 * Pattern: Featured Content Carousel
 *
 * @package comic-theme
 */

return array(
	'title'         => esc_html__( 'Featured Content Carousel', 'comic-theme' ),
	'description'   => esc_html__( 'A full-size hero-style carousel driven by the latest posts, with controls and indicators.', 'comic-theme' ),
	'categories'    => array( 'comic-hero' ),
	'viewportWidth' => 1400,
	'blockTypes'    => array( 'core/post-content' ),
	'content'       => '<!-- wp:group {"tagName":"section","className":"comic-carousel comic-carousel--hero","layout":{"type":"default"}} -->
<section class="wp-block-group comic-carousel comic-carousel--hero">
	<!-- wp:html -->
	<div id="featuredCarousel" class="carousel slide" data-bs-ride="carousel" data-ct-carousel-effects>
	  <div class="carousel-indicators">
		<button type="button" data-bs-target="#featuredCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
		<button type="button" data-bs-target="#featuredCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
		<button type="button" data-bs-target="#featuredCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
	  </div>
	  <div class="carousel-inner">
		<div class="carousel-item active">
		  <img src="https://placehold.co/1600x800/111111/FFFFFF" class="d-block w-100" alt="Featured story cover one" />
		  <div class="carousel-caption">
			<h3>Issue of the Month</h3>
			<p>A featured story placeholder. Edit each slide inside the pattern.</p>
		  </div>
		</div>
		<div class="carousel-item">
		  <img src="https://placehold.co/1600x800/2266E0/FFFFFF" class="d-block w-100" alt="Featured story cover two" />
		  <div class="carousel-caption">
			<h3>Behind The Ink</h3>
			<p>Another featured story placeholder ready for your content.</p>
		  </div>
		</div>
		<div class="carousel-item">
		  <img src="https://placehold.co/1600x800/E03428/FFFFFF" class="d-block w-100" alt="Featured story cover three" />
		  <div class="carousel-caption">
			<h3>Reader Favourites</h3>
			<p>A third featured story placeholder.</p>
		  </div>
		</div>
	  </div>
	  <button class="carousel-control-prev" type="button" data-bs-target="#featuredCarousel" data-bs-slide="prev">
		<span class="carousel-control-prev-icon" aria-hidden="true"></span>
		<span class="visually-hidden">Previous</span>
	  </button>
	  <button class="carousel-control-next" type="button" data-bs-target="#featuredCarousel" data-bs-slide="next">
		<span class="carousel-control-next-icon" aria-hidden="true"></span>
		<span class="visually-hidden">Next</span>
	  </button>
	</div>
	<!-- /wp:html -->

	<!-- wp:paragraph {"align":"center","fontSize":"small","className":"has-text-align-center"} -->
	<p class="has-text-align-center has-small-font-size">Swap the slides with your own featured stories, images, and links.</p>
	<!-- /wp:paragraph -->
</section>
<!-- /wp:group -->',
);