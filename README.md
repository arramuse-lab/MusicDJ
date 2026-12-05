# MusicDJ EPK — Minimalist DJ & Music Producer WordPress Theme

[![Live Preview](https://img.shields.io/badge/Live%20Preview-GitHub%20Pages-d91e2a?style=flat-square)](https://arramuse-lab.github.io/MusicDJ/88/)
[![WordPress Theme Check](https://img.shields.io/badge/WP%20Theme%20Check-0%20Warnings-16a34a?style=flat-square)](https://github.com/arramuse-lab/MusicDJ/releases/tag/v1.0.1)
[![Core Web Vitals](https://img.shields.io/badge/CLS-0.000-0f172a?style=flat-square)](https://arramuse-lab.github.io/MusicDJ/88/)
[![License](https://img.shields.io/badge/License-GPLv2%2B-334155?style=flat-square)](LICENSE)

A minimalist, modern **Electronic Press Kit (EPK)** classic WordPress theme built specifically for **DJs, music producers, and electronic artists** (showcased with the **Jenko Palmer** EPK concept). Engineered for visual elegance, fast Core Web Vitals (`0.000 CLS`, locally bundled SIL OFL 1.1 WOFF2 fonts), WCAG AA accessibility, and 100% **WordPress.org Theme Directory** compliance — with zero page-builder bloat.

- **Live Interactive Preview:** [https://arramuse-lab.github.io/MusicDJ/88/](https://arramuse-lab.github.io/MusicDJ/88/) *(try all 4 visual presets, discography filters, and one-click email copy live)*
- **Direct WordPress Theme Download (`v1.0.1`):** [Download `musicdj-epk.zip`](https://github.com/arramuse-lab/MusicDJ/raw/downloads/musicdj-epk.zip) · [SHA-256 Checksums](https://github.com/arramuse-lab/MusicDJ/raw/downloads/SHA256SUMS.txt)

---

## Design Screenshots

### 1. Studio Obsidian — Editorial Artist Hero (Default Dark Theme)
![MusicDJ EPK — Studio Obsidian Hero](assets/images/readme-hero.png)

### 2. Music & Releases — Featured Spotlight, Filterable Discography & Streaming Platforms
![MusicDJ EPK — Music & Releases Discography](assets/images/readme-discography.png)

### 3. Contact & Booking — Direct Email Copy, WhatsApp & Social Media Icons
![MusicDJ EPK — Contact, Booking & Social Media Platforms](assets/images/readme-about-contact.png)

### 4. Gallery White — Warm Archival Light Preset (1-Click Switch)
![MusicDJ EPK — Gallery White Light Preset](assets/images/readme-gallery-white.png)

### 5. Mobile Responsive (`375px`–`390px`, Zero Horizontal Overflow)
<p align="center">
  <img src="assets/images/readme-mobile.png" alt="MusicDJ EPK Mobile Responsive Layout" width="320" />
</p>

---

## Key Features

- **Editorial Artist Hero (`#top`)** — Monumental tracked `Space Grotesk` display typography for the stage name, customizable `@handle`, sonic positioning tagline, primary Listen & Booking actions, quick streaming platform links, and crisp `1:1` framed artist portrait with eager LCP preloading and `0.000 CLS`.
- **Music & Releases (`#music`)** — Featured Release Spotlight card, WAI-ARIA keyboard-accessible category filter tabs (*All*, *Singles & EPs*, *Remixes*, *DJ Sets*), editorial discography tracklist with durations/years and per-track streaming links (**YouTube**, **SoundCloud**, **Spotify**, **Apple Music** with left-aligned SVG icons), plus dedicated streaming platform cards.
- **About & Artist Fact Sheet (`#about`)** — Artist pull-statement, concise editorial biography, and structured press specifications (*Sound*, *Catalog*, *Performances*, *Press Assets*).
- **Contact & Booking (`#contact`)** — Direct booking email bar with accessible **1-Click Copy** (`aria-live="polite"` with automatic clipboard fallback), Direct Message / WhatsApp & Official Press / Linktree CTAs, plus **Social Media & Platforms** pills with crisp inline SVG icons aligned to the left of each label (**Instagram**, **TikTok**, **Threads**, **YouTube**, **SoundCloud**, **Spotify**, **Apple Music**, plus **X**, **Facebook**, **Bandcamp**, **Mixcloud**, **Beatport**) integrated with WordPress's native Social Links Menu.
- **4 Built-In Visual Presets (`Appearance → MusicDJ EPK Settings`)**:
  1. **Studio Obsidian** *(Default)* — Matte dark studio palette (`#0A0A0C`) with bone typography and studio crimson accent (`#D91E2A`).
  2. **Gallery White** — Warm archival paper light press kit (`#F6F5F1`) with crisp ink typography.
  3. **Liquid Glass** — Smoked translucent glass (`22%` surface opacity, `18px` blur) with borderless cards and radial studio glow.
  4. **Monochrome Press** — Sharp `0px` Swiss hairline geometry.
- **Full Classic WordPress Architecture** — Semantic HTML5 templates (`front-page.php`, `index.php`, `single.php`, `page.php`, `archive.php`, `search.php`, `404.php`, `comments.php`, `sidebar.php`, `searchform.php`), optional Left/Right/None sidebar, custom logo, custom header, custom background, custom block styles & patterns, and translation-ready `.pot` catalog.

---

## Quality & Compliance Verification

| Audit Layer | Result |
| --- | --- |
| **Official `WordPress/theme-check`** (WP 6.8.1) | **0** REQUIRED, **0** WARNING, **0** RECOMMENDED |
| **Static Compliance Audit (`audit_theme.sh`)** | **0 error(s), 0 warning(s)**, all PHP files pass `php -l` |
| **Core Web Vitals & Assets** | `0.000 CLS`, locally bundled SIL OFL 1.1 `Space Grotesk` & `Inter` `.woff2` fonts (zero external CDNs) |
| **Accessibility (WCAG AA)** | Skip links, `:focus-within` depth-3 dropdowns, WAI-ARIA roving-tabindex filter tabs, mobile menu `Tab`/`Shift+Tab` focus trap, `Escape` focus restore, verified `>= 4.5:1` contrast across all 4 presets |
| **Responsive & Theme Unit Test** | Zero overflow down to `375px`, WP Admin Bar sticky header clearance, sticky posts, `(Untitled)` fallback, `wp_link_pages()`, password-protected posts, clean `WP_DEBUG_LOG` |

---

## Installation

1. Download [`musicdj-epk.zip`](https://github.com/arramuse-lab/MusicDJ/raw/downloads/musicdj-epk.zip) from the [v1.0.1 Release](https://github.com/arramuse-lab/MusicDJ/releases/tag/v1.0.1).
2. In your WordPress Dashboard, go to **Appearance → Themes → Add New → Upload Theme**, select `musicdj-epk.zip`, and click **Install Now → Activate**.
3. Open **Appearance → MusicDJ EPK Settings** to edit your stage name, artist portrait/artwork, discography list, streaming URLs, short biography, booking email, social links, and 1-click visual preset.
4. Optionally configure menus under **Appearance → Menus** (*Primary Navigation*, *Social Links Menu*, *Footer Navigation*).

---

## License & Attribution

Licensed under the **GNU General Public License v2 or later** (`GPLv2+`). See [`LICENSE`](LICENSE) and [`readme.txt`](readme.txt) for complete font and media attributions.
