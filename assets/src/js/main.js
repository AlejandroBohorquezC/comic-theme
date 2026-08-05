/**
 * Comic Theme — Main entry
 *
 * Initializes the required Bootstrap plugins plus theme behavior.
 * Each initializer guards against missing elements and duplicate runs.
 */
import { initAccessibility } from './accessibility';
import { initCarouselEffects } from './carousel-effects';
import { initScrollEffects } from './scroll-effects';
import { initGlobalBehaviors } from './global-behaviors';
import './bootstrap';

const ready = (fn) => {
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', fn);
  } else {
    fn();
  }
};

ready(() => {
  initAccessibility();
  initGlobalBehaviors();
  initCarouselEffects();
  initScrollEffects();
});