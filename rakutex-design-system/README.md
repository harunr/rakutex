# Raku Tex BD. — Design System v1.0 (WordPress handoff)

Everything needed to build **rakutex.com** as a custom WordPress theme (Gutenberg + ACF Pro, no page builder).
Design source: the approved Raku Tex canvas (Start here → Website — desktop prototype). Prepared 23 December 2026.

## What's in this zip

| Folder | Use it for |
|---|---|
| `01-design-reference/` | The approved design. `Raku-Tex-BD-Website-Design-v1.pdf` (15 pages, 1 pt = 1 px — imports into Figma at true size) and `pages-png/` (every page at full length). |
| `02-brand/` | Logo lockups (SVG + transparent PNG), hanger mark, 28-icon set (olive / gold / currentColor), leader photos, `BRAND-GUIDELINE.md`. |
| `03-tokens/` | Design tokens in four formats: `tokens.css` (CSS custom properties), `_tokens.scss`, `tokens.json` (W3C DTCG — Figma Tokens Studio / Style Dictionary), `theme.json` (WordPress). |
| `04-components/` | `index.html` — live component library (header, hero, stats, type, buttons, chips, cards, leader, process, form, FAQ, CTA band, footer). Same class names as the theme. Open directly in a browser. |
| `05-wordpress-theme/rakutex/` | **Starter theme** — install and build on it. Tokens wired, header/footer, 4 reference ACF blocks, 3 content types, ACF field groups, schema, hardening. |
| `06-static-html-reference/` | The 7 desktop pages as static HTML (exact markup and inline styles from the design). Open `index.html` to inspect spacing in DevTools. Not production code. |
| `07-docs/` | `WORDPRESS-BUILD-SPEC.md` (templates, CPTs, all 18 blocks, forms, SEO, plugins, phases) and `COMPONENT-BLOCK-MAP.md`. |

## Quick start (local WordPress)

1. Copy `05-wordpress-theme/rakutex/` to `wp-content/themes/rakutex/` — or upload `05-wordpress-theme/rakutex-theme.zip` in **Appearance → Themes → Add New → Upload Theme**.
2. Install and activate **Advanced Custom Fields PRO** (6.x). The field groups load automatically from `acf-json/` (ACF → Field Groups → *Sync available*).
3. Activate the theme: **Appearance → Themes → Raku Tex BD**. The product families (Knit, Woven, Sweater, Lifestyle) are created and permalinks flushed on activation.
4. **Settings → Permalinks** → Post name. Product categories live at `/products/<slug>/`.
5. Fill **Raku Tex → Company settings** (address, WhatsApp, verified stats, approved brands).
6. Create pages: Home (set as static front page), About, Services, Products, Sustainability, Contact. Assign the **Primary** menu.
7. Build pages from the **Raku Tex** block category plus core blocks.

Requirements: WordPress 6.6+, PHP 8.2+, ACF Pro 6.x. Recommended plugins: see `07-docs/WORDPRESS-BUILD-SPEC.md`.

## Theme structure

```
rakutex/
├─ style.css              theme header
├─ theme.json             tokens → editor palette, type scale, spacing, fonts (self-hosted)
├─ functions.php          loads /inc
├─ inc/
│  ├─ helpers.php         rakutex_opt(), rakutex_icon(), rakutex_whatsapp_url(), rakutex_heading(), rakutex_logo()
│  ├─ setup.php           supports, menus, image sizes, core/button styles (olive, ghost)
│  ├─ enqueue.php         tokens.css + components.css + site.js, display-font preload
│  ├─ cpt.php             rt_category (+ rt_family), rt_leader, rt_certification
│  ├─ acf.php             acf-json sync, "Company settings" options page
│  ├─ blocks.php          auto-registers /blocks/*/block.json, "Raku Tex" inserter category
│  ├─ schema.php          Organization JSON-LD (filter: rakutex_output_org_schema)
│  └─ security.php        XML-RPC off, generator removed, security headers
├─ blocks/                page-hero · cta-band · stats · faq  (reference implementations)
├─ acf-json/              8 field groups (3 CPTs, options page, 4 blocks)
├─ header.php · footer.php · page.php · front-page.php · single-rt_category.php · index.php · 404.php
└─ assets/
   ├─ css/   tokens.css · components.css · fonts.css (static HTML only)
   ├─ js/    site.js (mobile menu, GA4/dataLayer events)
   ├─ fonts/ Newsreader · Lato · Saira Semi Condensed (woff2, OFL)
   ├─ icons/ olive/ · gold/ · currentcolor/ (28 icons, 48px grid, 2px stroke)
   └─ images/logo/
```

The 4 blocks in `blocks/` are complete and follow one pattern (`block.json` + `render.php` + an ACF group in `acf-json/`). The other 14 blocks in the spec follow the same pattern; their markup is in `04-components/index.html` and `06-static-html-reference/`.

## Foundations at a glance

**Colour.** Olive leads, gold signals. Gold is never a background for long text, and the gold logo is never placed on white.

| Token | Hex | Role |
|---|---|---|
| `--rt-color-olive-500` | #57622A | Raku Olive — primary (header, hero, bands) |
| `--rt-color-gold-500` | #F2B72E | Hanger Gold — accent, primary buttons (ink label) |
| `--rt-color-olive-900` | #262B11 | Deep Olive — footer, utility bar, dark bands |
| `--rt-color-paper` | #FAFAF4 | Page background |
| `--rt-color-ink` | #1C1F12 | Body text |

Full 50–900 scales for olive and gold, the neutrals and the feedback colours are in `03-tokens/`.

Contrast: white on olive 6.6:1 · gold on deep olive 8.1:1 · ink on gold 9.2:1 · gold on olive 3.6:1 (24px+ text only).

**Semantic tokens** (use these in components, not raw hexes):

| Token | Value | Use |
|---|---|---|
| `--rt-bg` | `var(--rt-color-paper)` | Page background |
| `--rt-surface` | `var(--rt-color-white)` | Cards, form fields |
| `--rt-surface-brand` | `var(--rt-color-olive-500)` | Header, hero, feature bands |
| `--rt-surface-deep` | `var(--rt-color-olive-900)` | Footer, utility bar, dark bands |
| `--rt-surface-tint` | `var(--rt-color-olive-50)` | Alternating sections, hover |
| `--rt-surface-accent` | `var(--rt-color-gold-500)` | CTA band |
| `--rt-text` | `var(--rt-color-ink)` | Body text |
| `--rt-text-muted` | `var(--rt-color-stone-700)` | Secondary text |
| `--rt-text-subtle` | `var(--rt-color-stone-500)` | Captions — minimum contrast colour |
| `--rt-text-on-brand` | `var(--rt-color-white)` | Text on olive / deep olive |
| `--rt-text-on-brand-muted` | `var(--rt-color-olive-100)` | Secondary text on olive |
| `--rt-accent-on-brand` | `var(--rt-color-gold-500)` | Eyebrows, italic accents on olive (24px+ on olive-500) |
| `--rt-action` | `var(--rt-color-gold-500)` | Primary button fill (ink label) |
| `--rt-action-hover` | `var(--rt-color-gold-400)` | Primary button hover |
| `--rt-link` | `var(--rt-color-olive-500)` | Links, secondary buttons, icons on light |
| `--rt-link-hover` | `var(--rt-color-olive-800)` | Link hover |
| `--rt-border` | `var(--rt-color-line)` | Card borders |
| `--rt-border-field` | `var(--rt-color-stone-300)` | Form field borders |
| `--rt-focus` | `var(--rt-color-gold-500)` | Focus ring (3px) |

**Type.** Newsreader 500 (display, headings; italic for accents) · Lato 400/700/900 (body, UI) · Saira Semi Condensed 600 (eyebrows, labels, numbers). All sizes are fluid between 390px and 1440px.

| Token | Desktop | Mobile | Font |
|---|---|---|---|
| display | 72 / 1.02 | 44 | Newsreader 500 |
| h1 | 56 / 1.05 | 38 | Newsreader 500 |
| h2 | 44 / 1.1 | 32 | Newsreader 500 |
| h3 | 28 / 1.2 | 24 | Newsreader 500 |
| h4 | 20 / 1.3 | 18 | Lato 700 |
| lead | 19 / 1.6 | 17 | Lato 400 |
| body | 16 / 1.65 | 16 | Lato 400 |
| small | 14 / 1.5 | 14 | Lato 400 |
| eyebrow | 13, +0.16em, caps | 12 | Saira 600 |
| stat | 56 / 1 | 40 | Saira 600 |

**Spacing:** 4px base — 4 · 8 · 12 · 16 · 24 · 32 · 48 · 64 · 96 · 128. Section padding `clamp(56px, 8vw, 112px)`.
**Radius:** 4 tags · 10 fields · 16 cards · 20 large cards · pill buttons/chips.
**Grid:** container 1240px, side margin `clamp(20px, 4vw, 48px)`. Breakpoints 600 / 900 / 1200 / 1440; header collapses at 960px.
**Motion:** 160ms hover, 320ms menus; respects `prefers-reduced-motion`.

## Rules that matter in the build

- **One gold button per view.** Olive is for secondary actions; minimum target size is 44–48px.
- **Never publish partner factory names.** Factory details and certificates are shared with buyers under NDA.
- **Stats and brand names come from Company settings, and only rows ticked "Verified" or "Approved" render.** The client has not yet signed off the figures (20+ / 100+ / 13 / 17) or the Japan-market brand list (FILA, Kappa, Reebok, …), so leave both unticked until they give written approval.
- **Product photos:** the client hasn't cleared any yet. Category cards use the icon as a placeholder until real photos arrive.
- **Accessibility target:** WCAG 2.2 AA — real buttons and links, labels on every field, a visible 3px gold focus ring, and a skip link (already in `header.php`).

## Open items from the client

1. Quality-inspection photos for the hero and quality sections.
2. Written approval to name the Japan-market brands.
3. Sign-off on the four headline stats.
4. Office hours, social links, and the domain and hosting decision.
5. Sources for the ~10% CO₂ / ~20% wastewater figures on the Sustainability page, or remove them.
