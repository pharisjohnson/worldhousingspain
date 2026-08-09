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

function whs_render_lifestyle_chips() {
	$chips = array(
		array( 'icon' => 'sunny',       'key' => 'lifestyle_sun' ),
		array( 'icon' => 'pool',        'key' => 'lifestyle_beach' ),
		array( 'icon' => 'restaurant',  'key' => 'lifestyle_food' ),
		array( 'icon' => 'golf_course', 'key' => 'lifestyle_golf' ),
	);
	foreach ( $chips as $chip ) {
		echo '<span class="inline-flex items-center gap-2 px-4 py-2 bg-surface-container rounded-full text-sm text-on-surface/80"><span class="material-symbols-outlined text-[18px] text-primary">' . esc_attr( $chip['icon'] ) . '</span>' . esc_html( whs_t( $chip['key'] ) ) . '</span>';
	}
}

function whs_render_testimonials() {
	$reviews = whs_reviews();
	if ( empty( $reviews ) ) {
		return;
	}
	?>
	<section class="py-24 lg:py-32 bg-surface-container-low">
		<div class="max-w-7xl mx-auto px-6 lg:px-12">
			<div class="text-center mb-16">
				<p class="text-sm font-medium tracking-[0.2em] uppercase text-on-surface/60 mb-4"><?php echo esc_html( whs_t( 'testimonials_label' ) ); ?></p>
				<h2 class="font-display text-4xl lg:text-5xl font-medium tracking-tight"><?php echo esc_html( whs_t( 'testimonials_title' ) ); ?><br><span class="italic"><?php echo esc_html( whs_t( 'testimonials_title_ital' ) ); ?></span></h2>
			</div>
			<div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
				<?php foreach ( $reviews as $review ) : ?>
					<div class="bg-surface p-6 rounded-xl border border-outline-variant/30 text-left flex flex-col">
						<div class="flex items-center gap-3 mb-4">
							<div class="w-10 h-10 rounded-full bg-surface-container-highest flex items-center justify-center flex-shrink-0">
								<svg class="w-5 h-5" viewBox="0 0 24 24"><path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92a5.06 5.06 0 01-2.2 3.32v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.1z"/><path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/><path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/><path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/></svg>
							</div>
							<div>
								<p class="font-medium text-sm"><?php echo esc_html( $review['name'] ); ?></p>
								<p class="text-xs text-on-surface/50"><?php echo esc_html( $review['meta'] ); ?></p>
							</div>
						</div>
						<div class="flex items-center gap-0.5 mb-3">
							<?php for ( $i = 0; $i < 5; $i++ ) : ?>
								<span class="material-symbols-outlined text-[16px] text-[#FBBC05]">star</span>
							<?php endfor; ?>
						</div>
						<p class="text-sm text-on-surface/70 leading-relaxed flex-1">“<?php echo esc_html( $review['text'] ); ?>”</p>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php
}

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
