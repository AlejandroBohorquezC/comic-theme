/**
 * Comic Theme — Carousel Effects
 *
 * Adds the decorative wind-trail / speed-line / impact sequence to
 * Bootstrap carousels. Fully progressive: without JS the carousel
 * still functions; these layers only enhance slide transitions.
 *
 * Motion sequence (Level 3):
 *   1. The current slide begins leaving.
 *   2. Speed lines appear.
 *   3. A wind trail crosses the transition area.
 *   4. The next slide enters.
 *   5. A brief impact flash displays.
 *   6. The new content settles into place.
 *
 * The decorative layers are non-interactive and never cover controls.
 * When `prefers-reduced-motion` is enabled, the effect layers are not
 * injected and no animation runs.
 */
const CAROUSEL_FEATURE = 'comic-theme-carousel-effects';

const reducedMotion = () =>
  typeof window.matchMedia === 'function' &&
  window.matchMedia('(prefers-reduced-motion: reduce)').matches;

const prefersReducedMotion = () => {
  try {
    return reducedMotion();
  } catch (e) {
    return false;
  }
};
/**
 * Inject the decorative effect layers once per carousel.
 * Layers are absolutely positioned and pointer-events: none (see CSS),
 * so they never block controls or content.
 */
function ensureLayers(carousel, doc) {
  if (!carousel.querySelector('.comic-carousel-fx')) {
    const fx = doc.createElement('div');
    fx.className = 'comic-carousel-fx';
    fx.setAttribute('aria-hidden', 'true');

    const wind = doc.createElement('span');
    wind.className = 'comic-carousel-fx__wind';
    const speed = doc.createElement('span');
    speed.className = 'comic-carousel-fx__speed';
    const impact = doc.createElement('span');
    impact.className = 'comic-carousel-fx__impact';

    fx.appendChild(wind);
    fx.appendChild(speed);
    fx.appendChild(impact);
    carousel.insertBefore(fx, carousel.firstChild);
  }
}

/**
 * Build carousel indicators for a card carousel driven by a dynamic
 * Query Loop. The number of slides is only known at render time, so
 * indicators are generated once all `.carousel-item`s exist.
 */
function ensureCardIndicators(carousel, doc) {
  const indicatorArea = carousel.querySelector('.comic-card-carousel__indicators');
  if (!indicatorArea || indicatorArea.children.length > 0) {
    return;
  }

  const id = carousel.id || 'comicCardCarousel';
  const items = carousel.querySelectorAll('.carousel-item');
  items.forEach((item, index) => {
    const btn = doc.createElement('button');
    btn.type = 'button';
    btn.dataset.bsTarget = `#${id}`;
    btn.dataset.bsSlideTo = String(index);
    btn.setAttribute('aria-label', `Go to slide ${index + 1}`);
    if (item.classList.contains('active')) {
      btn.classList.add('active');
      btn.setAttribute('aria-current', 'true');
    }
    indicatorArea.appendChild(btn);
  });
}

/**
 * Orchestrate the decorative transition classes.
 * The CSS keyframes (wind trail / speed lines / impact flash) run for
 * the duration of a slide and are removed once the slide settles.
 */
function onSlide(carousel) {
  // Restart the layers by toggling an "active" state so rapidly
  // triggered transitions always re-run the animation.
  carousel.classList.remove('comic-carousel--fx-active');
  // Force a reflow so the class removal+addition re-triggers animation.
  void carousel.offsetWidth;
  carousel.classList.add('comic-carousel--fx-active');
}

function onSlid(carousel) {
  carousel.classList.remove('comic-carousel--fx-active');
}

export function initCarouselEffects(doc = document) {
  if (!doc.body || doc.body.dataset[CAROUSEL_FEATURE] !== undefined) {
    return;
  }
  doc.body.dataset[CAROUSEL_FEATURE] = 'initialized';

  const carousels = doc.querySelectorAll('[data-ct-carousel-effects]');

  const reduced = prefersReducedMotion();

  carousels.forEach((carousel) => {
    // Ensure a first (active) slide exists so the carousel renders
    // immediately and indicators map to a real start index.
    if (carousel.hasAttribute('data-ct-card-carousel')) {
      const active = carousel.querySelector('.carousel-item.active');
      const firstItem = carousel.querySelector('.carousel-item');
      if (!active && firstItem) {
        firstItem.classList.add('active');
      }
      ensureCardIndicators(carousel, doc);
    }

    if (reduced) {
      return;
    }

    ensureLayers(carousel, doc);
    carousel.addEventListener('slide.bs.carousel', () => onSlide(carousel));
    carousel.addEventListener('slid.bs.carousel', () => onSlid(carousel));
  });
}

export default initCarouselEffects;