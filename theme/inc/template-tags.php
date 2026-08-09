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
