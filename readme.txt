=== Evelia ===

Contributors: eveliastudio
Requires at least: 6.3
Tested up to: 6.6
Requires PHP: 7.4
Version: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Tags: e-commerce, custom-colors, custom-logo, custom-menu, editor-style, featured-images, full-width-template, rtl-language-support, translation-ready, theme-options

A premium, performance-focused WordPress + WooCommerce theme for luxury skincare and beauty brands, with a dependency-free Theme Options control center, full Arabic RTL support, and an official Saudi Business Verification seal integration.

== Description ==

Evelia is a complete WooCommerce storefront theme built for premium skincare and beauty brands. It ships with:

* A dedicated, fast "Theme Options" control center (Appearance-independent admin screen under **Evelia** in the WordPress dashboard) covering header layout, homepage section builder (enable/disable/reorder/edit every section), product page controls, shop page controls, cart & checkout UX, and a global design system (colors, typography, spacing, buttons) with desktop/tablet/mobile values.
* First-class WooCommerce support: products, categories, variable products, related products, upsells, cross-sells, reviews, a custom quick-view modal, and a lightweight built-in wishlist.
* Luxury-skincare product fields: ingredients, benefits, how-to-use steps, skin type (as a real, filterable WooCommerce product attribute), and a before/after image comparison slider.
* Full right-to-left (Arabic) language support with logical-property-based CSS and a dedicated `rtl.css`.
* An official Saudi Business Verification seal integration (Evelia -> Theme Options -> Saudi Business Verification), loading the government-issued `seal.js` and seal markup unmodified, with position controls.
* Performance and security defaults: minimal/no bundled build tooling required, deferred scripts, dequeued redundant WooCommerce core styles, disabled emoji script, security response headers, author-enumeration protection, and full input sanitization/escaping.

== Installation ==

1. In your WordPress dashboard, go to **Appearance -> Themes -> Add New -> Upload Theme** and upload the theme zip, or extract it into `wp-content/themes/evelia`.
2. Activate **Evelia** from **Appearance -> Themes**.
3. Install and activate the **WooCommerce** plugin (Evelia is built for WooCommerce; the site still works without it, but shop/cart/checkout features require it).
4. Go to **Evelia -> Theme Options** in the dashboard to configure your header, homepage sections, product/shop pages, cart & checkout, global design, and (if applicable) Saudi Business Verification.
5. Upload your logo under **Appearance -> Customize -> Site Identity**.
6. Add products under **Products -> Add New**; use the "Evelia Skincare Details" box on each product to add ingredients, benefits, and how-to-use steps.

== Frequently Asked Questions ==

= Does this theme require WooCommerce? =

The theme activates and looks correct without WooCommerce, but the shop, cart, checkout, and product-page features require the WooCommerce plugin.

= Where are all the customization options? =

Under **Evelia** in the main WordPress admin menu (not the native Customizer, which only hosts Site Identity - see Theme Options for everything else, including a fast, dedicated screen designed to stay responsive even with hundreds of settings).

= How do I add the Saudi Business Verification seal? =

Go to **Evelia -> Theme Options -> Saudi Business Verification**, enable it, paste your Saudi Business Seal Token, and choose a position (bottom-left, bottom-right, or a custom offset).

== Changelog ==

= 1.0.0 =
* Initial release.

== Copyright ==

Evelia WordPress Theme, Copyright 2026 Evelia Studio.
Evelia is distributed under the terms of the GNU General Public License v2 (or later).

Evelia bundles the following third-party resources:

* Playfair Display font, by Claus Eggers Sørensen, SIL Open Font License 1.1, https://fonts.google.com/specimen/Playfair+Display
* Jost font, by Owen Earl, SIL Open Font License 1.1, https://fonts.google.com/specimen/Jost
* Tajawal font, by Boutros International, SIL Open Font License 1.1, https://fonts.google.com/specimen/Tajawal

All other code, markup, and inline SVG icons are original work created for this theme.
