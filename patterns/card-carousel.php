<?php
/**
 * Pattern: Card Carousel
 *
 * @package comic-theme
 */

return array(
	'title'         => esc_html__( 'Card Carousel', 'comic-theme' ),
	'description'   => esc_html__( 'A multi-card carousel with wind-trail, speed-line, and impact transitions for recommended or informational cards.', 'comic-theme' ),
	'categories'    => array( 'comic-cards' ),
	'viewportWidth' => 1400,
	'blockTypes'    => array( 'core/post-content' ),
	'content'       => '<!-- wp:group {"tagName":"section","className":"card-carousel comic-carousel comic-carousel--cards","layout":{"type":"constrained"}} -->
<section class="wp-block-group card-carousel comic-carousel comic-carousel--cards">
	<!-- wp:group {"className":"card-carousel__header","layout":{"type":"default"}} -->
	<div class="wp-block-group card-carousel__header">
		<!-- wp:paragraph {"className":"ct-eyebrow","fontSize":"small"} -->
		<p class="ct-eyebrow has-small-font-size">Keep Browsing</p>
		<!-- /wp:paragraph -->
		<!-- wp:heading {"level":2} -->
		<h2 class="wp-block-heading">Recommended Reading</h2>
		<!-- /wp:heading -->
	</div>
	<!-- /wp:group -->

	<!-- wp:html -->
	<div id="comicCardCarousel" class="card-carousel__stage carousel slide" data-bs-ride="carousel" data-ct-carousel-effects data-ct-card-carousel>
	  <div class="card-carousel__indicators carousel-indicators">
		<button type="button" data-bs-target="#comicCardCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
		<button type="button" data-bs-target="#comicCardCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
		<button type="button" data-bs-target="#comicCardCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
	  </div>
	  <div class="card-carousel__viewport carousel-inner">
		<div class="card-carousel__slide carousel-item active">
		  <div class="card-carousel__grid">
			<div class="comic-card comic-card--muted">
			  <div class="comic-card__image comic-card__image--fill"><img src="https://placehold.co/600x400" alt="Recommended issue cover one" /></div>
			  <h3 class="comic-card__title">The First Adventure</h3>
			  <p class="comic-card__body">Where every story begins — a perfect entry point for new readers.</p>
			</div>
			<div class="comic-card comic-card--muted">
			  <div class="comic-card__image comic-card__image--fill"><img src="https://placehold.co/600x400" alt="Recommended issue cover two" /></div>
			  <h3 class="comic-card__title">Panels of Glory</h3>
			  <p class="comic-card__body">A rapid-fire collection of one-panel gags and sharp one-liners.</p>
			</div>
			<div class="comic-card comic-card--muted">
			  <div class="comic-card__image comic-card__image--fill"><img src="https://placehold.co/600x400" alt="Recommended issue cover three" /></div>
			  <h3 class="comic-card__title">Ink Horizon</h3>
			  <p class="comic-card__body">A cinematic noir story told in bold lines and deep shadows.</p>
			</div>
		  </div>
		</div>
		<div class="card-carousel__slide carousel-item">
		  <div class="card-carousel__grid">
			<div class="comic-card comic-card--muted">
			  <div class="comic-card__image comic-card__image--fill"><img src="https://placehold.co/600x400" alt="Recommended issue cover four" /></div>
			  <h3 class="comic-card__title">Hero Academy</h3>
			  <p class="comic-card__body">Training montages and friendly rivalries in comic-book form.</p>
			</div>
			<div class="comic-card comic-card--muted">
			  <div class="comic-card__image comic-card__image--fill"><img src="https://placehold.co/600x400" alt="Recommended issue cover five" /></div>
			  <h3 class="comic-card__title">Static Shockwaves</h3>
			  <p class="comic-card__body">Sound effects and onomatopoeia taken to their logical extreme.</p>
			</div>
			<div class="comic-card comic-card--muted">
			  <div class="comic-card__image comic-card__image--fill"><img src="https://placehold.co/600x400" alt="Recommended issue cover six" /></div>
			  <h3 class="comic-card__title">The Underdog</h3>
			  <p class="comic-card__body">A feel-good comeback story with a classic underdog arc.</p>
			</div>
		  </div>
		</div>
		<div class="card-carousel__slide carousel-item">
		  <div class="card-carousel__grid">
			<div class="comic-card comic-card--muted">
			  <div class="comic-card__image comic-card__image--fill"><img src="https://placehold.co/600x400" alt="Recommended issue cover seven" /></div>
			  <h3 class="comic-card__title">Midnight Press</h3>
			  <p class="comic-card__body">Breaking news from inside the comic industry, one panel at a time.</p>
			</div>
			<div class="comic-card comic-card--muted">
			  <div class="comic-card__image comic-card__image--fill"><img src="https://placehold.co/600x400" alt="Recommended issue cover eight" /></div>
			  <h3 class="comic-card__title">Yellow Pages</h3>
			  <p class="comic-card__body">A vibrant anthology of short, punchy one-page adventures.</p>
			</div>
			<div class="comic-card comic-card--muted">
			  <div class="comic-card__image comic-card__image--fill"><img src="https://placehold.co/600x400" alt="Recommended issue cover nine" /></div>
			  <h3 class="comic-card__title">Zero Hour</h3>
			  <p class="comic-card__body">A ticking-clock thriller told across nine tight pages.</p>
			</div>
		  </div>
		</div>
	  </div>
	  <button class="carousel-control-prev" type="button" data-bs-target="#comicCardCarousel" data-bs-slide="prev">
		<span class="carousel-control-prev-icon" aria-hidden="true"></span>
		<span class="visually-hidden">Previous</span>
	  </button>
	  <button class="carousel-control-next" type="button" data-bs-target="#comicCardCarousel" data-bs-slide="next">
		<span class="carousel-control-next-icon" aria-hidden="true"></span>
		<span class="visually-hidden">Next</span>
	  </button>
	</div>
	<!-- /wp:html -->
</section>
<!-- /wp:group -->',
);