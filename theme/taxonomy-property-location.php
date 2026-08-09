<?php
/**
 * Property location taxonomy archive — area guide page.
 */
get_header();

$term = get_queried_object();
?>

<main id="main-content" class="pt-20">
	<section class="relative py-20 lg:py-28 bg-surface-container-low overflow-hidden">
		<div class="max-w-7xl mx-auto px-6 lg:px-12 relative z-10">
			<p class="text-sm font-medium tracking-[0.2em] uppercase text-on-surface/60 mb-4"><?php esc_html_e( 'Zona', 'whs-realhomes-child' ); ?></p>
			<h1 class="font-display text-4xl md:text-5xl lg:text-6xl font-medium tracking-tight mb-6"><?php echo esc_html( $term->name ); ?></h1>
			<?php if ( $term->description ) : ?>
				<p class="text-on-surface/70 max-w-xl text-lg leading-relaxed"><?php echo esc_html( $term->description ); ?></p>
			<?php endif; ?>
		</div>
		<div class="absolute top-0 right-0 w-1/2 h-full opacity-20">
			<div class="w-full h-full bg-gradient-to-l from-primary/20 to-transparent"></div>
		</div>
	</section>

	<section class="py-20 lg:py-28 bg-surface-container-low">
		<div class="max-w-7xl mx-auto px-6 lg:px-12">
			<div class="flex flex-col md:flex-row md:items-end justify-between mb-12">
				<div>
					<p class="text-sm font-medium tracking-[0.2em] uppercase text-on-surface/60 mb-4"><?php esc_html_e( 'Propiedades en', 'whs-realhomes-child' ); ?></p>
					<h2 class="font-display text-3xl lg:text-4xl font-medium tracking-tight">
						<?php echo esc_html( $term->name ); ?>
					</h2>
				</div>
			</div>

			<?php if ( have_posts() ) : ?>
				<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
					<?php while ( have_posts() ) : the_post();
						$img   = get_the_post_thumbnail_url( get_the_ID(), 'large' );
						$img   = $img ? $img : 'https://images.pexels.com/photos/1396122/pexels-photo-1396122.jpeg?auto=compress&cs=tinysrgb&w=800';
						$loc   = whs_get_property_location();
						$type  = whs_get_property_type();
						$price = whs_get_property_price();
						$beds  = whs_get_property_beds();
						$baths = whs_get_property_baths();
						$size  = whs_get_property_size();
						?>
						<a href="<?php the_permalink(); ?>" class="group bg-surface-container rounded-xl overflow-hidden hover:shadow-elevation-2 transition-shadow block">
							<div class="relative aspect-[4/3] overflow-hidden">
								<img src="<?php echo esc_url( $img ); ?>" alt="<?php the_title_attribute(); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
								<?php if ( $type ) : ?>
									<div class="absolute top-3 left-3">
										<span class="inline-block px-2.5 py-1 text-[10px] font-medium tracking-wide uppercase bg-primary text-on-primary rounded-full"><?php echo esc_html( $type ); ?></span>
									</div>
								<?php endif; ?>
							</div>
							<div class="p-5">
								<p class="text-xs text-on-surface/50 mb-1.5"><?php echo esc_html( $loc ); ?></p>
								<h3 class="font-display text-lg font-medium mb-2 group-hover:text-primary transition-colors"><?php the_title(); ?></h3>
								<p class="text-xs text-on-surface/60 mb-3">
									<?php
									$specs = array();
									if ( $beds ) { $specs[] = $beds . ' ' . __( 'Hab', 'whs-realhomes-child' ); }
									if ( $baths ) { $specs[] = $baths . ' ' . __( 'Baños', 'whs-realhomes-child' ); }
									if ( $size ) { $specs[] = $size . ' m²'; }
									echo esc_html( implode( ' · ', $specs ) );
									?>
								</p>
								<p class="font-display text-lg font-medium"><?php echo esc_html( $price ); ?></p>
							</div>
						</a>
					<?php endwhile; ?>
				</div>

				<?php if ( get_the_posts_pagination() ) : ?>
					<nav class="mt-16 flex justify-center">
						<?php the_posts_pagination( array(
							'prev_text' => '<span class="material-symbols-outlined text-[18px]">chevron_left</span>',
							'next_text' => '<span class="material-symbols-outlined text-[18px]">chevron_right</span>',
						) ); ?>
					</nav>
				<?php endif; ?>
			<?php else : ?>
				<div class="text-center py-20">
					<h2 class="font-display text-2xl font-medium mb-3"><?php esc_html_e( 'Aún no hay propiedades en esta zona', 'whs-realhomes-child' ); ?></h2>
					<p class="text-on-surface/60 mb-8"><?php esc_html_e( 'Contacta con nosotros para conocer las próximas oportunidades.', 'whs-realhomes-child' ); ?></p>
					<a href="<?php echo esc_url( get_post_type_archive_link( 'property' ) ); ?>" class="inline-block px-6 py-3 bg-primary text-on-primary font-medium rounded-lg hover:bg-primary/90 transition-colors">
						<?php esc_html_e( 'Ver todas las propiedades', 'whs-realhomes-child' ); ?>
					</a>
				</div>
			<?php endif; ?>
		</div>
	</section>
</main>

<?php get_footer(); ?>
