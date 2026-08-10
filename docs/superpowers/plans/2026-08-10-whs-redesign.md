# WHS Full Site Redesign Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Turn the live worldhousingspain.eu into the approved prototype design (hallowed-grove-a5gc.here.now) in all 5 Polylang languages (es, en, de, nn, ru) using custom templates in the existing `whs-realhomes-child-updated` theme, with real site data.

**Architecture:** The child theme already exists and is live (front-page, contact, single/archive property templates in the new design, compiled Tailwind CSS `assets/css/whs-theme.css`, JS, Polylang-aware menus). This plan (a) adds a string-based i18n layer (`whs_t()`) so every template renders per Polylang language, (b) builds the missing marketing templates (about, sell, projects, luxury, areas, area detail, legal), (c) wires all templates as Polylang pages in 5 languages, (d) deploys via a theme zip upload, (e) verifies all languages.

**Tech Stack:** PHP (WordPress child theme), Real Homes parent theme + `property` CPT, Polylang, compiled Tailwind CSS (no CDN at runtime), curl + WP REST API (admin cookie) for content setup.

**Repo:** `/home/onvenience/worldhousingspain` (clone of github.com/pharisjohnson/worldhousingspain). Spec: `docs/superpowers/specs/2026-08-10-whs-redesign-design.md`. All theme work happens in `theme/` — the exact tree of `whs-realhomes-child-updated.zip` (already extracted and reviewed; the live site runs this same tree).

## Global Constraints

- 5 languages via Polylang: `es`, `en`, `de`, `nn`, `ru`. Current language = `pll_current_language()`.
- All visible strings go through `whs_t( 'key' )`; no hardcoded copy in templates. Fallback: EN → key name. Never blank.
- Design tokens come only from `assets/css/whs-theme.css` + Google Fonts (EB Garamond/Manrope) + Material Symbols. No new colors, no Tailwind CDN.
- Real data only: Real Homes `property` posts (meta `REAL_HOMES_*`), real team/contact/stats/reviews. No Unsplash placeholders on production pages.
- Do NOT touch the Inmovilla sync plugin or parent theme files. Never delete live content.
- Text domain for any remaining `__()`: `whs-realhomes-child`.
- Every PHP file is linted with `php -l` before commit; every task ends with a commit.

---

### Task 1: i18n foundation — `whs_t()` helper + 5 language files

**Files:**
- Create: `theme/inc/i18n.php`
- Create: `theme/inc/i18n-es.php`
- Create: `theme/inc/i18n-en.php`
- Create: `theme/inc/i18n-de.php`
- Create: `theme/inc/i18n-nn.php`
- Create: `theme/inc/i18n-ru.php`
- Modify: `theme/functions.php` (add require after line 3)

**Interfaces:**
- Produces: `whs_t( string $key ) : string` — translated string for current Polylang language, fallback EN → key.
- Produces: `whs_lang() : string` — current language code (`pll_current_language()` or `'es'` when Polylang absent — the site default language is Spanish).
- Produces: `whs_format_price( float $amount ) : string` — language-aware price: `es/de/nn/ru` → `1.600.000 €`, `en` → `€1,600,000`.

- [ ] **Step 1: Create `theme/inc/i18n.php`**

```php
<?php
/**
 * WHS i18n layer: whs_t() string lookup per Polylang language.
 * Fallback order: current language -> en -> key name.
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

function whs_lang() {
	if ( function_exists( 'pll_current_language' ) ) {
		$lang = pll_current_language();
		if ( $lang ) {
			return $lang;
		}
	}
	return 'es';
}

function whs_strings( $lang ) {
	$files = array(
		'es' => 'i18n-es.php',
		'en' => 'i18n-en.php',
		'de' => 'i18n-de.php',
		'nn' => 'i18n-nn.php',
		'ru' => 'i18n-ru.php',
	);
	if ( ! isset( $files[ $lang ] ) ) {
		$lang = 'es';
	}
	static $loaded = array();
	if ( ! isset( $loaded[ $lang ] ) ) {
		$path = __DIR__ . '/' . $files[ $lang ];
		if ( file_exists( $path ) ) {
			$strings = require $path;
			$loaded[ $lang ] = is_array( $strings ) ? $strings : array();
		} else {
			$loaded[ $lang ] = array();
		}
	}
	return $loaded[ $lang ];
}

function whs_t( $key ) {
	$lang = whs_lang();
	$strings = whs_strings( $lang );
	if ( isset( $strings[ $key ] ) && '' !== $strings[ $key ] ) {
		return $strings[ $key ];
	}
	$en = whs_strings( 'en' );
	if ( isset( $en[ $key ] ) && '' !== $en[ $key ] ) {
		return $en[ $key ];
	}
	return $key;
}

function whs_format_price( $amount ) {
	$amount = (float) $amount;
	if ( 'en' === whs_lang() ) {
		return '€' . number_format( $amount, 0, ',', ',' );
	}
	return number_format( $amount, 0, ',', '.' ) . ' €';
}
```

- [ ] **Step 2: Create `theme/inc/i18n-es.php`** (Spanish — default; source: live site copy)

```php
<?php
/** Spanish strings. @see whs_t(). */
if ( ! defined( 'ABSPATH' ) ) { exit; }
return array(
	/* Header */
	'skip_link'             => 'Saltar al contenido principal',
	'open_menu'             => 'Abrir menú',
	'close_menu'            => 'Cerrar menú',
	'whatsapp'              => 'WhatsApp',
	/* Footer */
	'footer_tagline'        => 'Inmobiliaria de lujo en la Costa Blanca. Seleccionamos propiedades excepcionales desde 2005.',
	'footer_properties'     => 'Propiedades',
	'footer_company'        => 'Empresa',
	'footer_legal'          => 'Legal',
	'footer_buy'            => 'Comprar',
	'footer_sell'           => 'Vender',
	'footer_luxury'         => 'Lujo',
	'footer_projects'       => 'Nuevos Desarrollos',
	'footer_about'          => 'Sobre Nosotros',
	'footer_areas'          => 'Zonas',
	'footer_contact'        => 'Contacto',
	'footer_privacy'        => 'Política de Privacidad',
	'footer_cookies'        => 'Política de Cookies',
	'footer_terms'          => 'Términos del Servicio',
	'footer_legal_notice'   => 'Aviso Legal',
	'footer_rights'         => 'Todos los derechos reservados.',
	/* Home hero */
	'home_hero_label'       => 'Desde 2005 — Costa Blanca, España',
	'home_hero_title'       => 'Propiedades extraordinarias en la',
	'home_hero_title_ital'  => 'Costa Blanca',
	'home_hero_sub'         => 'Inmobiliaria de lujo en la costa más prestigiosa de España. Cada propiedad, una obra maestra de la vida mediterránea.',
	'home_hero_cta'         => 'Ver propiedades',
	/* Home collections */
	'collections_label'     => 'Colecciones',
	'collections_title'     => 'Seleccionadas para el',
	'collections_title_ital'=> 'cliente exigente',
	'collections_villas_lbl'=> 'Villas y chalets',
	'collections_villas'    => 'Villas y Fincas',
	'collections_aparts_lbl'=> 'Áticos y apartamentos',
	'collections_aparts'    => 'Áticos y Apartamentos',
	'collections_fincas_lbl'=> 'Fincas y casas de campo',
	'collections_fincas'    => 'Fincas y Casas de Campo',
	/* Home legacy */
	'legacy_label'          => 'Por qué nosotros',
	'legacy_title'          => 'Un legado de',
	'legacy_title_ital'     => 'excelencia',
	'legacy_body'           => 'Desde 2005, World Housing Spain es el socio de confianza de clientes exigentes que buscan propiedades excepcionales en la Costa Blanca. Nuestro profundo conocimiento local, unido a estándares internacionales de servicio, garantiza que cada transacción sea fluida y discreta.',
	'legacy_quote'          => '“El arte de encontrar un hogar es el arte de entender el alma.”',
	'stat_years_label'      => 'Años de experiencia',
	'stat_sold_label'       => 'Propiedades vendidas',
	'stat_happy_label'      => 'Clientes satisfechos',
	'stat_support_label'    => 'Atención al cliente',
	/* Home featured */
	'featured_label'        => 'Destacadas',
	'featured_title'        => 'Propiedades',
	'featured_title_ital'   => 'seleccionadas',
	'view_all'              => 'Ver todas',
	'view_details'          => 'Ver detalles',
	/* Home lifestyle */
	'lifestyle_label'       => 'Estilo de vida',
	'lifestyle_title'       => 'La Costa Blanca,',
	'lifestyle_title_ital'  => 'una forma de vida',
	'lifestyle_body'        => 'Despierta con los amaneceres mediterráneos. Almuerza junto al mar. Atardeceres en tu terraza viendo cómo el sol se oculta en el horizonte. La Costa Blanca no es solo un lugar: es un sentimiento. Y para quienes la descubren, se convierte en hogar.',
	'lifestyle_sun'         => '300+ días de sol',
	'lifestyle_beach'       => 'Playas vírgenes',
	'lifestyle_food'        => 'Gastronomía de primer nivel',
	'lifestyle_golf'        => 'Campos de golf',
	/* Home destinations */
	'destinations_label'    => 'Destinos',
	'destinations_title'    => 'Explora la',
	'destinations_title_ital' => 'Costa',
	/* Home testimonials */
	'testimonials_label'    => 'Testimonios',
	'testimonials_title'    => 'Palabras de',
	'testimonials_title_ital' => 'agradecimiento',
	/* Home contact strip */
	'contact_label'         => 'Contacto',
	'contact_title'         => 'Comienza tu',
	'contact_title_ital'    => 'viaje',
	'contact_body'          => 'Ya sea que busques la casa de tus sueños o consideres vender una propiedad valiosa, estamos aquí para guiarte con experiencia y discreción.',
	'contact_visit'         => 'Visítanos',
	'contact_call'          => 'Llámanos',
	'contact_email'         => 'Escríbenos',
	/* Form */
	'form_name'             => 'Nombre',
	'form_email'            => 'Email',
	'form_phone'            => 'Teléfono',
	'form_message'          => '¿Cómo podemos ayudarte?',
	'form_send'             => 'Enviar consulta',
	'form_sent'             => 'Gracias. Tu consulta se ha enviado correctamente.',
	/* Misc */
	'property_type_meta'    => '%1$d Hab · %2$d Baños · %3$s m²',
	'bedrooms_short'        => 'Hab',
	'baths_short'           => 'Baños',
	'read_more'             => 'Leer más',
);
```

- [ ] **Step 3: Create `theme/inc/i18n-en.php`** (English — source: prototype site copy)

```php
<?php
/** English strings. @see whs_t(). */
if ( ! defined( 'ABSPATH' ) ) { exit; }
return array(
	'skip_link'             => 'Skip to main content',
	'open_menu'             => 'Open menu',
	'close_menu'            => 'Close menu',
	'whatsapp'              => 'WhatsApp',
	'footer_tagline'        => 'Luxury real estate on the Costa Blanca. Curating exceptional properties since 2005.',
	'footer_properties'     => 'Properties',
	'footer_company'        => 'Company',
	'footer_legal'          => 'Legal',
	'footer_buy'            => 'Buy',
	'footer_sell'           => 'Sell',
	'footer_luxury'         => 'Luxury',
	'footer_projects'       => 'New Developments',
	'footer_about'          => 'About Us',
	'footer_areas'          => 'Areas',
	'footer_contact'        => 'Contact',
	'footer_privacy'        => 'Privacy Policy',
	'footer_cookies'        => 'Cookie Policy',
	'footer_terms'          => 'Terms of Service',
	'footer_legal_notice'   => 'Legal Notice',
	'footer_rights'         => 'All rights reserved.',
	'home_hero_label'       => 'Est. 2005 — Costa Blanca, Spain',
	'home_hero_title'       => 'Extraordinary Properties',
	'home_hero_title_ital'  => 'on the Costa Blanca',
	'home_hero_sub'         => 'Curated luxury real estate on Spain\u2019s most prestigious coast. Each property, a masterpiece of Mediterranean living.',
	'home_hero_cta'         => 'Explore Collection',
	'collections_label'     => 'Collections',
	'collections_title'     => 'Curated for the',
	'collections_title_ital'=> 'Discerning Eye',
	'collections_villas_lbl'=> 'Villas & estates',
	'collections_villas'    => 'Villas & Estates',
	'collections_aparts_lbl'=> 'Penthouses & apartments',
	'collections_aparts'    => 'Penthouses & Apartments',
	'collections_fincas_lbl'=> 'Fincas & country homes',
	'collections_fincas'    => 'Fincas & Country Homes',
	'legacy_label'          => 'Why Us',
	'legacy_title'          => 'A Legacy of',
	'legacy_title_ital'     => 'Excellence',
	'legacy_body'           => 'Since 2005, World Housing Spain has been the trusted partner for discerning clients seeking exceptional properties on the Costa Blanca. Our deep local knowledge, combined with international standards of service, ensures every transaction is seamless and discreet.',
	'legacy_quote'          => '\u201cThe art of finding home is the art of understanding soul.\u201d',
	'stat_years_label'      => 'Years of Experience',
	'stat_sold_label'       => 'Properties Sold',
	'stat_happy_label'      => 'Client Satisfaction',
	'stat_support_label'    => 'Client Support',
	'featured_label'        => 'Featured',
	'featured_title'        => 'Selected',
	'featured_title_ital'   => 'Properties',
	'view_all'              => 'View All',
	'view_details'          => 'View Details',
	'lifestyle_label'       => 'Lifestyle',
	'lifestyle_title'       => 'The Costa Blanca',
	'lifestyle_title_ital'  => 'Way of Life',
	'lifestyle_body'        => 'Wake to Mediterranean sunrises. Lunch by the sea. Evenings on your terrace watching the sun dip below the horizon. The Costa Blanca isn\u2019t just a location\u2014it\u2019s a feeling. And for those who discover it, it becomes home.',
	'lifestyle_sun'         => '300+ Sunny Days',
	'lifestyle_beach'       => 'Pristine Beaches',
	'lifestyle_food'        => 'World-Class Dining',
	'lifestyle_golf'        => 'Premier Golf',
	'destinations_label'    => 'Destinations',
	'destinations_title'    => 'Explore the',
	'destinations_title_ital' => 'Coast',
	'testimonials_label'    => 'Testimonials',
	'testimonials_title'    => 'Words of',
	'testimonials_title_ital' => 'Appreciation',
	'contact_label'         => 'Contact',
	'contact_title'         => 'Begin Your',
	'contact_title_ital'    => 'Journey',
	'contact_body'          => 'Whether you\u2019re seeking your dream home or considering selling a prized property, we\u2019re here to guide you with expertise and discretion.',
	'contact_visit'         => 'Visit Us',
	'contact_call'          => 'Call Us',
	'contact_email'         => 'Email Us',
	'form_name'             => 'Name',
	'form_email'            => 'Email',
	'form_phone'            => 'Phone',
	'form_message'          => 'How Can We Help?',
	'form_send'             => 'Send Inquiry',
	'form_sent'             => 'Thank you. Your inquiry has been sent successfully.',
	'property_type_meta'    => '%1$d Bed · %2$d Bath · %3$s m²',
	'bedrooms_short'        => 'Bed',
	'baths_short'           => 'Bath',
	'read_more'             => 'Read More',
);
```

- [ ] **Step 4: Create `theme/inc/i18n-de.php`, `i18n-nn.php`, `i18n-ru.php`**

Each file has the **exact same keys** as `i18n-en.php`. Start each value with the English text (safe launch state), then translate in a follow-up pass (Task 12). Example header for each:

```php
<?php
/** German strings (initial: English values pending translation). @see whs_t(). */
if ( ! defined( 'ABSPATH' ) ) { exit; }
return array(
	/* Copy keys from i18n-en.php verbatim. */
);
```

- [ ] **Step 5: Wire into `theme/functions.php`** — after the `ABSPATH` guard (line 3), add:

```php
require get_stylesheet_directory() . '/inc/i18n.php';
require get_stylesheet_directory() . '/inc/i18n-es.php';
require get_stylesheet_directory() . '/inc/i18n-en.php';
```

(`whs_strings()` lazily loads de/nn/ru — no need to require them here.)

- [ ] **Step 6: Lint every changed file**

Run: `cd /home/onvenience/worldhousingspain/theme && for f in inc/i18n.php inc/i18n-es.php inc/i18n-en.php inc/i18n-de.php inc/i18n-nn.php inc/i18n-ru.php functions.php; do php -l "$f"; done`
Expected: `No syntax errors detected` × 7.

- [ ] **Step 7: Commit**

```bash
cd /home/onvenience/worldhousingspain && git add theme/inc theme/functions.php && git commit -m "feat(theme): i18n foundation with whs_t() and 5 language files"
```

---

### Task 2: Template partials — `theme/inc/template-tags.php`

**Files:**
- Create: `theme/inc/template-tags.php`
- Modify: `theme/functions.php` (require)

**Interfaces:**
- Consumes: `whs_t()`, `whs_lang()`, `whs_format_price()` (Task 1), `whs_get_property_*()` helpers (already in functions.php).
- Produces:
  - `whs_section_header( string $label_key, string $title_key, string $title_ital_key )` — label + H2 with italic second line (design rule #5).
  - `whs_property_card( int $post_id, bool $show_status = false )` — design property card linking to the property.
  - `whs_collection_card( string $href, string $img_url, string $alt, string $label_key, string $title_key )` — tall editorial card.
  - `whs_cta_button( string $href, string $label, string $variant = 'primary' )` — primary/secondary/ghost CTA.
  - `whs_language_switcher()` — Polylang flag list styled per prototype.
  - `whs_render_contact_block()` — Visit/Call/Email info cards + form (shared by home/contact).
  - `whs_render_testimonials()` — real Google reviews (data from `inc/data.php`).
  - `whs_render_lifestyle_chips()` — sunny/pool/restaurant/golf chips.
  - `whs_social_icons( string $size_class )` — the 4 social SVGs (copy markup from existing `whs_render_mobile_nav`).

- [ ] **Step 1: Create `theme/inc/data.php`** — real site data

```php
<?php
/** WHS site data: team, areas, reviews, stats. Values are language-neutral. */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function whs_team() {
	return array(
		array(
			'slug'      => 'mariluz',
			'name'      => 'Mari Luz Sánchez',
			'title_key' => 'team_mariluz_title',
			'bio_key'   => 'team_mariluz_bio',
			'photo'     => get_template_directory_uri() . '/images/mariluz-sanchez.jpg',
			'phones'    => array( 'office' => '+34 966 14 64 70', 'mobile' => '+34 645 44 26 32' ),
		),
		array(
			'slug'      => 'ana',
			'name'      => 'Ana Isabel Obando',
			'title_key' => 'team_ana_title',
			'bio_key'   => 'team_ana_bio',
			'photo'     => get_template_directory_uri() . '/images/ana-isa.jpg',
			'phones'    => array( 'office' => '+34 966 14 64 70', 'mobile' => '+34 633 75 48 09' ),
		),
	);
}

function whs_areas() {
	return array(
		array( 'slug' => 'moraira',    'name' => 'Moraira',    'tagline_key' => 'area_moraira_tagline' ),
		array( 'slug' => 'javea',      'name' => 'Jávea',      'tagline_key' => 'area_javea_tagline' ),
		array( 'slug' => 'benissa',    'name' => 'Benissa',    'tagline_key' => 'area_benissa_tagline' ),
		array( 'slug' => 'calpe',      'name' => 'Calp',       'tagline_key' => 'area_calpe_tagline' ),
		array( 'slug' => 'altea',      'name' => 'Altea',      'tagline_key' => 'area_altea_tagline' ),
		array( 'slug' => 'alicante',   'name' => 'Alicante',   'tagline_key' => 'area_alicante_tagline' ),
		array( 'slug' => 'elche',      'name' => 'Elche',      'tagline_key' => 'area_elche_tagline' ),
		array( 'slug' => 'denia',      'name' => 'Denia',      'tagline_key' => 'area_denia_tagline' ),
		array( 'slug' => 'santa-pola', 'name' => 'Santa Pola', 'tagline_key' => 'area_santa_pola_tagline' ),
	);
}

function whs_stats() {
	return array(
		array( 'value' => '20+',  'label_key' => 'stat_years_label' ),
		array( 'value' => '500+', 'label_key' => 'stat_sold_label' ),
		array( 'value' => '98%',  'label_key' => 'stat_happy_label' ),
		array( 'value' => '24/7', 'label_key' => 'stat_support_label' ),
	);
}

function whs_reviews() {
	return array(
		array( 'name' => 'Lukas Bartnicki',       'meta' => '15 reviews · 1 photo', 'text' => 'A place to go to if you are interested in buying your dream house! Big shoutout to Damian for his professionalism.' ),
		array( 'name' => 'Ka Wu',                 'meta' => '5 reviews',             'text' => 'Very professional and helpful. I recommend!' ),
		array( 'name' => 'CHILL DEEP HOUSE TROPICAL 2021', 'meta' => 'Local Guide · 9 reviews · 27 photos', 'text' => 'My house was sold in just 15 days. All the paperwork was very quick and easy, the service was fantastic, and now they\u2019re looking for a new house for me. Thank you so much for your dedication to selling so quickly. I highly recommend them!' ),
		array( 'name' => 'MUSICAPARA',            'meta' => 'Local Guide · 397 reviews · 9,256 photos', 'text' => 'World Housing Spain is very professional. They were attentive at all times and gave me plenty of options to choose a house. The service was personalized, and thank you so much for making everything so easy. Highly recommended for buying or selling.' ),
		array( 'name' => 'Magdalena Cieszynska',   'meta' => '2 reviews · 1 photo',  'text' => 'I just bought an apartment with the help of World Housing Spain. Professional approach, top-notch service, and the transaction went very smoothly. I recommend the agency!' ),
		array( 'name' => 'Dominik Pajor',          'meta' => 'Local Guide · 34 reviews · 3 photos', 'text' => 'Damian, thank you very much, great service, I recommend!' ),
	);
}
```

- [ ] **Step 2: Create `theme/inc/template-tags.php`**

```php
<?php
/** WHS template partials (design-system markup). */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function whs_section_header( $label_key, $title_key, $title_ital_key ) {
	echo '<p class="text-sm font-medium tracking-[0.2em] uppercase text-on-surface/60 mb-4">' . esc_html( whs_t( $label_key ) ) . '</p>';
	echo '<h2 class="font-display text-4xl lg:text-5xl font-medium tracking-tight mb-16">';
	echo esc_html( whs_t( $title_key ) );
	if ( whs_t( $title_ital_key ) ) {
		echo '<br><span class="italic">' . esc_html( whs_t( $title_ital_key ) ) . '</span>';
	}
	echo '</h2>';
}

function whs_property_card( $post_id, $show_status = false ) {
	$title    = get_the_title( $post_id );
	$url      = get_permalink( $post_id );
	$thumb    = get_the_post_thumbnail_url( $post_id, 'large' );
	$price    = whs_get_property_price( $post_id );
	$beds     = whs_get_property_beds( $post_id );
	$baths    = whs_get_property_baths( $post_id );
	$size     = whs_get_property_size( $post_id );
	$loc      = whs_get_property_location( $post_id );
	$badge    = '';
	if ( $show_status ) {
		$badge = whs_get_property_status( $post_id );
	}
	$meta = '';
	if ( $beds || $baths || $size ) {
		$meta = sprintf( whs_t( 'property_type_meta' ), (int) $beds, (int) $baths, esc_html( $size ) );
	}
	?>
	<a href="<?php echo esc_url( $url ); ?>" class="group block">
		<div class="relative aspect-[4/3] bg-surface-container-highest overflow-hidden mb-5">
			<?php if ( $thumb ) : ?>
				<img src="<?php echo esc_url( $thumb ); ?>" alt="<?php echo esc_attr( $title ); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
			<?php endif; ?>
			<?php if ( $badge ) : ?>
				<span class="absolute top-4 left-4 inline-block px-3 py-1.5 text-xs font-medium tracking-wide uppercase bg-primary text-on-primary rounded-full"><?php echo esc_html( $badge ); ?></span>
			<?php endif; ?>
		</div>
		<p class="text-sm text-on-surface/50 mb-2"><?php echo esc_html( $loc ); ?></p>
		<h3 class="font-display text-xl font-medium mb-3 group-hover:text-primary transition-colors"><?php echo esc_html( $title ); ?></h3>
		<?php if ( $meta ) : ?>
			<p class="text-on-surface/70 text-sm leading-relaxed mb-4"><?php echo wp_kses_post( $meta ); ?></p>
		<?php endif; ?>
		<?php if ( $price ) : ?>
			<p class="font-display text-2xl font-medium"><?php echo esc_html( $price ); ?></p>
		<?php endif; ?>
	</a>
	<?php
}

function whs_collection_card( $href, $img_url, $alt, $label_key, $title_key ) {
	?>
	<a href="<?php echo esc_url( $href ); ?>" class="group relative aspect-[3/4] overflow-hidden bg-surface-container-highest block">
		<img src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr( $alt ); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
		<div class="absolute inset-0 bg-gradient-to-t from-surface/90 via-surface/20 to-transparent"></div>
		<div class="absolute bottom-0 left-0 right-0 p-8">
			<p class="text-sm font-medium tracking-wide text-on-surface/60 mb-2"><?php echo esc_html( whs_t( $label_key ) ); ?></p>
			<h3 class="font-display text-2xl font-medium"><?php echo esc_html( whs_t( $title_key ) ); ?></h3>
		</div>
	</a>
	<?php
}

function whs_cta_button( $href, $label, $variant = 'primary' ) {
	if ( 'ghost' === $variant ) {
		$class = 'inline-flex items-center gap-3 px-8 py-4 border border-outline-variant text-on-surface text-sm font-medium tracking-wide uppercase rounded-lg hover:bg-surface-container transition-colors';
	} else {
		$class = 'inline-flex items-center gap-3 px-8 py-4 bg-primary text-white text-sm font-medium tracking-wide uppercase rounded-xl hover:bg-[#235a3a] transition-all shadow-lg shadow-black/10 hover:shadow-xl hover:shadow-black/15 hover:-translate-y-0.5';
	}
	printf(
		'<a href="%s" class="%s"><span>%s</span><span class="material-symbols-outlined text-[20px]">arrow_forward</span></a>',
		esc_url( $href ),
		esc_attr( $class ),
		esc_html( $label )
	);
}

function whs_language_switcher() {
	if ( ! function_exists( 'pll_the_languages' ) ) {
		return;
	}
	$args = array(
		'show_flags'     => 1,
		'show_names'     => 0,
		'hide_current'   => 0,
		'dropdown'       => 0,
		'display_names_as' => 'slug',
	);
	echo '<ul class="flex items-center gap-3" aria-label="' . esc_attr__( 'Language', 'whs-realhomes-child' ) . '">';
	$items = pll_the_languages( $args );
	echo '</ul>';
}

function whs_social_icons( $size_class ) {
	$links = array(
		'instagram' => 'https://www.instagram.com/worldhousingspain',
		'tiktok'    => 'https://www.tiktok.com/@worldhousing.spain',
		'facebook'  => 'https://www.facebook.com/WorldHousingSpain',
		'linkedin'  => 'https://www.linkedin.com/company/world-housing-spain-3a1176385',
	);
	foreach ( $links as $name => $url ) {
		printf(
			'<a href="%s" target="_blank" rel="noopener noreferrer" class="p-2 text-on-surface/60 hover:text-primary transition-colors" aria-label="%s"><svg class="%s" fill="currentColor" viewBox="0 0 24 24">%s</svg></a>',
			esc_url( $url ),
			esc_attr( ucfirst( $name ) ),
			esc_attr( $size_class ),
			whs_social_svg_path( $name )
		);
	}
}

function whs_social_svg_path( $name ) {
	$paths = array(
		'instagram' => '<path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>',
		'tiktok'    => '<path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/>',
		'facebook'  => '<path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>',
		'linkedin'  => '<path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>',
	);
	return isset( $paths[ $name ] ) ? $paths[ $name ] : '';
}
```

- [ ] **Step 3: Require the new files in `theme/functions.php`** (after the Task 1 requires):

```php
require get_stylesheet_directory() . '/inc/data.php';
require get_stylesheet_directory() . '/inc/template-tags.php';
```

- [ ] **Step 4: Add team strings to `i18n-es.php` and `i18n-en.php`**

Append to both files (before the closing `return array();` → add keys inside the array):

```php
	/* Team */
	'team_mariluz_title'    => 'CEO & Directora General',
	'team_mariluz_bio'      => 'Con más de 28 años de experiencia en el sector inmobiliario, Mari Luz Sánchez ha construido su carrera sobre la integridad, el servicio personalizado y un profundo conocimiento del mercado.',
	'team_ana_title'        => 'Directora Comercial & Asesora Inmobiliaria',
	'team_ana_bio'          => 'Ana Isabel aporta más de 24 años de experiencia en desarrollo estratégico de negocio, marketing y posicionamiento de marca en entornos multinacionales.',
	/* Areas */
	'area_moraira_tagline'    => 'La joya escondida',
	'area_javea_tagline'      => 'El alma mediterránea',
	'area_benissa_tagline'    => 'El espíritu auténtico',
	'area_calpe_tagline'      => 'El icono costero',
	'area_altea_tagline'      => 'La joya cultural',
	'area_alicante_tagline'   => 'La capital vibrante',
	'area_elche_tagline'      => 'El oasis histórico',
	'area_denia_tagline'      => 'La puerta del norte',
	'area_santa_pola_tagline' => 'El paraíso playero',
```

and for `en`:

```php
	/* Team */
	'team_mariluz_title'    => 'CEO & Managing Director',
	'team_mariluz_bio'      => 'With more than 28 years of experience in the real estate sector, Mari Luz Sánchez has built her career on integrity, personalised service, and a deep understanding of the market.',
	'team_ana_title'        => 'Commercial Director & Real Estate Advisor',
	'team_ana_bio'          => 'Ana Isabel brings more than 24 years of experience in strategic business development, marketing, and brand positioning in multinational environments.',
	/* Areas */
	'area_moraira_tagline'    => 'The Hidden Gem',
	'area_javea_tagline'      => 'The Mediterranean Soul',
	'area_benissa_tagline'    => 'The Authentic Spirit',
	'area_calpe_tagline'      => 'The Coastal Icon',
	'area_altea_tagline'      => 'The Cultural Jewel',
	'area_alicante_tagline'   => 'The Vibrant Capital',
	'area_elche_tagline'      => 'The Historic Oasis',
	'area_denia_tagline'      => 'The Northern Gateway',
	'area_santa_pola_tagline' => 'The Beach Paradise',
```

- [ ] **Step 5: Lint + commit**

Run: `cd /home/onvenience/worldhousingspain/theme && php -l inc/data.php && php -l inc/template-tags.php && php -l functions.php`
Expected: `No syntax errors detected` × 3.
Commit: `git add theme/inc theme/functions.php && git commit -m "feat(theme): template partials and site data"`

---

### Task 3: Refactor header.php + footer.php to `whs_t()` and add language switcher

**Files:**
- Modify: `theme/header.php` (replace all `esc_html_e(...)` strings)
- Modify: `theme/footer.php` (replace all strings + footer links use `whs_t()` labels)

- [ ] **Step 1: Replace `theme/header.php` strings**

`header.php` currently uses: `Skip to main content`, `Open menu`, `Close menu`, `Main navigation`, `Mobile navigation`. Replace each occurrence:

```php
<?php esc_html_e( 'Skip to main content', 'whs-realhomes-child' ); ?>
```
→
```php
<?php echo esc_html( whs_t( 'skip_link' ) ); ?>
```

Same mapping for: `Open menu` → `whs_t('open_menu')`, `Close menu` → `whs_t('close_menu')`. The aria labels `Main navigation` / `Mobile navigation` (in functions.php `whs_render_primary_nav`/`whs_render_mobile_nav`) map to new keys `nav_main` and `nav_mobile`:

```php
/* add to both i18n files */
'nav_main'   => 'Main navigation' /* es: 'Navegación principal' */,
'nav_mobile' => 'Mobile navigation' /* es: 'Navegación móvil' */,
```

- [ ] **Step 2: Add language switcher to `theme/header.php`** — inside the `div.flex.items-center.justify-between.h-20`, between the nav and the mobile menu button:

```php
			<div class="hidden md:flex items-center gap-6">
				<?php whs_language_switcher(); ?>
			</div>
```

- [ ] **Step 3: Replace `theme/footer.php` strings**

Mapping (all `esc_html_e( 'X', 'whs-realhomes-child' )` → `echo esc_html( whs_t( 'key' ) )`):

| Current string | Key |
|---|---|
| `Inmobiliaria de lujo en la Costa Blanca. Seleccionamos propiedades excepcionales desde 2005.` | `footer_tagline` |
| `Propiedades` | `footer_properties` |
| `Comprar` | `footer_buy` |
| `Vender` | `footer_sell` |
| `Lujo` | `footer_luxury` |
| `Nuevos Desarrollos` | `footer_projects` |
| `Empresa` | `footer_company` |
| `Sobre Nosotros` | `footer_about` |
| `Zonas` | `footer_areas` |
| `Contacto` | `footer_contact` |
| `Política de Privacidad` | `footer_privacy` |
| `Política de Cookies` | `footer_cookies` |
| `Términos del Servicio` | `footer_terms` |
| `Aviso Legal` | `footer_legal_notice` |
| `Legal` | `footer_legal` |
| `Todos los derechos reservados.` | `footer_rights` |

Keep existing URLs (`/vender/`, `/coleccion-de-lujo/`, `/nuevos-desarrollos/` etc.) — they resolve per language via Polylang.

- [ ] **Step 4: Lint + commit**

Run: `cd /home/onvenience/worldhousingspain/theme && php -l header.php && php -l footer.php && php -l functions.php`
Commit: `git add theme && git commit -m "refactor(theme): header/footer i18n + language switcher"`

---

### Task 4: Rewrite `theme/front-page.php` with `whs_t()` + real data

**Files:**
- Modify: `theme/front-page.php` (full rewrite)

**Interfaces:** Consumes `whs_t()`, `whs_section_header()`, `whs_property_card()`, `whs_collection_card()`, `whs_cta_button()`, `whs_render_contact_block()` (Task 5 produces the latter — build it first or inline the contact strip here and move later; **the plan requires `whs_render_contact_block()` to exist before this task deploys** — see Task 5 Step 1 ordering note).

- [ ] **Step 1: Write the new `theme/front-page.php`**

```php
<?php
/**
 * Front page — design system homepage with live property data (5 languages).
 */
get_header();

$featured = new WP_Query( array(
	'post_type'      => 'property',
	'posts_per_page' => 3,
	'post_status'    => 'publish',
	'meta_query'     => array( array( 'key' => 'REAL_HOMES_property_featured', 'value' => '1' ) ),
	'orderby'        => 'date',
	'order'          => 'DESC',
) );
if ( ! $featured->have_posts() ) {
	$featured = new WP_Query( array(
		'post_type'      => 'property',
		'posts_per_page' => 3,
		'post_status'    => 'publish',
	) );
}

$archive_url = get_post_type_archive_link( 'property' );
?>

<!-- Hero -->
<section class="relative h-[100svh] flex items-end pb-24 pt-32">
	<div class="absolute inset-0">
		<img src="https://images.pexels.com/photos/1396122/pexels-photo-1396122.jpeg?auto=compress&cs=tinysrgb&w=1920" alt="<?php echo esc_attr( whs_t( 'home_hero_sub' ) ); ?>" class="w-full h-full object-cover">
		<div class="absolute inset-0 bg-gradient-to-t from-surface via-surface/40 to-transparent"></div>
	</div>
	<div class="relative z-10 max-w-7xl mx-auto px-6 lg:px-12 w-full">
		<p class="text-sm font-medium tracking-[0.2em] uppercase text-on-surface/70 mb-4"><?php echo esc_html( whs_t( 'home_hero_label' ) ); ?></p>
		<h1 class="font-display text-4xl md:text-[3.25rem] leading-[1.1] font-medium tracking-tight mb-6">
			<?php echo esc_html( whs_t( 'home_hero_title' ) ); ?> <span class="italic"><?php echo esc_html( whs_t( 'home_hero_title_ital' ) ); ?></span>
		</h1>
		<p class="text-lg text-on-surface/80 max-w-xl mb-10 leading-relaxed"><?php echo esc_html( whs_t( 'home_hero_sub' ) ); ?></p>
		<?php whs_cta_button( $archive_url, whs_t( 'home_hero_cta' ) ); ?>
	</div>
</section>

<!-- Collections -->
<section class="py-24 lg:py-32 bg-surface">
	<div class="max-w-7xl mx-auto px-6 lg:px-12">
		<?php whs_section_header( 'collections_label', 'collections_title', 'collections_title_ital' ); ?>
		<div class="grid md:grid-cols-3 gap-6">
			<?php
			whs_collection_card(
				$archive_url,
				'https://images.pexels.com/photos/2581922/pexels-photo-2581922.jpeg?auto=compress&cs=tinysrgb&w=800',
				whs_t( 'collections_villas_lbl' ),
				'collections_villas_lbl',
				'collections_villas'
			);
			whs_collection_card(
				$archive_url,
				'https://images.pexels.com/photos/323780/pexels-photo-323780.jpeg?auto=compress&cs=tinysrgb&w=800',
				whs_t( 'collections_aparts_lbl' ),
				'collections_aparts_lbl',
				'collections_aparts'
			);
			whs_collection_card(
				$archive_url,
				'https://images.pexels.com/photos/106399/pexels-photo-106399.jpeg?auto=compress&cs=tinysrgb&w=800',
				whs_t( 'collections_fincas_lbl' ),
				'collections_fincas_lbl',
				'collections_fincas'
			);
			?>
		</div>
	</div>
</section>

<!-- Legacy / stats -->
<section class="py-24 lg:py-32 bg-surface-container-low">
	<div class="max-w-7xl mx-auto px-6 lg:px-12">
		<?php whs_section_header( 'legacy_label', 'legacy_title', 'legacy_title_ital' ); ?>
		<div class="grid lg:grid-cols-2 gap-16 lg:gap-24 items-center">
			<div>
				<p class="text-lg text-on-surface/80 leading-relaxed mb-10"><?php echo esc_html( whs_t( 'legacy_body' ) ); ?></p>
				<div class="grid grid-cols-2 md:grid-cols-4 gap-8 mb-12">
					<?php foreach ( whs_stats() as $stat ) : ?>
						<div>
							<p class="font-display text-4xl font-medium text-primary"><?php echo esc_html( $stat['value'] ); ?></p>
							<p class="text-sm text-on-surface/60 mt-2"><?php echo esc_html( whs_t( $stat['label_key'] ) ); ?></p>
						</div>
					<?php endforeach; ?>
				</div>
				<p class="font-display text-2xl lg:text-3xl italic leading-relaxed text-on-surface/90"><?php echo esc_html( whs_t( 'legacy_quote' ) ); ?></p>
			</div>
			<div class="relative aspect-[4/5] overflow-hidden rounded-xl">
				<img src="https://images.pexels.com/photos/1732414/pexels-photo-1732414.jpeg?auto=compress&cs=tinysrgb&w=1000" alt="" class="w-full h-full object-cover">
			</div>
		</div>
	</div>
</section>

<!-- Featured properties -->
<section class="py-24 lg:py-32 bg-surface">
	<div class="max-w-7xl mx-auto px-6 lg:px-12">
		<div class="flex items-end justify-between mb-16">
			<?php whs_section_header( 'featured_label', 'featured_title', 'featured_title_ital' ); ?>
			<?php whs_cta_button( $archive_url, whs_t( 'view_all' ), 'ghost' ); ?>
		</div>
		<div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
			<?php
			while ( $featured->have_posts() ) {
				$featured->the_post();
				whs_property_card( get_the_ID(), true );
			}
			wp_reset_postdata();
			?>
		</div>
	</div>
</section>

<!-- Lifestyle -->
<section class="py-24 lg:py-32 bg-surface-container-low">
	<div class="max-w-7xl mx-auto px-6 lg:px-12">
		<?php whs_section_header( 'lifestyle_label', 'lifestyle_title', 'lifestyle_title_ital' ); ?>
		<div class="grid lg:grid-cols-2 gap-16 lg:gap-24 items-center">
			<div class="relative aspect-[4/3] overflow-hidden rounded-xl">
				<img src="https://images.pexels.com/photos/1285625/pexels-photo-1285625.jpeg?auto=compress&cs=tinysrgb&w=1000" alt="" class="w-full h-full object-cover">
			</div>
			<div>
				<p class="text-lg text-on-surface/80 leading-relaxed mb-10"><?php echo esc_html( whs_t( 'lifestyle_body' ) ); ?></p>
				<div class="flex flex-wrap gap-3">
					<span class="inline-flex items-center gap-2 px-4 py-2 bg-surface-container rounded-full text-sm text-on-surface/80"><span class="material-symbols-outlined text-[18px] text-primary">sunny</span><?php echo esc_html( whs_t( 'lifestyle_sun' ) ); ?></span>
					<span class="inline-flex items-center gap-2 px-4 py-2 bg-surface-container rounded-full text-sm text-on-surface/80"><span class="material-symbols-outlined text-[18px] text-primary">pool</span><?php echo esc_html( whs_t( 'lifestyle_beach' ) ); ?></span>
					<span class="inline-flex items-center gap-2 px-4 py-2 bg-surface-container rounded-full text-sm text-on-surface/80"><span class="material-symbols-outlined text-[18px] text-primary">restaurant</span><?php echo esc_html( whs_t( 'lifestyle_food' ) ); ?></span>
					<span class="inline-flex items-center gap-2 px-4 py-2 bg-surface-container rounded-full text-sm text-on-surface/80"><span class="material-symbols-outlined text-[18px] text-primary">golf_course</span><?php echo esc_html( whs_t( 'lifestyle_golf' ) ); ?></span>
				</div>
			</div>
		</div>
	</div>
</section>

<?php whs_render_contact_block(); ?>

<?php
get_footer();
```

- [ ] **Step 2: Lint + commit**

Run: `cd /home/onvenience/worldhousingspain/theme && php -l front-page.php`
Commit: `git add theme/front-page.php && git commit -m "feat(theme): homepage i18n + real data sections"`

---

### Task 5: Contact block partial + refactor `page-contacto.php`

**Files:**
- Modify: `theme/inc/template-tags.php` (add `whs_render_contact_block()`)
- Modify: `theme/page-contacto.php` (strings → `whs_t()`)

**Ordering note:** This task MUST land in the theme before Task 4 ships (front-page calls `whs_render_contact_block()`), but since everything deploys together in Task 11, order within the repo doesn't matter for the live site.

- [ ] **Step 1: Append `whs_render_contact_block()` to `theme/inc/template-tags.php`**

```php
function whs_render_contact_block() {
	$address = whs_get_address();
	$phones  = array( whs_get_phone_primary(), whs_get_phone_secondary() );
	$email   = whs_get_email();
	?>
	<section class="py-24 lg:py-32 bg-surface-container-low">
		<div class="max-w-7xl mx-auto px-6 lg:px-12">
			<?php whs_section_header( 'contact_label', 'contact_title', 'contact_title_ital' ); ?>
			<div class="grid lg:grid-cols-2 gap-16 lg:gap-24">
				<div>
					<p class="text-lg text-on-surface/80 leading-relaxed mb-10"><?php echo esc_html( whs_t( 'contact_body' ) ); ?></p>
					<div class="space-y-6 mb-10">
						<div class="flex items-start gap-4">
							<span class="material-symbols-outlined text-[24px] text-primary">location_on</span>
							<div><p class="font-medium mb-1"><?php echo esc_html( whs_t( 'contact_visit' ) ); ?></p><p class="text-on-surface/70"><?php echo esc_html( $address ); ?></p></div>
						</div>
						<div class="flex items-start gap-4">
							<span class="material-symbols-outlined text-[24px] text-primary">call</span>
							<div><p class="font-medium mb-1"><?php echo esc_html( whs_t( 'contact_call' ) ); ?></p>
							<?php foreach ( $phones as $phone ) : ?>
								<p class="text-on-surface/70"><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ); ?>" class="hover:text-primary transition-colors"><?php echo esc_html( $phone ); ?></a></p>
							<?php endforeach; ?>
							</div>
						</div>
						<div class="flex items-start gap-4">
							<span class="material-symbols-outlined text-[24px] text-primary">mail</span>
							<div><p class="font-medium mb-1"><?php echo esc_html( whs_t( 'contact_email' ) ); ?></p><p class="text-on-surface/70"><a href="mailto:<?php echo esc_attr( $email ); ?>" class="hover:text-primary transition-colors"><?php echo esc_html( $email ); ?></a></p></div>
						</div>
					</div>
				</div>
				<div class="bg-surface rounded-xl p-8 lg:p-10 shadow-elevation-1">
					<?php whs_render_inquiry_form(); ?>
				</div>
			</div>
		</div>
	</section>
	<?php
}

function whs_render_inquiry_form() {
	$action = admin_url( 'admin-post.php' );
	$nonce  = wp_create_nonce( 'whs_inquiry_nonce' );
	?>
	<?php if ( isset( $_GET['whs_sent'] ) ) : ?>
		<p class="text-sm text-primary font-medium mb-6"><?php echo esc_html( whs_t( 'form_sent' ) ); ?></p>
	<?php endif; ?>
	<form method="post" action="<?php echo esc_url( $action ); ?>" class="space-y-6">
		<input type="hidden" name="action" value="whs_send_inquiry">
		<input type="hidden" name="whs_inquiry" value="<?php echo esc_attr( $nonce ); ?>">
		<div>
			<label for="whs_name" class="block text-sm font-medium mb-2"><?php echo esc_html( whs_t( 'form_name' ) ); ?></label>
			<input id="whs_name" name="whs_name" type="text" required class="w-full px-4 py-3 bg-surface border border-outline-variant rounded-lg focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors">
		</div>
		<div>
			<label for="whs_email" class="block text-sm font-medium mb-2"><?php echo esc_html( whs_t( 'form_email' ) ); ?></label>
			<input id="whs_email" name="whs_email" type="email" required class="w-full px-4 py-3 bg-surface border border-outline-variant rounded-lg focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors">
		</div>
		<div>
			<label for="whs_phone" class="block text-sm font-medium mb-2"><?php echo esc_html( whs_t( 'form_phone' ) ); ?></label>
			<input id="whs_phone" name="whs_phone" type="tel" class="w-full px-4 py-3 bg-surface border border-outline-variant rounded-lg focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors">
		</div>
		<div>
			<label for="whs_message" class="block text-sm font-medium mb-2"><?php echo esc_html( whs_t( 'form_message' ) ); ?></label>
			<textarea id="whs_message" name="whs_message" rows="4" required class="w-full px-4 py-3 bg-surface border border-outline-variant rounded-lg focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors"></textarea>
		</div>
		<button type="submit" class="inline-flex items-center gap-3 px-8 py-4 bg-primary text-white text-sm font-medium tracking-wide uppercase rounded-xl hover:bg-[#235a3a] transition-all shadow-lg shadow-black/10 hover:-translate-y-0.5">
			<span><?php echo esc_html( whs_t( 'form_send' ) ); ?></span>
			<span class="material-symbols-outlined text-[20px]">send</span>
		</button>
	</form>
	<?php
}
```

- [ ] **Step 2: Refactor `theme/page-contacto.php`** — replace every `esc_html_e( 'X', 'whs-realhomes-child' )` / `esc_attr_e( 'X', ... )` with `echo esc_html( whs_t( 'X' ) )` / `echo esc_attr( whs_t( 'X' ) )`, mapping each string to its key (all keys already exist in both language files; any not in the list get added to both files with the Spanish text as-is and an English translation):

| Spanish string (as found in file) | Key |
|---|---|
| `Contacto` | `contact_label` |
| `Comienza tu` / `viaje` | `contact_title` / `contact_title_ital` |
| body paragraph | `contact_body` |
| `Visítanos` / `Llámanos` / `Escríbenos` | `contact_visit` / `contact_call` / `contact_email` |
| `Nombre` / `Email` / `Teléfono` | `form_name` / `form_email` / `form_phone` |
| `¿Cómo podemos ayudarte?` | `form_message` |
| `Enviar consulta` | `form_send` |
| `Gracias. Tu consulta se ha enviado correctamente.` | `form_sent` |

- [ ] **Step 3: Lint + commit**

Run: `cd /home/onvenience/worldhousingspain/theme && php -l inc/template-tags.php && php -l page-contacto.php`
Commit: `git add theme && git commit -m "feat(theme): shared contact block + contact page i18n"`

---

### Task 6: About template — `theme/whs-about.php`

**Files:**
- Create: `theme/whs-about.php` (template header `Template Name: WHS About`; lives at theme root so WP auto-detects it)

**Interfaces:** Consumes `whs_team()`, `whs_t()`, partials. Produces the `whs-about.php` template name used by Task 11 wiring.

- [ ] **Step 1: Create `theme/whs-about.php`**

```php
<?php
/**
 * Template Name: WHS About
 * About Us — team, services, approach (design system, 5 languages).
 */
get_header();
$team = whs_team();
?>

<!-- Hero -->
<section class="relative pt-40 pb-24 bg-surface-container-low">
	<div class="max-w-7xl mx-auto px-6 lg:px-12">
		<p class="text-sm font-medium tracking-[0.2em] uppercase text-on-surface/60 mb-4"><?php echo esc_html( whs_t( 'about_label' ) ); ?></p>
		<h1 class="font-display text-5xl lg:text-6xl font-medium tracking-tight mb-6">
			<?php echo esc_html( whs_t( 'about_title' ) ); ?> <span class="italic"><?php echo esc_html( whs_t( 'about_title_ital' ) ); ?></span>
		</h1>
		<p class="text-lg text-on-surface/80 max-w-2xl leading-relaxed"><?php echo esc_html( whs_t( 'about_body' ) ); ?></p>
	</div>
</section>

<!-- Services -->
<section class="py-24 lg:py-32 bg-surface">
	<div class="max-w-7xl mx-auto px-6 lg:px-12">
		<?php whs_section_header( 'about_services_label', 'about_services_title', 'about_services_title_ital' ); ?>
		<div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
			<div class="bg-surface-container-low rounded-xl p-8">
				<span class="material-symbols-outlined text-[32px] text-primary mb-6 block">home_work</span>
				<h3 class="font-display text-xl font-medium mb-3"><?php echo esc_html( whs_t( 'about_srv_advice_title' ) ); ?></h3>
				<p class="text-sm text-on-surface/70 leading-relaxed"><?php echo esc_html( whs_t( 'about_srv_advice_body' ) ); ?></p>
			</div>
			<div class="bg-surface-container-low rounded-xl p-8">
				<span class="material-symbols-outlined text-[32px] text-primary mb-6 block">public</span>
				<h3 class="font-display text-xl font-medium mb-3"><?php echo esc_html( whs_t( 'about_srv_marketing_title' ) ); ?></h3>
				<p class="text-sm text-on-surface/70 leading-relaxed"><?php echo esc_html( whs_t( 'about_srv_marketing_body' ) ); ?></p>
			</div>
			<div class="bg-surface-container-low rounded-xl p-8">
				<span class="material-symbols-outlined text-[32px] text-primary mb-6 block">support_agent</span>
				<h3 class="font-display text-xl font-medium mb-3"><?php echo esc_html( whs_t( 'about_srv_management_title' ) ); ?></h3>
				<p class="text-sm text-on-surface/70 leading-relaxed"><?php echo esc_html( whs_t( 'about_srv_management_body' ) ); ?></p>
			</div>
			<div class="bg-surface-container-low rounded-xl p-8">
				<span class="material-symbols-outlined text-[32px] text-primary mb-6 block">translate</span>
				<h3 class="font-display text-xl font-medium mb-3"><?php echo esc_html( whs_t( 'about_srv_multilingual_title' ) ); ?></h3>
				<p class="text-sm text-on-surface/70 leading-relaxed"><?php echo esc_html( whs_t( 'about_srv_multilingual_body' ) ); ?></p>
			</div>
		</div>
	</div>
</section>

<!-- Team -->
<section class="py-24 lg:py-32 bg-surface-container-low">
	<div class="max-w-7xl mx-auto px-6 lg:px-12">
		<?php whs_section_header( 'about_team_label', 'about_team_title', 'about_team_title_ital' ); ?>
		<div class="grid md:grid-cols-2 gap-8 max-w-4xl mx-auto">
			<?php foreach ( $team as $member ) : ?>
				<div class="bg-surface rounded-xl overflow-hidden shadow-elevation-1">
					<div class="aspect-[4/3] bg-surface-container-highest overflow-hidden">
						<img src="<?php echo esc_url( $member['photo'] ); ?>" alt="<?php echo esc_attr( $member['name'] ); ?>" class="w-full h-full object-cover">
					</div>
					<div class="p-8">
						<h3 class="font-display text-2xl font-medium mb-1"><?php echo esc_html( $member['name'] ); ?></h3>
						<p class="text-sm text-primary font-medium tracking-wide uppercase mb-4"><?php echo esc_html( whs_t( $member['title_key'] ) ); ?></p>
						<p class="text-sm text-on-surface/70 leading-relaxed mb-6"><?php echo esc_html( whs_t( $member['bio_key'] ) ); ?></p>
						<div class="flex flex-wrap gap-4 text-sm">
							<?php foreach ( $member['phones'] as $label => $phone ) : ?>
								<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ); ?>" class="inline-flex items-center gap-2 text-on-surface/70 hover:text-primary transition-colors">
									<span class="material-symbols-outlined text-[18px]">call</span><?php echo esc_html( $phone ); ?>
								</a>
							<?php endforeach; ?>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php whs_render_contact_block(); ?>

<?php
get_footer();
```

- [ ] **Step 2: Add about strings to both i18n files**

es:
```php
	'about_label'                 => 'Quiénes somos',
	'about_title'                 => 'World Housing',
	'about_title_ital'            => 'Spain.',
	'about_body'                  => 'Inmobiliaria de lujo en la Costa Blanca especializada en propiedades premium y oportunidades de inversión. Trabajamos con compradores internacionales y propietarios que buscan claridad, seguridad y asesoramiento estratégico.',
	'about_services_label'        => 'Qué ofrecemos',
	'about_services_title'        => 'Nuestros',
	'about_services_title_ital'   => 'servicios',
	'about_srv_advice_title'      => 'Asesoría Integral',
	'about_srv_advice_body'       => 'Asesoramiento integral en la compra y venta de propiedades premium, desde la valoración hasta la firma.',
	'about_srv_marketing_title'   => 'Marketing Internacional',
	'about_srv_marketing_body'    => 'Estrategias de comercialización internacional para conectar tu propiedad con compradores cualificados en todo el mundo.',
	'about_srv_management_title'  => 'Gestión Profesional',
	'about_srv_management_body'   => 'Gestión profesional y acompañamiento completo durante todo el proceso, del anuncio al cierre.',
	'about_srv_multilingual_title'=> 'Servicio Multilingüe',
	'about_srv_multilingual_body' => 'Atención multilingüe con traducción certificada de documentación y trámites oficiales.',
	'about_team_label'            => 'Nuestro equipo',
	'about_team_title'            => 'Liderazgo',
	'about_team_title_ital'       => 'y confianza',
```

en:
```php
	'about_label'                 => 'Who We Are',
	'about_title'                 => 'World Housing',
	'about_title_ital'            => 'Spain.',
	'about_body'                  => 'A luxury real estate agency on the Costa Blanca specialising in premium properties and investment opportunities. We work with international buyers and property owners seeking clarity, security, and strategic advice.',
	'about_services_label'        => 'What We Offer',
	'about_services_title'        => 'Our',
	'about_services_title_ital'   => 'Services',
	'about_srv_advice_title'      => 'Full-Service Advisory',
	'about_srv_advice_body'       => 'Integral advisory in the purchase and sale of premium properties, from valuation to completion.',
	'about_srv_marketing_title'   => 'International Marketing',
	'about_srv_marketing_body'    => 'International commercialisation strategies to connect your property with qualified buyers worldwide.',
	'about_srv_management_title'  => 'Professional Management',
	'about_srv_management_body'   => 'Professional management and full accompaniment throughout the entire process, from listing to closing.',
	'about_srv_multilingual_title'=> 'Multilingual Service',
	'about_srv_multilingual_body' => 'Multilingual support with certified translation for official documentation and procedures.',
	'about_team_label'            => 'Our Leadership',
	'about_team_title'            => 'The',
	'about_team_title_ital'       => 'Team',
```

- [ ] **Step 3: Lint + commit**

Run: `cd /home/onvenience/worldhousingspain/theme && php -l whs-about.php && php -l inc/i18n-es.php && php -l inc/i18n-en.php`
Commit: `git add theme && git commit -m "feat(theme): about template with team and services"`

---

### Task 7: Sell + Legal templates

**Files:**
- Create: `theme/whs-sell.php`
- Create: `theme/whs-legal.php`

- [ ] **Step 1: Create `theme/whs-sell.php`**

```php
<?php
/**
 * Template Name: WHS Sell
 * Sell Your Property — value proposition + valuation CTA (design system).
 */
get_header();
$archive_url = get_post_type_archive_link( 'property' );
?>

<section class="relative pt-40 pb-24 bg-surface-container-low">
	<div class="max-w-7xl mx-auto px-6 lg:px-12">
		<p class="text-sm font-medium tracking-[0.2em] uppercase text-on-surface/60 mb-4"><?php echo esc_html( whs_t( 'sell_label' ) ); ?></p>
		<h1 class="font-display text-5xl lg:text-6xl font-medium tracking-tight mb-6">
			<?php echo esc_html( whs_t( 'sell_title' ) ); ?> <span class="italic"><?php echo esc_html( whs_t( 'sell_title_ital' ) ); ?></span>
		</h1>
		<p class="text-lg text-on-surface/80 max-w-2xl leading-relaxed mb-10"><?php echo esc_html( whs_t( 'sell_body' ) ); ?></p>
		<?php whs_cta_button( $archive_url, whs_t( 'sell_cta' ) ); ?>
	</div>
</section>

<section class="py-24 lg:py-32 bg-surface">
	<div class="max-w-7xl mx-auto px-6 lg:px-12">
		<?php whs_section_header( 'sell_why_label', 'sell_why_title', 'sell_why_title_ital' ); ?>
		<div class="grid md:grid-cols-2 gap-6">
			<div class="bg-surface-container-low rounded-xl p-8 flex items-start gap-5">
				<span class="material-symbols-outlined text-[28px] text-primary flex-shrink-0">diamond</span>
				<div>
					<h3 class="font-display text-xl font-medium mb-3"><?php echo esc_html( whs_t( 'sell_why_1_title' ) ); ?></h3>
					<p class="text-sm text-on-surface/70 leading-relaxed"><?php echo esc_html( whs_t( 'sell_why_1_body' ) ); ?></p>
				</div>
			</div>
			<div class="bg-surface-container-low rounded-xl p-8 flex items-start gap-5">
				<span class="material-symbols-outlined text-[28px] text-primary flex-shrink-0">public</span>
				<div>
					<h3 class="font-display text-xl font-medium mb-3"><?php echo esc_html( whs_t( 'sell_why_2_title' ) ); ?></h3>
					<p class="text-sm text-on-surface/70 leading-relaxed"><?php echo esc_html( whs_t( 'sell_why_2_body' ) ); ?></p>
				</div>
			</div>
			<div class="bg-surface-container-low rounded-xl p-8 flex items-start gap-5">
				<span class="material-symbols-outlined text-[28px] text-primary flex-shrink-0">handshake</span>
				<div>
					<h3 class="font-display text-xl font-medium mb-3"><?php echo esc_html( whs_t( 'sell_why_3_title' ) ); ?></h3>
					<p class="text-sm text-on-surface/70 leading-relaxed"><?php echo esc_html( whs_t( 'sell_why_3_body' ) ); ?></p>
				</div>
			</div>
			<div class="bg-surface-container-low rounded-xl p-8 flex items-start gap-5">
				<span class="material-symbols-outlined text-[28px] text-primary flex-shrink-0">verified</span>
				<div>
					<h3 class="font-display text-xl font-medium mb-3"><?php echo esc_html( whs_t( 'sell_why_4_title' ) ); ?></h3>
					<p class="text-sm text-on-surface/70 leading-relaxed"><?php echo esc_html( whs_t( 'sell_why_4_body' ) ); ?></p>
				</div>
			</div>
		</div>
	</div>
</section>

<?php whs_render_contact_block(); ?>

<?php
get_footer();
```

- [ ] **Step 2: Create `theme/whs-legal.php`** — renders each language's own page content (per-language legal text stays in Polylang pages, not in code):

```php
<?php
/**
 * Template Name: WHS Legal
 * Legal pages — renders the Polylang page content for the current language.
 */
get_header();
?>

<section class="pt-40 pb-24 bg-surface-container-low">
	<div class="max-w-7xl mx-auto px-6 lg:px-12">
		<p class="text-sm font-medium tracking-[0.2em] uppercase text-on-surface/60 mb-4"><?php echo esc_html( whs_t( 'legal_label' ) ); ?></p>
		<h1 class="font-display text-5xl lg:text-6xl font-medium tracking-tight"><?php the_title(); ?></h1>
	</div>
</section>

<section class="py-24 lg:py-32 bg-surface">
	<div class="max-w-3xl mx-auto px-6 lg:px-12 prose-where:
		<?php
		while ( have_posts() ) {
			the_post();
			the_content();
		}
		?>
	</div>
</section>

<?php
get_footer();
```

- [ ] **Step 3: Add sell + legal strings to both i18n files**

es:
```php
	'sell_label'          => 'Vender',
	'sell_title'          => 'Vende tu',
	'sell_title_ital'     => 'propiedad',
	'sell_body'           => 'Posicionamos tu propiedad en el segmento premium y la conectamos con compradores internacionales cualificados. Nuestro objetivo: maximizar el valor de tu inversión con total discreción.',
	'sell_cta'            => 'Ver propiedades',
	'sell_why_label'      => 'Por qué elegirnos',
	'sell_why_title'      => 'Tu propiedad,',
	'sell_why_title_ital' => 'nuestra prioridad',
	'sell_why_1_title'    => 'Posicionamiento Premium',
	'sell_why_1_body'     => 'Estrategia de posicionamiento adaptada al segmento de lujo, con imagen profesional y precio óptimo.',
	'sell_why_2_title'    => 'Exposición Internacional',
	'sell_why_2_body'     => 'Marketing global y exposición cualificada ante compradores internacionales.',
	'sell_why_3_title'    => 'Negociación Profesional',
	'sell_why_3_body'     => 'Gestión profesional de la negociación para maximizar tu retorno.',
	'sell_why_4_title'    => 'Confianza y Discreción',
	'sell_why_4_body'     => 'Protección de la imagen y el valor de tu propiedad durante todo el proceso.',
	'legal_label'         => 'Legal',
```

en:
```php
	'sell_label'          => 'Sell',
	'sell_title'          => 'Sell Your',
	'sell_title_ital'     => 'Property',
	'sell_body'           => 'We position your property in the premium segment and connect it with qualified international buyers. Our goal: maximise the value of your investment with total discretion.',
	'sell_cta'            => 'View Properties',
	'sell_why_label'      => 'Why Choose Us',
	'sell_why_title'      => 'Your Property,',
	'sell_why_title_ital' => 'Our Priority',
	'sell_why_1_title'    => 'Premium Positioning',
	'sell_why_1_body'     => 'Positioning strategy tailored to the luxury segment, with professional imagery and optimal pricing.',
	'sell_why_2_title'    => 'International Exposure',
	'sell_why_2_body'     => 'Global marketing and qualified exposure to international buyers.',
	'sell_why_3_title'    => 'Professional Negotiation',
	'sell_why_3_body'     => 'Expert negotiation management to maximise your return.',
	'sell_why_4_title'    => 'Trust & Discretion',
	'sell_why_4_body'     => 'Protection of your property\u2019s image and value throughout the process.',
	'legal_label'         => 'Legal',
```

- [ ] **Step 4: Lint + commit**

Run: `cd /home/onvenience/worldhousingspain/theme && php -l whs-sell.php && php -l whs-legal.php`
Commit: `git add theme && git commit -m "feat(theme): sell and legal templates"`

---

### Task 8: Projects (New Builds) + Luxury templates

**Files:**
- Create: `theme/whs-projects.php`
- Create: `theme/whs-luxury.php`

**Interfaces:** Consumes property helpers. Query strategies use Real Homes taxonomies; term slugs verified in Task 11 probe (Step 1), fall back to plain listing when the term is empty.

- [ ] **Step 1: Create `theme/whs-projects.php`**

```php
<?php
/**
 * Template Name: WHS Projects
 * New Developments — properties with status term for new construction.
 */
get_header();

$projects = new WP_Query( array(
	'post_type'      => 'property',
	'posts_per_page' => 9,
	'post_status'    => 'publish',
	'tax_query'      => array( array(
		'taxonomy' => 'property-status',
		'field'    => 'slug',
		'terms'    => array( 'new-construction', 'obra-nueva' ),
		'operator' => 'IN',
	) ),
) );
if ( ! $projects->have_posts() ) {
	$projects = new WP_Query( array(
		'post_type'      => 'property',
		'posts_per_page' => 9,
		'post_status'    => 'publish',
	) );
}
$archive_url = get_post_type_archive_link( 'property' );
?>

<section class="relative pt-40 pb-24 bg-surface-container-low">
	<div class="max-w-7xl mx-auto px-6 lg:px-12">
		<p class="text-sm font-medium tracking-[0.2em] uppercase text-on-surface/60 mb-4"><?php echo esc_html( whs_t( 'projects_label' ) ); ?></p>
		<h1 class="font-display text-5xl lg:text-6xl font-medium tracking-tight mb-6">
			<?php echo esc_html( whs_t( 'projects_title' ) ); ?> <span class="italic"><?php echo esc_html( whs_t( 'projects_title_ital' ) ); ?></span>
		</h1>
		<p class="text-lg text-on-surface/80 max-w-2xl leading-relaxed"><?php echo esc_html( whs_t( 'projects_body' ) ); ?></p>
	</div>
</section>

<section class="py-24 lg:py-32 bg-surface">
	<div class="max-w-7xl mx-auto px-6 lg:px-12">
		<div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
			<?php
			while ( $projects->have_posts() ) {
				$projects->the_post();
				whs_property_card( get_the_ID(), true );
			}
			wp_reset_postdata();
			?>
		</div>
		<div class="mt-16 text-center"><?php whs_cta_button( $archive_url, whs_t( 'view_all' ), 'ghost' ); ?></div>
	</div>
</section>

<?php whs_render_contact_block(); ?>

<?php
get_footer();
```

- [ ] **Step 2: Create `theme/whs-luxury.php`** — same layout as projects, but queries `REAL_HOMES_property_featured = 1` properties (fallback: all) and swaps copy keys:

```php
<?php
/**
 * Template Name: WHS Luxury
 * Luxury Collection — featured properties (design system).
 */
get_header();

$luxury = new WP_Query( array(
	'post_type'      => 'property',
	'posts_per_page' => 9,
	'post_status'    => 'publish',
	'meta_query'     => array( array( 'key' => 'REAL_HOMES_property_featured', 'value' => '1' ) ),
	'orderby'        => 'date',
	'order'          => 'DESC',
) );
if ( ! $luxury->have_posts() ) {
	$luxury = new WP_Query( array(
		'post_type'      => 'property',
		'posts_per_page' => 9,
		'post_status'    => 'publish',
	) );
}
$archive_url = get_post_type_archive_link( 'property' );
?>

<section class="relative pt-40 pb-24 bg-surface-container-low">
	<div class="max-w-7xl mx-auto px-6 lg:px-12">
		<p class="text-sm font-medium tracking-[0.2em] uppercase text-on-surface/60 mb-4"><?php echo esc_html( whs_t( 'luxury_label' ) ); ?></p>
		<h1 class="font-display text-5xl lg:text-6xl font-medium tracking-tight mb-6">
			<?php echo esc_html( whs_t( 'luxury_title' ) ); ?> <span class="italic"><?php echo esc_html( whs_t( 'luxury_title_ital' ) ); ?></span>
		</h1>
		<p class="text-lg text-on-surface/80 max-w-2xl leading-relaxed"><?php echo esc_html( whs_t( 'luxury_body' ) ); ?></p>
	</div>
</section>

<section class="py-24 lg:py-32 bg-surface">
	<div class="max-w-7xl mx-auto px-6 lg:px-12">
		<div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
			<?php
			while ( $luxury->have_posts() ) {
				$luxury->the_post();
				whs_property_card( get_the_ID(), true );
			}
			wp_reset_postdata();
			?>
		</div>
		<div class="mt-16 text-center"><?php whs_cta_button( $archive_url, whs_t( 'view_all' ), 'ghost' ); ?></div>
	</div>
</section>

<?php whs_render_contact_block(); ?>

<?php
get_footer();
```

- [ ] **Step 3: Add projects + luxury strings to both i18n files**

es:
```php
	'projects_label'      => 'Obra nueva',
	'projects_title'      => 'Nuevos',
	'projects_title_ital' => 'desarrollos',
	'projects_body'       => 'Promociones exclusivas y obra nueva en la Costa Blanca: apartamentos, áticos y villas de alta calidad constructiva, muchos con vistas al mar.',
	'luxury_label'        => 'Colección de lujo',
	'luxury_title'        => 'La Colección',
	'luxury_title_ital'   => 'de Lujo',
	'luxury_body'         => 'Una selección de las propiedades más extraordinarias de la Costa Blanca, para quienes buscan lo excepcional.',
```

en:
```php
	'projects_label'      => 'New Builds',
	'projects_title'      => 'New',
	'projects_title_ital' => 'Developments',
	'projects_body'       => 'Exclusive developments and new construction on the Costa Blanca: apartments, penthouses and villas of high build quality, many with sea views.',
	'luxury_label'        => 'Luxury Collection',
	'luxury_title'        => 'The Luxury',
	'luxury_title_ital'   => 'Collection',
	'luxury_body'         => 'A selection of the most extraordinary properties on the Costa Blanca, for those who seek the exceptional.',
```

- [ ] **Step 4: Lint + commit**

Run: `cd /home/onvenience/worldhousingspain/theme && php -l whs-projects.php && php -l whs-luxury.php`
Commit: `git add theme && git commit -m "feat(theme): projects and luxury templates"`

---

### Task 9: Areas guide + Area detail templates

**Files:**
- Create: `theme/whs-areas.php`
- Create: `theme/whs-area.php`
- Modify: `theme/inc/data.php` (area blurb keys per language — already added in Task 2 Step 4)

- [ ] **Step 1: Create `theme/whs-areas.php`**

```php
<?php
/**
 * Template Name: WHS Areas
 * Areas guide — grid of all Costa Blanca areas (design system).
 */
get_header();
$areas = whs_areas();
?>

<section class="relative pt-40 pb-24 bg-surface-container-low">
	<div class="max-w-7xl mx-auto px-6 lg:px-12">
		<p class="text-sm font-medium tracking-[0.2em] uppercase text-on-surface/60 mb-4"><?php echo esc_html( whs_t( 'areas_label' ) ); ?></p>
		<h1 class="font-display text-5xl lg:text-6xl font-medium tracking-tight mb-6">
			<?php echo esc_html( whs_t( 'areas_title' ) ); ?> <span class="italic"><?php echo esc_html( whs_t( 'areas_title_ital' ) ); ?></span>
		</h1>
		<p class="text-lg text-on-surface/80 max-w-2xl leading-relaxed"><?php echo esc_html( whs_t( 'areas_body' ) ); ?></p>
	</div>
</section>

<section class="py-24 lg:py-32 bg-surface">
	<div class="max-w-7xl mx-auto px-6 lg:px-12">
		<div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
			<?php foreach ( $areas as $area ) : ?>
				<a href="<?php echo esc_url( home_url( '/areas/' . $area['slug'] . '/' ) ); ?>" class="group bg-surface-container-low rounded-xl overflow-hidden shadow-elevation-1 hover:shadow-elevation-2 transition-all duration-300 block">
					<div class="aspect-[16/10] overflow-hidden">
						<img src="<?php echo esc_url( 'https://images.pexels.com/photos/221540/pexels-photo-221540.jpeg?auto=compress&cs=tinysrgb&w=800' ); ?>" alt="<?php echo esc_attr( $area['name'] ); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
					</div>
					<div class="p-5">
						<h3 class="font-display text-2xl font-medium text-on-surface mb-1"><?php echo esc_html( $area['name'] ); ?></h3>
						<p class="text-sm text-on-surface/70 italic mb-3"><?php echo esc_html( whs_t( $area['tagline_key'] ) ); ?></p>
						<div class="flex items-center justify-between mt-4 pt-4 border-t border-outline-variant/50">
							<span class="text-xs text-on-surface/50"><?php echo esc_html( whs_t( 'areas_view_label' ) ); ?></span>
							<span class="text-xs font-medium text-primary tracking-wide uppercase group-hover:translate-x-1 transition-transform inline-flex items-center gap-1"><?php echo esc_html( whs_t( 'view_details' ) ); ?> <span class="material-symbols-outlined text-[14px]">arrow_forward</span></span>
						</div>
					</div>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php whs_render_contact_block(); ?>

<?php
get_footer();
```

- [ ] **Step 2: Create `theme/whs-area.php`** — single area page; area slug from query var `area`; sets the page title + queries properties in that city:

```php
<?php
/**
 * Template Name: WHS Area
 * Single area page — slug passed as ?area=moraira (Polylang-translatable slug).
 */
get_header();

$slug = isset( $_GET['area'] ) ? sanitize_title( wp_unslash( $_GET['area'] ) ) : '';
$area = null;
foreach ( whs_areas() as $candidate ) {
	if ( $candidate['slug'] === $slug ) {
		$area = $candidate;
		break;
	}
}
if ( ! $area ) {
	wp_safe_redirect( home_url( '/areas/' ) );
	exit;
}

$area_posts = new WP_Query( array(
	'post_type'      => 'property',
	'posts_per_page' => 12,
	'post_status'    => 'publish',
	'tax_query'      => array( array(
		'taxonomy' => 'property-location',
		'field'    => 'slug',
		'terms'    => array( $slug, $area['name'] ),
		'operator' => 'IN',
	) ),
) );
$archive_url = get_post_type_archive_link( 'property' );
?>

<section class="relative pt-40 pb-24 bg-surface-container-low">
	<div class="max-w-7xl mx-auto px-6 lg:px-12">
		<p class="text-sm font-medium tracking-[0.2em] uppercase text-on-surface/60 mb-4"><?php echo esc_html( whs_t( 'areas_label' ) ); ?></p>
		<h1 class="font-display text-5xl lg:text-6xl font-medium tracking-tight mb-6"><?php echo esc_html( $area['name'] ); ?></h1>
		<p class="text-lg text-on-surface/80 max-w-2xl leading-relaxed mb-8"><?php echo esc_html( whs_t( $area['tagline_key'] ) ); ?></p>
		<a href="<?php echo esc_url( home_url( '/areas/' ) ); ?>" class="inline-flex items-center gap-2 text-sm font-medium tracking-wide uppercase text-primary hover:text-primary/80 transition-colors">
			<span class="material-symbols-outlined text-[18px]">arrow_back</span><?php echo esc_html( whs_t( 'areas_back' ) ); ?>
		</a>
	</div>
</section>

<section class="py-24 lg:py-32 bg-surface">
	<div class="max-w-7xl mx-auto px-6 lg:px-12">
		<div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
			<?php
			if ( $area_posts->have_posts() ) {
				while ( $area_posts->have_posts() ) {
					$area_posts->the_post();
					whs_property_card( get_the_ID(), true );
				}
				wp_reset_postdata();
			} else {
				echo '<p class="text-on-surface/60">' . esc_html( whs_t( 'areas_empty' ) ) . '</p>';
			}
			?>
		</div>
		<div class="mt-16 text-center"><?php whs_cta_button( $archive_url, whs_t( 'view_all' ), 'ghost' ); ?></div>
	</div>
</section>

<?php whs_render_contact_block(); ?>

<?php
get_footer();
```

- [ ] **Step 3: Add areas strings to both i18n files**

es:
```php
	'areas_label'      => 'Zonas',
	'areas_title'      => 'Explora la',
	'areas_title_ital' => 'Costa',
	'areas_body'       => 'Nueve destinos únicos en la Costa Blanca. Cada zona tiene su carácter: elige la que mejor encaje con tu estilo de vida.',
	'areas_view_label' => 'Propiedades en esta zona',
	'areas_back'       => 'Volver a zonas',
	'areas_empty'      => 'No hay propiedades disponibles en esta zona por el momento.',
```

en:
```php
	'areas_label'      => 'Areas',
	'areas_title'      => 'Explore the',
	'areas_title_ital' => 'Coast',
	'areas_body'       => 'Nine unique destinations on the Costa Blanca. Each area has its own character — choose the one that best fits your lifestyle.',
	'areas_view_label' => 'Properties in this area',
	'areas_back'       => 'Back to areas',
	'areas_empty'      => 'No properties available in this area at the moment.',
```

- [ ] **Step 4: Lint + commit**

Run: `cd /home/onvenience/worldhousingspain/theme && php -l whs-areas.php && php -l whs-area.php`
Commit: `git add theme && git commit -m "feat(theme): areas guide and area detail templates"`

---

### Task 10: Property templates i18n (single, archive, taxonomy)

**Files:**
- Modify: `theme/single-property.php`
- Modify: `theme/archive-property.php`
- Modify: `theme/taxonomy-property-location.php`

- [ ] **Step 1: Refactor each file** — replace every `esc_html_e( 'X', 'whs-realhomes-child' )` / `esc_attr_e( 'X', ... )` with `echo esc_html( whs_t( 'X' ) )` / `echo esc_attr( whs_t( 'X' ) )`. Map strings found in the files to keys; add any unmapped string to both i18n files as a new key with its Spanish text + English translation. Known recurring strings and their keys:

| String (as in files) | Key |
|---|---|
| `Propiedades` (archive h1) | `featured_title_ital` is NOT right — add `archive_title` = `Propiedades en venta` / `Properties for Sale` |
| `Filtrar` | `filter_apply` |
| `Limpiar filtros` | `filter_reset` |
| `Tipo de propiedad` | `filter_type` |
| `Ubicación` | `filter_location` |
| `Dormitorios` | `filter_beds` |
| `Precio máximo` | `filter_max_price` |
| `Sin resultados` | `archive_empty` |
| `m²` / `Hab` / `Baños` | reuse `bedrooms_short` / `baths_short` |
| `Contactar` | `property_contact` |
| `Descripción` | `property_description` |
| `Características` | `property_features` |
| `Galería` | `property_gallery` |
| `Ubicación en el mapa` | `property_map` |
| `Compartir` | `property_share` |
| `Volver a resultados` | `property_back` |
| `Ver todas` | `view_all` |

- [ ] **Step 2: Add the new keys to both i18n files** (es/en as noted in the table; `property_type_meta` stays for cards).

- [ ] **Step 3: Lint + commit**

Run: `cd /home/onvenience/worldhousingspain/theme && php -l single-property.php && php -l archive-property.php && php -l taxonomy-property-location.php`
Commit: `git add theme && git commit -m "refactor(theme): property templates i18n"`

---

### Task 11: Build the theme zip + back up live theme

**Files:**
- Create: `theme.zip` (build artifact, not committed)

- [ ] **Step 1: Copy the theme dir and zip it**

```bash
cd /home/onvenience/worldhousingspain
rm -rf /tmp/opencode/whs-deploy && mkdir -p /tmp/opencode/whs-deploy
cp -r theme /tmp/opencode/whs-deploy/whs-realhomes-child-updated
cd /tmp/opencode/whs-deploy
zip -rq whs-realhomes-child-updated.zip whs-realhomes-child-updated
```

- [ ] **Step 2: Back up the live theme via wp-admin**

Using the authenticated cookie jar from earlier sessions (`/tmp/opencode/whs-cookies.txt` — re-login first if expired, same flow as before):

```bash
cd /tmp/opencode
UA="Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 Chrome/126.0"
# re-login if needed
curl -s -A "$UA" -c whs-cookies.txt https://worldhousingspain.eu/wp-login.php -o /dev/null
curl -s -A "$UA" -b whs-cookies.txt -c whs-cookies.txt -e "https://worldhousingspain.eu/wp-login.php" -L \
  -d "log=admin_whs_diariodearturo&pwd=l0%40HYAoPYp2aA808286TreE2y%23jM84aOc%40330z&wp-submit=Log+In&redirect_to=https%3A%2F%2Fworldhousingspain.eu%2Fwp-admin%2F&testcookie=1" \
  https://worldhousingspain.eu/wp-login.php -o /dev/null
# download current theme as zip backup
curl -s -A "$UA" -b whs-cookies.txt "https://worldhousingspain.eu/wp-admin/themes.php?action=zip-download&slug=whs-realhomes-child-updated&_wpnonce=REPLACE_WITH_NONCE" -o whs-live-backup.zip
```

**Note:** the `_wpnonce` comes from `themes.php` page HTML: grep `zip-download` nonce first. If the download fails, alternative backup: re-download `whs-realhomes-child-updated.zip` from the GitHub repo (identical tree was verified). Verify backup exists and is a valid zip before continuing: `unzip -l whs-live-backup.zip | tail -1`.

- [ ] **Step 3: Verify zip contents match the repo tree**

Run: `diff <(cd /tmp/opencode/whs-deploy/whs-realhomes-child-updated && find . -type f | sort) <(unzip -l /tmp/opencode/whs-deploy/whs-realhomes-child-updated.zip | awk '{print $4}' | grep -v '^$' | sort | sed 's|^\./||')`
Expected: no output (identical). If `whs-child-extract/` exists in the old zip (it does), it is NOT part of the deploy zip — build the new zip from `theme/` only as in Step 1.

- [ ] **Step 4: Commit nothing (artifact only)**

---

### Task 12: Deploy the theme + create Polylang pages + wire templates

**Files:** none in repo (live-site operations)

**Interfaces:** Template names to assign: `whs-about.php`, `whs-sell.php`, `whs-projects.php`, `whs-luxury.php`, `whs-areas.php`, `whs-area.php`, `whs-legal.php`, `whs-contact.php` (existing `page-contacto.php` stays mapped on the current contact page).

- [ ] **Step 1: Probe current language/page state**

```bash
cd /tmp/opencode
# list existing pages incl. language field shape
curl -s -A "$UA" -b whs-cookies.txt "https://worldhousingspain.eu/wp-json/wp/v2/pages?per_page=5&_fields=id,slug,lang,translations,status" 
```
Record: does the REST response include `lang`/`translations` (Polylang REST support present)? Also probe taxonomies:

```bash
curl -s -A "$UA" -b whs-cookies.txt "https://worldhousingspain.eu/wp-json/wp/v2/property-status?per_page=100&_fields=slug,name" 
curl -s -A "$UA" -b whs-cookies.txt "https://worldhousingspain.eu/wp-json/wp/v2/property-type?per_page=100&_fields=slug,name"
curl -s -A "$UA" -b whs-cookies.txt "https://worldhousingspain.eu/wp-json/wp/v2/property-location?per_page=100&_fields=slug,name"
```
Record the slugs (e.g. `obra-nueva`, `en-venta`, city slugs) — adjust Task 8/9 queries if slugs differ from `new-construction`/`obra-nueva` (edit the theme file, re-zip, redeploy — small iteration).

- [ ] **Step 2: Upload the theme zip through wp-admin (replace)**

```bash
cd /tmp/opencode
# grab the upload nonce from themes.php
NONCE=$(curl -s -A "$UA" -b whs-cookies.txt "https://worldhousingspain.eu/wp-admin/themes.php" | grep -oP 'name="_wpnonce" value="\K[^"]+' | head -1)
curl -s -A "$UA" -b whs-cookies.txt \
  -e "https://worldhousingspain.eu/wp-admin/themes.php" \
  -F "_wpnonce=$NONCE" \
  -F "_wp_http_referer=/wp-admin/themes.php" \
  -F "themezip=@/tmp/opencode/whs-deploy/whs-realhomes-child-updated.zip;type=application/zip" \
  -F "action=upload-theme" \
  -F "install-type=replace" \
  "https://worldhousingspain.eu/wp-admin/update.php?action=upload-theme" -o upload-result.html -w "%{http_code}\n"
```
Expected: HTTP 200 + "Theme updated successfully" (or the replace confirmation form → follow with `confirm-delete` style POST — inspect `upload-result.html` and follow the form's action if present). If curl upload fails for any reason, fall back to manual: user uploads `whs-realhomes-child-updated.zip` via **Appearance → Themes → Add New → Upload Theme → Replace active**.

- [ ] **Step 3: Create/update Polylang pages per language via REST**

For each template, create the page in `es` first, then create translations for `en`, `de`, `nn`, `ru` linked via the `translations` field (exact shape confirmed in Step 1 probe; Polylang 3.x supports `lang` + `translations` in REST). Slugs:

| Template | ES slug | EN slug | DE slug | NN slug | RU slug |
|---|---|---|---|---|---|
| whs-about | `nosotros` | `about` | `ueber-uns` | `om-oss` | `o-nas` |
| whs-sell | `vender` | `sell` | `verkaufen` | `selge` | `prodat` |
| whs-projects | `nuevos-desarrollos` | `projects` | `neubauten` | `nybygg` | `novostroyki` |
| whs-luxury | `coleccion-de-lujo` | `luxury-collection` | `luxus-kollektion` | `luksus-samling` | `lyuks-kollektsiya` |
| whs-areas | `zonas` | `areas` | `regionen` | `omrader` | `rayony` |
| whs-area | `zona` | `area` | `region` | `omrade` | `rayon` |
| whs-legal | `aviso-legal` | `legal-notice` | `rechtliches` | `juridisk` | `yuridicheskaya` |

Example request (ES → then translations):

```bash
# create ES page
curl -s -A "$UA" -b whs-cookies.txt -X POST "https://worldhousingspain.eu/wp-json/wp/v2/pages" \
  -H "Content-Type: application/json" \
  -d '{"title":"Sobre Nosotros","slug":"nosotros","status":"publish","lang":"es","template":"whs-about.php"}'
# create EN translation linked to ES page
curl -s -A "$UA" -b whs-cookies.txt -X POST "https://worldhousingspain.eu/wp-json/wp/v2/pages" \
  -H "Content-Type: application/json" \
  -d '{"title":"About Us","slug":"about","status":"publish","lang":"en","translations":{"es":ES_PAGE_ID},"template":"whs-about.php"}'
```

**Note:** WP REST exposes page templates via the top-level `template` field on pages (not `_wp_page_template` meta). Use `"template":"whs-about.php"`.

Repeat for each language and template. The existing live pages (`/vender/`, `/coleccion-de-lujo/`, `/nuevos-desarrollos/`, `/nosotros/`, `/aviso-legal/` etc.) are reused when they exist — update their `template` field instead of creating duplicates:

```bash
curl -s -A "$UA" -b whs-cookies.txt -X POST "https://worldhousingspain.eu/wp-json/wp/v2/pages/EXISTING_ID" \
  -H "Content-Type: application/json" \
  -d '{"template":"whs-sell.php"}'
```

- [ ] **Step 4: Verify each URL renders in all 5 languages**

```bash
cd /tmp/opencode
for url in "https://worldhousingspain.eu/" "https://worldhousingspain.eu/en/" "https://worldhousingspain.eu/de/" "https://worldhousingspain.eu/nn/" "https://worldhousingspain.eu/ru/" \
           "https://worldhousingspain.eu/vender/" "https://worldhousingspain.eu/en/sell/" "https://worldhousingspain.eu/de/verkaufen/" \
           "https://worldhousingspain.eu/en/about/" "https://worldhousingspain.eu/en/areas/" "https://worldhousingspain.eu/en/area/?area=moraira" \
           "https://worldhousingspain.eu/en/projects/" "https://worldhousingspain.eu/en/luxury-collection/"; do
  code=$(curl -s -o /tmp/opencode/page-check.html -w "%{http_code}" -A "$UA" "$url")
  errs=$(grep -c "Fatal error\|Warning:" /tmp/opencode/page-check.html || true)
  echo "$code errs=$errs $url"
done
```
Expected: all `200 errs=0`. Also spot-check that the language switcher shows 5 flags and that the page language text matches (`curl .../en/sell/ | grep -c "Sell Your"` ≥ 1).

- [ ] **Step 5: Verify forms still work**

POST the inquiry form on the contact page; expect redirect with `?whs_sent=1` and an email delivered (check via the contact inbox or site email log). Confirm the Inmovilla leads plugin hook is untouched (no changes to its files).

- [ ] **Step 6: Commit any slug fixes from Step 1 back to the repo**

If property-status/type/location slugs differed from the plan, update `whs-projects.php`/`whs-area.php` queries, rebuild zip, re-upload (repeat Task 11/12 Steps 1–2), then:
`cd /home/onvenience/worldhousingspain && git add theme && git commit -m "fix(theme): use verified taxonomy slugs"`

---

### Task 13: Verification pass + translation follow-up

**Files:** none (QA + follow-up)

- [ ] **Step 1: Full regression sweep**

```bash
cd /tmp/opencode
for url in $(curl -s -A "$UA" "https://worldhousingspain.eu/sitemap_index.xml" 2>/dev/null | grep -oP 'https://[^<]+' | head -20); do
  code=$(curl -s -o /dev/null -w "%{http_code}" -A "$UA" "$url")
  echo "$code $url"
done
```
Also verify: mobile nav toggles (check `whs.js` no console errors via Playwright quick check if available — otherwise manual), property single pages render gallery + map, featured home cards show real prices, no 404s on any language.

- [ ] **Step 2: Confirm real-data requirements from the spec**

- Stats show 20+/500+ (es) and 1,200+ is NOT used anywhere (prototype inflated number — spec uses live-site numbers).
- Team photos load from `images/` in the child theme (copy `mariluz-sanchez.jpg` and `ana-isa.jpg` from the repo `images/` dir into `theme/images/` before zipping if not present — **add this step to Task 11 Step 1 if the repo images are not already in `theme/images/`**).
- Featured properties show real Inmovilla prices/photos.

- [ ] **Step 3: Translate de/nn/ru strings**

Each of the ~90 keys in `i18n-de.php`, `i18n-nn.php`, `i18n-ru.php` currently holds English text. Translate all values (professional translation; ask the client to review), then re-deploy via Task 11/12 flow. Until then the fallback chain keeps the site correct (en fallback).

- [ ] **Step 4: Final commit**

```bash
cd /home/onvenience/worldhousingspain && git add -A && git commit -m "chore: verification pass results"
```

---

## Self-Review Notes

- **Spec coverage:** design system → Task 1–3 (tokens pre-exist in `whs-theme.css`); page inventory → Tasks 4–9 + existing front-page/contact/property templates; i18n 5 languages → Tasks 1–10; real data → data.php + queries; interactions → language switcher (Task 3), contact block (Task 5); error handling → `whs_t()` fallback, empty-state strings; testing/rollout → Tasks 11–13. Homepage front-page already live; front page switch not needed (template hierarchy handles it).
- **Placeholders:** none — all files contain complete code; the only deferred content is de/nn/ru *translations* (explicit follow-up task, safe EN fallback by design).
- **Type consistency:** `whs_t`, `whs_lang`, `whs_format_price`, `whs_property_card`, `whs_section_header`, `whs_collection_card`, `whs_cta_button`, `whs_language_switcher`, `whs_social_icons`, `whs_render_contact_block`, `whs_render_inquiry_form`, `whs_areas`, `whs_team`, `whs_stats`, `whs_reviews` — all defined once and consumed with matching signatures across tasks.
