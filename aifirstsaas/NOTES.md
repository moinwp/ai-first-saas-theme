# AI First SaaS — theme notes

Version 1.1.0. Pairs with `aifirstsaas-directory` plugin v0.8.3.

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

## Deferred

- Translation `.pot` is not included (text-domain is loaded; add a
  `languages/` POT later with WP-CLI).
- Customizer controls for social links and the footer tagline — hard-coded
  for v1.0.0; move to Customizer when they need per-site editing.
- `comments.php` — only reached by `index.php`/`page.php` when comments
  are open on a post; WP's default renders. Bespoke theming can be
  added when the blog gains traction.
