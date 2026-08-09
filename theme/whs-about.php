<?php
/**
 * Template Name: WHS About
 * About Us — team, services, approach (design system, 5 languages).
 */
get_header();
$team = whs_team();
?>

<!-- Hero -->
<section class="relative pt-40 pb-24 bg-surface-container-low">
	<div class="max-w-7xl mx-auto px-6 lg:px-12">
		<p class="text-sm font-medium tracking-[0.2em] uppercase text-on-surface/60 mb-4"><?php echo esc_html( whs_t( 'about_label' ) ); ?></p>
		<h1 class="font-display text-5xl lg:text-6xl font-medium tracking-tight mb-6">
			<?php echo esc_html( whs_t( 'about_title' ) ); ?> <span class="italic"><?php echo esc_html( whs_t( 'about_title_ital' ) ); ?></span>
		</h1>
		<p class="text-lg text-on-surface/80 max-w-2xl leading-relaxed"><?php echo esc_html( whs_t( 'about_body' ) ); ?></p>
	</div>
</section>

<!-- Services -->
<section class="py-24 lg:py-32 bg-surface">
	<div class="max-w-7xl mx-auto px-6 lg:px-12">
		<?php whs_section_header( 'about_services_label', 'about_services_title', 'about_services_title_ital' ); ?>
		<div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
			<div class="bg-surface-container-low rounded-xl p-8">
				<span class="material-symbols-outlined text-[32px] text-primary mb-6 block">home_work</span>
				<h3 class="font-display text-xl font-medium mb-3"><?php echo esc_html( whs_t( 'about_srv_advice_title' ) ); ?></h3>
				<p class="text-sm text-on-surface/70 leading-relaxed"><?php echo esc_html( whs_t( 'about_srv_advice_body' ) ); ?></p>
			</div>
			<div class="bg-surface-container-low rounded-xl p-8">
				<span class="material-symbols-outlined text-[32px] text-primary mb-6 block">public</span>
				<h3 class="font-display text-xl font-medium mb-3"><?php echo esc_html( whs_t( 'about_srv_marketing_title' ) ); ?></h3>
				<p class="text-sm text-on-surface/70 leading-relaxed"><?php echo esc_html( whs_t( 'about_srv_marketing_body' ) ); ?></p>
			</div>
			<div class="bg-surface-container-low rounded-xl p-8">
				<span class="material-symbols-outlined text-[32px] text-primary mb-6 block">support_agent</span>
				<h3 class="font-display text-xl font-medium mb-3"><?php echo esc_html( whs_t( 'about_srv_management_title' ) ); ?></h3>
				<p class="text-sm text-on-surface/70 leading-relaxed"><?php echo esc_html( whs_t( 'about_srv_management_body' ) ); ?></p>
			</div>
			<div class="bg-surface-container-low rounded-xl p-8">
				<span class="material-symbols-outlined text-[32px] text-primary mb-6 block">translate</span>
				<h3 class="font-display text-xl font-medium mb-3"><?php echo esc_html( whs_t( 'about_srv_multilingual_title' ) ); ?></h3>
				<p class="text-sm text-on-surface/70 leading-relaxed"><?php echo esc_html( whs_t( 'about_srv_multilingual_body' ) ); ?></p>
			</div>
		</div>
	</div>
</section>

<!-- Team -->
<section class="py-24 lg:py-32 bg-surface-container-low">
	<div class="max-w-7xl mx-auto px-6 lg:px-12">
		<?php whs_section_header( 'about_team_label', 'about_team_title', 'about_team_title_ital' ); ?>
		<div class="grid md:grid-cols-2 gap-8 max-w-4xl mx-auto">
			<?php foreach ( $team as $member ) : ?>
				<div class="bg-surface rounded-xl overflow-hidden shadow-elevation-1">
					<div class="aspect-[4/3] bg-surface-container-highest overflow-hidden">
						<img src="<?php echo esc_url( $member['photo'] ); ?>" alt="<?php echo esc_attr( $member['name'] ); ?>" class="w-full h-full object-cover">
					</div>
					<div class="p-8">
						<h3 class="font-display text-2xl font-medium mb-1"><?php echo esc_html( $member['name'] ); ?></h3>
						<p class="text-sm text-primary font-medium tracking-wide uppercase mb-4"><?php echo esc_html( whs_t( $member['title_key'] ) ); ?></p>
						<p class="text-sm text-on-surface/70 leading-relaxed mb-6"><?php echo esc_html( whs_t( $member['bio_key'] ) ); ?></p>
						<div class="flex flex-wrap gap-4 text-sm">
							<?php foreach ( $member['phones'] as $label => $phone ) : ?>
								<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ); ?>" class="inline-flex items-center gap-2 text-on-surface/70 hover:text-primary transition-colors">
									<span class="material-symbols-outlined text-[18px]">call</span><?php echo esc_html( $phone ); ?>
								</a>
							<?php endforeach; ?>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php whs_render_contact_block(); ?>

<?php
get_footer();
