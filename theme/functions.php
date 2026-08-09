<?php
/**
 * WHS RealHomes Child theme functions.
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

require get_stylesheet_directory() . '/inc/i18n.php';
require get_stylesheet_directory() . '/inc/i18n-es.php';
require get_stylesheet_directory() . '/inc/i18n-en.php';
require get_stylesheet_directory() . '/inc/data.php';
require get_stylesheet_directory() . '/inc/template-tags.php';

define( 'WHS_CHILD_VERSION', '1.0.0' );

/**
 * Enqueue parent + child assets.
 */
function whs_child_enqueue_assets() {
	// Parent RealHomes stylesheet (kept for plugin/widget compatibility).
	$parent_style = 'rh-main';
	if ( wp_style_is( $parent_style, 'registered' ) ) {
		wp_enqueue_style( $parent_style );
	}
	wp_enqueue_style( 'realhomes-main', get_template_directory_uri() . '/assets/css/main.css', array(), WHS_CHILD_VERSION );

	// Compiled design system (Tailwind build, no CDN).
	wp_enqueue_style(
		'whs-theme',
		get_stylesheet_directory_uri() . '/assets/css/whs-theme.css',
		array(),
		WHS_CHILD_VERSION
	);

	// Google Fonts: EB Garamond (display) + Manrope (body).
	wp_enqueue_style(
		'whs-fonts',
		'https://fonts.googleapis.com/css2?family=EB+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500;1,600&family=Manrope:wght@300;400;500;600;700&display=swap',
		array(),
		null
	);

	// Material Symbols Outlined icons.
	wp_enqueue_style(
		'whs-material-icons',
		'https://fonts.googleapis.com/icon?family=Material+Symbols+Outlined',
		array(),
		null
	);

	// Theme JS: mobile nav, sticky header, Intersection Observer.
	wp_enqueue_script(
		'whs-theme',
		get_stylesheet_directory_uri() . '/assets/js/theme.js',
		array(),
		WHS_CHILD_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'whs_child_enqueue_assets', 99 );

/**
 * Theme supports + menus.
 */
function whs_child_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo', array(
		'height'      => 96,
		'width'       => 320,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );

	register_nav_menus( array(
		'main-menu'      => __( 'Main Menu', 'whs-realhomes-child' ),
		'responsive-menu'=> __( 'Responsive Menu', 'whs-realhomes-child' ),
	) );
}
add_action( 'after_setup_theme', 'whs_child_setup' );

/**
 * Site identity helpers (overridable via Customizer).
 */
function whs_get_logo_url() {
	$custom_logo_id = get_theme_mod( 'custom_logo' );
	if ( $custom_logo_id ) {
		$src = wp_get_attachment_image_src( $custom_logo_id, 'full' );
		if ( $src ) {
			return $src[0];
		}
	}
	return 'https://worldhousingspain.eu/wp-content/uploads/2024/09/whs-logo-retina-500.png';
}

function whs_get_phone_primary()  { return get_theme_mod( 'whs_phone_primary', '+34 662 51 29 94' ); }
function whs_get_phone_secondary(){ return get_theme_mod( 'whs_phone_secondary', '+34 966 14 64 70' ); }
function whs_get_email()          { return get_theme_mod( 'whs_email', 'info@worldhousingspain.eu' ); }
function whs_get_address()        { return get_theme_mod( 'whs_address', 'Calle Cervantes 25 Bajo, 03130 Santa Pola (Alicante)' ); }
function whs_get_whatsapp()       { return get_theme_mod( 'whs_whatsapp', '34662512994' ); }

/**
 * Property helpers (Easy Real Estate / RealHomes meta).
 */
function whs_get_property_price( $post_id = 0 ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$price   = get_post_meta( $post_id, 'REAL_HOMES_property_price', true );
	if ( '' === $price || null === $price ) {
		return '';
	}
	// RealHomes stores a raw number; format in Spanish style: 1.600.000 €
	return number_format( (float) $price, 0, ',', '.' ) . ' €';
}

function whs_get_property_beds( $post_id = 0 ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	return get_post_meta( $post_id, 'REAL_HOMES_property_bedrooms', true );
}

function whs_get_property_baths( $post_id = 0 ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	return get_post_meta( $post_id, 'REAL_HOMES_property_bathrooms', true );
}

function whs_get_property_size( $post_id = 0 ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	return get_post_meta( $post_id, 'REAL_HOMES_property_size', true );
}

function whs_get_property_address( $post_id = 0 ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$address = get_post_meta( $post_id, 'REAL_HOMES_property_address', true );
	return $address ? $address : '';
}

function whs_get_property_status( $post_id = 0 ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$terms   = get_the_terms( $post_id, 'property-status' );
	if ( $terms && ! is_wp_error( $terms ) ) {
		return $terms[0]->name;
	}
	return '';
}

function whs_get_property_type( $post_id = 0 ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$terms   = get_the_terms( $post_id, 'property-type' );
	if ( $terms && ! is_wp_error( $terms ) ) {
		return $terms[0]->name;
	}
	return '';
}

function whs_get_property_location( $post_id = 0 ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$terms   = get_the_terms( $post_id, 'property-location' );
	if ( $terms && ! is_wp_error( $terms ) ) {
		return $terms[0]->name;
	}
	return '';
}

/**
 * Property gallery: returns array of image URLs (featured + REAL_HOMES_property_images).
 */
function whs_get_property_gallery( $post_id = 0 ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$images  = array();

	$thumb = get_post_thumbnail_id( $post_id );
	if ( $thumb ) {
		$images[] = wp_get_attachment_image_url( $thumb, 'large' );
	}

	$gallery = get_post_meta( $post_id, 'REAL_HOMES_property_images', true );
	if ( is_array( $gallery ) ) {
		foreach ( $gallery as $id ) {
			$url = wp_get_attachment_image_url( $id, 'large' );
			if ( $url ) {
				$images[] = $url;
			}
		}
	}

	// Fallback: images attached to the post.
	if ( empty( $images ) ) {
		$attachments = get_children( array(
			'post_parent'    => $post_id,
			'post_type'      => 'attachment',
			'post_mime_type' => 'image',
			'numberposts'    => 12,
		) );
		foreach ( $attachments as $att ) {
			$url = wp_get_attachment_image_url( $att->ID, 'large' );
			if ( $url ) {
				$images[] = $url;
			}
		}
	}

	return array_values( array_unique( $images ) );
}

/**
 * Customizer: contact details.
 */
function whs_child_customize_register( $wp_customize ) {
	$wp_customize->add_section( 'whs_contact', array(
		'title'    => __( 'WHS Contact Details', 'whs-realhomes-child' ),
		'priority' => 30,
	) );
	$fields = array(
		'whs_phone_primary'   => __( 'Primary phone', 'whs-realhomes-child' ),
		'whs_phone_secondary' => __( 'Secondary phone', 'whs-realhomes-child' ),
		'whs_email'           => __( 'Email', 'whs-realhomes-child' ),
		'whs_address'         => __( 'Address', 'whs-realhomes-child' ),
		'whs_whatsapp'        => __( 'WhatsApp number (international, no +)', 'whs-realhomes-child' ),
	);
	foreach ( $fields as $key => $label ) {
		$wp_customize->add_setting( $key, array( 'default' => '', 'sanitize_callback' => 'sanitize_text_field' ) );
		$wp_customize->add_control( $key, array(
			'label'   => $label,
			'section' => 'whs_contact',
			'type'    => 'text',
		) );
	}
}
add_action( 'customize_register', 'whs_child_customize_register' );

/**
 * Inquiry form handler (admin-post) — emails the site.
 */
function whs_handle_inquiry() {
	if ( ! isset( $_POST['whs_inquiry'] ) || ! wp_verify_nonce( $_POST['whs_inquiry'], 'whs_inquiry_nonce' ) ) {
		wp_safe_redirect( wp_get_referer() ? wp_get_referer() : home_url( '/' ) );
		exit;
	}
	$name    = isset( $_POST['whs_name'] ) ? sanitize_text_field( wp_unslash( $_POST['whs_name'] ) ) : '';
	$email   = isset( $_POST['whs_email'] ) ? sanitize_email( wp_unslash( $_POST['whs_email'] ) ) : '';
	$phone   = isset( $_POST['whs_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['whs_phone'] ) ) : '';
	$message = isset( $_POST['whs_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['whs_message'] ) ) : '';
	$to      = whs_get_email();

	if ( $name && is_email( $email ) && $message ) {
		$subject = sprintf( '[%s] %s', get_bloginfo( 'name' ), __( 'New inquiry from website', 'whs-realhomes-child' ) );
		$body    = sprintf(
			"%s: %s\n%s: %s\n%s: %s\n\n%s\n\n%s",
			__( 'Name', 'whs-realhomes-child' ),
			$name,
			__( 'Email', 'whs-realhomes-child' ),
			$email,
			__( 'Phone', 'whs-realhomes-child' ),
			$phone ? $phone : '-',
			$message,
			sprintf( __( 'Sent from %s', 'whs-realhomes-child' ), home_url( '/' ) )
		);
		wp_mail( $to, $subject, $body, array( 'Reply-To: ' . $name . ' <' . $email . '>' ) );
	}
	wp_safe_redirect( add_query_arg( 'whs_sent', '1', wp_get_referer() ? wp_get_referer() : home_url( '/' ) ) );
	exit;
}
add_action( 'admin_post_whs_send_inquiry', 'whs_handle_inquiry' );
add_action( 'admin_post_nopriv_whs_send_inquiry', 'whs_handle_inquiry' );

/**
 * Resolve the current language's nav-menu location id.
 * Polylang registers per-language locations: main-menu (default lang),
 * main-menu___en, main-menu___de, main-menu___nn, main-menu___ru.
 * On the front end Polylang filters get_nav_menu_locations() to the current
 * language, so we read the raw theme mod and fall back to the default
 * language's menu when the current language has none assigned.
 */
function whs_get_menu_id_for_location( $base ) {
	$mods      = get_option( 'theme_mods_' . get_stylesheet(), array() );
	$locations = isset( $mods['nav_menu_locations'] ) && is_array( $mods['nav_menu_locations'] ) ? $mods['nav_menu_locations'] : array();
	$lang      = function_exists( 'pll_current_language' ) ? pll_current_language() : '';

	// Exact language-specific key first.
	if ( $lang && isset( $locations[ $base . '___' . $lang ] ) && $locations[ $base . '___' . $lang ] ) {
		return (int) $locations[ $base . '___' . $lang ];
	}
	// Fall back to the base location (default language).
	if ( isset( $locations[ $base ] ) && $locations[ $base ] ) {
		return (int) $locations[ $base ];
	}
	// Last resort: any location that starts with the base.
	foreach ( $locations as $key => $id ) {
		if ( $id && 0 === strpos( $key, $base ) ) {
			return (int) $id;
		}
	}
	return 0;
}

/**
 * Render the primary navigation with the design's markup.
 */
function whs_render_primary_nav() {
	$menu_id = whs_get_menu_id_for_location( 'main-menu' );
	if ( ! $menu_id ) {
		echo '<nav class="hidden md:flex items-center gap-8" aria-label="' . esc_attr( whs_t( 'nav_main' ) ) . '">';
		wp_page_menu( array( 'menu_class' => 'flex items-center gap-8', 'container' => false ) );
		echo '</nav>';
		return;
	}
	$items = wp_get_nav_menu_items( $menu_id );
	if ( ! $items ) {
		return;
	}

	$top_level = array();
	foreach ( $items as $item ) {
		if ( 0 === (int) $item->menu_item_parent ) {
			$top_level[ $item->ID ] = array( 'item' => $item, 'children' => array() );
		}
	}
	foreach ( $items as $item ) {
		if ( (int) $item->menu_item_parent > 0 && isset( $top_level[ (int) $item->menu_item_parent ] ) ) {
			$top_level[ (int) $item->menu_item_parent ]['children'][] = $item;
		}
	}

	echo '<nav class="hidden md:flex items-center gap-8" aria-label="' . esc_attr( whs_t( 'nav_main' ) ) . '">';
	foreach ( $top_level as $entry ) {
		$item    = $entry['item'];
		$classes = 'text-sm font-medium tracking-wide uppercase text-on-surface hover:text-primary transition-colors';
		if ( empty( $entry['children'] ) ) {
			printf(
				'<a href="%s" class="%s">%s</a>',
				esc_url( $item->url ),
				esc_attr( $classes ),
				esc_html( $item->title )
			);
		} else {
			echo '<div class="relative group py-2">';
			printf(
				'<button class="flex items-center gap-1 %s focus:outline-none" aria-haspopup="true"><span>%s</span><span class="material-symbols-outlined text-[16px]">expand_more</span></button>',
				esc_attr( $classes ),
				esc_html( $item->title )
			);
			echo '<div class="absolute left-0 mt-2 w-56 bg-surface-container-low border border-outline-variant/50 rounded-lg shadow-elevation-2 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50 py-2">';
			foreach ( $entry['children'] as $child ) {
				printf(
					'<a href="%s" class="block px-4 py-2 text-sm text-on-surface/85 hover:bg-surface-container hover:text-primary transition-colors">%s</a>',
					esc_url( $child->url ),
					esc_html( $child->title )
				);
			}
			echo '</div></div>';
		}
	}
	echo '</nav>';
}

/**
 * Render the mobile navigation overlay.
 */
function whs_render_mobile_nav() {
	$menu_id = whs_get_menu_id_for_location( 'responsive-menu' );
	if ( ! $menu_id ) {
		$menu_id = whs_get_menu_id_for_location( 'main-menu' );
	}
	$items = $menu_id ? wp_get_nav_menu_items( $menu_id ) : array();
	$logo  = whs_get_logo_url();
	?>
	<div id="mobile-nav" class="fixed inset-0 z-40 bg-surface/98 backdrop-blur-xl hidden flex-col" role="dialog" aria-modal="true" aria-label="<?php echo esc_attr( whs_t( 'nav_mobile' ) ); ?>">
		<div class="flex items-center justify-between px-6 h-20 border-b border-outline-variant/30">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex-shrink-0">
				<img src="<?php echo esc_url( $logo ); ?>" alt="<?php bloginfo( 'name' ); ?>" class="h-10 w-auto brightness-0">
			</a>
			<button id="close-mobile-nav" class="p-2 text-on-surface hover:text-primary transition-colors" aria-label="<?php echo esc_attr( whs_t( 'close_menu' ) ); ?>">
				<span class="material-symbols-outlined text-[28px]">close</span>
			</button>
		</div>
		<nav class="flex-1 overflow-y-auto px-6 py-8" aria-label="<?php echo esc_attr( whs_t( 'nav_mobile' ) ); ?>">
			<ul class="space-y-2">
				<?php
				if ( $items ) {
					$top = array();
					foreach ( $items as $item ) {
						if ( 0 === (int) $item->menu_item_parent ) {
							$top[ $item->ID ] = array( 'item' => $item, 'children' => array() );
						}
					}
					foreach ( $items as $item ) {
						if ( (int) $item->menu_item_parent > 0 && isset( $top[ (int) $item->menu_item_parent ] ) ) {
							$top[ (int) $item->menu_item_parent ]['children'][] = $item;
						}
					}
					foreach ( $top as $entry ) {
						$item = $entry['item'];
						if ( empty( $entry['children'] ) ) {
							echo '<li>';
							printf(
								'<a href="%s" class="flex items-center py-3 text-lg font-display font-medium text-on-surface hover:text-primary transition-colors"><span class="material-symbols-outlined text-[20px] mr-4 text-on-surface/50">chevron_right</span>%s</a>',
								esc_url( $item->url ),
								esc_html( $item->title )
							);
							echo '</li>';
						} else {
							echo '<li class="border-b border-outline-variant/20">';
							printf(
								'<button class="mobile-dropdown-btn w-full flex items-center justify-between py-3 text-lg font-display font-medium text-on-surface hover:text-primary transition-colors" aria-expanded="false"><span class="flex items-center"><span class="material-symbols-outlined text-[20px] mr-4 text-on-surface/50">expand_more</span>%s</span><span class="material-symbols-outlined text-[20px] transition-transform duration-300">expand_more</span></button>',
								esc_html( $item->title )
							);
							echo '<div class="mobile-dropdown-content hidden overflow-hidden transition-all duration-300 ease-in-out" style="max-height: 0;"><ul class="pl-12 pb-4 space-y-1">';
							foreach ( $entry['children'] as $child ) {
								printf(
									'<li><a href="%s" class="block py-2 text-base font-display text-on-surface/80 hover:text-primary transition-colors">%s</a></li>',
									esc_url( $child->url ),
									esc_html( $child->title )
								);
							}
							echo '</ul></div></li>';
						}
					}
				} else {
					wp_page_menu( array( 'menu_class' => '', 'container' => false ) );
				}
				?>
			</ul>
		</nav>
		<div class="px-6 py-6 border-t border-outline-variant/30">
			<div class="flex items-center justify-center gap-6 mb-4">
				<a href="https://www.instagram.com/worldhousingspain" target="_blank" rel="noopener noreferrer" class="p-2 text-on-surface/60 hover:text-primary transition-colors" aria-label="Instagram"><svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg></a>
				<a href="https://www.tiktok.com/@worldhousing.spain" target="_blank" rel="noopener noreferrer" class="p-2 text-on-surface/60 hover:text-primary transition-colors" aria-label="TikTok"><svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/></svg></a>
				<a href="https://www.facebook.com/WorldHousingSpain" target="_blank" rel="noopener noreferrer" class="p-2 text-on-surface/60 hover:text-primary transition-colors" aria-label="Facebook"><svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg></a>
				<a href="https://www.linkedin.com/company/world-housing-spain-3a1176385" target="_blank" rel="noopener noreferrer" class="p-2 text-on-surface/60 hover:text-primary transition-colors" aria-label="LinkedIn"><svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg></a>
			</div>
			<a href="https://wa.me/<?php echo esc_attr( whs_get_whatsapp() ); ?>" target="_blank" rel="noopener noreferrer" class="flex items-center justify-center gap-2 w-full py-3 bg-[#25D366] text-white rounded-lg font-medium hover:bg-[#128C7E] transition-colors">
				<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.513 2.262 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.739-1.458L0 24zm6.59-4.846c1.6.95 3.188 1.449 4.825 1.451 5.436 0 9.86-4.37 9.864-9.799.002-2.63-1.013-5.101-2.859-6.953C16.578 1.999 14.118.99 11.998.99c-5.441 0-9.866 4.372-9.87 9.802 0 1.714.473 3.391 1.369 4.869L2.512 21.99l6.135-1.836zM18.254 14.91c-.344-.173-2.035-1.004-2.348-1.118-.314-.115-.543-.173-.77.173-.228.347-.88 1.118-1.079 1.35-.198.232-.397.26-.74.088-.344-.173-1.45-.535-2.762-1.706-1.02-1.018-1.708-2.276-1.908-2.623-.198-.347-.021-.534.152-.706.156-.155.344-.36.516-.54.172-.18.229-.304.344-.508.115-.203.057-.383-.028-.556-.086-.173-.771-1.854-1.056-2.057-.278-.2-.56-.172-.77-.162-.198.009-.427.013-.656.013-.23 0-.602.087-.917.43-.314.343-1.199 1.15-1.199 2.802 0 1.652 1.2 3.25 1.369 3.48.17.23 2.362 3.633 5.722 5.093.801.348 1.424.555 1.912.712.805.257 1.537.221 2.115.141.644-.089 2.035-.83 2.319-1.63.284-.8 2.84-3.525.17-1.15z"/></svg>
				<?php esc_html_e( 'WhatsApp', 'whs-realhomes-child' ); ?>
			</a>
		</div>
	</div>
	<?php
}

add_filter( 'query_vars', function( $vars ) {
	$vars[] = 'area';
	$vars[] = 'whs_area_page';
	return $vars;
} );

add_action( 'init', function() {
	add_rewrite_rule( '^(areas|zonas|regionen|omrader|rayony)/([^/]+)/?$', 'index.php?whs_area_page=1', 'top' );
	add_rewrite_rule( '^(en|de|nn|ru)/(areas|zonas|regionen|omrader|rayony)/([^/]+)/?$', 'index.php?whs_area_page=1', 'top' );
} );

/**
 * Current-language base URL for the areas guide page.
 * es -> /zonas/, en -> /en/areas/, de -> /de/regionen/, nn -> /nn/omrader/, ru -> /ru/rayony/.
 */
function whs_area_guide_url() {
	$slugs = array(
		'es' => 'zonas',
		'en' => 'areas',
		'de' => 'regionen',
		'nn' => 'omrader',
		'ru' => 'rayony',
	);
	$lang  = function_exists( 'pll_current_language' ) ? pll_current_language() : '';
	if ( ! $lang ) {
		$lang = function_exists( 'pll_default_language' ) ? pll_default_language() : 'es';
	}
	$slug = isset( $slugs[ $lang ] ) ? $slugs[ $lang ] : 'areas';
	return home_url( ( 'es' === $lang ? '' : '/' . $lang ) . '/' . $slug . '/' );
}

add_action( 'template_redirect', function() {
	if ( '1' === get_query_var( 'whs_area_page' ) ) {
		$path  = (string) parse_url( isset( $_SERVER['REQUEST_URI'] ) ? $_SERVER['REQUEST_URI'] : '', PHP_URL_PATH );
		$parts = preg_split( '#/+#', trim( $path, '/' ), -1, PREG_SPLIT_NO_EMPTY );
		$_GET['area'] = sanitize_title( (string) end( $parts ) );
	} elseif ( get_query_var( 'area' ) && ! get_query_var( 'pagename' ) ) {
		$_GET['area'] = get_query_var( 'area' );
	} else {
		return;
	}
	include get_stylesheet_directory() . '/whs-area.php';
	exit;
} );
