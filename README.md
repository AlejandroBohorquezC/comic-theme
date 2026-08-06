# Comic Theme

A modern WordPress **block theme** with a comic-book visual identity — bold panels, sharp inks, halftones, onomatopoeia, speed lines, and offset shadows. Expressive and dynamic without sacrificing clarity, performance, accessibility, maintainability, or editorial control.

| | |
| --- | --- |
| **Version** | 0.1.0 |
| **Requires at least** | WordPress 6.5 |
| **Tested up to** | WordPress 7.0 |
| **Requires PHP** | 7.4 |
| **Text Domain** | `comic-theme` |
| **License** | [GPL-2.0-or-later](http://www.gnu.org/licenses/gpl-2.0.html) |
| **Tags** | block-patterns, block-styles, editor-style, wide-blocks, full-site-editing |

---

## Table of Contents

- [Features](#features)
- [Requirements](#requirements)
- [Installation](#installation)
- [Development Commands](#development-commands)
- [Project Structure](#project-structure)
- [Design Language & Tokens](#design-language--tokens)
- [Style Variations](#style-variations)
- [Templates Catalog](#templates-catalog)
- [Template Parts Catalog](#template-parts-catalog)
- [Block Pattern Catalog](#block-pattern-catalog)
- [Pattern Categories](#pattern-categories)
- [Registered Block Styles](#registered-block-styles)
- [Navigation Menus](#navigation-menus)
- [CSS Architecture](#css-architecture)
- [Comic Effects Catalog](#comic-effects-catalog)
- [Component Catalog](#component-catalog)
- [JavaScript Architecture](#javascript-architecture)
- [theme.json Configuration](#themejson-configuration)
- [PHP Architecture (`inc/`)](#php-architecture)
- [Accessibility](#accessibility)
- [Performance](#performance)
- [Documentation](#documentation)
- [Limitations](#limitations)
- [License](#license)

---

## Features

- **Full block-theme architecture** (`templates/`, `parts/`, `patterns/`, `styles/`, `theme.json`) with no PHP template files — everything editable in the Site Editor.
- **Three global style variations**: **Comic Classic**, **Pop Art**, and **Manga Noir** — each with its own palette, gradient, duotone, and font stack. All variations share the same templates, parts, patterns, and components; switching a variation re-themes the site at runtime (editor **and** front end).
- **Editable, pattern-based landing page** (`front-page.html`) built from hero, carousels, query loop, banner, and CTA sections, with the structural layout protected while content stays editable.
- **Customized Bootstrap 5** (v5.3.8, local, no CDN) compiled through Sass using only the required modules.
- **Modular JavaScript** built with esbuild, importing only the Bootstrap plugins actually used (Collapse, Dropdown, Carousel, Modal, Offcanvas).
- **Featured-content carousel and card carousel** with a full Level 3 decorative transition sequence (wind trail → speed lines → impact flash) that fully respects `prefers-reduced-motion`.
- **Scroll-reveal animations** via a single `IntersectionObserver`, content-first and progressive.
- **Responsive from 380 px to 1900 px**: fluid typography (`clamp()`), adaptive grids, and a 5-step comic effect scale.
- **WordPress-native content**: pages, posts, categories, tags, archives, author/date views, search, comments, featured images, query loops, pagination, and page lists.
- **Accessibility**: skip link, visible focus states, keyboard-navigable carousel/accordion/modal/offcanvas, `prefers-reduced-motion` kill-switch, logical heading hierarchy.
- **Performance**: minified single CSS/JS bundles, deferred script, no render-blocking theme JS, reserved image aspect ratios, zero CDN dependencies.

---

## Requirements

- WordPress **6.5+** (tested up to 7.0)
- PHP **7.4+**
- Node.js **20+** and npm — only required to rebuild assets from source

---

## Installation

### From the repository (recommended for development)

1. Clone or copy the `comic-theme/` folder into `wp-content/themes/`.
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

Dev dependencies: `bootstrap@^5.3.8`, `esbuild@^0.28.1`, `jest@^30.4.2`, `sass@^1.102.0`.

---

## Project Structure

```text
comic-theme/
├── assets/
│   ├── src/
│   │   ├── scss/
│   │   │   ├── abstracts/
│   │   │   │   ├── _tokens.scss        design tokens (single source of truth)
│   │   │   │   ├── _variables.scss     project Sass variables
│   │   │   │   ├── _functions.scss     Sass functions
│   │   │   │   └── _mixins.scss        Sass mixins
│   │   │   ├── bootstrap/
│   │   │   │   ├── _configuration.scss Bootstrap variable overrides
│   │   │   │   └── _imports.scss       Bootstrap module imports
│   │   │   ├── base/
│   │   │   │   ├── _base.scss          reset, base element styles
│   │   │   │   ├── _typography.scss    type scale, fluid type
│   │   │   │   ├── _accessibility.scss focus states, skip link, sr-only
│   │   │   │   └── _animations.scss    keyframes, reveal system
│   │   │   ├── layout/
│   │   │   │   ├── _header.scss        site header, sticky bar
│   │   │   │   ├── _navigation.scss    primary nav, offcanvas mobile nav
│   │   │   │   ├── _footer.scss        footer columns, legal bar
│   │   │   │   ├── _sidebar.scss       archive/search sidebar widgets
│   │   │   │   ├── _listing.scss       post card grids, pagination
│   │   │   │   └── _comic-sections.scss section backgrounds & modifiers
│   │   │   ├── components/
│   │   │   │   ├── _comic-button.scss
│   │   │   │   ├── _comic-card.scss
│   │   │   │   ├── _comic-banner.scss
│   │   │   │   ├── _comic-carousel.scss
│   │   │   │   ├── _comic-accordion.scss
│   │   │   │   ├── _comic-modal.scss
│   │   │   │   ├── _comic-badge.scss
│   │   │   │   ├── _speech-bubble.scss
│   │   │   │   ├── _search.scss
│   │   │   │   └── _comic-patterns.scss
│   │   │   ├── effects/
│   │   │   │   ├── _halftone.scss      halftone dot overlay
│   │   │   │   ├── _speed-lines.scss   radial speed lines
│   │   │   │   ├── _wind.scss          wind-trail transition lines
│   │   │   │   ├── _impact.scss        impact flash / burst
│   │   │   │   ├── _comic-panels.scss  panel borders & frame effects
│   │   │   │   └── _burst.scss         starburst shapes
│   │   │   ├── utilities/
│   │   │   │   └── _comic-utilities.scss  comic utility helpers
│   │   │   └── main.scss               entry point (import order below)
│   │   └── js/
│   │       ├── main.js                 entry point / orchestrator
│   │       ├── bootstrap.js            Bootstrap plugin imports
│   │       ├── accessibility.js        skip-link behavior
│   │       ├── carousel-effects.js     Level 3 transition effects
│   │       ├── scroll-effects.js       IntersectionObserver reveals
│   │       └── global-behaviors.js     dynamic year, offcanvas a11y
│   └── dist/
│       ├── css/theme.min.css           compiled production CSS (committed)
│       └── js/theme.min.js             bundled production JS (committed)
├── inc/
│   ├── setup.php                       theme setup + theme support
│   ├── theme-support.php               menus, pattern categories, block styles
│   ├── enqueue.php                     CSS/JS enqueue (defer, footer)
│   ├── patterns.php                    automatic pattern registration
│   └── helpers.php                     shared helpers
├── parts/                              template parts
│   ├── header.html
│   ├── footer.html
│   ├── navigation.html
│   ├── mobile-navigation.html
│   ├── sidebar.html
│   └── post-footer.html
├── patterns/                           block patterns (PHP)
│   ├── hero-comic.php
│   ├── impact-banner.php
│   ├── featured-content-carousel.php
│   ├── card-carousel.php
│   ├── comic-card-grid.php
│   ├── latest-posts-grid.php
│   ├── latest-posts-featured.php
│   ├── gallery-panels.php
│   ├── about-section.php
│   ├── statistics.php
│   ├── testimonials.php
│   ├── faq.php
│   ├── call-to-action.php
│   ├── contact-section.php
│   ├── content-image.php
│   ├── feature-list.php
│   └── privacy-policy.php
├── scripts/
│   ├── build-js.mjs                    esbuild bundling
│   └── lint-css.mjs                    Sass compile-check lint
├── styles/                             global style variations (JSON)
│   ├── comic-classic.json
│   ├── pop-art.json
│   └── manga-noir.json
├── templates/                          block templates
│   ├── front-page.html
│   ├── home.html
│   ├── index.html
│   ├── single.html
│   ├── page.html
│   ├── page-about.html
│   ├── page-contact.html
│   ├── page-privacy-policy.html
│   ├── archive.html
│   ├── category.html
│   ├── tag.html
│   ├── author.html
│   ├── date.html
│   ├── search.html
│   └── 404.html
├── docs/                               development-only documentation
│   ├── CHANGELOG_DEVELOPMENT.md
│   ├── DECISIONS.md
│   ├── DEVELOPMENT_AGENT_HARNESS.md
│   ├── mejoras_plan.md
│   ├── PROJECT_PLAN.md
│   ├── PROJECT_STATUS.md
│   ├── VISUAL_IMPROVEMENTS_PLAN.md
│   └── phase-reports/                  phase-01.md … phase-13.md, phase-VR.md
├── functions.php                       bootstrap (loads inc/ modules)
├── package.json
├── style.css                           theme header (metadata)
├── theme.json                          global styles & settings
├── screenshot.png                      theme screenshot
└── README.md
```

---

## Design Language & Tokens

The comic design language is defined by design tokens in `assets/src/scss/abstracts/_tokens.scss`, which is the **single source of truth**. No component hard-codes values unless it is a deliberate, documented exception.

Tokens map directly to the WordPress global palette custom properties (`--wp--preset--color--*`), so switching a style variation re-themes the compiled CSS at runtime — not just the editor. The literal value is kept as a CSS fallback when no variation is set.

**Base (Comic Classic) tokens:**

- **Colors** — `primary` Comic Red `#E03428`, `secondary` Comic Yellow `#FCD116`, `tertiary` Comic Blue `#2266E0`, `foreground` Ink Black `#111111`, `background` Paper White `#FFFFFF`, `muted` Newsprint `#F4F1EA`, `inverse` On-Dark Text `#FFFFFF`.
- **Typography** — Display stack: `"Comic Sans MS", "Chalkboard SE", "Marker Felt", cursive`. Body stack: `"Trebuchet MS", "Segoe UI", Helvetica, Arial, sans-serif`. Mono: `"Courier New", monospace`. Weight scale: 400 / 700 / 900. Fluid sizes: XS `0.75rem` … 2XL `clamp(2.75rem, 2.2rem + 2.75vw, 5rem)`.
- **Spacing** — scale of XS `0.25rem` → 3XL `4rem`.
- **Borders** — 3px default, 5px thick, `0` radius (hard comic panel corners), foreground-colored.
- **Shadows** — offset comic shadows (4px / 8px) built from the foreground color via `color-mix()`.
- **Motion** — 120 / 220 / 400 ms durations and a comic easing curve.
- **Layout** — container max 1200 px, 1rem gutter, 72 px header height.
- **Breakpoints** — 576 / 768 / 992 / 1200 / 1400 px.

**Iconographic vocabulary**: panels, halftones, speed lines, wind trails, impact flashes, starbursts, onomatopoeia, speech bubbles, offset shadows, and uppercase 900-weight display type.

---

## Style Variations

Global style variations are plain JSON files in `/styles/` and are managed through the **Site Editor → Styles → Browse styles**. Each variation changes **only visual tokens** (colors, typography, gradients, duotones) — never layouts, patterns, or functionality. All three share every template, part, pattern, and component.

### Comic Classic (`styles/comic-classic.json`)

Red / yellow / blue ink-on-paper identity with the classic comic display stack.

| Token | Value |
| --- | --- |
| `primary` — Comic Red | `#E03428` |
| `secondary` — Comic Yellow | `#FCD116` |
| `tertiary` — Comic Blue | `#2266E0` |
| `foreground` — Ink Black | `#111111` |
| `background` — Paper White | `#FFFFFF` |
| `muted` — Newsprint | `#F4F1EA` |
| `inverse` — On-Dark Text | `#FFFFFF` |
| Gradient — Comic Burst | `radial-gradient(circle at 50% 50%, #FCD116 0%, #E03428 100%)` |
| Duotone — Comic Ink | `#111111` → `#FCD116` |
| Display font | Comic Sans MS / Chalkboard SE / Marker Felt, cursive |
| Body font | Trebuchet MS / Segoe UI / Helvetica / Arial, sans-serif |

### Pop Art (`styles/pop-art.json`)

Warhol-style magenta / cyan / yellow / lime identity with condensed, saturated display type.

| Token | Value |
| --- | --- |
| `primary` — Pop Pink | `#E2007A` |
| `secondary` — Pop Yellow | `#FFD500` |
| `tertiary` — Pop Cyan | `#00B4E0` |
| `foreground` — Solid Black | `#000000` |
| `background` — Bright White | `#FFFFFF` |
| `muted` — Pop Lime | `#C8F100` |
| `inverse` — On-Dark Text | `#FFFFFF` |
| Gradient — Pop Burst | `radial-gradient(circle at 50% 50%, #FFD500 0%, #E2007A 100%)` |
| Duotone — Pop Ink | `#000000` → `#E2007A` |
| Display font | Arial Black / Impact / Haettenschweiler, sans-serif |
| Body font | Trebuchet MS / Segoe UI / Helvetica / Arial, sans-serif |
| Heading | letter-spacing `0.01em`, uppercase, weight 900 |

### Manga Noir (`styles/manga-noir.json`)

Monochrome with a single noir-red accent; cinematic, high-contrast, dramatic.

| Token | Value |
| --- | --- |
| `primary` — Noir Red | `#C62828` |
| `secondary` — Ash Silver | `#E0E0E0` |
| `tertiary` — Graphite | `#424242` |
| `foreground` — Void Black | `#0A0A0A` |
| `background` — Fog White | `#F5F5F5` |
| `muted` — Damp Gray | `#E6E4E1` |
| `inverse` — On-Dark Text | `#FFFFFF` |
| Gradient — Noir Burst | `radial-gradient(circle at 50% 50%, #E0E0E0 0%, #0A0A0A 100%)` |
| Duotone — Noir Ink | `#0A0A0A` → `#C62828` |
| Display font | Impact / Arial Narrow / Franklin Gothic Medium, sans-serif |
| Body font | Segoe UI / Helvetica Neue / Helvetica / Arial, sans-serif |
| Heading | letter-spacing `0.02em`, uppercase, weight 900 |

---

## Templates Catalog

All templates live in `templates/` as pure HTML block templates (no PHP). Every one includes the header part, a `<main id="site-main">` region (the skip-link target), and the footer part.

| Template | Purpose |
| --- | --- |
| `front-page.html` | Editable landing page composed from pattern sections: comic hero → featured-content carousel → card carousel → latest-posts query grid → impact banner → CTA. |
| `home.html` | Posts index: centered `Latest Posts` heading + query loop (10 posts, inherit) rendered as comic cards with centered pagination. |
| `index.html` | Fallback posts index with the same comic-card query grid and pagination. |
| `single.html` | Single post: post header (date + title), featured image, content, `post-footer` part, previous/next navigation links, and comments. |
| `page.html` | Default page: title, featured image, content. |
| `page-about.html` | About page: title, `comic-theme/about-section` pattern, content. |
| `page-contact.html` | Contact page: title, `comic-theme/contact-section` pattern, content. |
| `page-privacy-policy.html` | Privacy Policy page: title, `comic-theme/privacy-policy` pattern, content. |
| `archive.html` | Generic archive: query title overline + comic-card grid + pagination + sidebar. |
| `category.html` | Category archive: same listing layout + sidebar. |
| `tag.html` | Tag archive: same listing layout + sidebar. |
| `author.html` | Author archive: same listing layout + sidebar. |
| `date.html` | Date archive: same listing layout + sidebar. |
| `search.html` | Search results: search form + results grid + pagination + no-results message. |
| `404.html` | Not-found page: 404 heading, message, search form, spacer. |

---

## Template Parts Catalog

Template parts live in `parts/` and are reusable across templates.

| Part | Purpose |
| --- | --- |
| `header.html` | Skip link, sticky site header bar (site title, search form, mobile menu toggle), and primary navigation row. |
| `navigation.html` | Primary navigation `<nav aria-label="Primary">` with a horizontal page-list (`overlayMenu: never`). |
| `mobile-navigation.html` | Offcanvas end drawer (`#siteMobileNav`): header with close button, vertical page-list, and search form. |
| `footer.html` | Footer with three columns (site title + tagline, Explore page list, Legal page list + terms line), a dynamic copyright year (`[data-ct-year]`), and includes the mobile-navigation part. |
| `sidebar.html` | Archive/search sidebar: Search, Categories (with post counts), and Recent Posts (5). |
| `post-footer.html` | Single-post meta: post date, author, category terms, and tag terms. |

---

## Block Pattern Catalog

All patterns are PHP files in `patterns/` that return a registration array and are loaded automatically by `inc/patterns.php`. Slugs are theme-scoped (`comic-theme/<file>`), and every pattern is editable in the block editor while its structural layout stays protected. Each pattern is designed to render correctly with full, partial, and minimum content (no empty wrappers, no unexplained gaps).

### Hero & impact

| Pattern | Slug | Categories | Description |
| --- | --- | --- | --- |
| **Comic Hero** | `comic-theme/hero-comic` | `comic-hero` | Eyebrow, oversized display heading, description, optional image inside a `ct-panel`, and dual CTAs (impact + outline buttons). |
| **Impact Banner** | `comic-theme/impact-banner` | `comic-hero`, `comic-sections` | High-contrast action strip with an onomatopoeia accent (`Pow!`), heading, text, and CTA. |
| **Call to Action** | `comic-theme/call-to-action` | `comic-hero`, `comic-sections` | Centered/horizontal CTA panel with heading, copy, and impact button. |

### Carousels & listings (dynamic content)

| Pattern | Slug | Categories | Description |
| --- | --- | --- | --- |
| **Featured Content Carousel** | `comic-theme/featured-content-carousel` | `comic-hero` | Hero-level Bootstrap carousel with indicators, captions, and the Level 3 wind-trail / speed-line / impact transition effects. |
| **Card Carousel** | `comic-theme/card-carousel` | `comic-cards` | Responsive multi-card carousel (1 / 2 / 3 columns per slide) with comic cards and dynamic indicator generation. |
| **Latest Posts Grid** | `comic-theme/latest-posts-grid` | `comic-cards` | WordPress Query Loop rendering 6 posts as a 3-column comic-card grid with a no-results fallback. |
| **Latest Posts Featured** | `comic-theme/latest-posts-featured` | `comic-cards` | Featured-issue layout driven by a Query Loop. |
| **Comic Card Grid** | `comic-theme/comic-card-grid` | `comic-cards` | Responsive grid of static comic cards (title, body, optional date, fill image). |
| **Feature List** | `comic-theme/feature-list` | `comic-cards` | Bulleted highlights list. |

### Sections & content

| Pattern | Slug | Categories | Description |
| --- | --- | --- | --- |
| **About Section** | `comic-theme/about-section` | `comic-sections` | Intro block with image and copy. |
| **Statistics** | `comic-theme/statistics` | `comic-sections` | Numeric highlights row. |
| **Testimonials** | `comic-theme/testimonials` | `comic-sections` | Quote cards. |
| **FAQ** | `comic-theme/faq` | `comic-sections` | Bootstrap accordion with animated open/close state. |
| **Contact Section** | `comic-theme/contact-section` | `comic-sections` | Contact info, hours, social links, and a form-ready area. |
| **Gallery Panels** | `comic-theme/gallery-panels` | `comic-cards`, `comic-effects` | Comic-panel image gallery with frame effects. |
| **Content + Image** | `comic-theme/content-image` | `comic-sections` | Image + copy layout. |
| **Privacy Policy** | `comic-theme/privacy-policy` | `comic-sections` | Legal/privacy copy layout used by the `page-privacy-policy.html` template. |

---

## Pattern Categories

Registered by `inc/theme-support.php` and available in the block editor's pattern inserter:

| Category | Label | Description |
| --- | --- | --- |
| `comic-hero` | Comic Hero | Hero sections for Comic Theme. |
| `comic-sections` | Comic Sections | Modular sections for Comic Theme. |
| `comic-cards` | Comic Cards | Card layouts for Comic Theme. |
| `comic-effects` | Comic Effects | Decorative comic effects. |

---

## Registered Block Styles

Registered by `inc/theme-support.php` via `register_block_style()`:

| Block | Style | Label |
| --- | --- | --- |
| `core/button` | `comic-impact` | Impact |
| `core/button` | `comic-outline` | Outline |
| `core/heading` | `comic-burst` | Comic Burst |

---

## Navigation Menus

Registered by `inc/theme-support.php` via `register_nav_menus()` (also available as block navigation through `wp:navigation` / page-list in the Site Editor):

- `primary` — Primary Menu
- `footer` — Footer Menu
- `social` — Social Menu

---

## CSS Architecture

Layer order (imported by `assets/src/scss/main.scss`):

```text
Tokens → Bootstrap → Base → Layout → Components → Effects → Utilities
```

1. **Abstracts / tokens** — design tokens, variables, functions, mixins (globally available).
2. **Bootstrap** — customized only through project-owned configuration (`bootstrap/_configuration.scss`); module imports in `bootstrap/_imports.scss`.
3. **Base** — reset, typography, accessibility, animations.
4. **Layout** — header, navigation, footer, sidebar, listing, comic sections.
5. **Components** — comic buttons, cards, banners, carousels, accordion, modal, badge, speech bubble, search, patterns.
6. **Effects** — halftone, speed lines, wind, impact, comic panels, burst.
7. **Utilities** — comic utility helpers.

Conventions:

- Component classes use `comic-*` / `ct-*` prefixes; no reliance on WordPress editor internals.
- `theme.json` drives editor-compatible global styling; component CSS handles the comic effects.
- `!important` is reserved for the reduced-motion kill-switch and the visually-hidden mixin.
- Colors always reference tokens that consume `var(--wp--preset--color--*)` with base fallbacks, enabling runtime re-theming.

---

## Comic Effects Catalog

All effects are pure CSS in `assets/src/scss/effects/` and are disabled under `prefers-reduced-motion`.

| Effect | File | Description |
| --- | --- | --- |
| **Halftone** | `_halftone.scss` | Classic comic dot-screen overlay. |
| **Speed Lines** | `_speed-lines.scss` | Radial lines radiating from a point, used on hero sections. |
| **Wind Trail** | `_wind.scss` | Horizontal wind-trail lines that cross the carousel transition area. |
| **Impact** | `_impact.scss` | Brief impact flash shown when a carousel slide settles. |
| **Comic Panels** | `_comic-panels.scss` | Panel borders / frame effects for galleries and cards. |
| **Burst / Starburst** | `_burst.scss` | Radial burst shapes (backgrounds and onomatopoeia accents). |

**Carousel Level 3 transition sequence** (implemented in `carousel-effects.js` + `_comic-carousel.scss`):

1. The current slide begins leaving.
2. Speed lines appear.
3. A wind trail crosses the transition area.
4. The next slide enters.
5. A brief impact flash displays.
6. The new content settles into place.

The decorative layers are injected with `aria-hidden="true"`, are non-interactive, never cover controls, and are not injected at all when `prefers-reduced-motion` is enabled.

---

## Component Catalog

Component styles live in `assets/src/scss/components/`:

| Component | File | Notes |
| --- | --- | --- |
| **Buttons** | `_comic-button.scss` | Impact and outline variants, offset shadows. |
| **Cards** | `_comic-card.scss` | Panel-framed cards with fill image areas, titles, body, date. |
| **Banners** | `_comic-banner.scss` | High-contrast action strips (split, primary, secondary). |
| **Carousels** | `_comic-carousel.scss` | Hero and card carousel layouts plus the Level 3 FX layers. |
| **Accordion** | `_comic-accordion.scss` | FAQ accordion with animated state. |
| **Modal** | `_comic-modal.scss` | Comic-styled modal. |
| **Badge** | `_comic-badge.scss` | Comic badges/eyebrows. |
| **Speech Bubble** | `_speech-bubble.scss` | Comic speech-bubble shapes. |
| **Search** | `_search.scss` | Header/offcanvas/sidebar search forms. |
| **Patterns** | `_comic-patterns.scss` | Styles supporting the pattern catalog. |

---

## JavaScript Architecture

Bundled to a single minified file (`assets/dist/js/theme.min.js`) with esbuild and loaded with `defer` in the footer. Each module guards against missing elements and duplicate initialization.

| Module | File | Responsibility |
| --- | --- | --- |
| **Main** | `main.js` | Entry point; runs all initializers on DOM-ready. |
| **Bootstrap** | `bootstrap.js` | Imports only the plugins in use: **Collapse, Dropdown, Carousel, Modal, Offcanvas**. |
| **Accessibility** | `accessibility.js` | Skip-link focus handling. |
| **Carousel Effects** | `carousel-effects.js` | Level 3 wind-trail/speed-line/impact sequence; dynamic card-carousel indicator generation; forces a first active slide for query-driven card carousels; fully disabled under `prefers-reduced-motion`. |
| **Scroll Effects** | `scroll-effects.js` | Single `IntersectionObserver` adds `is-revealed` to `[data-ct-reveal]` targets (threshold 0.15). Content-first: elements stay visible without JS. |
| **Global Behaviors** | `global-behaviors.js` | Dynamic copyright year (`[data-ct-year]`) and offcanvas mobile-nav accessibility attributes. |

---

## theme.json Configuration

`theme.json` (schema version 3) drives editor-compatible global styling:

- **Layout** — `contentSize` `680px`, `wideSize` `1200px`.
- **Appearance tools** — enabled.
- **Colors** — default palette enabled plus the Comic Classic palette (Comic Red, Comic Yellow, Comic Blue, Ink Black, Paper White, Newsprint), one gradient (`comic-burst`), and one duotone (`comic-ink`).
- **Spacing** — custom scale (`defaultSpacingSizes` off) from XS `0.25rem` to 3XL `4rem`; units `px, %, rem, vw, vh, fr`.
- **Typography** — fluid enabled, drop cap enabled; two font families (Display, Body); five fluid font sizes from Small `0.875rem` to XX-Large `clamp(2.75rem, 2.2rem + 2.75vw, 5rem)`; font style, weight, letter spacing, text decoration, and text transform toggles enabled.
- **Global styles** — background/text use the palette custom properties; headings use the display font, weight 900, `line-height 1.1`, uppercase; links use the primary color without underline; buttons are square (`border-radius 0`), weight 900, uppercase.

---

## PHP Architecture

`functions.php` is the bootstrap and loads the `inc/` modules:

| File | Responsibility |
| --- | --- |
| `inc/setup.php` | `after_setup_theme`: text domain, theme support (`automatic-feed-links`, `responsive-embeds`, `align-wide`, `wp-block-styles`, `custom-line-height`, `custom-units`, `appearance-tools`, `editor-styles`), and loads the compiled CSS as the editor stylesheet. |
| `inc/theme-support.php` | Registers the three navigation menus, the four pattern categories, and the registered block styles. |
| `inc/enqueue.php` | Enqueues `assets/dist/css/theme.min.css` and `assets/dist/js/theme.min.js` (footer, `defer`) only if the built files exist. |
| `inc/patterns.php` | Auto-registers every `patterns/*.php` file under a `comic-theme/<file>` slug. |
| `inc/helpers.php` | Shared helpers: `comic_theme_version()` and `comic_theme_attr()`. |

---

## Accessibility

- Keyboard-navigable with visible focus states and a **skip link** (`ct-skip-link` → `#site-main`).
- Logical heading hierarchy on the landing page.
- `prefers-reduced-motion` honored across all animations and carousel effects.
- Accessible carousel / accordion / modal / offcanvas wiring (labels, `aria-current`, focus).
- Decorative FX layers are `aria-hidden` and non-interactive.
- Screen-reader-only utility (`ct-sr-only`) and visually-hidden mixin.

---

## Performance

- Minified single CSS/JS assets; no CDN; no render-blocking theme scripts (JS loads with `defer`).
- Fluid typography and reserved image aspect ratios limit layout shift.
- Bootstrap limited to the modules actually used (CSS and JS).
- Decorative carousel effects are progressive enhancements.

---

## Documentation

Development documentation lives in `docs/` and is not shipped to the WordPress.org directory:

- `PROJECT_PLAN.md` — phase-by-phase project plan.
- `PROJECT_STATUS.md` — current project status.
- `DECISIONS.md` — architecture decision records.
- `CHANGELOG_DEVELOPMENT.md` — development changelog.
- `DEVELOPMENT_AGENT_HARNESS.md` — agent harness documentation.
- `mejoras_plan.md` — improvements plan.
- `VISUAL_IMPROVEMENTS_PLAN.md` — visual improvements plan.
- `phase-reports/` — `phase-01.md` … `phase-13.md` and `phase-VR.md`.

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
