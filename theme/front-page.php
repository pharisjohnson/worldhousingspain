<?php
/**
 * Front page — design system homepage with live property data.
 */
get_header();

// Featured / latest properties.
$featured_query = new WP_Query( array(
	'post_type'      => 'property',
	'posts_per_page' => 3,
	'post_status'    => 'publish',
	'meta_query'     => array(
		array(
			'key'   => 'REAL_HOMES_property_featured',
			'value' => '1',
		),
	),
	'orderby'        => 'date',
	'order'          => 'DESC',
) );
if ( ! $featured_query->have_posts() ) {
	$featured_query = new WP_Query( array(
		'post_type'      => 'property',
		'posts_per_page' => 3,
		'post_status'    => 'publish',
	) );
}

$archive_url = get_post_type_archive_link( 'property' );
$contact_url = home_url( '/contacto/' );
?>

<!-- Hero -->
<section class="relative h-[100svh] flex items-end pb-24 pt-32">
	<div class="absolute inset-0">
		<img src="https://images.pexels.com/photos/1396122/pexels-photo-1396122.jpeg?auto=compress&cs=tinysrgb&w=1920" alt="<?php esc_attr_e( 'Luxury villa with pool overlooking the Mediterranean', 'whs-realhomes-child' ); ?>" class="w-full h-full object-cover">
		<div class="absolute inset-0 bg-gradient-to-t from-surface via-surface/40 to-transparent"></div>
	</div>
	<div class="relative z-10 max-w-7xl mx-auto px-6 lg:px-12 w-full">
		<p class="text-sm font-medium tracking-[0.2em] uppercase text-on-surface/70 mb-4"><?php esc_html_e( 'Desde 2005 — Costa Blanca, España', 'whs-realhomes-child' ); ?></p>
		<h1 class="font-display text-4xl md:text-[3.25rem] leading-[1.1] font-medium tracking-tight mb-6">
			<?php esc_html_e( 'Propiedades extraordinarias en la', 'whs-realhomes-child' ); ?> <span class="italic"><?php esc_html_e( 'Costa Blanca', 'whs-realhomes-child' ); ?></span>
		</h1>
		<p class="text-lg text-on-surface/80 max-w-xl mb-10 leading-relaxed">
			<?php esc_html_e( 'Inmobiliaria de lujo en la costa más prestigiosa de España. Cada propiedad, una obra maestra de la vida mediterránea.', 'whs-realhomes-child' ); ?>
		</p>
		<a href="<?php echo esc_url( $archive_url ); ?>" class="inline-flex items-center gap-3 text-sm font-medium tracking-wide uppercase hover:text-primary transition-colors group">
			<span><?php esc_html_e( 'Ver propiedades', 'whs-realhomes-child' ); ?></span>
			<span class="material-symbols-outlined text-[20px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
		</a>
	</div>
</section>

<!-- Curated Collections -->
<section class="py-24 lg:py-32 bg-surface">
	<div class="max-w-7xl mx-auto px-6 lg:px-12">
		<p class="text-sm font-medium tracking-[0.2em] uppercase text-on-surface/60 mb-4"><?php esc_html_e( 'Colecciones', 'whs-realhomes-child' ); ?></p>
		<h2 class="font-display text-4xl lg:text-5xl font-medium tracking-tight mb-16">
			<?php esc_html_e( 'Seleccionadas para el', 'whs-realhomes-child' ); ?><br><span class="italic"><?php esc_html_e( 'cliente exigente', 'whs-realhomes-child' ); ?></span>
		</h2>
		<div class="grid md:grid-cols-3 gap-6">
			<a href="<?php echo esc_url( add_query_arg( 'tipo', 'villa', $archive_url ) ); ?>" class="group relative aspect-[3/4] overflow-hidden bg-surface-container-highest">
				<img src="https://images.pexels.com/photos/2581922/pexels-photo-2581922.jpeg?auto=compress&cs=tinysrgb&w=800" alt="<?php esc_attr_e( 'Villa contemporánea de lujo', 'whs-realhomes-child' ); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
				<div class="absolute inset-0 bg-gradient-to-t from-surface/90 via-surface/20 to-transparent"></div>
				<div class="absolute bottom-0 left-0 right-0 p-8">
					<p class="text-sm font-medium tracking-wide text-on-surface/60 mb-2"><?php esc_html_e( 'Villas y chalets', 'whs-realhomes-child' ); ?></p>
					<h3 class="font-display text-2xl font-medium"><?php esc_html_e( 'Villas y Fincas', 'whs-realhomes-child' ); ?></h3>
				</div>
			</a>
			<a href="<?php echo esc_url( add_query_arg( 'tipo', 'apartamento', $archive_url ) ); ?>" class="group relative aspect-[3/4] overflow-hidden bg-surface-container-highest">
				<img src="https://images.pexels.com/photos/323780/pexels-photo-323780.jpeg?auto=compress&cs=tinysrgb&w=800" alt="<?php esc_attr_e( 'Apartamento mediterráneo moderno', 'whs-realhomes-child' ); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
				<div class="absolute inset-0 bg-gradient-to-t from-surface/90 via-surface/20 to-transparent"></div>
				<div class="absolute bottom-0 left-0 right-0 p-8">
					<p class="text-sm font-medium tracking-wide text-on-surface/60 mb-2"><?php esc_html_e( 'Áticos y apartamentos', 'whs-realhomes-child' ); ?></p>
					<h3 class="font-display text-2xl font-medium"><?php esc_html_e( 'Áticos y Apartamentos', 'whs-realhomes-child' ); ?></h3>
				</div>
			</a>
			<a href="<?php echo esc_url( add_query_arg( 'tipo', 'finca', $archive_url ) ); ?>" class="group relative aspect-[3/4] overflow-hidden bg-surface-container-highest">
				<img src="https://images.pexels.com/photos/106399/pexels-photo-106399.jpeg?auto=compress&cs=tinysrgb&w=800" alt="<?php esc_attr_e( 'Finca mediterránea tradicional', 'whs-realhomes-child' ); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
				<div class="absolute inset-0 bg-gradient-to-t from-surface/90 via-surface/20 to-transparent"></div>
				<div class="absolute bottom-0 left-0 right-0 p-8">
					<p class="text-sm font-medium tracking-wide text-on-surface/60 mb-2"><?php esc_html_e( 'Fincas y casas de campo', 'whs-realhomes-child' ); ?></p>
					<h3 class="font-display text-2xl font-medium"><?php esc_html_e( 'Fincas y Casas de Campo', 'whs-realhomes-child' ); ?></h3>
				</div>
			</a>
		</div>
	</div>
</section>

<!-- Why World Housing Spain -->
<section class="py-24 lg:py-32 bg-surface-container-low">
	<div class="max-w-7xl mx-auto px-6 lg:px-12">
		<div class="grid lg:grid-cols-2 gap-16 lg:gap-24 items-center">
			<div>
				<p class="text-sm font-medium tracking-[0.2em] uppercase text-on-surface/60 mb-4"><?php esc_html_e( 'Por qué nosotros', 'whs-realhomes-child' ); ?></p>
				<h2 class="font-display text-4xl lg:text-5xl font-medium tracking-tight mb-8">
					<?php esc_html_e( 'Un legado de', 'whs-realhomes-child' ); ?><br><span class="italic"><?php esc_html_e( 'excelencia', 'whs-realhomes-child' ); ?></span>
				</h2>
				<p class="text-on-surface/70 leading-relaxed mb-10 text-lg">
					<?php esc_html_e( 'Desde 2005, World Housing Spain es el socio de confianza de clientes exigentes que buscan propiedades excepcionales en la Costa Blanca. Nuestro profundo conocimiento local, unido a estándares internacionales de servicio, garantiza que cada transacción sea fluida y discreta.', 'whs-realhomes-child' ); ?>
				</p>
				<div class="grid grid-cols-2 gap-8">
					<div>
						<p class="font-display text-4xl font-medium text-primary mb-2">20+</p>
						<p class="text-sm text-on-surface/60"><?php esc_html_e( 'Años de experiencia', 'whs-realhomes-child' ); ?></p>
					</div>
					<div>
						<p class="font-display text-4xl font-medium text-primary mb-2">500+</p>
						<p class="text-sm text-on-surface/60"><?php esc_html_e( 'Propiedades vendidas', 'whs-realhomes-child' ); ?></p>
					</div>
					<div>
						<p class="font-display text-4xl font-medium text-primary mb-2">98%</p>
						<p class="text-sm text-on-surface/60"><?php esc_html_e( 'Clientes satisfechos', 'whs-realhomes-child' ); ?></p>
					</div>
					<div>
						<p class="font-display text-4xl font-medium text-primary mb-2">24/7</p>
						<p class="text-sm text-on-surface/60"><?php esc_html_e( 'Atención al cliente', 'whs-realhomes-child' ); ?></p>
					</div>
				</div>
			</div>
			<div class="relative aspect-[4/5] bg-surface-container-highest overflow-hidden">
				<img src="https://images.pexels.com/photos/1732414/pexels-photo-1732414.jpeg?auto=compress&cs=tinysrgb&w=1000" alt="<?php esc_attr_e( 'Propiedad de lujo con arquitectura mediterránea', 'whs-realhomes-child' ); ?>" class="w-full h-full object-cover">
				<div class="absolute inset-0 bg-gradient-to-t from-surface/60 to-transparent"></div>
				<div class="absolute bottom-0 left-0 right-0 p-8">
					<p class="font-display text-xl italic text-on-surface/90">
						<?php esc_html_e( '"El arte de encontrar un hogar es el arte de entender el alma."', 'whs-realhomes-child' ); ?>
					</p>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- Featured Properties -->
<section id="featured" class="py-24 lg:py-32 bg-surface">
	<div class="max-w-7xl mx-auto px-6 lg:px-12">
		<div class="flex flex-col md:flex-row md:items-end justify-between mb-16">
			<div>
				<p class="text-sm font-medium tracking-[0.2em] uppercase text-on-surface/60 mb-4"><?php esc_html_e( 'Destacadas', 'whs-realhomes-child' ); ?></p>
				<h2 class="font-display text-4xl lg:text-5xl font-medium tracking-tight">
					<?php esc_html_e( 'Propiedades', 'whs-realhomes-child' ); ?><br><span class="italic"><?php esc_html_e( 'seleccionadas', 'whs-realhomes-child' ); ?></span>
				</h2>
			</div>
			<a href="<?php echo esc_url( $archive_url ); ?>" class="inline-flex items-center gap-3 text-sm font-medium tracking-wide uppercase hover:text-primary transition-colors group mt-6 md:mt-0">
				<span><?php esc_html_e( 'Ver todas', 'whs-realhomes-child' ); ?></span>
				<span class="material-symbols-outlined text-[20px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
			</a>
		</div>
		<div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
			<?php
			if ( $featured_query->have_posts() ) :
				while ( $featured_query->have_posts() ) :
					$featured_query->the_post();
					$img = get_the_post_thumbnail_url( get_the_ID(), 'large' );
					$img = $img ? $img : 'https://images.pexels.com/photos/1396122/pexels-photo-1396122.jpeg?auto=compress&cs=tinysrgb&w=800';
					$loc = whs_get_property_location();
					$type = whs_get_property_type();
					$price = whs_get_property_price();
					$beds = whs_get_property_beds();
					$baths = whs_get_property_baths();
					$size = whs_get_property_size();
					$address = whs_get_property_address();
					?>
					<a href="<?php the_permalink(); ?>" class="group">
						<div class="relative aspect-[4/3] bg-surface-container-highest overflow-hidden mb-5">
							<img src="<?php echo esc_url( $img ); ?>" alt="<?php the_title_attribute(); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
							<?php if ( $type ) : ?>
								<div class="absolute top-4 left-4">
									<span class="inline-block px-3 py-1.5 text-xs font-medium tracking-wide uppercase bg-primary text-on-primary rounded-full"><?php echo esc_html( $type ); ?></span>
								</div>
							<?php endif; ?>
						</div>
						<p class="text-sm text-on-surface/50 mb-2"><?php echo esc_html( $loc ? $loc : $address ); ?></p>
						<h3 class="font-display text-xl font-medium mb-3 group-hover:text-primary transition-colors"><?php the_title(); ?></h3>
						<p class="text-on-surface/70 text-sm leading-relaxed mb-4">
							<?php
							$specs = array();
							if ( $beds ) { $specs[] = $beds . ' ' . __( 'Hab', 'whs-realhomes-child' ); }
							if ( $baths ) { $specs[] = $baths . ' ' . __( 'Baños', 'whs-realhomes-child' ); }
							if ( $size ) { $specs[] = $size . ' m²'; }
							echo esc_html( implode( ' · ', $specs ) );
							?>
						</p>
						<p class="font-display text-2xl font-medium"><?php echo esc_html( $price ); ?></p>
					</a>
					<?php
				endwhile;
				wp_reset_postdata();
			endif;
			?>
		</div>
	</div>
</section>

<!-- Lifestyle Section -->
<section class="py-24 lg:py-32 bg-surface-container-low overflow-hidden">
	<div class="max-w-7xl mx-auto px-6 lg:px-12">
		<div class="grid lg:grid-cols-2 gap-16 lg:gap-24 items-center">
			<div class="relative aspect-square bg-surface-container-highest overflow-hidden order-2 lg:order-1">
				<img src="https://images.pexels.com/photos/1285625/pexels-photo-1285625.jpeg?auto=compress&cs=tinysrgb&w=1000" alt="<?php esc_attr_e( 'Estilo de vida mediterráneo en la Costa Blanca', 'whs-realhomes-child' ); ?>" class="w-full h-full object-cover">
			</div>
			<div class="order-1 lg:order-2">
				<p class="text-sm font-medium tracking-[0.2em] uppercase text-on-surface/60 mb-4"><?php esc_html_e( 'Estilo de vida', 'whs-realhomes-child' ); ?></p>
				<h2 class="font-display text-4xl lg:text-5xl font-medium tracking-tight mb-8">
					<?php esc_html_e( 'La Costa Blanca,', 'whs-realhomes-child' ); ?><br><span class="italic"><?php esc_html_e( 'una forma de vida', 'whs-realhomes-child' ); ?></span>
				</h2>
				<p class="text-on-surface/70 leading-relaxed mb-8 text-lg">
					<?php esc_html_e( 'Despierta con los amaneceres mediterráneos. Almuerza junto al mar. Atardeceres en tu terraza viendo cómo el sol se oculta en el horizonte. La Costa Blanca no es solo un lugar: es un sentimiento. Y para quienes la descubren, se convierte en hogar.', 'whs-realhomes-child' ); ?>
				</p>
				<div class="flex flex-wrap gap-4">
					<span class="inline-flex items-center gap-2 px-4 py-2 text-sm bg-surface-container text-on-surface rounded-full"><span class="material-symbols-outlined text-[18px]">sunny</span> <?php esc_html_e( '300+ días de sol', 'whs-realhomes-child' ); ?></span>
					<span class="inline-flex items-center gap-2 px-4 py-2 text-sm bg-surface-container text-on-surface rounded-full"><span class="material-symbols-outlined text-[18px]">pool</span> <?php esc_html_e( 'Playas vírgenes', 'whs-realhomes-child' ); ?></span>
					<span class="inline-flex items-center gap-2 px-4 py-2 text-sm bg-surface-container text-on-surface rounded-full"><span class="material-symbols-outlined text-[18px]">restaurant</span> <?php esc_html_e( 'Gastronomía de primer nivel', 'whs-realhomes-child' ); ?></span>
					<span class="inline-flex items-center gap-2 px-4 py-2 text-sm bg-surface-container text-on-surface rounded-full"><span class="material-symbols-outlined text-[18px]">golf_course</span> <?php esc_html_e( 'Campos de golf', 'whs-realhomes-child' ); ?></span>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- Area Guide Grid -->
<section class="py-24 lg:py-32 bg-surface">
	<div class="max-w-7xl mx-auto px-6 lg:px-12">
		<div class="text-center mb-16 fade-in">
			<p class="text-sm font-medium tracking-[0.2em] uppercase text-on-surface/60 mb-4"><?php esc_html_e( 'Destinos', 'whs-realhomes-child' ); ?></p>
			<h2 class="font-display text-4xl lg:text-5xl font-medium tracking-tight">
				<?php esc_html_e( 'Explora la', 'whs-realhomes-child' ); ?> <span class="italic"><?php esc_html_e( 'Costa', 'whs-realhomes-child' ); ?></span>
			</h2>
		</div>
		<div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6 fade-in-stagger">
			<?php
			$areas = array(
				array( 'altea', 'Altea', __( 'La joya cultural', 'whs-realhomes-child' ), 'https://images.pexels.com/photos/221540/pexels-photo-221540.jpeg?auto=compress&cs=tinysrgb&w=600' ),
				array( 'moraira', 'Moraira', __( 'La joya escondida', 'whs-realhomes-child' ), 'https://images.pexels.com/photos/1285625/pexels-photo-1285625.jpeg?auto=compress&cs=tinysrgb&w=600' ),
				array( 'javea', 'Jávea', __( 'El alma mediterránea', 'whs-realhomes-child' ), 'https://images.pexels.com/photos/2437293/pexels-photo-2437293.jpeg?auto=compress&cs=tinysrgb&w=600' ),
				array( 'benissa', 'Benissa', __( 'El espíritu auténtico', 'whs-realhomes-child' ), 'https://images.pexels.com/photos/1732414/pexels-photo-1732414.jpeg?auto=compress&cs=tinysrgb&w=600' ),
			);
			foreach ( $areas as $area ) :
				?>
				<a href="<?php echo esc_url( home_url( '/zona/' . $area[0] . '/' ) ); ?>" class="group relative aspect-[3/4] overflow-hidden bg-surface-container-highest">
					<img src="<?php echo esc_url( $area[3] ); ?>" alt="" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
					<div class="absolute inset-0 bg-gradient-to-t from-surface/90 to-transparent"></div>
					<div class="absolute bottom-0 left-0 right-0 p-6">
						<h3 class="font-display text-xl font-medium mb-1"><?php echo esc_html( $area[1] ); ?></h3>
						<p class="text-sm text-on-surface/60"><?php echo esc_html( $area[2] ); ?></p>
					</div>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- Testimonial -->
<section class="py-24 lg:py-32 bg-surface-container-low">
	<div class="max-w-4xl mx-auto px-6 lg:px-12 text-center fade-in">
		<p class="text-sm font-medium tracking-[0.2em] uppercase text-on-surface/60 mb-4"><?php esc_html_e( 'Testimonios', 'whs-realhomes-child' ); ?></p>
		<h2 class="font-display text-4xl lg:text-5xl font-medium tracking-tight mb-16">
			<?php esc_html_e( 'Palabras de', 'whs-realhomes-child' ); ?> <span class="italic"><?php esc_html_e( 'agradecimiento', 'whs-realhomes-child' ); ?></span>
		</h2>
		<blockquote class="mb-12">
			<p class="font-display text-2xl lg:text-3xl italic leading-relaxed text-on-surface/90 mb-8">
				<?php esc_html_e( '"World Housing Spain no solo nos encontró una casa: entendió la vida que queríamos crear. Su conocimiento de la Costa Blanca no tiene igual y su discreción durante todo el proceso fue exactamente lo que necesitábamos."', 'whs-realhomes-child' ); ?>
			</p>
			<footer class="flex items-center justify-center gap-4">
				<div class="w-12 h-12 bg-primary-container rounded-full flex items-center justify-center">
					<span class="font-display text-lg font-medium text-on-primary-container"><?php esc_html_e( 'J&M', 'whs-realhomes-child' ); ?></span>
				</div>
				<div class="text-left">
					<p class="font-medium"><?php esc_html_e( 'James & Margaret', 'whs-realhomes-child' ); ?></p>
					<p class="text-sm text-on-surface/60">Moraira, 2024</p>
				</div>
			</footer>
		</blockquote>
	</div>
</section>

<!-- Contact Section -->
<section class="py-24 lg:py-32 bg-surface">
	<div class="max-w-7xl mx-auto px-6 lg:px-12">
		<div class="grid lg:grid-cols-2 gap-16 lg:gap-24">
			<div class="fade-in">
				<p class="text-sm font-medium tracking-[0.2em] uppercase text-on-surface/60 mb-4"><?php esc_html_e( 'Contacto', 'whs-realhomes-child' ); ?></p>
				<h2 class="font-display text-4xl lg:text-5xl font-medium tracking-tight mb-8">
					<?php esc_html_e( 'Comienza tu', 'whs-realhomes-child' ); ?><br><span class="italic"><?php esc_html_e( 'viaje', 'whs-realhomes-child' ); ?></span>
				</h2>
				<p class="text-on-surface/70 leading-relaxed mb-10 text-lg">
					<?php esc_html_e( 'Ya sea que busques la casa de tus sueños o consideres vender una propiedad valiosa, estamos aquí para guiarte con experiencia y discreción.', 'whs-realhomes-child' ); ?>
				</p>
				<div class="space-y-6">
					<div class="flex items-start gap-4">
						<span class="material-symbols-outlined text-primary text-[24px] mt-0.5">location_on</span>
						<div>
							<p class="font-medium mb-1"><?php esc_html_e( 'Visítanos', 'whs-realhomes-child' ); ?></p>
							<p class="text-on-surface/60"><?php echo esc_html( whs_get_address() ); ?></p>
						</div>
					</div>
					<div class="flex items-start gap-4">
						<span class="material-symbols-outlined text-primary text-[24px] mt-0.5">call</span>
						<div>
							<p class="font-medium mb-1"><?php esc_html_e( 'Llámanos', 'whs-realhomes-child' ); ?></p>
							<p class="text-on-surface/60"><?php echo esc_html( whs_get_phone_primary() ); ?></p>
							<p class="text-on-surface/60"><?php echo esc_html( whs_get_phone_secondary() ); ?></p>
						</div>
					</div>
					<div class="flex items-start gap-4">
						<span class="material-symbols-outlined text-primary text-[24px] mt-0.5">mail</span>
						<div>
							<p class="font-medium mb-1"><?php esc_html_e( 'Escríbenos', 'whs-realhomes-child' ); ?></p>
							<p class="text-on-surface/60"><?php echo esc_html( whs_get_email() ); ?></p>
						</div>
					</div>
				</div>
			</div>
			<div class="bg-surface-container-low p-8 lg:p-10 fade-in">
				<?php if ( isset( $_GET['whs_sent'] ) ) : ?>
					<div class="bg-primary-container text-on-primary-container p-4 rounded-lg mb-6">
						<?php esc_html_e( '¡Gracias! Hemos recibido tu consulta y te responderemos muy pronto.', 'whs-realhomes-child' ); ?>
					</div>
				<?php endif; ?>
				<form class="space-y-6" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" novalidate>
					<input type="hidden" name="action" value="whs_send_inquiry">
					<?php wp_nonce_field( 'whs_inquiry_nonce', 'whs_inquiry' ); ?>
					<div class="grid sm:grid-cols-2 gap-6">
						<div>
							<label for="whs-first-name" class="block text-sm font-medium mb-2"><?php esc_html_e( 'Nombre', 'whs-realhomes-child' ); ?></label>
							<input type="text" id="whs-first-name" name="whs_name" required class="w-full px-4 py-3 bg-surface border border-outline-variant rounded-lg focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors">
						</div>
						<div>
							<label for="whs-email" class="block text-sm font-medium mb-2"><?php esc_html_e( 'Email', 'whs-realhomes-child' ); ?></label>
							<input type="email" id="whs-email" name="whs_email" required class="w-full px-4 py-3 bg-surface border border-outline-variant rounded-lg focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors">
						</div>
					</div>
					<div>
						<label for="whs-phone" class="block text-sm font-medium mb-2"><?php esc_html_e( 'Teléfono', 'whs-realhomes-child' ); ?></label>
						<input type="tel" id="whs-phone" name="whs_phone" class="w-full px-4 py-3 bg-surface border border-outline-variant rounded-lg focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors">
					</div>
					<div>
						<label for="whs-message" class="block text-sm font-medium mb-2"><?php esc_html_e( '¿Cómo podemos ayudarte?', 'whs-realhomes-child' ); ?></label>
						<textarea id="whs-message" name="whs_message" rows="4" required class="w-full px-4 py-3 bg-surface border border-outline-variant rounded-lg focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors resize-none"></textarea>
					</div>
					<button type="submit" class="w-full py-4 bg-primary text-on-primary font-medium tracking-wide uppercase hover:bg-primary/90 transition-colors rounded-lg">
						<?php esc_html_e( 'Enviar consulta', 'whs-realhomes-child' ); ?>
					</button>
				</form>
			</div>
		</div>
	</div>
</section>

<?php get_footer(); ?>
