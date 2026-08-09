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
					<?php whs_render_lifestyle_chips(); ?>
				</div>
			</div>
		</div>
	</div>
</section>

<?php whs_render_testimonials(); ?>

<?php whs_render_contact_block(); ?>

<?php
get_footer();
