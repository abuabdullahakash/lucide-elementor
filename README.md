# Lucide Elementor Addon

Ultra-lightweight **Lucide Icons (`v1.89.0`)** integration for **Elementor** and **JetEngine Iconpicker**, plus a custom Elementor Icon widget with conflict-free CSS scoping, `woff2`-only delivery, and full styling controls.

[![Download Plugin ZIP](https://img.shields.io/badge/Download%20Plugin%20ZIP-v2.1.0%20(1--Click%20Install)-2563eb?style=for-the-badge&logo=wordpress&logoColor=white)](https://github.com/abuabdullahakash/lucide-elementor/releases/latest/download/lucide-elementor.zip)

[![CI](https://github.com/abuabdullahakash/lucide-elementor/actions/workflows/ci.yml/badge.svg)](https://github.com/abuabdullahakash/lucide-elementor/actions/workflows/ci.yml)
[![Release](https://img.shields.io/github/v/release/abuabdullahakash/lucide-elementor?label=release)](https://github.com/abuabdullahakash/lucide-elementor/releases/latest)
[![Downloads](https://img.shields.io/github/downloads/abuabdullahakash/lucide-elementor/total?label=downloads)](https://github.com/abuabdullahakash/lucide-elementor/releases)
![WordPress 5.8 - 7.1](https://img.shields.io/badge/WordPress-5.8%20--%207.1-21759b?logo=wordpress&logoColor=white)
![PHP 7.4 - 8.5](https://img.shields.io/badge/PHP-7.4%20--%208.5-777bb4?logo=php&logoColor=white)
![Lucide v1.89.0](https://img.shields.io/badge/Lucide%20Icons-v1.89.0%20(2506%20classes)-059669)
![Elementor 3.0+](https://img.shields.io/badge/Elementor-3.0%2B-92003b)
![JetEngine 3.4+](https://img.shields.io/badge/JetEngine-3.4%2B-0284c7)
[![License: GPL v2+](https://img.shields.io/badge/License-GPLv2%2B-orange.svg)](LICENSE)

---

## 1-Click Installation

1. Click the blue **Download Plugin ZIP** button above to download `lucide-elementor.zip`.
2. In your WordPress admin dashboard, go to **Plugins → Add New → Upload Plugin**.
3. Upload `lucide-elementor.zip`, click **Install Now**, and then **Activate**.
4. Open any Elementor page, add an **Icon** or **Lucide Icon** widget, and pick **Lucide Icons** in the Icon Library modal.

---

## Performance & Engineering Highlights (`v2.0.0`)

- **~98% Smaller Package Footprint (`21.6 MB` → `~380 KB` ZIP):** Dropped obsolete legacy `.svg` (`19.14 MB`), `.eot`, `.ttf`, and `.woff` fonts in favor of a single compressed `lucide.woff2` (`334 KB`) with `font-display: swap`.
- **Updated Upstream Lucide `v1.89.0`:** Upgraded from Lucide `v1.21.0` (`1,737` icons) to `lucide-static` **`v1.89.0`** (**2,506** icon classes/aliases).
- **Zero Theme / Plugin CSS Collisions:** Scoped every selector cleanly under `.lucide[class^="icon-"]` and `.lucide.icon-<slug>::before` in [assets/lucide.css](assets/lucide.css) and [assets/editor.css](assets/editor.css) so themes, WooCommerce, and JetEngine `.icon-*` classes are never overridden.
- **Clean Elementor Architecture:** Single non-duplicate stylesheet registration in `elementor/icons_manager/additional_tabs`, native border width/color controls on Elementor's Icon widget, `$this->print_render_attribute_string()` escaping, and safe JS null guards in `content_template()`.

---

## Features & Usage

### 1. Elementor Icon Library Integration
Every native Elementor widget that supports the Icon Manager (**Icon**, **Icon Box**, **Button**, **Icon List**, **Social Icons**, etc.) automatically displays the **Lucide Icons** tab with instant keyword search across all `v1.89.0` icons.

### 2. Custom `Lucide Icon` Widget
- Search **General → Lucide Icon** in the Elementor widget panel.
- Supports **Default**, **Stacked**, and **Framed** views (`Circle` / `Square` shapes), dynamic URLs, responsive sizing, rotation, normal/hover primary/secondary/border colors, and border radius controls.

### 3. Extended Border Controls on Core Elementor `Icon` Widget
Adds **Custom Border Width** and **Normal / Hover Border Color** directly inside Elementor's core Icon widget **Style → Icon** section.

### 4. JetEngine Iconpicker (`Icon Library`) Integration
1. In any JetEngine Meta Box, CPT, or Repeater field, set **Field type** to **Iconpicker** and select **Lucide Icons** in **Icon Library** (`JetEngine 3.4+`).
2. On Post Edit screens, search across all `2,506` Lucide icons (such as `layout-grid`, `layout-dashboard`, or `sparkles`) inside JetEngine's picker.
3. On the frontend, display saved icons using JetEngine **Dynamic Field → Filter field output → Embed icon from Iconpicker** — `lucide.css` loads automatically and conditionally only on pages rendering a Lucide icon.

---

## Architecture

```text
lucide-elementor/
├── lucide-elementor.php         # Plugin bootstrap, version constants, Elementor/PHP guards & i18n
├── readme.txt                   # WordPress.org plugin directory readme
├── CHANGELOG.md                 # Release notes
├── LICENSE                      # GNU GPLv2+ license
├── includes/
│   ├── class-plugin.php                 # Registers Elementor tab, editor CSS, widget & icon border controls
│   └── class-jetengine-integration.php  # Registers Lucide Icons in JetEngine Iconpicker Icon Library
├── widgets/
│   └── class-icon-widget.php    # Elementor Lucide Icon widget + Backbone live preview template
└── assets/
    ├── lucide.woff2             # Lucide v1.89.0 WOFF2 webfont (334 KB)
    ├── lucide.css               # Scoped .lucide CSS with font-display: swap
    ├── lucide.json              # Searchable Elementor Icon Manager index (2,506 classes)
    └── editor.css               # Scoped 32px Icon Manager preview sizing
```

---

## Verification & Compatibility

- **PHP CI Matrix:** Verified syntax checks (`php -l`) across **PHP 7.4, 8.1, 8.2, 8.3, 8.4, and 8.5** via [GitHub Actions](.github/workflows/ci.yml).
- **Asset Integrity Check:** Verified `lucide.woff2`, `lucide.json` JSON validity (`2,000+` icons including `sparkles`), `font-display: swap`, and zero unscoped `[class^="icon-"]` rules in CI.
- **WordPress & Elementor Target:** Built for **WordPress 5.8 through 7.1** and **Elementor 3.0+**.

---

## Author & Licenses

- **Author:** Abu Abdullah Akash ([GitHub](https://github.com/abuabdullahakash) · [LinkedIn](https://www.linkedin.com/in/akash-wpexpert))
- **Plugin Code License:** [GPLv2 or later](LICENSE)
- **Bundled Lucide Icons:** Copyright (c) Lucide Contributors (ISC License)
