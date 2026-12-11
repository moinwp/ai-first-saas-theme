# AI First SaaS — theme notes

Version 1.4.0. Pairs with `aifirstsaas-directory` plugin v0.8.3.

## What this theme ships

Classic PHP theme (not a block theme), text-domain `aifirstsaas`, folder
`aifirstsaas/`. Provides the chrome around the plugin's content
templates:

- `style.css` — theme header, base reset, `--aif-*` and bare `--bg /
  --bg2 / --card / --text / --sub / --border / --accent` tokens, light
  and dark palettes.
- `functions.php` — theme supports (title-tag, HTML5, post-thumbnails,
  responsive-embeds, custom-logo, automatic-feed-links), six nav menu
  locations (`primary`, `mobile`, `footer-explore`, `footer-learn`,
  `footer-about`, `footer-legal`), asset enqueue (Inter, theme CSS,
  Alpine when the plugin isn't loading it, theme JS with
  `AIFirstSaaSTheme` localisation), `has-theme-header-toggle` body
  class, footer-menu fallbacks.
- `header.php` — `<html>`/`<head>`/`<body>`, sticky topbar (logo /
  wordmark, desktop nav, desktop search, dark-mode toggle, burger),
  mobile drawer (search + nav, hidden by default), opens
  `<main id="aifirst-main" class="aifirst-main">`.
- `footer.php` — newsletter block, four-column grid, bottom row
  (copyright + socials), closes `<main>`.
- `index.php`, `page.php`, `search.php`, `404.php` — fallbacks for
  anything the plugin doesn't route.
- `assets/js/theme.js` — Alpine `AIFirstDrawer` factory and a
  delegated `[data-aifirst-newsletter]` form handler.
- `screenshot.png` — 1200×900 placeholder.

## Integration points verified against the plugin

| Assumption in spec | Reality in plugin (v0.8.3) | What the theme does |
|---|---|---|
| Plugin reads `--bg / --bg2 / --card / --text / --sub / --border / --accent` too | **Not quite.** `assets/css/public.css` only reads `--aif-*`. The bare names are used only by the canonical design file. | Theme defines **both** families on `:root` (and under `[data-theme="dark"]` + the dark media query) so plugin templates and any inline design-file-style markup share one palette. |
| Newsletter POSTs to `/wp-json/aifirst/v1/subscribe` | **No such REST route.** `AIFirst_REST` exposes `/aifirst/v1/tool` and `/aifirst/v1/home-section/{section}`. Newsletter is `admin-ajax.php?action=aifirst_subscribe` with nonce name `aifirst_subscribe` (field `aifirst_subscribe_nonce`), honeypot `hp`, `email`, `scope`, `source` — see `includes/class-aifirst-subscribers.php`. | `theme.js` POSTs to `admin-ajax.php` with the correct payload, using a nonce minted in `functions.php`. |
| `AIFirst_Components::stack_badge()` exists | **Method is `stack_header_badge()`**. Also — the plugin already injects it from `wp_footer` on plugin-owned screens (see `AIFirst_Public::render_stack_badge`). | Theme does **not** render the badge. We rely on the plugin's own footer injection, which keeps the floating position the design calls for. |
| Hide plugin's floating toggle via `.aifirst-theme-toggle--float` | The plugin uses the **base** class `aifirst-theme-toggle` for its floating pill (no `--float` modifier). | Theme adds `body.has-theme-header-toggle` always, and a CSS rule hides the floating one: `body.has-theme-header-toggle > .aifirst-theme-toggle { display: none; }`. The theme's own toggle lives inside `<header>` so the child combinator (`>`) only matches the plugin's body-level pill. The header one uses the same class and binds the same `AIFirstThemeToggle` Alpine factory, so the plugin's FOUC-prevention script and three-state cycle work unchanged. |
| Plugin ships Alpine | Only on plugin-owned screens. | Theme enqueues Alpine under the same `alpinejs` handle only when it isn't already registered; needed so the burger/drawer work on theme-only screens (home when `aifirst_own_home` is off, pages, blog, search, 404). |

## Deliberate deviations

1. **Header dark-mode button is visible on ALL pages (plugin and
   theme).** The plugin's floating pill is suppressed via
   `has-theme-header-toggle`; the header one uses the plugin's
   `AIFirstThemeToggle` factory, so behaviour (System → Light → Dark,
   `localStorage['aifirst_theme']`, `data-theme` on `<html>`) is
   identical.
2. **Theme-owned `AIFirstDrawer` Alpine factory lives in
   `assets/js/theme.js`**, not in the plugin — the plugin has no
   concept of a drawer.
3. **No front-page template is shipped.** `templates/public/front-page.php`
   is routed by the plugin's `template_include` when
   `get_option( 'aifirst_own_home' )` is on; if the owner hasn't opted
   in, WP falls through to `index.php`, which is the correct fallback.
4. **Default primary-nav fallback** renders a flat list of seven items
   (Tools, Categories, Features, Compare, Radar, Blog, Submit) when
   no `primary` menu is assigned — matches the design's nav labels.
   The plugin injects its own `Submit` item via `wp_nav_menu_items`
   on menus registered under locations named like `primary`,
   `primary-menu`, `main`, `main-menu`, `menu-1`, `header` or `top`;
   this theme uses `primary` so the injection fires once the admin
   builds a menu.

## Acceptance walk — expected outcomes

| URL | Desktop ≥1024px | Phone ≤1024px |
|---|---|---|
| `/` | Topbar: wordmark, 7-item default nav or admin menu, pill search, theme toggle. Front-page template from the plugin when `aifirst_own_home` is on; else WP falls back to `index.php` and lists posts. | Topbar: wordmark, theme toggle, burger. Drawer opens with search input + nav. |
| `/tools/` | Plugin's `archive-aifirst_tool.php` renders inside the theme chrome. | Same; plugin's own filter-sidebar toggle (new in v0.8.3) handles the filter rail. |
| `/tools/<slug>/` | Plugin's `single-aifirst_tool.php` renders; theme header and footer frame it. | Content stacks per the plugin's rules; drawer still works. |
| `/?s=jasper` | Theme's `search.php` lists results. | Same on mobile. |
| Any missing URL | Theme's `404.php` with a search input. | Same on mobile. |

## Not shipped (plugin territory)

`single-aifirst_tool.php`, `archive-aifirst_tool.php`,
`taxonomy-aifirst_category.php`, `taxonomy-aifirst_feature.php`,
`compare.php`, `stack.php`, `submit.php`, `changelog.php`,
`features-index.php`, `front-page.php`. All routed by
`AIFirst_Public::template_include`.

## Stack Logo System (v1.0.1)

The header and footer now render the stacked-cards logo mark (inline
SVG with CSS-variable fills) + a styled "AIFirstSaaS" wordmark in
Space Grotesk 700. The word "First" is colored with `--logo-wm-accent`
(Indigo `#4F46E5` light, Cyan `#06B6D4` dark). The mark's three card
layers and four-point spark also swap via `--logo-card-*` / `--logo-spark`
tokens, matching the brand sheet's "Reversed" lockup in dark mode.

Custom-logo override still works: when a custom logo is uploaded in
Appearance → Customize, the SVG mark + wordmark are replaced entirely
by the uploaded image.

## Single post redesign (v1.1.0)

Editorial-quality single blog post template inspired by Ahrefs/WPBeginner
patterns. What shipped:

- **Hero section** — featured image banner with gradient overlay, or solid
  `--accent` fallback when no thumbnail. Breadcrumbs (Home / Blog / Category),
  title (2.75rem), category pill, date, read time, author avatar+name.
- **Two-column layout** — 220px sticky sidebar + max-720px main column,
  collapses to single column below 1024px.
- **Sidebar TOC** — auto-generated from H2/H3 headings in JS, scroll-spy
  with IntersectionObserver, active-state highlighting. Smooth-scroll links.
- **Share buttons** — X, LinkedIn, copy-link in sidebar; moves to fixed
  bottom bar on mobile.
- **Reading progress bar** — fixed 3px accent bar at top of viewport.
- **Typography overhaul** for `.aifirst-entry-content` — lead paragraph 1.25rem,
  body 17px/1.7, H2 1.75rem with top border, H3 1.375rem, lists with breathing
  room, underlined links, styled blockquotes with blue left border.
- **Content shortcodes**: `[key_takeaways]` (dark border callout with checkmark
  bullets), `[callout type="info|warning|note"]` (colored left-border boxes with
  dark mode overrides), `[methodology]` (collapsed `<details>` section).
- **Author bio card** — avatar, name, bio text, "View all posts" link.
- **Related posts** — 3 cards from same category (WP_Query, `aifirstsaas_related_posts()`).
- **Post navigation** — previous/next cards.
- **Back-to-top button** — appears after 500px scroll.
- **Mobile TOC** — inline `<details>` accordion replacing sidebar TOC below 1024px.
- **Print stylesheet** — hides sidebar, nav, footer, share buttons, progress bar.
- `aifirst-hero` custom image size (1200×400 hard crop).
- `single-post.js` — TOC generation, scroll spy, progress bar, share handlers,
  back-to-top toggle. Conditionally enqueued only on `is_singular('post')`.

New class prefix: `aifirst-sp__*` (replaces old `aifirst-single__*`).

## SEO & content structure overhaul (v1.2.0)

New theme templates that override the plugin's default rendering for
proper heading hierarchy, internal linking, and taxonomy page SEO.

### New files

- `single-aifirst_tool.php` — single tool template with correct H1→H2→H3
  hierarchy: AI Maturity Score, AI Features Overview (H3 per feature),
  Plans & Pricing, Expert Take, FAQ (details/summary with H3 per Q), AI
  Radar, Related Tools, Compared With. "Report a change" moved from H2 to
  a small utility link beside "Last verified" timestamp. Logo images use
  `alt="{Tool Name} logo"`. (B1, B2, B3, B14)
- `taxonomy-aifirst_category.php` — H1 "{Category Name} AI Features",
  H2 "Category Intelligence" (from term meta), H2 "Tools in {Category}",
  H2 "Frequently Asked Questions" (from term meta). (B4)
- `taxonomy-aifirst_feature.php` — H1, intro paragraph (from term meta),
  H2 "Tools that have {Feature}", H2 "Tools that do not have it yet"
  (real query, not just "not listed"), H2 FAQ. (B5)
- `archive-aifirst_tool.php` — H1 "All AI-First SaaS Tools (N Tracked)"
  with dynamic count, intro paragraph, tool cards with lazy-loaded logos.
  (B6, B11, B12)

### Template changes

- `home.php` — H1 changed to "AI First SaaS Blog" (B12). First post
  thumbnail uses `fetchpriority="high"` + `loading="eager"` (B7).
- `index.php` — Archive H1 uses `aifirstsaas_archive_title()` for
  SEO-aware titles on tools and compare archives (B12).
- `header.php` — Preconnect/dns-prefetch hints added via wp_head hook (B8).

### functions.php additions

- `aifirstsaas_related_tools()` — same-category tools ordered by
  maturity score descending (B14).
- `aifirstsaas_tool_comparisons()` — comparison pages referencing a
  given tool (B14).
- `aifirstsaas_tools_without_feature()` — tools NOT tagged with a
  given feature term (B5).
- `aifirstsaas_archive_title()` — SEO-aware archive H1 titles (B12).
- `aifirstsaas_resource_hints()` — preconnect for Google Fonts,
  dns-prefetch for GTM/GA (B8).
- `aifirstsaas_fonts_crossorigin()` — adds crossorigin to Google Fonts
  link tag (B10).

### CSS additions

- Section 7: `.aifirst-tool__*` — single tool page styles (header, score
  bar, features grid, pricing cards, FAQ accordion, radar list, related
  tools, comparison pills).
- Section 8: `.aifirst-tax__*` — taxonomy page styles (breadcrumb, tool
  cards grid, intelligence section, FAQ, muted cards for missing features).
- Section 9: `.aifirst-archive__*` — archive page styles (tool card grid,
  score badge, category label).
- Section 10: responsive overrides for all new templates at 767px.
- Main wrap override for `.aifirst-tool`, `.aifirst-tax`, `.aifirst-archive`.

### Term meta fields needed from the plugin

The theme templates use `get_term_meta()` with graceful fallbacks (empty
values render nothing). The plugin session needs to register and populate:

| Term meta key                     | Taxonomy          | Description                        |
|-----------------------------------|-------------------|------------------------------------|
| `aifirst_category_intelligence`   | aifirst_category  | 4-5 editorial sentences            |
| `aifirst_category_faq`            | aifirst_category  | Array of {question, answer} pairs  |
| `aifirst_feature_intro`           | aifirst_feature   | ~150-word intro paragraph          |
| `aifirst_feature_faq`             | aifirst_feature   | Array of {question, answer} pairs  |

### Post meta keys expected (aifirst_tool CPT)

| Meta key                      | Type     | Description                           |
|-------------------------------|----------|---------------------------------------|
| `_aifirst_maturity_score`     | int      | AI maturity score 0-100               |
| `_aifirst_logo_url`           | string   | URL to tool logo image                |
| `_aifirst_website`            | string   | Tool website URL                      |
| `_aifirst_pricing`            | mixed    | Pricing data (string or array)        |
| `_aifirst_expert_take`        | string   | Expert analysis HTML                  |
| `_aifirst_faq`                | array    | Array of {question, answer} pairs     |
| `_aifirst_last_verified`      | string   | Date string                           |
| `_aifirst_report_url`         | string   | URL for change reports                |
| `_aifirst_radar_tool`         | int      | Tool ID (on aifirst_radar posts)      |
| `_aifirst_compare_tool_a`     | int      | Tool ID (on aifirst_comparison posts) |
| `_aifirst_compare_tool_b`     | int      | Tool ID (on aifirst_comparison posts) |

### Not done (deferred or out of scope)

- **B9** (Critical CSS inlining) — deferred pending PageSpeed Insights
  check (site unreachable from this environment). Only needed if LCP
  metric is poor.
- **B13** (Breadcrumb JSON-LD) — plugin session (A12) is adding
  BreadcrumbList schema plugin-side. Theme breadcrumb HTML is in place
  as a fallback anchor.

## Social media footer block (v1.3.0)

New "Follow Us" social nav section in the footer, between the links grid
and the bottom bar.

### Content

Four social links with inline SVG icons and visible text labels:

| Link           | Label     | Default URL                                          |
|----------------|-----------|------------------------------------------------------|
| Facebook Page  | Page      | https://www.facebook.com/AIFirstSaaS                 |
| Facebook Group | Community | https://www.facebook.com/groups/aifirstsaas          |
| Instagram      | Instagram | https://www.instagram.com/aifirstsaas/               |
| YouTube        | YouTube   | https://www.youtube.com/@AIFirstSaaS                 |

The Facebook Page and Group are visually distinguished: different SVG
icons (standard "f" logo vs. group-of-people icon) and distinct labels
("Page" vs. "Community").

### Customizer settings

All seven social URLs (the four new ones + existing X, GitHub, RSS) are
now editable under Appearance > Customize > Social Links. Each setting
uses `esc_url_raw` sanitization and falls back to the hardcoded default.

### functions.php additions

- `aifirstsaas_social_svgs()` — central SVG icon registry keyed by slug.
- `aifirstsaas_follow_links()` — returns the four "Follow Us" links with
  `key`, `label`, `aria`, `url`, `svg` per entry.
- `aifirstsaas_customizer_social()` — registers Customizer section and
  seven URL controls. Hooked to `customize_register`.
- `aifirstsaas_social_links()` — refactored to read from Customizer via
  `get_theme_mod()` with hardcoded fallback defaults.

### footer.php

New `<nav class="aifirst-follow">` block with `<ul>` list of link cards.
Each card: icon (28×28 SVG) + visible label. 48px minimum touch target.

### CSS additions

`.aifirst-follow`, `.aifirst-follow__title`, `.aifirst-follow__list`,
`.aifirst-follow__link`, `.aifirst-follow__icon`, `.aifirst-follow__label`.
Flexbox layout, centered, responsive wrap. Hover state matches existing
`.aifirst-social` (accent color + border). 48×48px minimum link area.

## Template path fix + Radar URL (v1.3.1)

Moved the four SEO override templates into `aifirst/` subfolder so the
plugin's `template_include` dispatcher finds them:

- `aifirst/single-aifirst_tool.php`
- `aifirst/taxonomy-aifirst_category.php`
- `aifirst/taxonomy-aifirst_feature.php`
- `aifirst/archive-aifirst_tool.php`

The plugin looks for theme overrides at `<theme>/aifirst/<filename>`, not
at theme root.

Also fixed stale Radar URL: `/changelog/` → `/ai-radar/` in both
`functions.php` (primary nav fallback) and `footer.php` (Learn column).

## Template health checks (v1.4.0)

Defensive checks so template location and version-compatibility issues
surface immediately instead of silently failing.

### Template override convention

The plugin's `template_include` dispatcher loads theme overrides from
`<theme>/aifirst/<filename>`, **not** from the theme root. All four
override templates live in `aifirst/`:

- `aifirst/single-aifirst_tool.php`
- `aifirst/taxonomy-aifirst_category.php`
- `aifirst/taxonomy-aifirst_feature.php`
- `aifirst/archive-aifirst_tool.php`

### Admin notice: misplaced templates

`aifirstsaas_validate_template_overrides()` runs on `admin_notices` and
globs for `single-aifirst_*.php`, `taxonomy-aifirst_*.php`,
`archive-aifirst_*.php` at the theme root. If any are found, a
non-dismissible error notice lists the filenames and says they must be
moved into the `aifirst/` subfolder.

### Template loading indicator

`aifirstsaas_template_indicator()` hooks into `wp_footer` at priority
999 and prints an HTML comment:
`<!-- AIFirst Theme: rendered via aifirstsaas/aifirst/single-aifirst_tool.php -->`

View-source on any page shows which template actually rendered it.

### Template DocBlock version convention

Each override file declares plugin compatibility in its DocBlock:

```
 * Compatible with: aifirstsaas-directory >= 0.8.3, < 1.0.0
 * Theme version:   1.4.0
```

`aifirstsaas_check_template_compat()` reads these via `get_file_data()`,
parses the version constraints, and compares against the active plugin
version (`AIFIRST_DIRECTORY_VERSION`). `aifirstsaas_check_template_versions()`
shows a warning admin notice when any constraint fails.

### Customizer: Theme Health

Appearance > Customize > AI First SaaS: Theme Health. Three diagnostic
items with green/red indicators:

- **Companion Plugin** — active + version, or "not active" warning.
- **Template Overrides** — per-file status: OK in `aifirst/`, misplaced
  at root, or missing.
- **Version Compatibility** — passes when all DocBlock constraints match
  the active plugin version.

Uses `AIFirstSaaS_Health_Control` (extends `WP_Customize_Control`) for
read-only HTML display.

### functions.php additions

- `aifirstsaas_expected_overrides()` — returns the list of expected
  override filenames.
- `aifirstsaas_validate_template_overrides()` — admin notice for
  misplaced files. Hooked to `admin_notices`.
- `aifirstsaas_check_template_compat()` — returns warning strings for
  DocBlock version mismatches.
- `aifirstsaas_check_template_versions()` — admin notice for version
  mismatches. Hooked to `admin_notices`.
- `aifirstsaas_template_indicator()` — HTML comment with template path.
  Hooked to `wp_footer` at priority 999.
- `AIFirstSaaS_Health_Control` — custom Customizer control.
- `aifirstsaas_customizer_health()` — registers the Theme Health
  Customizer section. Hooked to `customize_register`.

## Deferred

- Translation `.pot` is not included (text-domain is loaded; add a
  `languages/` POT later with WP-CLI).
- `comments.php` — only reached by `index.php`/`page.php` when comments
  are open on a post; WP's default renders. Bespoke theming can be
  added when the blog gains traction.
