# Changelog

All notable changes to **Lucide Elementor Addon** are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [2.0.0] - 2026-12-08

### Added
- **Lucide Icons Upgraded to `v1.89.0` (`lucide-static`):** Expanded `assets/lucide.json` and `assets/lucide.css` from `v1.21.0` (1,737 icons) to `v1.89.0` (**2,506** icon classes/aliases).
- **Internationalization & Versioning Constants:** Added `LUCIDE_ELEMENTOR_VERSION`, `LUCIDE_ELEMENTOR_LUCIDE_VERSION`, `LUCIDE_ELEMENTOR_FILE`, and `load_plugin_textdomain()` on `init`.
- **Automated CI & Packaging:** Added PHP `7.4 - 8.5` + Asset Integrity CI workflow and clean `lucide-elementor.zip` GitHub Release packaging.

### Changed & Optimized
- **98% Size Reduction (`woff2`-Only Delivery):** Removed obsolete `19.14 MB` `lucide.svg`, `lucide.eot`, `lucide.ttf`, and `lucide.woff` legacy font binaries, leaving a crisp single `lucide.woff2` (`334 KB`) with `font-display: swap`.
- **Namespace-Isolated CSS (`assets/lucide.css`, `assets/editor.css`):** Scoped base and glyph selectors strictly to `.lucide[class^="icon-"]` and `.lucide.icon-<slug>::before` so third-party `.icon-*` styles (themes, WooCommerce, JetEngine) are never overridden.

### Fixed
- **Elementor Integration (`includes/class-plugin.php`):** Removed duplicate CSS enqueue inside `add_lucide_icons_tab()`, updated tab badge icon to `lucide icon-sparkles`, guarded `ELEMENTOR_VERSION` constant check, and added object guard in `inject_icon_border_controls()`.
- **Widget Escaping & Null Guards (`widgets/class-icon-widget.php`):** Switched default icon to `lucide icon-sparkles`, replaced raw `echo $this->get_render_attribute_string()` with `$this->print_render_attribute_string()`, whitelisted `$icon_tag`, removed unused `$fallback_defaults` dead code, and added null check in `content_template()`.
- **Compatibility Metadata:** Updated `Requires PHP: 7.4`, `Tested up to: 7.1`, and `Elementor tested up to: 3.28`.

## [1.0.0] - 2024-03-01
- Initial release with Lucide `v1.21.0` icon tab integration and custom Elementor Icon widget.
