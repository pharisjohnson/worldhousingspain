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