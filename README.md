# Sports News WordPress Theme

A classic (PHP template based) WordPress theme for sports news, match analysis and opinion publications. It ships a dark, magazine-style homepage with a featured-story grid and a trending-news rail, category carousels, long-form article pages with recommendation sections, an optional athlete profile template and a working contact page template.

![Sports News WordPress Theme screenshot](screenshot.png)

The screenshot uses generated placeholder artwork and neutral sample headlines (Alex Morgan, Jordan Lee, Casey Rivera, Sample City). No demo content is bundled with the theme.

## Features

- **Magazine homepage** (`index.php`): the five latest stories in a hero grid, followed by a paginated article list (20 per page, starting from the sixth post) and a "Trending News" sidebar.
- **Category archive carousel**: category archives add an Owl Carousel rail of up to five random stories above the article list.
- **Single post layout**: article header with featured image and caption, author/date meta, comments, a trending rail, plus "More Recommendations" and "Stories Going Viral" sections (six random posts each, excluding the current post).
- **Search, archives, pages, 404 and comments templates** with escaped output and native WordPress pagination.
- **Contact Us page template** with a nonce-protected, honeypot-guarded email handler, per-IP throttling and redirect-based status notices.
- **Optional "Player Template"** for athlete profile posts (stats, charts, bio, facts, career history and Q&A). It reads serialized post meta or Advanced Custom Fields data and degrades to a regular article layout when no profile data exists.
- **Customizer → Social Links**: Facebook, Twitter/X, Instagram and YouTube profile URLs; empty fields are hidden in the header and footer.
- **Menus**: Primary (Bootstrap 5 dropdowns), Footer and Legal / Bottom Footer. A fallback renders Home plus up to five pages until a Primary menu is assigned.
- **Custom logo** support with a bundled "SN / Sports News" SVG wordmark fallback.
- **Widget area** ("Main Sidebar") displayed under the Trending News rail.
- **Self-contained assets**: Bootstrap 5, Font Awesome Free 6, Owl Carousel, Chart.js (loaded only on the Player Template), Inter and Bebas Neue fonts are all bundled locally. No runtime calls to CDNs, analytics or ad networks.
- **Translation-ready**: every string uses the `sports-news-wordpress-theme` text domain. No compiled `.mo` files are bundled.

## Requirements

| Requirement | Version / notes |
| --- | --- |
| WordPress | 6.0 or newer (uses `title-tag`, `wp_body_open`, `wp_date()`, `get_post_timestamp()`, HTML5 theme support, wide/responsive embed support) |
| PHP | 7.4 or newer (all templates linted and smoke-rendered under PHP 7.4.33 and PHP 8.4.29; no PHP 8-only syntax is used) |
| Database / server | Any standard WordPress stack; no extra PHP extensions beyond WordPress core requirements |
| Build tools | None. CSS/JS are vendored; there is no `package.json`, Composer or build step |
| Optional plugins | [The Newsletter Plugin](https://wordpress.org/plugins/newsletter/) (footer subscribe strip, shortcode `[newsletter_form form="1"]`), Advanced Custom Fields (alternative way to edit Player Template fields), Yoast SEO (optional front-page title/meta filters) |

Pretty permalinks (Settings → Permalinks → Post name) are recommended so homepage pagination resolves cleanly to `/page/2/`.

## Installation

### Option A — Upload the ZIP in WordPress

1. Keep the outer folder named `sports-news-wordpress-theme` when creating the archive (right-click the folder → compress, or `zip -r sports-news-wordpress-theme.zip sports-news-wordpress-theme`).
2. In WordPress go to **Appearance → Themes → Add New → Upload Theme**, select the ZIP and click **Install Now**.
3. Click **Activate**.

### Option B — Copy or symlink into `wp-content/themes`

```bash
# Copy
cp -r sports-news-wordpress-theme /path/to/wordpress/wp-content/themes/

# Or symlink during development
ln -s /path/to/sports-news-wordpress-theme /path/to/wordpress/wp-content/themes/sports-news-wordpress-theme
```

Then activate the theme under **Appearance → Themes**.

### Option C — WP-CLI

```bash
wp theme install /path/to/sports-news-wordpress-theme.zip --activate
# or, for an existing directory / symlink:
wp theme activate sports-news-wordpress-theme
```

## First-run setup

1. **Homepage**: keep **Settings → Reading → Your homepage displays → Your latest posts**. The magazine homepage is `index.php`; a static front page would use the regular page template instead.
2. **Menus** (**Appearance → Menus**):
   - *Primary Menu* — top navigation; one dropdown level is supported (depth 2).
   - *Footer Menu* — links under the footer logo.
   - *Legal / Bottom Footer Menu* — terms, privacy, about links in the bottom bar. Until a menu is assigned, the theme falls back to the WordPress Privacy Policy page if one is set under **Settings → Privacy**.
3. **Custom logo** (**Appearance → Customize → Site Identity**): optional. Without one the bundled `assets/images/Logo.svg` is used in the header and footer.
4. **Widgets** (**Appearance → Widgets → Main Sidebar**): rendered below "Trending News" on the homepage, archives and single posts.
5. **Social links** (**Appearance → Customize → Social Links**): enter full profile URLs. Only non-empty fields are displayed.
6. **Contact page**: create a page, assign the **Contact Us** template under Page Attributes, and publish. Submissions are emailed to the site administration email (**Settings → General → Administration Email Address**). Configure an SMTP plugin if your host does not deliver `wp_mail()` reliably.
7. **Newsletter strip (optional)**: install and configure The Newsletter Plugin with a form whose ID is `1`. The footer subscribe section only renders when the `newsletter_form` shortcode exists. To use a different form, change the shortcode in `footer.php`.
8. **Comments**: enable/disable per **Settings → Discussion**; the theme includes a styled `comments.php` with threaded comment support.
9. **Player Template (optional)**: edit a post and choose **Player Template** in the template selector (available for the `post` post type). See [Player Template data](#player-template-data).

## Theme structure

```text
sports-news-wordpress-theme/
├── style.css                  Theme header, GPL metadata and small override rules
├── functions.php              Setup, asset enqueue, widgets, excerpt and SEO filters
├── header.php                 Document head, wp_head(), wp_body_open(), primary nav
├── nav.php                    Bootstrap 5 navbar, search form, social icons
├── footer.php                 Optional newsletter strip, footer menu, legal bar, socials
├── index.php                  Magazine homepage (hero grid, paginated list, sidebar)
├── archive.php                Category/tag/date/author archives + category carousel
├── search.php                 Search results
├── single.php                 Single post, trending rail, recommendations sections
├── page.php                   Static pages
├── 404.php                    Not-found page
├── comments.php               Comment list, pagination and form
├── inc/
│   ├── helper.php             Asset URL, image fallbacks, reading time, "time ago",
│   │                          social links, pagination, trending sidebar helpers
│   ├── customizer.php         Customizer → Social Links section
│   ├── contact-form.php       admin-post handler for the Contact Us template
│   └── class-sports-news-bootstrap-navwalker.php  Bootstrap 5 nav walker + menu fallback
├── page-template/
│   └── contact.php            "Contact Us" page template
├── post-template/
│   └── single-player.php      "Player Template" for posts
├── assets/
│   ├── css/                   bootstrap, Font Awesome, Owl Carousel, style, responsive,
│   │                          player (Player Template only)
│   ├── js/                    bootstrap, owl.carousel, chart.umd.min (player only), custom.js
│   ├── fonts/                 Inter + Bebas Neue (with OFL license files)
│   ├── webfonts/              Font Awesome webfonts
│   └── images/                Logo.svg, no-image.svg, search icon, contact/subscribe backgrounds
├── screenshot.png             1200×900 theme preview
├── README.md
├── THIRD-PARTY-NOTICES.md
├── LICENSE                    GNU GPL v2 text
├── .gitattributes             Normalised line endings, binary media rules
└── .gitignore
```

## Customization notes

### Colours, typography and styles

- Design tokens live in `assets/css/style.css` under `:root` (`--primary-color`, `--body-bg`, `--readmore-btn-bg`, `--light-grey`, etc.).
- Load order: Bootstrap → Font Awesome → Owl Carousel → `assets/css/style.css` → `assets/css/responsive.css` → root `style.css`. The root `style.css` is enqueued last, so child themes or small edits there override earlier rules.
- Fonts are declared with `@font-face` at the top of `assets/css/style.css` (Inter weights 100–800, Bebas Neue). The `Bebas Neue` face is used for footer/legal links, widget titles and section labels.

### Enqueue handles

Use these handles in a child theme to dequeue or replace assets:

- Styles: `sports-news-bootstrap`, `sports-news-font-awesome`, `sports-news-owl-carousel`, `sports-news-owl-theme`, `sports-news-main`, `sports-news-responsive`, `sports-news-style`, `sports-news-player` (Player Template only).
- Scripts: `sports-news-bootstrap`, `sports-news-owl-carousel`, `sports-news-custom`, `sports-news-chartjs` (Player Template only, loaded in the head so charts can draw inline).

Asset versions use `filemtime()` so browsers pick up edits without manual cache busting.

### Child theme

Create `wp-content/themes/sports-news-child/style.css` with `Template: sports-news-wordpress-theme` and enqueue the parent stylesheet (or rely on the parent's enqueue, which still runs). Template overrides follow normal WordPress hierarchy.

### Homepage and sidebar behaviour

- Hero grid: five latest published posts (sticky posts are ignored for the hero and list).
- Main list: 20 posts per page beginning at offset 5, paginated with `paginate_links()`.
- Trending rail counts: 16 random posts on the homepage, 20 on archives, 7 on single posts. Images use the `large` size; excerpts come from the post excerpt or the first 20 words.

### Player Template data

`post-template/single-player.php` reads three post meta keys as arrays (ACF stores them the same way, so `get_field()`/ACF field groups named `section_1`, `section_2`, `section_3` also work):

```php
section_1: name, nickname, tags (comma-separated), division_title, division_body,
           wins_by_knockout, wins_by_submission, first_round_finishes, full_image (URL)
section_2: striking    => [ sig_strikes_landed, sig_strikes_attempted ]
           takedowns   => [ takedowns_landed, takedowns_attempted ]
           card3       => [ sig_str_landed, sig_str_absorbed, submission_avg, takedown_avg ]
           card4       => [ average_fight_time, knockdown_avg, sig_str_defense, takedown_defense ]
           sig_str_by_position => [ standing, clinch, ground ]
           win_by_method       => [ dec, kotko, sub ]
section_3: bio           => [ [ 'key' => 'STATUS', 'value' => 'Active' ], ... ]
           fighter_facts => [ [ 'fact' => '...' ], ... ]
           ufc_history   => [ [ 'history' => '...' ], ... ]   (legacy key name kept for data compatibility)
           faq           => [ [ 'question' => '...', 'answer' => '...' ], ... ]
```

- Every section is optional; missing stats are skipped rather than printed empty.
- Charts (Chart.js doughnuts for striking and takedown accuracy) render only when the matching values exist; numeric casts protect the chart data.
- "Player Spotlight" lists up to four posts sharing the current post's tags.
- Without `section_1`/`section_2` data the template renders the post title, featured image and content like a normal article.

### Contact form behaviour

- The form posts to `admin-post.php` with action `sports_news_contact`.
- A valid submission redirects back to the page with `?contact=sent`; failures use `invalid`, `throttled` or `error` (all escaped in the template).
- Messages are plain text, sent to `admin_email`, with `Reply-To` set to the submitted address. A one-minute transient keyed by a hash of the visitor IP limits repeat sends.

## Security and escaping notes

- Template output is escaped by context (`esc_html()`, `esc_attr()`, `esc_url()`, `wp_kses_post()`, `wp_json_encode()` for the inline chart config). The legacy search template's unescaped `$_GET['s']` echo was replaced with `get_search_query( false )` plus escaping.
- Navigation is rendered through a dedicated walker (`Sports_News_Bootstrap_Navwalker`) with escape filters on classes and attributes; the old raw string concatenation of menu titles/URLs was removed.
- The contact handler verifies a nonce, checks a honeypot field, sanitizes every field, validates the email, throttles by IP, validates the redirect target with `wp_validate_redirect()`, and redirects with `wp_safe_redirect()`.
- Direct file access to `functions.php` and everything under `inc/` is blocked with `defined( 'ABSPATH' ) || exit`.
- No analytics IDs, ad-network snippets, API keys, tokens, remote data endpoints or third-party CDN scripts are present. Table/player/admin integrations that required private API keys or hardcoded servers were removed (see below).

### Removed legacy integrations

The source theme mixed a news theme with private sports-data and AI experiments. Those parts were tied to leaked or private credentials, a hardcoded third-party server, and custom database objects that are not part of this repository, so they were removed instead of being shipped broken or unsafe:

- RapidAPI sports feed client and API key, and the legacy OpenAI completions client and key.
- Hardcoded source-IP backend calls and the custom REST route that fetched from it.
- Admin "Theme Setting" screen, match-listing admin table and AJAX handlers, player-data import AJAX handler, and the legacy UFC ranking page template and standalone debug/test template.
- ACF-based `[advertise-with-us]` / `[write-for-us]` shortcode forms that published unmoderated custom post types and emailed a hardcoded external address.
- Google Analytics/AdSense tags, brand social profiles, external CDN scripts (Lozad, DataTables, BootstrapCDN, jsDelivr, Chart.js CDN) and an upload-size cap filter that limited all media uploads to 400 KB.
- An unused GPL-3.0 nav walker class (replaced by the theme's own GPL-compatible walker).

## Limitations

- Classic theme only: no `theme.json`, block templates or full-site-editing support.
- The homepage layout requires "Your latest posts" as the front page setting; there is no `front-page.php`.
- The Player Template has no admin editor UI of its own; fields are populated through ACF field groups or custom post meta.
- No demo-content importer, no bundled `.pot`/`.mo` translation files and no `languages/` directory (WordPress loads translations from `wp-content/languages/themes` or a `languages` folder if you add one).
- The footer newsletter strip depends on The Newsletter Plugin's shortcode; the theme does not implement its own subscription backend.
- Contact email delivery depends on the server's mail configuration.
- The theme was verified with PHP linting and a stubbed template-rendering harness, not by activating it inside a full WordPress installation in the migration environment. Run a visual check in a staging site after installing.

## Example content

No posts, pages, menus or media are imported. Suggested sample content for a quick demo:

- Posts: "Alex Morgan Leads Sample City to a Dramatic Final", "Five Tactical Trends Shaping the New Season", "Weekend Round-Up: Results From Every Division" (authors Alex Morgan / Jordan Lee, with featured images).
- Pages: About Us, Contact (Contact Us template), Privacy Policy, Terms & Conditions.
- Menus: Primary (Home + categories), Footer (About, Contact), Legal (Terms, Privacy, About).

## License

This theme is free software released under the **GNU General Public License v2.0 or later** (GPL-2.0-or-later). You may redistribute and/or modify it under the terms of the GNU General Public License as published by the Free Software Foundation; either version 2 of the License, or (at your option) any later version. See [`LICENSE`](LICENSE) for the full license text.

## Attribution

Bundled third-party libraries and fonts remain under their own licenses and copyright notices; see [`THIRD-PARTY-NOTICES.md`](THIRD-PARTY-NOTICES.md) and the license files in `assets/fonts/`.

- Bootstrap 5.0.2 — MIT
- Font Awesome Free 6.4.0 — icons CC BY 4.0, fonts SIL OFL 1.1, code MIT
- Owl Carousel 2.3.4 — MIT
- Chart.js 4.4.7 — MIT
- Inter — SIL OFL 1.1 (`assets/fonts/Inter/OFL.txt`)
- Bebas Neue — SIL OFL 1.1 (`assets/fonts/Bebas_Neue/OFL.txt`)
- `Logo.svg`, `no-image.svg`, `contact-bg.png`, `subscribe-bg-2.jpg` and `screenshot.png` are original placeholder artwork generated for this theme.
