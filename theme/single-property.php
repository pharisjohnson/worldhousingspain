<?php
/**
 * Single property template — design system.
 */
get_header();

while ( have_posts() ) :
	the_post();

	$gallery = whs_get_property_gallery( get_the_ID() );
	$price   = whs_get_property_price();
	$beds    = whs_get_property_beds();
	$baths   = whs_get_property_baths();
	$size    = whs_get_property_size();
	$loc     = whs_get_property_location();
	$type    = whs_get_property_type();
	$status  = whs_get_property_status();
	$address = whs_get_property_address();

	// Related: same type or same location.
	$related = new WP_Query( array(
		'post_type'      => 'property',
		'posts_per_page' => 3,
		'post__not_in'   => array( get_the_ID() ),
		'orderby'        => 'rand',
	) );
	?>
	<main id="main-content" class="pt-20">
		<!-- Gallery -->
		<section class="py-8 lg:py-12">
			<div class="max-w-7xl mx-auto px-6 lg:px-12">
				<div class="gallery-grid grid grid-cols-2 md:grid-cols-4 gap-3" style="grid-auto-rows: 180px;">
					<?php
					if ( empty( $gallery ) ) {
						$gallery = array( 'https://images.pexels.com/photos/1396122/pexels-photo-1396122.jpeg?auto=compress&cs=tinysrgb&w=1200' );
					}
					foreach ( $gallery as $i => $img ) :
						if ( 0 === $i ) :
							?>
							<div class="gallery-item col-span-2 row-span-2 overflow-hidden rounded-xl">
								<img src="<?php echo esc_url( $img ); ?>" alt="<?php the_title_attribute(); ?>" class="w-full h-full object-cover">
							</div>
							<?php
						elseif ( $i < 5 ) :
							?>
							<div class="gallery-item overflow-hidden rounded-xl">
								<img src="<?php echo esc_url( $img ); ?>" alt="" class="w-full h-full object-cover">
							</div>
							<?php
						endif;
					endforeach;
					?>
				</div>
			</div>
		</section>

		<!-- Title + Meta -->
		<section class="pb-10">
			<div class="max-w-7xl mx-auto px-6 lg:px-12">
				<div class="flex flex-wrap items-center gap-2 mb-4">
					<?php if ( $status ) : ?>
						<span class="inline-block px-3 py-1 text-xs font-medium tracking-wide uppercase bg-primary-container text-on-primary-container rounded-full"><?php echo esc_html( $status ); ?></span>
					<?php endif; ?>
					<?php if ( $type ) : ?>
						<span class="inline-block px-3 py-1 text-xs font-medium tracking-wide uppercase bg-secondary-container text-on-secondary-container rounded-full"><?php echo esc_html( $type ); ?></span>
					<?php endif; ?>
					<?php if ( $loc ) : ?>
						<span class="inline-block px-3 py-1 text-xs font-medium tracking-wide uppercase bg-surface-container text-on-surface rounded-full"><?php echo esc_html( $loc ); ?></span>
					<?php endif; ?>
				</div>
				<h1 class="font-display text-4xl md:text-5xl font-medium tracking-tight mb-3"><?php the_title(); ?></h1>
				<p class="flex items-center gap-2 text-on-surface/60">
					<span class="material-symbols-outlined text-[18px]">location_on</span>
					<?php echo esc_html( $address ? $address : $loc ); ?>
				</p>
			</div>
		</section>

		<!-- Main Content + Sidebar -->
		<section class="pb-20">
			<div class="max-w-7xl mx-auto px-6 lg:px-12 grid lg:grid-cols-3 gap-10">
				<div class="lg:col-span-2">
					<!-- Quick specs -->
					<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-10">
						<div class="p-4 bg-surface-container-low rounded-xl border border-outline-variant/30 text-center">
							<span class="material-symbols-outlined text-primary text-[24px] mb-2">king_bed</span>
							<p class="font-display text-2xl font-medium"><?php echo esc_html( $beds ? $beds : '-' ); ?></p>
							<p class="text-xs text-on-surface/50"><?php esc_html_e( 'Dormitorios', 'whs-realhomes-child' ); ?></p>
						</div>
						<div class="p-4 bg-surface-container-low rounded-xl border border-outline-variant/30 text-center">
							<span class="material-symbols-outlined text-primary text-[24px] mb-2">bathtub</span>
							<p class="font-display text-2xl font-medium"><?php echo esc_html( $baths ? $baths : '-' ); ?></p>
							<p class="text-xs text-on-surface/50"><?php esc_html_e( 'Baños', 'whs-realhomes-child' ); ?></p>
						</div>
						<div class="p-4 bg-surface-container-low rounded-xl border border-outline-variant/30 text-center">
							<span class="material-symbols-outlined text-primary text-[24px] mb-2">square_foot</span>
							<p class="font-display text-2xl font-medium"><?php echo esc_html( $size ? $size . ' m²' : '-' ); ?></p>
							<p class="text-xs text-on-surface/50"><?php esc_html_e( 'Superficie', 'whs-realhomes-child' ); ?></p>
						</div>
						<div class="p-4 bg-surface-container-low rounded-xl border border-outline-variant/30 text-center">
							<span class="material-symbols-outlined text-primary text-[24px] mb-2">euro</span>
							<p class="font-display text-2xl font-medium"><?php echo esc_html( $price ? $price : '-' ); ?></p>
							<p class="text-xs text-on-surface/50"><?php esc_html_e( 'Precio', 'whs-realhomes-child' ); ?></p>
						</div>
					</div>

					<!-- Description -->
					<div class="mb-10">
						<h2 class="font-display text-2xl font-medium mb-6"><?php esc_html_e( 'Sobre esta propiedad', 'whs-realhomes-child' ); ?></h2>
						<div class="prose max-w-none text-on-surface/75 leading-relaxed">
							<?php the_content(); ?>
						</div>
					</div>

					<!-- Features -->
					<div class="mb-10">
						<h2 class="font-display text-2xl font-medium mb-6"><?php esc_html_e( 'Características', 'whs-realhomes-child' ); ?></h2>
						<?php
						$features = get_the_terms( get_the_ID(), 'property-feature' );
						if ( $features && ! is_wp_error( $features ) ) :
							?>
							<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
								<?php foreach ( $features as $feature ) : ?>
									<div class="flex items-center gap-3 p-3 bg-surface-container-low rounded-lg">
										<span class="material-symbols-outlined text-primary text-[20px]">check_circle</span>
										<span class="text-sm"><?php echo esc_html( $feature->name ); ?></span>
									</div>
								<?php endforeach; ?>
							</div>
						<?php else : ?>
							<p class="text-on-surface/50 text-sm"><?php esc_html_e( 'Contacta con nosotros para conocer todas las características de esta propiedad.', 'whs-realhomes-child' ); ?></p>
						<?php endif; ?>
					</div>
				</div>

				<!-- Sticky Sidebar -->
				<div class="lg:col-span-1">
					<div class="lg:sticky lg:top-28">
						<!-- Price Card -->
						<div class="bg-surface-container-low p-6 rounded-xl mb-6 border border-outline-variant/30">
							<p class="font-display text-3xl font-medium mb-1"><?php echo esc_html( $price ); ?></p>
							<p class="text-sm text-on-surface/50 mb-6">
								<?php echo esc_html( $loc ); ?><?php echo $size ? ' · ' . esc_html( $size ) . ' m²' : ''; ?>
							</p>

							<form class="space-y-4" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" novalidate>
								<input type="hidden" name="action" value="whs_send_inquiry">
								<?php wp_nonce_field( 'whs_inquiry_nonce', 'whs_inquiry' ); ?>
								<h3 class="font-display text-lg font-medium"><?php esc_html_e( 'Solicita información', 'whs-realhomes-child' ); ?></h3>
								<input type="text" name="whs_name" placeholder="<?php esc_attr_e( 'Nombre', 'whs-realhomes-child' ); ?>" required class="w-full px-4 py-3 bg-surface border border-outline-variant rounded-lg text-sm focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors">
								<input type="email" name="whs_email" placeholder="<?php esc_attr_e( 'Email', 'whs-realhomes-child' ); ?>" required class="w-full px-4 py-3 bg-surface border border-outline-variant rounded-lg text-sm focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors">
								<input type="tel" name="whs_phone" placeholder="<?php esc_attr_e( 'Teléfono', 'whs-realhomes-child' ); ?>" class="w-full px-4 py-3 bg-surface border border-outline-variant rounded-lg text-sm focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors">
								<textarea name="whs_message" placeholder="<?php esc_attr_e( 'Mensaje (p. ej. me gustaría visitar la propiedad)', 'whs-realhomes-child' ); ?>" rows="3" required class="w-full px-4 py-3 bg-surface border border-outline-variant rounded-lg text-sm focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors resize-none"></textarea>
								<button type="submit" class="w-full py-3.5 bg-primary text-on-primary font-medium tracking-wide uppercase hover:bg-primary/90 transition-colors rounded-lg text-sm">
									<?php esc_html_e( 'Solicitar visita', 'whs-realhomes-child' ); ?>
								</button>
							</form>
						</div>

						<!-- Agent Card -->
						<div class="bg-surface-container-low p-6 rounded-xl border border-outline-variant/30">
							<p class="text-xs text-on-surface/50 uppercase tracking-wide mb-4"><?php esc_html_e( 'Tu agente', 'whs-realhomes-child' ); ?></p>
							<div class="flex items-center gap-4 mb-4">
								<div class="w-14 h-14 bg-primary-container rounded-full flex items-center justify-center">
									<span class="font-display text-xl font-medium text-on-primary-container"><?php esc_html_e( 'WH', 'whs-realhomes-child' ); ?></span>
								</div>
								<div>
									<p class="font-medium"><?php esc_html_e( 'World Housing Spain', 'whs-realhomes-child' ); ?></p>
									<p class="text-sm text-on-surface/50"><?php esc_html_e( 'Consultoría inmobiliaria', 'whs-realhomes-child' ); ?></p>
								</div>
							</div>
							<div class="space-y-3">
								<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', whs_get_phone_primary() ) ); ?>" class="flex items-center gap-3 text-sm text-on-surface/70 hover:text-primary transition-colors">
									<span class="material-symbols-outlined text-[18px]">call</span>
									<?php echo esc_html( whs_get_phone_primary() ); ?>
								</a>
								<a href="mailto:<?php echo esc_attr( whs_get_email() ); ?>" class="flex items-center gap-3 text-sm text-on-surface/70 hover:text-primary transition-colors">
									<span class="material-symbols-outlined text-[18px]">mail</span>
									<?php echo esc_html( whs_get_email() ); ?>
								</a>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>

		<!-- Related Properties -->
		<?php if ( $related->have_posts() ) : ?>
			<section class="py-20 lg:py-28 bg-surface-container-low">
				<div class="max-w-7xl mx-auto px-6 lg:px-12">
					<div class="flex flex-col md:flex-row md:items-end justify-between mb-12">
						<div>
							<p class="text-sm font-medium tracking-[0.2em] uppercase text-on-surface/60 mb-4"><?php esc_html_e( 'Similares', 'whs-realhomes-child' ); ?></p>
							<h2 class="font-display text-3xl lg:text-4xl font-medium tracking-tight">
								<?php esc_html_e( 'Otras', 'whs-realhomes-child' ); ?> <span class="italic"><?php esc_html_e( 'propiedades', 'whs-realhomes-child' ); ?></span>
							</h2>
						</div>
						<a href="<?php echo esc_url( get_post_type_archive_link( 'property' ) ); ?>" class="inline-flex items-center gap-3 text-sm font-medium tracking-wide uppercase hover:text-primary transition-colors group mt-6 md:mt-0">
							<span><?php esc_html_e( 'Ver todas', 'whs-realhomes-child' ); ?></span>
							<span class="material-symbols-outlined text-[20px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
						</a>
					</div>
					<div class="grid md:grid-cols-3 gap-6">
						<?php
						while ( $related->have_posts() ) :
							$related->the_post();
							$img = get_the_post_thumbnail_url( get_the_ID(), 'large' );
							$img = $img ? $img : 'https://images.pexels.com/photos/1396122/pexels-photo-1396122.jpeg?auto=compress&cs=tinysrgb&w=600';
							$r_loc = whs_get_property_location();
							$r_type = whs_get_property_type();
							$r_price = whs_get_property_price();
							$r_beds = whs_get_property_beds();
							$r_baths = whs_get_property_baths();
							$r_size = whs_get_property_size();
							?>
							<a href="<?php the_permalink(); ?>" class="group bg-surface-container rounded-xl overflow-hidden hover:shadow-elevation-2 transition-shadow block">
								<div class="relative aspect-[4/3] overflow-hidden">
									<img src="<?php echo esc_url( $img ); ?>" alt="<?php the_title_attribute(); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
									<?php if ( $r_type ) : ?>
										<div class="absolute top-3 left-3">
											<span class="inline-block px-2.5 py-1 text-[10px] font-medium tracking-wide uppercase bg-primary text-on-primary rounded-full"><?php echo esc_html( $r_type ); ?></span>
										</div>
									<?php endif; ?>
								</div>
								<div class="p-5">
									<p class="text-xs text-on-surface/50 mb-1.5"><?php echo esc_html( $r_loc ); ?></p>
									<h3 class="font-display text-lg font-medium mb-2 group-hover:text-primary transition-colors"><?php the_title(); ?></h3>
									<p class="text-xs text-on-surface/60 mb-3">
										<?php
										$specs = array();
										if ( $r_beds ) { $specs[] = $r_beds . ' ' . __( 'Hab', 'whs-realhomes-child' ); }
										if ( $r_baths ) { $specs[] = $r_baths . ' ' . __( 'Baños', 'whs-realhomes-child' ); }
										if ( $r_size ) { $specs[] = $r_size . ' m²'; }
										echo esc_html( implode( ' · ', $specs ) );
										?>
									</p>
									<p class="font-display text-lg font-medium"><?php echo esc_html( $r_price ); ?></p>
								</div>
							</a>
							<?php
						endwhile;
						wp_reset_postdata();
						?>
					</div>
				</div>
			</section>
		<?php endif; ?>
	</main>
	<?php
endwhile;

get_footer();
