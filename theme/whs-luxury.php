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