# WordPress build specification — Raku Tex BD. v1

The site is a hand-coded hybrid theme. `theme.json` owns the tokens, ACF Pro blocks own the layouts, and editors build pages from approved blocks only. There is no page builder and no jQuery on the front end.

| Area | Decision |
|---|---|
| Core | WordPress 6.6+, PHP 8.2+, hybrid theme `rakutex`, theme.json v3 |
| Blocks | ACF Pro 6.x, `block.json` + `render.php`, 18 custom blocks + core blocks |
| Assets | Plain CSS (tokens + components), vanilla JS. Optional: `@wordpress/scripts` for SCSS builds |
| Targets | LCP < 2.5 s · CLS < 0.1 · INP < 200 ms · WCAG 2.2 AA |

## 1. Sitemap & templates

| URL | Template | Design artboard |
|---|---|---|
| `/` | `front-page.php` — blocks | Home |
| `/about/` | `page.php` — blocks | About |
| `/services/` | `page.php` — blocks | Services & work model |
| `/products/` | `page.php` + `rakutex/category-grid` | Products (catalogue) |
| `/products/{slug}/` | `single-rt_category.php` | Product category template — Knitwear |
| `/sustainability/` | `page.php` — blocks | Sustainability & compliance |
| `/contact/` | `page.php` + `rakutex/rfq-form` | Contact / Request a quote |
| `/privacy-policy/` | `page.php` — core blocks | — |
| 404 | `404.php` | — |

## 2. Content types (`inc/cpt.php`) and ACF field groups (`acf-json/`)

| Type | Slug | Public | ACF group | Fields |
|---|---|---|---|---|
| Product category | `rt_category` (+ taxonomy `rt_family`: Knit, Woven, Sweater, Lifestyle) | yes, `/products/{slug}/` | `group_rt_category` | icon, summary, product_types (name, note), typical_fabrics, spec_rows (label, value), gallery (≤4), checkpoints (title, text), related (≤3) |
| Leader | `rt_leader` | no (rendered by blocks) | `group_rt_leader` | photo (4:5), role, name_ja, bio, career (company), email, phone, whatsapp |
| Certification | `rt_certification` | no | `group_rt_certification` | group (Materials / Social / Environment / Safety / Quality & security), description |
| Company settings | options page `rakutex-company` | — | `group_rt_options` | address, email, whatsapp, whatsapp_message, map_embed, stats (value, label, verified), brands (name, approved), social (network, url), ga4_id |

Content to enter at launch: 10 categories (Knitwear, Heavy knit, Woven, Denim, Sweaters, Outerwear, Activewear, Lingerie, Accessories, Home textiles), 2 leaders, and 21 standards.

## 3. ACF blocks (namespace `rakutex/*`, inserter category "Raku Tex")

✅ = built in this kit (`blocks/`). The others follow the same pattern; their markup is in `04-components/` and `06-static-html-reference/`.

| Block | Fields | Used on |
|---|---|---|
| `rakutex/hero` | eyebrow, heading + accent, lead, 2 buttons, arch image or placeholder, badge card | Home |
| `rakutex/page-hero` ✅ | eyebrow, heading + accent, lead; automatic breadcrumb | All inner pages |
| `rakutex/stats` ✅ | from Company settings, verified rows only | Home |
| `rakutex/brand-strip` | from Company settings, approved rows only | Home, About |
| `rakutex/intro-pillars` | eyebrow, heading, text, link; repeater: icon, title, text | Home |
| `rakutex/category-grid` | queries `rt_category`; toggles: family filter, search, compact | Home, Products |
| `rakutex/services-list` | repeater: icon, title, text, points; style: band / cards | Home, Services |
| `rakutex/process` | repeater: phase, title, text, steps; style: grid / tabs / vertical | Home, Services |
| `rakutex/quality-band` | heading, text, button; certifications from `rt_certification` | Home |
| `rakutex/cert-directory` | queries `rt_certification`; group filter on or off | Sustainability |
| `rakutex/markets` | repeater: region, countries | Home |
| `rakutex/leaders` | queries `rt_leader`; layout: teaser / full profile | Home, About |
| `rakutex/roadmap` | repeater: year, title, text, icon, status | About, Sustainability |
| `rakutex/faq` ✅ | heading; repeater: question, answer; outputs FAQPage schema | Services |
| `rakutex/spec-table` | repeater: label, value | Category |
| `rakutex/gallery` | gallery (≤4) with thumbnail switcher | Category |
| `rakutex/rfq-form` | form ID; contact cards and map from Company settings | Contact |
| `rakutex/cta-band` ✅ | heading + accent, text, primary link, WhatsApp toggle; style: gold / deep olive | All pages |

Interactive behaviour (filters, tabs, thumbnail switcher) should be progressive enhancement: the content renders in full without JS, and a small `view.js` per block adds the interaction.

## 4. Quote form & WhatsApp

- **Gravity Forms** (recommended): multi-file upload, entries, notifications and conditional logic. WPForms Pro is the fallback.
- **Fields, in 3 sections:**
  - *About you:* name\*, company\*, work email\*, phone/WhatsApp, country\*, buyer type (Brand / Retailer / Importer / Wholesaler / Other).
  - *Your product:* categories\* (multi-select), quantity per style, target delivery (month), target FOB price, request\* (min 20 characters).
  - *Files:* tech pack (PDF, AI, PSD, XLSX, XLS, DOCX, JPG, PNG, ZIP; up to 5 files of 25 MB each), plus an NDA request checkbox and a consent checkbox\*.
- **Uploads** go to a non-public folder, never the public media library.
- **Notifications** go to `zakaria@rakutex.com` and `mejbah@rakutex.com`. The buyer gets an auto-reply with a reference number in the form RT-YYYY-NNNN.
- **Spam protection:** Cloudflare Turnstile plus a honeypot.
- **Mail:** WP Mail SMTP on the domain mailbox, with SPF, DKIM and DMARC set.
- **Success state:** "Inquiry RT-… received", three next steps, and a WhatsApp follow-up button (see the Contact artboard).
- **WhatsApp:** plain `wa.me` links built by `rakutex_whatsapp_url()` from Company settings, with no plugin or third-party script. The floating button is in `footer.php`.

## 5. SEO, AEO & analytics

- **Rank Math** for meta, sitemaps and redirects. One H1 per page; breadcrumbs on every inner page.
- **JSON-LD:**
  - Organization comes from `inc/schema.php` (disable it if Rank Math outputs its own).
  - FAQPage comes from `rakutex/faq`.
  - Add BreadcrumbList, Service and Person (for leaders) through Rank Math or block render templates.
- **Answer-first copy blocks** ("At a glance", FAQ) are written for AI search and featured snippets. Add `llms.txt` at the site root.
- **GA4 + Search Console** via Site Kit or GTM. `site.js` already pushes these events:
  - `whatsapp_click`, `email_click`, `phone_click` and `cta_click`;
  - `generate_lead` on Gravity Forms confirmation.
- **Target keywords:** "apparel sourcing Bangladesh", "buying house Bangladesh", "knitwear manufacturer Bangladesh", plus long-tail terms for each category.

## 6. Plugins (keep it minimal)

ACF Pro · Gravity Forms + Turnstile add-on · Rank Math · Site Kit by Google · WP Mail SMTP · Redirection · Safe SVG · host backups or UpdraftPlus.
Anything else needs a reason. Page builders, sliders and jQuery plugins are excluded.

## 7. Performance & security

- **Fonts:** self-hosted woff2, declared in `theme.json` so WordPress outputs `@font-face`. The display font is preloaded and `font-display` is `swap`.
- **Images:** WebP or AVIF with `srcset`. Lazy-load below the fold and preload the hero image. Image sizes are registered: `rt-card` 720×450, `rt-portrait` 720×900, `rt-hero` 920×1150.
- **Block assets** are enqueued only where the block renders (`style` / `viewScript` in `block.json`).
- **Security:** headers in `inc/security.php`. Set CSP and HSTS at server level. XML-RPC is off; add a login rate limit and daily off-site backups.
- **Client role:** Editor, so staff can edit content but can't install plugins or change the theme.

## 8. Delivery phases

| # | Phase | Done when |
|---|---|---|
| 01 | Approval | Client signs off design, copy and open items |
| 02 | Theme foundation | `theme.json`, fonts, header, footer, patterns *(this kit)* |
| 03 | Blocks & CPTs | 18 ACF blocks, 3 post types, options page, acf-json |
| 04 | Content entry | All pages, 10 categories, 21 standards, 2 leaders |
| 05 | Forms & tracking | RFQ form, uploads, mail, GA4, GSC, schema |
| 06 | QA & launch | WCAG 2.2 AA, Core Web Vitals, cross-device testing, go-live |
