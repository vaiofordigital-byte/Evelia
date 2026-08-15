# Evelia — Premium WordPress + WooCommerce Theme

Evelia is a production-ready WordPress theme for luxury skincare and beauty brands, built on WooCommerce. This repository **is** the theme — its root is a valid, installable WordPress theme directory.

> **Where did this come from?** This project started life as a repository named "Evelia" containing only a one-line README. There was no existing Hostinger Horizons React/Vite/PocketBase export to migrate. The full rationale, the repository audit, and the engineering decisions behind this build are documented in [`MIGRATION_PLAN.md`](./MIGRATION_PLAN.md) — read that first if you want the "why", this file is the "how".

## Highlights

- **Real WordPress theme**, not a page builder export: `style.css`, `functions.php`, full template hierarchy, WooCommerce template overrides, all following WordPress coding/escaping/sanitization conventions.
- **Evelia Theme Options** — a dedicated, dependency-free admin screen (not the native Customizer) covering:
  - Header (layout, logo size, height, announcement bar, mega menu, icons, sticky/mobile behaviour)
  - Homepage Sections — enable/disable, drag-to-reorder, and edit text/images/buttons/spacing/animation for every section
  - Product Page (gallery, price position, add-to-cart, badges, trust strip, skincare tabs, related/upsell counts)
  - Shop Page (grid columns per device, card style, filters, sorting, quick view, wishlist)
  - Cart & Checkout (free-shipping bar, trust badges, upsells, gift notes)
  - Global Design (colors, typography incl. Arabic font, spacing, buttons, shadows, animation) with desktop/tablet/mobile values
  - Saudi Business Verification (official seal integration)
- **WooCommerce, done properly**: variable products, related/upsell/cross-sell, reviews, quick view, a built-in wishlist, all through hooks and one targeted `content-product.php` override — not a full template fork.
- **Luxury skincare fields** on every product: ingredients, benefits, how-to-use steps, a real filterable "Skin Type" attribute, and a before/after comparison slider.
- **Full Arabic RTL support**: logical CSS properties throughout, a dedicated `rtl.css`, and Arabic-friendly typography.
- **Official Saudi Business Verification seal** — loads the government-issued script/markup unmodified, with placement controls.
- **Performance & security by default**: no forced Node build step, deferred scripts, WooCommerce's default CSS dequeued in favour of one design-token-driven stylesheet, disabled emoji payload, security headers, author-enumeration protection, and schema-validated/sanitized settings.
- **Verified against the official [Theme Check](https://wordpress.org/plugins/theme-check/) plugin** on a live WordPress + WooCommerce install — see "Testing" below.

## Requirements

- WordPress 6.3+
- PHP 7.4+ (tested on 8.3)
- WooCommerce 8.0+ (the theme activates without it, but shop/cart/checkout/product features need it)

## Installation

1. Download/zip this repository (see "Building an installable zip" below) or point your hosting deploy at this repo directly with `wp-content/themes/evelia` as the target.
2. In `wp-admin`, go to **Appearance → Themes → Add New → Upload Theme**, upload the zip, and click **Activate**.
3. Install & activate the **WooCommerce** plugin if you haven't already.
4. Go to **Evelia** in the main admin menu to configure everything (see below).
5. Set your logo/site title under **Appearance → Customize → Site Identity**.

## Where things live

```
style.css                     Theme header (WordPress requires this) + minimal safety-net CSS
functions.php                 Bootstraps every module under inc/
rtl.css                       Right-to-left overrides (auto-loaded when is_rtl())
header.php / footer.php       Site chrome
front-page.php                Homepage section renderer (reads Theme Options)
page.php / single.php / …     Standard WP template hierarchy
searchform.php / comments.php
page-templates/               Selectable page templates (e.g. Wishlist)
template-parts/
  header/                     Announcement bar, main header, mobile menu, search flyout
  homepage/                   One file per homepage section (hero, categories, testimonials, …)
  content/                    Post/page loop partials, before/after slider partial
  footer/                     Footer widget columns
woocommerce/                  Targeted WooCommerce template overrides (content-product.php, single-product tabs)
inc/
  setup.php                   Theme supports, menus, sidebars, image sizes
  enqueue.php                 Asset loading + Theme-Options-driven dynamic CSS variables
  performance.php             Script loading strategy, dequeues, lazy-load, LCP preload
  security.php                Sanitization helpers, hardening, header response policy
  seo.php                     Meta tags, Open Graph, Product/Organization JSON-LD
  blocks.php                  Block editor styles/patterns
  newsletter.php              Newsletter capture (option-based, no custom post type/table)
  admin-assets.php            Shared admin JS/CSS loader (Theme Options + product meta box)
  customizer.php              Minimal native-Customizer integration (Site Identity + deep link)
  theme-options/              The Theme Options engine: schema (fields.php), renderer/sanitizer
                               (render-helpers.php), controller (class-evelia-theme-options.php)
  woocommerce/                WooCommerce theme support, product fields/display, shop display,
                               cart/checkout display
  saudi-business/             Saudi Business Verification seal output
assets/
  css/                        One small stylesheet per concern (variables, base, layout, header,
                               footer, homepage, buttons/forms, woocommerce, product-single,
                               account/cart/checkout, utilities, admin panel, editor style)
  js/                         theme.js (front-end chrome), woocommerce.js (quick view/wishlist/
                               filters), admin-theme-options.js (Theme Options screen behaviour)
  images/                     Original inline-SVG-friendly placeholder art (no bundled photos)
languages/                    evelia.pot translation template
```

## Theme Options architecture (why it's not the Customizer)

WordPress's native Customizer is known to slow down badly once a theme registers hundreds of controls, because every control lives behind a live-preview `postMessage` bridge into an iframe. Evelia instead ships a plain `wp-admin` page (**Evelia → Theme Options**): every tab panel is rendered once by PHP, and a small vanilla-JS file only toggles `display` between tabs and lazily initializes the one JS-heavy widget (drag-to-reorder for homepage sections). There's no virtual DOM, no bundler, no Node build step — which also means the theme installs and works from a plain zip upload, with nothing else to run.

Every setting lives in one serialized option (`evelia_theme_options`), merged on every request with the complete set of schema-declared defaults (see `inc/theme-options/fields.php` and `evelia_get_option()` in `inc/template-tags.php`), so a fresh install already looks fully configured — nothing depends on a store owner opening and re-saving the settings screen first.

Adding a new setting is a one-line addition to the schema in `fields.php`; the renderer and sanitizer in `render-helpers.php` pick it up automatically for any of the supported field types (`text`, `textarea`, `number`, `range`, `color`, `select`, `toggle`, `url`, `image`, `gallery`).

## Luxury skincare product fields

Every WooCommerce product gets an **"Evelia Skincare Details"** meta box (Product edit screen) for:

- **Ingredients** (one per line)
- **Benefits** (one per line)
- **How to Use** (ordered steps, one per line)
- **Before / After** images

**Skin Type** is provisioned as a real, global WooCommerce product attribute (`pa_skin-type`) on first activation, so it also works as a shop-page filter — no duplicate data entry between "badges" and "filters".

These surface automatically as extra product tabs (Ingredients / Benefits / How to Use), a skin-type badge row, and a before/after slider — each individually toggleable under **Evelia → Theme Options → Product Page**.

## Saudi Business Verification

Go to **Evelia → Theme Options → Saudi Business Verification**:

1. Toggle it on.
2. Paste your **Saudi Business Seal Token**.
3. Choose **Bottom left**, **Bottom right**, or **Custom placement** (with pixel offsets).

The theme then prints, unmodified, in the footer:

```html
<script src="https://authenticate.saudibusiness.gov.sa/EAuthSealApi/seal.js" async></script>
<div class="sbc-verify-seal" data-token="YOUR_TOKEN" data-position="bottom-left"></div>
```

Only the *position of the wrapper* is themed (via CSS custom properties); the seal's own markup/script/styling contract is left exactly as issued.

## RTL / Arabic

Set your site language to Arabic (or any RTL language) under **Settings → General**. The theme:

- Uses CSS logical properties (`margin-inline-*`, `inset-inline-*`, etc.) throughout, so most layout mirrors automatically.
- Loads a dedicated `rtl.css` (WordPress does not do this automatically without an explicit opt-in — see `inc/enqueue.php`) for the handful of things that need an explicit RTL variant (off-canvas menu direction, before/after slider, seal placement, icon-action offsets).
- Loads **Tajawal** for Arabic body/heading text alongside the Latin fonts (configurable under **Evelia → Theme Options → Global Design → Typography**).

## Performance & security notes

- WooCommerce's bundled `woocommerce-general/-layout/-smallscreen` stylesheets are dequeued in favour of this theme's own design-token-driven CSS (`assets/css/woocommerce.css`), avoiding duplicate/conflicting rules.
- Front-end scripts are deferred; the homepage hero image is preloaded with `fetchpriority="high"` instead of lazy-loaded (the largest above-the-fold image should never be lazy-loaded).
- Emoji detection script/style is disabled. Per WordPress.org theme-review policy, this theme does **not** remove other core `wp_head` output (generator tag, RSD link, shortlink) — that's a decision for a dedicated plugin, not a theme.
- Every Theme Options field is sanitized server-side against an explicit allow-list per field type (see `evelia_options_sanitize_value()`); nonces + capability checks guard every write path (Theme Options save, product meta box save, AJAX endpoints).
- `DISALLOW_FILE_EDIT` is set, author-enumeration via `?author=1` is blocked, and baseline security response headers are sent.

## Testing performed

This theme was built and verified against a real, disposable WordPress install in this environment (MariaDB + WP-CLI + PHP's built-in server), not just linted:

- Installed WordPress + WooCommerce, activated the theme, and confirmed zero PHP notices/warnings/deprecations/fatals (`WP_DEBUG_LOG`) across the homepage, shop, product (simple **and** variable/variation), category, cart, checkout, My Account, search, 404, and every Theme Options/product-edit admin screen.
- Exercised the full Theme Options save pipeline (form submit → sanitize → persist → re-render) and confirmed saved values, including the Saudi Business Verification seal placement and homepage section reordering/enable-disable, take effect immediately on the front end.
- Verified RTL output (`dir="rtl"`, mirrored layout, `rtl.css` loading) by switching the site language to Arabic.
- Verified the built-in AJAX endpoints (quick view, wishlist hydration, newsletter signup).
- Ran the official [Theme Check](https://wordpress.org/plugins/theme-check/) plugin against the theme — **it passes** (all REQUIRED/WARNING items resolved; see `CHANGELOG.md`).
- `php -l`'d every PHP file and `node --check`'d every JS file.

Browser-matrix testing (Chrome/Safari/Firefox/Edge/Samsung Internet) requires a GUI environment this sandbox doesn't have; the CSS uses only broadly-supported, well-established properties (CSS Grid, custom properties, `clip-path`, logical properties), all of which have full support across current versions of those browsers.

## Building an installable zip

No Node/Composer build step is required to run the theme. To produce a distributable zip:

```bash
bash bin/build-zip.sh
```

This creates `dist/evelia.zip` containing exactly the theme files (excluding this repo's own docs/tooling), ready for **Appearance → Themes → Add New → Upload Theme**.

## Documentation

- [`MIGRATION_PLAN.md`](./MIGRATION_PLAN.md) — Phase 1 repository analysis and migration/engineering plan.
- [`CHANGELOG.md`](./CHANGELOG.md) — version history and the full list of fixes found during live testing.
- [`readme.txt`](./readme.txt) — WordPress.org-style theme readme (also shown in `wp-admin`).

## License

GPL v2 or later. See `readme.txt` for bundled third-party font licensing.
