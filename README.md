# Comic Theme

A modern WordPress block theme with a comic-book visual identity — bold panels, sharp inks, halftones, onomatopoeia, speed lines, and offset shadows. Expressive and dynamic without sacrificing clarity, performance, accessibility, maintainability, or editorial control.

**Version:** 0.1.0  
**Requires at least:** WordPress 6.5  
**Tested up to:** WordPress 7.0  
**Requires PHP:** 7.4  
**License:** [GPL-2.0-or-later](http://www.gnu.org/licenses/gpl-2.0.html)

---

## Features

- Modern WordPress block-theme architecture (`templates/`, `parts/`, `patterns/`, `styles/`, `theme.json`).
- Editable, pattern-based landing page with protected structural layout.
- Three global style variations: **Comic Classic**, **Pop Art**, and **Manga Noir** — each with its own palette, gradient, duotone, and fonts, sharing all templates, patterns, and components.
- Customized Bootstrap 5 (local, no CDN) compiled through Sass with only the required modules.
- Modular JavaScript built with esbuild (only the Bootstrap plugins in use).
- Featured-content carousel and card carousel with a full Level 3 transition sequence (wind trail, speed lines, impact flash) that respects `prefers-reduced-motion`.
- Responsive from 380 px to 1900 px (fluid typography, adaptive grids).
- WordPress-native content: pages, posts, categories, tags, archives, search, comments, featured images, query loops, and pagination.

---

## Requirements

- WordPress 6.5+
- PHP 7.4+
- Node.js 20+ and npm (only required for development / rebuilding assets)

---

## Installation

### From the repository (recommended for development)

1. Clone or copy the `comic-theme` folder into `wp-content/themes/`.
2. If you will rebuild assets, run `npm install` from the theme root.
3. Activate **Comic Theme** under **Appearance → Themes**.
4. Set a static front page (optional): create a page and assign it under **Settings → Reading**, or use the built-in `front-page.html` landing template.
5. Select a style variation in the **Site Editor → Styles**.

> The theme ships with compiled production assets in `assets/dist/`, so it works immediately without a build step. Rebuilding is only needed when editing the Sass or JavaScript source.

### Local Docker development environment

The project was developed against a local WordPress stack running through Docker Compose:

- WordPress on `http://localhost:8000`
- phpMyAdmin on `http://localhost:8080`

The theme is mounted from this repository into the container at:

```
/var/www/html/wp-content/themes/comic-theme
```

See `docker-compose.yml` (in the Docker project root) for services and ports. Do not modify Docker credentials or ports without a documented requirement.

---

## Development Commands

| Command | Purpose |
| --- | --- |
| `npm run build` | Builds production CSS and JS into `assets/dist/`. |
| `npm run build:css` | Compiles the Sass entry point to `assets/dist/css/theme.min.css`. |
| `npm run build:css:watch` | Watches the Sass source and rebuilds on change. |
| `npm run build:js` | Bundles the modular JS to `assets/dist/js/theme.min.js` with esbuild. |
| `npm run lint` | Cross-platform Sass lint (fails on compile errors). |

Build entry points:

- CSS: `assets/src/scss/main.scss`
- JS: `assets/src/js/main.js`

---

## Project Structure

```text
comic-theme/
├── assets/
│   ├── src/
│   │   ├── scss/
│   │   │   ├── abstracts/   design tokens, variables, functions, mixins
│   │   │   ├── bootstrap/   Bootstrap variable overrides + module imports
│   │   │   ├── base/        reset, typography, accessibility, animations
│   │   │   ├── layout/      header, navigation, footer, sidebar, listings
│   │   │   ├── components/  comic buttons, cards, banners, carousels, accordion, modal, badge, speech bubble, search, patterns
│   │   │   ├── effects/     halftone, speed lines, wind, impact, comic panels
│   │   │   ├── utilities/   comic utility helpers
│   │   │   └── main.scss    entry point (tokens → Bootstrap → base → layout → components → effects → utilities)
│   │   └── js/              bootstrap, main, accessibility, carousel-effects, scroll-effects, global-behaviors
│   └── dist/                compiled production assets (committed)
├── inc/                     setup, theme support, enqueue, patterns, helpers
├── parts/                   header, footer, navigation, mobile-navigation, sidebar, post-footer
├── patterns/                reusable block patterns (PHP)
├── scripts/                 build + lint scripts
├── styles/                  global style variations (JSON)
├── templates/               block templates
├── docs/                    project plan, decisions, status, phase reports (development only)
├── functions.php
├── package.json
├── screenshot.png
├── style.css
└── theme.json
```

---

## Style Variations

Global style variations are plain JSON files in `/styles/` and are managed through the Site Editor. Each variation changes only visual tokens (colors, typography, gradients, duotones) — never layouts or functionality.

| Variation | Identity |
| --- | --- |
| `styles/comic-classic.json` | Red / yellow / blue ink-on-paper palette, comic display fonts, classic halftone energy. |
| `styles/pop-art.json` | Warhol-style magenta / cyan / yellow / lime palette, condensed display fonts, saturated contrast. |
| `styles/manga-noir.json` | Monochrome with a single noir-red accent, high-contrast typography, cinematic drama. |

Switching the active variation re-themes the compiled components at runtime because the Sass token layer consumes WordPress CSS custom properties (`var(--wp--preset--color--*)`) with base fallbacks.

---

## Pattern Catalog

All patterns register under theme-scoped slugs (`comic-theme/<file>`) and are editable in the block editor while their structural layout stays protected.

### Core patterns

- **Comic Hero** — eyebrow, heading, description, optional image, CTAs.
- **Impact Banner** — high-contrast action strip with onomatopoeia and CTA.
- **Comic Card Grid** — responsive grid of comic cards.
- **About Section** — intro block with image and copy.
- **Statistics** — numeric highlights.
- **Testimonials** — quote cards.
- **FAQ** — Bootstrap accordion with animated state.
- **Call to Action** — centered/horizontal CTA panel.
- **Contact Section** — contact info, hours, social links, form-ready area.

### Dynamic-content patterns

- **Latest Posts Grid** and **Latest Posts Featured** — WordPress Query Loop listings.
- **Featured Content Carousel** — hero-level carousel with wind-trail/speed-line/impact transitions.
- **Card Carousel** — responsive multi-card carousel (1/2/3 columns per slide).
- **Gallery Panels** — comic-panel image gallery.
- **Feature List** — bulleted highlights.
- **Content Image** — image + copy layout.

Every pattern is designed to render correctly with full, partial, and minimum content (no empty wrappers, no unexplained gaps).

---

## Templates

| Template | Purpose |
| --- | --- |
| `front-page.html` | Editable landing page composed from pattern sections. |
| `home.html` / `index.html` | Posts index with comic-card grid + pagination. |
| `single.html` | Single post (header, featured image, content, comments). |
| `page.html` | Default page. |
| `page-about.html`, `page-contact.html`, `page-privacy-policy.html` | Specialized pages. |
| `archive.html`, `category.html`, `tag.html`, `author.html`, `date.html` | Archive views (card grid + sidebar). |
| `search.html` | Search results. |
| `404.html` | Not-found page. |

---

## CSS Architecture

Layer order (imported by `main.scss`):

```text
Tokens → Bootstrap → Base → Layout → Components → Effects → Utilities
```

- Design tokens are the single source of truth (`abstracts/_tokens.scss`).
- Bootstrap is customized only through project-owned configuration (`bootstrap/_configuration.scss`).
- Component classes use `comic-*`/`ct-*` prefixes; no reliance on WordPress editor internals.
- `theme.json` drives editor-compatible global styling; component CSS handles the comic effects.
- `!important` is reserved for the reduced-motion kill-switch and the visually-hidden mixin.

---

## JavaScript

- Bundled to a single minified file with esbuild; loaded with `defer`.
- Only required Bootstrap plugins are imported: Collapse, Dropdown, Carousel, Modal, Offcanvas.
- Theme modules guard against missing elements and duplicate initialization.
- Decorative carousel effects are progressive enhancements and are fully disabled under `prefers-reduced-motion`.

---

## Accessibility & Performance

- Keyboard-navigable with visible focus states and a skip link.
- Logical heading hierarchy on the landing page.
- `prefers-reduced-motion` honored across animations and effects.
- Accessible carousel/accordion/modal/offcanvas wiring (labels, state, focus).
- Minified single CSS/JS assets; no CDN; no render-blocking theme scripts.
- Fluid typography and reserved image aspect ratios limit layout shift.

---

## Limitations

- The first release targets the local demo environment; publishing to the WordPress.org theme directory is out of scope.
- No Custom Post Types, custom taxonomies, or companion plugin in 0.1.0.
- Theme demo images use placeholder services (e.g. `placehold.co`); replace them with production media.
- Landing-page hero/banner/CTA buttons ship with relative default links suitable for plain permalinks; edit them in the Site Editor.
- Compiled CSS (~213 KB) reflects the full included Bootstrap + comic module set; it can be slimmed further by pruning unused utilities in a future release.
- No automated browser test suite is included; QA is performed through build/lint validation and code review.

---

## License

Comic Theme is licensed under the [GNU General Public License v2 or later](http://www.gnu.org/licenses/gpl-2.0.html). Bootstrap is licensed under the [MIT License](https://getbootstrap.com/docs/5.3/about/license/).
