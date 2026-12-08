=== Lucide Elementor Addon ===
Contributors: abuabdullahakash
Tags: elementor, icons, lucide, widget, icon library
Requires at least: 5.8
Tested up to: 7.1
Stable tag: 2.0.0
Requires PHP: 7.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Ultra-lightweight Lucide Icons (v1.89.0) integration and custom icon widget for Elementor.

== Description ==

Lucide Elementor Addon integrates the updated Lucide Icons (`v1.89.0`) library natively into the Elementor Icon Manager. Search, pick, style, rotate, and frame over 2,500 crisp icon glyphs (`lucide-static` v1.89.0) directly inside any Elementor widget using `woff2`-only webfont delivery and strictly scoped CSS.

= Features =
* **Updated Lucide v1.89.0 Library:** 2,500+ crisp vector icon entries (`lucide.json`) powered by `lucide-static` v1.89.0.
* **Ultra-Lightweight `woff2`-Only Bundle:** Removed legacy `19.14 MB` SVG/EOT/TTF/WOFF font files for a ~98% smaller plugin footprint with `font-display: swap`.
* **Conflict-Free CSS Scoping:** All selectors are strictly scoped to `.lucide` (`.lucide[class^="icon-"]`) so WooCommerce, JetEngine, and third-party themes using `.icon-*` never conflict.
* **Dedicated Lucide Icon Widget + Border Controls:** Includes native styling, hover states, stacking/framing shapes, dynamic links, and custom border controls for Elementor's Icon widget.

== Installation ==

1. Download `lucide-elementor.zip` from the latest GitHub Release.
2. Upload `lucide-elementor.zip` via **WordPress Admin > Plugins > Add New > Upload Plugin** and click **Install Now**.
3. Activate the plugin through the **Plugins** screen in WordPress.
4. Open any Elementor page, add an Icon or Lucide Icon widget, and pick **Lucide Icons** from the Icon Library.

== Frequently Asked Questions ==

= Do I need Elementor Pro for this to work? =
No, this plugin works cleanly with Elementor Free and Pro (v3.0.0 or greater).

= Will these icons slow down my website or break theme icons? =
No. It serves a single compressed `.woff2` font with `font-display: swap`, and every selector is scoped strictly under `.lucide`.

== Changelog ==

= 2.0.0 =
* Updated bundled Lucide Icons from v1.21.0 (1,737 entries) to v1.89.0 (2,506 icon classes/aliases).
* Switched to `woff2`-only font delivery and removed `19.14 MB` legacy `.svg`/`.eot`/`.ttf`/`.woff` files (98% size reduction).
* Scoped all CSS selectors under `.lucide` and added `font-display: swap` to eliminate theme/WooCommerce/JetEngine `[class^="icon-"]` collisions and FOIT.
* Fixed duplicate stylesheet enqueue in `add_lucide_icons_tab()`, updated default widget icon to `lucide icon-sparkles`, removed dead code, added `$this->print_render_attribute_string()`, added JS null guard in `content_template()`, and hooked `load_plugin_textdomain()`.
* Updated WordPress `5.8 - 7.1` & PHP `7.4 - 8.5` compatibility metadata and added clean `lucide-elementor/` release ZIP packaging.

= 1.0.0 =
* Initial release with Lucide Icons support.
