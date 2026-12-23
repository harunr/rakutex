# Component → class → WordPress map

| Component | CSS classes (`components.css`) | WordPress |
|---|---|---|
| Header (utility bar, nav, mobile menu) | `.rt-header`, `.rt-header__util`, `.rt-header__bar`, `.rt-nav`, `.rt-menu-toggle`, `.rt-mobile-nav` | `header.php` + Primary menu; `site.js` toggles the menu |
| Footer + floating WhatsApp button | `.rt-footer`, `.rt-footer__cols`, `.rt-footer__bottom`, `.rt-fab` | `footer.php` + 2 footer menus + `rt_leader` posts |
| Section wrappers | `.rt-section` + `--paper` `--white` `--tint` `--brand` `--deep` `--gold` | Every block renders its own `<section>` |
| Container & layout | `.rt-container`, `.rt-split`, `.rt-grid` (`--rt-grid-min`), `.rt-stack` (`--rt-stack-gap`), `.rt-row` | — |
| Eyebrow / headings / lead | `.rt-eyebrow`, `.rt-display`, `.rt-h1`–`.rt-h4`, `.rt-lead`, `.rt-small`, `.rt-accent` | `rakutex_heading( $text, $accent )` |
| Buttons | `.rt-btn` + `--gold` `--olive` `--outline` `--ghost` `--ink` `--sm`; `.rt-link-arrow` | core/button: default = gold, styles `olive`, `outline`, `ghost` |
| Chips / tags / badges | `.rt-chip[aria-pressed]`, `.rt-tag`, `.rt-badge`, `.rt-cert` | category-grid filters, cert-directory |
| Form fields | `.rt-field`, `.rt-label`, `.rt-input`, `.rt-select`, `.rt-textarea`, `.rt-help`, `.rt-error-text`, `.is-invalid`, `.rt-alert--error`, `.rt-check`, `.rt-drop`, `.rt-form-grid`, `.rt-legend` | Gravity Forms: set the form theme to “Gravity Forms 2.5 / legacy” (Orbital off) and add these classes via the form and field CSS Class settings |
| Category card | `.rt-card.rt-card--link`, `.rt-card__icon`, `.rt-card__title`, `.rt-card__text`, `.rt-card__more` | `rakutex/category-grid`, `rakutex_icon()` |
| Pillar / service card | `.rt-card`, `.rt-card--paper`, `.rt-card--deep`, `.rt-card--brand`, `.rt-card--on-brand` | intro-pillars, services-list |
| Stats strip | `.rt-stats`, `.rt-stat`, `.rt-stat__value`, `.rt-stat__label` | `rakutex/stats` ✅ |
| Leader card | `.rt-leader`, `.rt-leader__photo`, `.rt-leader__name` | `rakutex/leaders` |
| Work model | `.rt-process`, `.rt-process__step`, `.rt-process__num` | `rakutex/process` |
| FAQ | `.rt-faq`, `.rt-faq__item` (`<details>`), `.rt-faq__answer` | `rakutex/faq` ✅ |
| CTA band | `.rt-section--gold` / `--deep` + `.rt-split` | `rakutex/cta-band` ✅ |
| Page hero + breadcrumb | `.rt-section--brand`, `.rt-breadcrumb`, `.rt-watermark` | `rakutex/page-hero` ✅ |
| Media placeholders | `.rt-media-slot`, `.rt-arch` (4:5 arch hero) | hero, gallery, category cards |
| Accessibility helpers | `.rt-skip`, `.rt-visually-hidden`, `:focus-visible` ring | `header.php` |

Icons: use `rakutex_icon( 'knit' )` for inline SVG that inherits text colour (`assets/icons/currentcolor/`), or `<img>` of `assets/icons/olive|gold/*.svg`.
The 28 icons are: knit, heavyknit, woven, denim, sweater, outerwear, active, lingerie, accessories, home, sourcing, development, fabric, merchandising, quality, monitoring, logistics, compliance, leaf, globe, factory, kaizen, price, service, users, education, target, flag.
