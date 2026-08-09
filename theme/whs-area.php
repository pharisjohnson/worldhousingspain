<?php
/**
 * Template Name: WHS Area
 * Single area page — slug passed as ?area=moraira (Polylang-translatable slug).
 */
$slug = isset( $_GET['area'] ) ? sanitize_title( wp_unslash( $_GET['area'] ) ) : '';
$area = null;
foreach ( whs_areas() as $candidate ) {
	if ( $candidate['slug'] === $slug ) {
		$area = $candidate;
		break;
	}
}
$guide_slugs = array(
	'es' => 'zonas',
	'en' => 'areas',
	'de' => 'regionen',
	'nn' => 'omrader',
	'ru' => 'rayony',
);
$lang = function_exists( 'pll_current_language' ) ? pll_current_language() : '';
if ( ! $lang ) {
	$lang = function_exists( 'pll_default_language' ) ? pll_default_language() : 'es';
}
$guide_slug = isset( $guide_slugs[ $lang ] ) ? $guide_slugs[ $lang ] : 'areas';
$guide_url  = home_url( $lang === 'es' ? '/' . $guide_slug . '/' : '/' . $lang . '/' . $guide_slug . '/' );

if ( ! $area ) {
	wp_safe_redirect( $guide_url );
	exit;
}

get_header();

switch ( $lang ) {
	case 'en':
		$term_slugs = array( $slug . '-en' );
		break;
	case 'es':
		$term_slugs = array( $slug );
		break;
	default:
		$term_slugs = array( $slug, $slug . '-en' );
}
$area_posts = new WP_Query( array(
	'post_type'      => 'property',
	'posts_per_page' => 12,
	'post_status'    => 'publish',
	'tax_query'      => array( array(
		'taxonomy' => 'property-city',
		'field'    => 'slug',
		'terms'    => $term_slugs,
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
		<a href="<?php echo esc_url( $guide_url ); ?>" class="inline-flex items-center gap-2 text-sm font-medium tracking-wide uppercase text-primary hover:text-primary/80 transition-colors">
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