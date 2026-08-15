# Changelog

All notable changes to the Evelia theme are documented in this file.

## 1.0.0 — Initial release

### Repository analysis

- Audited the source repository end to end. It contained no Hostinger Horizons React/Vite/PocketBase project (a single-line `README.md` only) — documented in full in `MIGRATION_PLAN.md`, along with the engineering decisions made to proceed responsibly.

### Converted / built from scratch

- Complete WordPress theme skeleton: `style.css`, `functions.php`, `index.php`, `header.php`, `footer.php`, `front-page.php`, `home.php`, `page.php`, `single.php`, `archive.php`, `search.php`, `404.php`, `comments.php`, `searchform.php`, `sidebar.php`.
- Page templates: **Evelia – Wishlist** (`page-templates/template-wishlist.php`).
- Template parts for header (announcement bar, main header, mobile menu, search flyout), homepage (hero, USP row, categories, featured products, brand story, ingredients highlight, before/after, testimonials, Instagram strip, newsletter), content (post/page loop, before/after slider), and footer widgets.
- WooCommerce integration: theme support declarations, product-card template override (`woocommerce/content-product.php`), shop toolbar/filter sidebar, quick view modal, lightweight built-in wishlist, cart/checkout UX (free-shipping progress bar, trust badges, cross-sell rail), and full support for variable products/variations, related products, upsells, and cross-sells.
- Luxury skincare product fields: ingredients, benefits, how-to-use steps (custom meta box), a real global "Skin Type" WooCommerce attribute (auto-provisioned on activation), and a before/after comparison slider.
- **Evelia Theme Options** admin screen: Header, Homepage Sections (drag-reorder + per-section content/spacing/animation editor), Product Page, Shop Page, Cart & Checkout, Global Design (colors/typography/layout/buttons/effects), Saudi Business Verification, and Social & SEO tabs — a dependency-free, schema-driven engine (`inc/theme-options/`).
- Saudi Business Verification integration: settings UI + unmodified front-end seal script/markup output with position controls (bottom-left/bottom-right/custom).
- Full Arabic RTL support: logical-property-based CSS, dedicated `rtl.css`, Arabic (Tajawal) font loading.
- Performance module: deferred scripts, dequeued default WooCommerce stylesheets, LCP hero-image preload, disabled emoji payload, heartbeat throttling.
- Security module: sanitization/validation helpers used by every settings/meta-box write path, security response headers, author-enumeration protection, disabled file editor.
- SEO module: meta description, canonical URL, Open Graph/Twitter Card tags, Product and Organization JSON-LD (auto-deferring to a dedicated SEO plugin if one is active).
- Block editor extras: block styles (`is-style-evelia-outline`, `is-style-evelia-card`, `is-style-evelia-dotted`) and a starter "Story Split" block pattern.
- Documentation: `README.md`, `MIGRATION_PLAN.md`, `readme.txt`, this changelog.

### Fixes found and resolved during live testing

A disposable WordPress + WooCommerce install (MariaDB, WP-CLI, PHP's built-in server) was used to actually activate and exercise the theme rather than relying on static review alone. Issues found and fixed:

- **Fatal error** — `Evelia_Customize_Link_Control` extended `WP_Customize_Control` at file-load time, before WordPress core had loaded that class outside of an actual Customizer request (e.g. under WP-CLI). Moved the class into its own file, loaded only from inside the `customize_register` callback.
- **Theme Options defaults not applying pre-save** — settings only reflected their schema defaults after a store owner manually opened and saved Theme Options once. Reworked `evelia_get_option()` to merge the full schema-declared default tree with whatever has actually been saved, on every request.
- **Storage namespace mismatches** — the "Global Design" and "Social & SEO" tabs stored their fields nested under `design.*` / `social_seo.*`, but several consumers (`inc/enqueue.php`, `inc/seo.php`, footer widgets, Instagram section) read them from the wrong top-level namespace, so colors/typography/social links/SEO defaults silently never applied. Fixed all call sites.
- **PHP 8.1 deprecation warnings** — the settings sanitizer could pass `null` into `sanitize_text_field()`/`sanitize_textarea_field()` for fields absent from a partial submission. Added `evelia_options_normalize_raw()` to fall back to the field's declared default first.
- **RTL stylesheet never loaded** — WordPress does not automatically enqueue `rtl.css` without an explicit opt-in; added an explicit `is_rtl()` enqueue in `inc/enqueue.php`.
- **Admin submenu race condition** — the Newsletter Subscribers submenu was registered on `admin_menu` before the parent Evelia menu (due to file include order), returning a 403. Fixed by running it at a later hook priority.
- **WordPress Theme Check compliance** — removed a custom post type (`register_post_type()` is plugin-territory; subscribers are now stored as a simple option), removed `remove_action` calls against `wp_generator`/`rsd_link`/`wp_shortlink_wp_head` (also plugin-territory per theme-review guidelines), replaced the deprecated-pattern `sanitize_url()` call with `esc_url_raw()`, added `readme.txt`, added a copyright notice, added `wp_link_pages()`, added `add_theme_support( 'custom-header' )`, registered block styles/patterns, added the recommended core CSS classes (`.alignleft`, `.alignright`, `.aligncenter`, `.wp-caption`, `.wp-caption-text`, `.gallery-caption`, `.sticky`, `.bypostauthor`), and compressed `screenshot.png` from ~876 KB to ~160 KB. The theme now **passes** Theme Check with zero REQUIRED/WARNING items.

### Known limitations

- Automated testing covered functional/error-free rendering, the Theme Options save pipeline, RTL, and Theme Check compliance. Visual/manual QA across a real desktop+mobile browser matrix (Chrome/Safari/Firefox/Edge/Samsung Internet) was not possible in this sandbox (no GUI browser available) — the CSS relies only on long-supported standard features (Grid, custom properties, logical properties, `clip-path`), so no known compatibility risk, but a human visual pass is still recommended before launch.
- No original Horizons brand assets (logo, product photography, copy) exist in the source repository; every visible piece of brand identity in this theme is a clearly-labelled, fully editable placeholder default (Theme Options, product data, media library), by design — see `MIGRATION_PLAN.md`.
