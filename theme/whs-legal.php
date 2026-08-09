<?php
/**
 * Template Name: WHS Legal
 * Legal pages — renders the Polylang page content for the current language.
 */
get_header();
?>

<section class="pt-40 pb-24 bg-surface-container-low">
	<div class="max-w-7xl mx-auto px-6 lg:px-12">
		<p class="text-sm font-medium tracking-[0.2em] uppercase text-on-surface/60 mb-4"><?php echo esc_html( whs_t( 'legal_label' ) ); ?></p>
		<h1 class="font-display text-5xl lg:text-6xl font-medium tracking-tight"><?php the_title(); ?></h1>
	</div>
</section>

<section class="py-24 lg:py-32 bg-surface">
	<div class="max-w-3xl mx-auto px-6 lg:px-12">
		<?php
		while ( have_posts() ) {
			the_post();
			the_content();
		}
		?>
	</div>
</section>

<?php
get_footer();
