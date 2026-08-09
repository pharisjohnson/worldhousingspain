# World Housing Spain — Full Site Redesign (Custom Templates)

**Date:** 2026-08-10
**Status:** Design approved

## Summary

Replace the current Real Homes front-end of worldhousingspain.eu with the new
design from the approved prototype (https://hallowed-grove-a5gc.here.now/),
built as **custom page templates inside the existing child theme
`whs-realhomes-child-updated`**. The design is served in all 5 languages
(ES, EN, DE, NN, RU) via Polylang, using real site data (Inmovilla-synced
Real Homes `property` posts, real team, real stats, real contact info).

## Design system (extracted from prototype)

- Type: EB Garamond (headlines) + Manrope (body); Material Symbols Outlined icons.
- Colors (Material Design 3 tokens):
  - primary `#2C6E49` (deep green), on-primary `#ffffff`
  - secondary `#A98158` (clay), tertiary warm stone tones
  - surfaces: warm cream neutrals (`#faf5eb` family), outline `#7d7564` family
- The prototype is Tailwind-utility-based. We extract one compiled stylesheet
  (`assets/css/whs.css`) — no Tailwind CDN at runtime on production.

## Architecture

```
whs-realhomes-child-updated/
├── assets/css/whs.css            # compiled design system
├── assets/js/whs.js              # mobile nav drawer, modals, ?service= prefill
├── inc/i18n.php                  # whs_t('key') helper + string lookups
├── inc/i18n-*.php                # per-language string sets (es, en, de, nn, ru)
├── inc/data.php                  # team, areas, office info (real data)
├── inc/template-tags.php         # header(), footer(), property-card() partials
├── page-templates/
│   ├── whs-home.php              # Home
│   ├── whs-about.php             # About Us (team, services, values)
│   ├── whs-sell.php              # Sell Your Property
│   ├── whs-buy.php               # Buy hub (new builds + resale)
│   ├── whs-projects.php          # New Developments
│   ├── whs-listings.php          # Resale Properties
│   ├── whs-luxury.php            # Luxury Collection
│   ├── whs-areas.php             # Areas guide (overview)
│   ├── whs-area.php              # Area detail (Moraira, Jávea, Benissa, Calp, …)
│   ├── whs-contact.php           # Contact (reuses Real Homes form handler)
│   └── whs-legal.php             # Privacy / Cookies / Terms / Legal notice
├── single-property.php           # property detail (new design, Real Homes meta)
├── archive-property.php          # listings archive (new design)
└── style.css                     # existing child theme header (unchanged)
```

Real Homes remains the engine for `property` data; we override its
`single-property.php` / `archive-property.php` to carry the new design.

## Page inventory

Each template is registered as a Polylang page (5 translations, one per
language) — all translations share the same template file. Pages:

| Template | URL (per language) | Content source |
|---|---|---|
| whs-home | `/` | strings + property query (featured) |
| whs-about | `/about/` | strings + team data |
| whs-sell | `/sell/` | strings + valuation form CTA |
| whs-projects | `/projects/` | property query (new construction) |
| whs-luxury | `/luxury-collection/` | property query (luxury selection) |
| whs-areas | `/areas/` | strings + area list (8 areas) |
| whs-area | `/areas/{area}/` | strings + property query by city term |
| whs-contact | `/contact/` | strings + Real Homes contact form |
| whs-legal | `/privacy/`, `/cookies/`, `/terms/`, `/legal/` | strings |
| single-property | `/propiedad/{slug}/` | property CPT + gallery + map |
| archive-property | `/propiedad/` | property CPT grid + filters (replaces whs-listings) |

Luxury selection: properties flagged via a Real Homes `property-feature` term
(e.g. "Lujo/Luxury"); fallback to the theme's featured meta if the term is
unused. Confirm the actual marker against live data during build.

## i18n strategy

- Every visible string lives in `inc/i18n-{lang}.php` as `[key => string]`.
- `whs_t('key')` resolves the current Polylang language
  (`pll_current_language()`); missing key falls back to English, then key name.
- Menus remain WP nav menus (already Polylang-managed) — no hardcoded menus.
- Property content (titles/descriptions from Inmovilla sync) is shown as-is
  per post; if Polylang translation exists for a property it is preferred.
- URLs stay in Polylang's `/es/`, `/en/`, `/de/`, `/nn/`, `/ru/` structure.

## Real data mapping

- Hero/stats: 20+ years experience, 500+ properties sold (from live site copy).
- Team: Mari Luz Sánchez (CEO), Ana Isabel Obando (Commercial Director) with
  real photos from the prototype build and real contact numbers.
- Properties: real `property` posts (Inmovilla-synced), featured image +
  gallery, price, beds/baths/size, location, map.
- Contact: office address, phones +34 662 51 29 94 / +34 966 14 64 70,
  info@worldhousingspain.eu (from live site).
- Google reviews: real reviews from the company profile (as shown in
  prototype testimonials).

## Interactions

- Sticky header with top nav; mobile drawer (`whs.js`).
- Team contact modal per member.
- Contact form: keep Real Homes' form handling (JSON endpoint) so the
  Inmovilla leads plugin keeps receiving submissions; `?service=` prefills
  the message topic (legal / mortgages / management / valuation).
- Property cards link to real single-property pages; "View all" links to
  the listings archive.

## Error handling / robustness

- `whs_t()`: missing translation → English fallback → key name (never blank).
- Property queries: if no posts, card grid renders an empty-state message.
- `whs.js` guarded with `?.` so sections can render without JS.
- Assets enqueued only on pages using the template (`is_page_template()` /
  template file conditionals) so existing Real Homes pages stay untouched.

## Testing plan

Perform on a staging copy (DevKinsta or staging subdomain) first:

1. Each template renders in all 5 languages with correct strings and URLs.
2. Property grid/detail show real Inmovilla data (image, price, meta, gallery).
3. Contact form submits and creates an Inmovilla lead (existing plugin hook).
4. Mobile nav, team modal, `?service=` prefill work.
5. No regressions on existing Real Homes pages (all template checks).
6. SEO: per-language titles, meta descriptions, correct `hreflang` via Polylang.

## Rollout

1. Foundation: `whs.css`, `whs.js`, i18n helper, header/footer partials.
2. Build templates (home → about → sell → buy/projects → listings → luxury →
   areas → area → contact → legal).
3. Override `single-property.php` / `archive-property.php`.
4. Create Polylang pages (5 languages) for each template and assign menus.
5. Switch front page to new home template; verify all languages on staging;
   go live; monitor.

Area detail pages query the Real Homes `property-city` taxonomy for the area's
city terms; the area list on the Areas guide reuses the 8 live zones.

## Out of scope

- Backend changes to the Inmovilla sync plugin (see separate spec).
- French / other languages.
- Rewriting Real Homes search widget internals (filters reuse existing terms).