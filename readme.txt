=== MusicDJ EPK ===
Contributors: arramuselab
Requires at least: 6.4
Tested up to: 6.8
Requires PHP: 7.4
Stable tag: 1.0.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A minimalist, modern Electronic Press Kit (EPK) classic WordPress theme built for DJs, music producers, and electronic artists.

== Description ==

MusicDJ EPK is a clean, editorial Electronic Press Kit classic WordPress theme designed specifically for DJs, electronic music producers, and performing artists who want a focused, modern, fast-loading web presence without page-builder bloat.

Key features:

* **Editorial Artist Hero** — High-impact typography, stage name, sonic tagline, primary listen & booking calls-to-action, quick streaming platform bar, and framed artist portrait or cover artwork with zero layout shift (0.000 CLS).
* **Music & Releases Discography** — Curated featured release spotlight, filterable releases & mixes ledger (Singles & EPs, Remixes, DJ Sets), and dedicated streaming platform cards linking to Spotify, Apple Music, SoundCloud, YouTube, and Linktree.
* **About & Artist Fact Sheet** — Asymmetric biography section paired with a clean press-kit technical summary (sound/genres, release cadence, live format, press assets).
* **Contact & Booking Hub** — Direct booking email with one-click copy-to-clipboard confirmation, WhatsApp/direct booking button, and native WordPress Social Links Menu integration.
* **Four 1-Click Visual Presets** — Switch instantaneously between Studio Obsidian (default dark studio palette), Gallery White (warm archival light press kit), Liquid Glass (translucent smoked glass), and Monochrome Press (brutalist Swiss hairline aesthetic) from Appearance -> MusicDJ EPK Settings.
* **Complete Classic WordPress Support** — Full semantic HTML5 templates for single posts, static pages, archives, search, 404, threaded comments, sidebar layouts (right, left, or none), custom header, custom background, custom logo, block styles, and block patterns.
* **Core Web Vitals & Accessibility First** — Locally bundled SIL OFL 1.1 WOFF2 fonts (Space Grotesk & Inter), deferred zero-jQuery front-end script, skip links, `:focus-within` depth-3 navigation dropdowns, mobile navigation focus trap, and WCAG AA contrast defaults.

== Installation ==

1. In your WordPress admin panel, navigate to **Appearance -> Themes** and click **Add New**.
2. Click **Upload Theme**, choose `musicdj-epk.zip`, and click **Install Now**.
3. Click **Activate** to enable MusicDJ EPK.
4. Go to **Appearance -> MusicDJ EPK Settings** to customize your stage name, portrait/artwork, releases discography, streaming platform URLs, biography, booking contact details, and visual preset.
5. Optionally assign menus in **Appearance -> Menus** for the Primary Navigation, Social Links Menu, and Footer Menu locations.

== Frequently Asked Questions ==

= How do I edit my stage name, portrait, releases, bio, and booking email? =

Navigate to **Appearance -> MusicDJ EPK Settings** in your WordPress Dashboard. Every EPK section (Hero, Music & Releases, Streaming Links, About, Contact & Booking, and Visual Preset) can be updated directly without writing code.

= Does MusicDJ EPK load any external fonts or tracking scripts? =

No. Both Space Grotesk and Inter WOFF2 font files and all SVG platform icons are bundled locally inside the theme.

= Can I use MusicDJ EPK as a pure one-page artist site without blog posts? =

Yes. In **Appearance -> MusicDJ EPK Settings**, toggle off "Show WordPress Posts Section on Homepage" or assign a static Front Page under **Settings -> Reading**.

== Privacy ==

MusicDJ EPK collects zero personal data, sets zero tracking cookies, includes zero analytics or telemetry scripts, and makes zero outbound requests to third-party CDNs or external font servers. All fonts and vector icons are hosted locally within the theme package.

== Changelog ==

= 1.0.1 =
* Fixed sticky header overlap with the WordPress Admin Bar (`#wpadminbar`) across desktop, tablet (`<= 782px`), and mobile (`<= 600px`) viewports.
* Improved WCAG AA contrast across all dark presets (`#b91620` button hover `6.38:1` and dedicated `--mdj-accent-text` token for links, eyebrows, category labels, and hover icons).
* Added customizable `Artist Handle` setting in Appearance -> MusicDJ EPK Settings instead of hardcoding the portrait handle.
* Added fallback `execCommand('copy')` recovery when `navigator.clipboard.writeText()` rejects, plus `clearTimeout` debounce for rapid copy-button clicks.
* Added full WAI-ARIA keyboard tab navigation (`ArrowLeft`, `ArrowRight`, `Home`, `End`, roving `tabindex`) on Music & Releases discography filters.
* Hid empty discography filter bars, zero-item category tabs, and empty optional EPK wrapper containers gracefully when optional fields are cleared.
* Removed request-scoped static option caching in `musicdj_epk_get_options()` to rely directly on WordPress core's object cache for fresh Customizer and mid-request updates.
* Added SVG icons for X/Twitter, Facebook, Bandcamp, Mixcloud, and Beatport, plus label-based smartlink icon inference for Linktree URLs in the Social Links Menu.
* Fixed fallback primary navigation anchor links on paginated front pages (`! is_paged()`).
* Added multi-platform streaming links (YouTube, SoundCloud, Spotify, Apple Music) with left-aligned icons on every discography row.

= 1.0.0 =
* Initial release of MusicDJ EPK.
* Added minimalist 4-section Electronic Press Kit front page (Artist Hero, Music & Releases with category filtering, About Biography & Press Specs, Contact & Booking with one-click email copy).
* Added Appearance -> MusicDJ EPK Settings with 4 one-click visual presets (Studio Obsidian, Gallery White, Liquid Glass, Monochrome Press), sidebar layout switcher, typography/surface controls, and artist EPK content editor.
* Bundled local SIL OFL 1.1 Space Grotesk and Inter variable WOFF2 fonts with `<link rel="preload">` optimization.
* Added complete semantic classic WordPress templates, native Social Links Menu, custom block styles, and custom block patterns.
* Audited for WCAG AA contrast, keyboard navigation focus traps, 375px mobile wrapping, and WordPress.org Theme Check compliance.

== Copyright ==

MusicDJ EPK WordPress Theme, Copyright (C) 2026 Arramuse Lab.
MusicDJ EPK is distributed under the terms of the GNU General Public License v2 or later (https://www.gnu.org/licenses/gpl-2.0.html).

== Resources ==

* **Inter Variable Font** (`assets/fonts/inter-variable-latin.woff2`)
  Copyright 2020 The Inter Project Authors (Rasmus Andersson).
  License: SIL Open Font License 1.1 (https://scripts.sil.org/OFL).
  Source: https://github.com/rsms/inter

* **Space Grotesk Font** (`assets/fonts/space-grotesk-400-latin.woff2`, `space-grotesk-500-latin.woff2`, `space-grotesk-700-latin.woff2`)
  Copyright 2020 The Space Grotesk Project Authors (Florian Karsten).
  License: SIL Open Font License 1.1 (https://scripts.sil.org/OFL).
  Source: https://github.com/floriankarsten/space-grotesk

* **Default Artwork & Vinyl Sleeve SVGs** (`assets/images/default-artwork.svg`, `assets/images/release-featured.svg`)
  Original geometric vector artwork created by Arramuse Lab.
  License: GNU General Public License v2 or later (GPLv2+).

* **Artist Portrait Asset** (`assets/images/artist-portrait.webp`, `assets/images/artist-portrait.jpg`)
  Supplied by the artist/client for the Jenko Palmer EPK showcase (https://linktr.ee/jenkopalmer). Replaceable via Appearance -> MusicDJ EPK Settings.

* **Theme Screenshot** (`screenshot.png`)
  Original 1200 x 900 UI render captured by Arramuse Lab from the MusicDJ EPK theme.
  License: GNU General Public License v2 or later (GPLv2+).
