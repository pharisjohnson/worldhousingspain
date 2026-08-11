<?php
/**
 * Template Name: WHS Sell
 * Sell Your Property — value proposition + valuation CTA (design system).
 */
get_header();
$archive_url = get_post_type_archive_link( 'property' );
?>

<section class="relative pt-40 pb-24 bg-surface-container-low">
	<div class="max-w-7xl mx-auto px-6 lg:px-12">
		<p class="text-sm font-medium tracking-[0.2em] uppercase text-on-surface/60 mb-4"><?php echo esc_html( whs_t( 'sell_label' ) ); ?></p>
		<h1 class="font-display text-5xl lg:text-6xl font-medium tracking-tight mb-6">
			<?php echo esc_html( whs_t( 'sell_title' ) ); ?> <span class="italic"><?php echo esc_html( whs_t( 'sell_title_ital' ) ); ?></span>
		</h1>
		<p class="text-lg text-on-surface/80 max-w-2xl leading-relaxed mb-10"><?php echo esc_html( whs_t( 'sell_body' ) ); ?></p>
		<?php whs_cta_button( $archive_url, whs_t( 'sell_cta' ) ); ?>
	</div>
</section>

<section class="py-24 lg:py-32 bg-surface">
	<div class="max-w-7xl mx-auto px-6 lg:px-12">
		<?php whs_section_header( 'sell_why_label', 'sell_why_title', 'sell_why_title_ital' ); ?>
		<div class="grid md:grid-cols-2 gap-6">
			<div class="bg-surface-container-low rounded-xl p-8 flex items-start gap-5">
				<span class="material-symbols-outlined text-[28px] text-primary flex-shrink-0">diamond</span>
				<div>
					<h3 class="font-display text-xl font-medium mb-3"><?php echo esc_html( whs_t( 'sell_why_1_title' ) ); ?></h3>
					<p class="text-sm text-on-surface/70 leading-relaxed"><?php echo esc_html( whs_t( 'sell_why_1_body' ) ); ?></p>
				</div>
			</div>
			<div class="bg-surface-container-low rounded-xl p-8 flex items-start gap-5">
				<span class="material-symbols-outlined text-[28px] text-primary flex-shrink-0">public</span>
				<div>
					<h3 class="font-display text-xl font-medium mb-3"><?php echo esc_html( whs_t( 'sell_why_2_title' ) ); ?></h3>
					<p class="text-sm text-on-surface/70 leading-relaxed"><?php echo esc_html( whs_t( 'sell_why_2_body' ) ); ?></p>
				</div>
			</div>
			<div class="bg-surface-container-low rounded-xl p-8 flex items-start gap-5">
				<span class="material-symbols-outlined text-[28px] text-primary flex-shrink-0">handshake</span>
				<div>
					<h3 class="font-display text-xl font-medium mb-3"><?php echo esc_html( whs_t( 'sell_why_3_title' ) ); ?></h3>
					<p class="text-sm text-on-surface/70 leading-relaxed"><?php echo esc_html( whs_t( 'sell_why_3_body' ) ); ?></p>
				</div>
			</div>
			<div class="bg-surface-container-low rounded-xl p-8 flex items-start gap-5">
				<span class="material-symbols-outlined text-[28px] text-primary flex-shrink-0">verified</span>
				<div>
					<h3 class="font-display text-xl font-medium mb-3"><?php echo esc_html( whs_t( 'sell_why_4_title' ) ); ?></h3>
					<p class="text-sm text-on-surface/70 leading-relaxed"><?php echo esc_html( whs_t( 'sell_why_4_body' ) ); ?></p>
				</div>
			</div>
		</div>
	</div>
</section>

<?php whs_render_contact_block(); ?>

<?php
get_footer();
