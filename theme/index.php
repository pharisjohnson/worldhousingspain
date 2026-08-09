<?php
/**
 * Blog index / news listing.
 */
get_header();
?>

<main id="main-content" class="pt-20">
	<section class="relative py-20 lg:py-28 bg-surface-container-low overflow-hidden">
		<div class="max-w-7xl mx-auto px-6 lg:px-12 relative z-10">
			<p class="text-sm font-medium tracking-[0.2em] uppercase text-on-surface/60 mb-4"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></p>
			<h1 class="font-display text-4xl md:text-5xl lg:text-6xl font-medium tracking-tight mb-6">
				<?php echo esc_html( is_home() ? __( 'Noticias y consejos', 'whs-realhomes-child' ) : get_the_archive_title() ); ?>
			</h1>
		</div>
		<div class="absolute top-0 right-0 w-1/2 h-full opacity-20">
			<div class="w-full h-full bg-gradient-to-l from-primary/20 to-transparent"></div>
		</div>
	</section>

	<section class="py-20 lg:py-28 bg-surface">
		<div class="max-w-7xl mx-auto px-6 lg:px-12">
			<?php if ( have_posts() ) : ?>
				<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
					<?php while ( have_posts() ) : the_post(); ?>
						<a href="<?php the_permalink(); ?>" class="group bg-surface-container-low rounded-xl overflow-hidden hover:shadow-elevation-2 transition-shadow block">
							<?php if ( has_post_thumbnail() ) : ?>
								<div class="relative aspect-[16/10] overflow-hidden">
									<img src="<?php echo esc_url( get_the_post_thumbnail_url( get_the_ID(), 'large' ) ); ?>" alt="<?php the_title_attribute(); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
								</div>
							<?php endif; ?>
							<div class="p-6">
								<p class="text-xs text-on-surface/50 mb-2"><?php echo esc_html( get_the_date() ); ?></p>
								<h2 class="font-display text-xl font-medium mb-2 group-hover:text-primary transition-colors"><?php the_title(); ?></h2>
								<p class="text-sm text-on-surface/60 line-clamp-3"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22 ) ); ?></p>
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
					<h2 class="font-display text-2xl font-medium mb-3"><?php esc_html_e( 'No hay artículos todavía', 'whs-realhomes-child' ); ?></h2>
				</div>
			<?php endif; ?>
		</div>
	</section>
</main>

<?php get_footer(); ?>
