# LODD — Custom WordPress Theme

Bilingual (English / Arabic RTL) homepage for **LODD Autonomous Logistics**, built as a custom classic theme from the Figma *Homepage Prototype*. All homepage content is editable with **Advanced Custom Fields**; translations and the language switcher use **Polylang**. No page builder.

---

## 1. Requirements

| | Version |
|---|---|
| WordPress | 6.5+ (built and tested on 7.1.5) |
| PHP | 7.4+ (tested on 8.x) |
| Node.js | 18+ — only needed to rebuild CSS / translations |

### Required plugins

| Plugin | Why |
|---|---|
| **Advanced Custom Fields** (free, 6.x) | Homepage content fields. The field group is registered in code (`inc/acf.php`), so there is nothing to import. |
| **Polylang** (free, 3.x) | English/Arabic content, `/ar/` URLs, language switcher, translatable UI strings. |

Optional (installed on the dev site, not required by the theme): Classic Editor, Yoast SEO.

---

## 2. Installation

### Option A — restore the full-site backup (recommended for review)

1. Create an empty WordPress site (any host or local tool: DevKinsta, LocalWP, …).
2. Import `lodd-auto-db.sql` into its database.
3. Replace `wp-content/` with the one from the backup archive.
4. If the domain differs from `http://lodd-auto.local`, run:
   ```bash
   wp search-replace 'http://lodd-auto.local' 'https://your-domain.test' --all-tables
   ```
5. Visit **Settings → Permalinks** and click *Save* once to flush rewrite rules.

### Option B — theme only (fresh install)

1. Copy this folder into `wp-content/themes/` and activate **LODD** under *Appearance → Themes*.
2. Install and activate **ACF** and **Polylang**.
3. **Polylang → Languages:** add *English* (default) and *العربية* (`ar`, RTL is set automatically).
4. **Polylang → Settings → URL modifications:** "The language is set from the directory name in pretty permalinks" + "Hide URL language information for default language" (gives `/` for EN, `/ar/` for AR). The theme shows an admin notice until this is set.
5. Create a page **Home** (slug `home_page`), choose template **Home Page**, publish. Every field is pre-filled with the English design copy.
6. In the Polylang column, click **+** next to the Home page to create the Arabic translation, choose template **Home Page**, and fill in the Arabic text.
7. **Settings → Reading:** *A static page* → Homepage = Home. Polylang uses the Arabic translation automatically on `/ar/`.
8. Optional: create the pages the navigation links to (slugs `about`, `solutions`, `sectors`, `news`, `careers`, `contact`) with Arabic translations. Links resolve to each language's translation automatically.

### Building assets (development only)

The compiled CSS and `.mo` files are committed, so this is only needed after you edit sources.

```bash
npm install
npm run build        # Tailwind (src/input.css → assets/css/theme.css) + translations (.po → .mo)
npm run watch:css    # rebuild Tailwind on change
```

> On Docker/WSL UNC paths, `npx` can fail because CMD does not support UNC working directories. The scripts call `node` directly, which works.

---

## 3. Editing content

| What | Where |
|---|---|
| All homepage sections (hero, intro, who we are, solutions, safety, technologies, sectors, news CTA, careers) | **Pages → Home → "Home Page Sections"**: one collapsible accordion per section, top to bottom in page order |
| Arabic homepage | Edit the Arabic translation of Home (Polylang column, or switch the admin language filter to العربية) |
| Header / footer menus | **Appearance → Menus**: locations *Primary*, *Footer*, *Footer legal links*. Create one menu per language and assign it for each language. Until a menu is assigned, the theme shows sensible default links that are already translated. |
| Footer social links | **Appearance → Customize → Social links** (leave a URL empty to hide its icon) |
| Interface strings (Contact us, Skip to content, etc.) | **Languages → Translations** (group *Lodd Theme*). Arabic is pre-seeded. |
| Hero video, poster and section images | Image/file fields inside each accordion. If left empty, the theme uses its bundled Figma assets. |

Every field falls back to a translatable default, so the page never renders empty.

---

## 4. Theme structure

```
functions.php                 Loads the inc/ modules (nothing else)
style.css                     Theme header (Text Domain: lodd-theme)
header.php / footer.php       Site chrome (skip link, nav, language switcher, footer panel)
index.php                     Generic fallback listing
404.php                       Translated "page not found" page
screenshot.png                Theme thumbnail (Appearance → Themes)

inc/
  setup.php                   Text domain, theme supports, menu locations
  template-tags.php           Asset URL helpers + lodd_button() / lodd_rule() / lodd_section_head()
  polylang.php                Language-aware URLs (cached), UI strings, language switcher, admin notices
  nav.php                     Menu rendering with per-language fallbacks
  customizer.php              Footer social links
  acf.php                     ACF read helpers + "Home Page Sections" field group (registered in PHP)
  home.php                    Home section list + one data function per section (ACF → plain arrays)
  enqueue.php                 Styles/scripts (home assets only on the home template, deferred JS)

templates/
  template-home.php           "Home Page" page template
  template-*.php              Simple placeholder templates for nav targets

template-parts/
  home/*.php                  One file per homepage section (markup only, receives $args)
  components/*.php            Button, section divider, section head, social icon

assets/
  css/theme.css               Compiled stylesheet (built from src/, do not edit)
  js/lodd-nav.js              Mobile menu toggle
  js/lodd-hero-video.js       Hero video autoplay + play/pause control
  js/lodd-home-sections.js    Technologies accordion + sectors slider
  js/lodd-reveal.js           Scroll-reveal animations
src/
  input.css                   Tailwind entry: @theme design tokens (single source) + imports
  css/global.css              Components layer: header, nav, switcher, buttons, footer (@apply)
  css/home.css                Components layer: homepage sections, animations, RTL, Arabic typography
languages/
  lodd-theme.pot, ar.po, ar.mo  Theme translations (Arabic fallbacks for every default string)
scripts/
  build-css.mjs, build-mo.mjs   Build scripts (no extra dependencies for .mo)
```

**Data flow:** `templates/template-home.php` → `lodd_render_home_sections()` → for each section, `lodd_get_home_{section}()` reads ACF with a translated fallback → `get_template_part( 'template-parts/home/{section}', null, $data )`. Markup and data are kept separate, and every value is escaped at output.

---

### Styling approach

Everything compiles through **Tailwind CSS v4** into one minified file (`assets/css/theme.css`):

- **Design tokens** (brand colours, fonts, radii) are defined once in `@theme` (`src/input.css`). They are available as utilities (`bg-lodd-green`, `rounded-lodd-card`, `font-readex`) and as CSS variables (`var(--color-lodd-green)`).
- **Layout width:** every section uses Tailwind’s `container mx-auto` (max-width steps at 640 / 768 / 1024 / 1280 / 1536px), extended with responsive side padding (16 / 24 / 32px) so content never touches the screen edge.
- **Templates** use utilities for layout (grid, flex, spacing, positioning).
- **Components layer** (`src/css/`, imported with `layer(components)`): reusable Figma components. Simple rules use `@apply`. Plain CSS is kept for things utilities express poorly: keyframe animations, state selectors (`.is-active`, `.is-revealed`), `:lang(ar)` and RTL rules, `prefers-reduced-motion`, and fluid `clamp()` values taken from Figma.

## 5. Arabic & RTL

- Polylang sets `<html dir="rtl" lang="ar">` on Arabic pages. The CSS uses **logical properties** (`inset-inline-start`, `margin-inline-start`, `border-inline-end`, `border-start-start-radius`, …), so the whole layout mirrors without a separate RTL stylesheet. Only direction-specific artwork (arrows, decorative backgrounds) is flipped explicitly.
- Arabic typography: Readex Pro (covers Arabic glyphs). Letter-spacing and text-transform are reset on Arabic text, because negative tracking breaks letter joins, and Arabic headings get more generous line height.
- The sectors slider, its prev/next buttons, keyboard arrows and the technologies accordion's arrow keys all follow reading direction.
- The language switcher always shows **EN | AR** in the same order and links to the translation of the current page.
- Three layers of translation:
  1. **Content:** ACF fields on the Arabic Home page (fully translated).
  2. **Theme defaults:** `languages/ar.po/.mo` (`lodd-theme` text domain).
  3. **UI strings:** Polylang string translations, which editors can change in the admin.

---

## 6. Animations & interactions

| Interaction | Details |
|---|---|
| Hero | Background video autoplays muted and loops. Accessible play/pause button (translated labels, spinning accent while playing). Pauses when scrolled off-screen. Headline rises in on load. |
| Scroll reveal | Sections, cards and headings fade and slide in when they enter the viewport (IntersectionObserver, staggered cards). Content stays visible if JS is off. |
| Technologies | Accordion: the active panel expands in green and its image and copy animate in. Keyboard arrows move between panels. |
| Sectors slider | Scroll-snap track with prev/next buttons (disabled at each end), mouse drag with snap, touch swipe, keyboard arrows. Works in RTL. |
| Hover | Cards lift, sector images zoom slightly, button arrows nudge toward the reading direction, footer icons lift. |
| Accessibility | `prefers-reduced-motion` disables every animation and the hero video. Skip-to-content link, ARIA states on toggles, focus styles. |

---

## 7. Responsive

Breakpoints follow the Figma 1920px frame and scale down:

- **≥1400px:** design layout.
- **992–1399px:** the "Who we are" card moves to the bottom of the image.
- **<992px:** technologies becomes a vertical accordion.
- **<768px:** cards stack, the careers card sits under the image, and the footer becomes one column.

Typography uses `clamp()` between mobile and desktop sizes.

---

## 8. Assumptions & placeholders

- **Scope:** only the homepage is designed. Solutions, Sectors, About, News, Careers and Contact exist as simple placeholder pages (EN + AR) so that navigation links work, as allowed by the brief.
- **Repeating items** (2 solution cards, 4 technology panels, 4 sector cards) are fixed ACF *groups* rather than *repeaters*, so the theme runs on **ACF free** (repeaters need ACF Pro). Adding a card means adding one more group in `inc/acf.php` and one default in `inc/home.php`.
- **Footer:** the Figma file has no Arabic footer, so the footer mirrors the English one. Social URLs (YouTube, X) are placeholders. LinkedIn points to the real company page.
- **Terms of use / Privacy Policy** link to placeholder URLs (Privacy Policy is a draft page).
- **Missing assets / placeholders:**
  - All images and icons were exported from Figma. Photos and the hero video were uploaded to the Media Library and assigned through ACF on both language versions. Copies in `assets/images/home/` act only as fallbacks if a field is cleared.
  - Icons (SVG) stay as theme assets because WordPress blocks SVG uploads by default. Editors can still replace any icon by uploading a PNG in the icon field.
  - The header logo PNG has a black plate (the Figma export). The footer uses the vector `footer-logo.svg`.

---

## 9. AI tools & workflow

| Tool | Used for | How |
|---|---|---|
| **Cursor** (with the Figma MCP server, `.cursor/mcp.json`) | Reading the Figma file (node `4739:1649`): spacing, colours, typography and asset exports. Initial section markup and CSS. | Pulled design context per section through MCP, then reviewed and adjusted the output by hand against the prototype. |
| **Claude Code** | Review against the assessment brief and a refactor pass: moving sections into `template-parts`, separating data from markup, nav menus, customizer, converting CSS to logical properties for RTL, the RTL-aware slider, scroll reveal, hero autoplay, the `.po/.mo` translation pipeline, and this README. | Worked from a gap analysis of the brief against the code. Each change was verified by rendering `/` and `/ar/` and linting the PHP. |
| **ChatGPT** | Proofreading the Arabic translation | I wrote the Arabic copy myself, then used ChatGPT to check it for typos and spelling mistakes before entering it in the CMS. |

All AI output was reviewed and edited where needed.

---

## 10. Review access

Admin credentials are sent separately by email (not stored in this repository).
