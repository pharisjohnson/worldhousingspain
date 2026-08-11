<?php
/**
 * Single blog post.
 */
get_header();
?>

<main id="main-content" class="pt-20">
	<?php while ( have_posts() ) : the_post(); ?>
		<section class="relative py-20 lg:py-28 bg-surface-container-low overflow-hidden">
			<div class="max-w-3xl mx-auto px-6 lg:px-12 relative z-10">
				<p class="text-sm font-medium tracking-[0.2em] uppercase text-on-surface/60 mb-4"><?php echo esc_html( get_the_date() ); ?></p>
				<h1 class="font-display text-4xl md:text-5xl font-medium tracking-tight mb-6"><?php the_title(); ?></h1>
			</div>
			<div class="absolute top-0 right-0 w-1/2 h-full opacity-20">
				<div class="w-full h-full bg-gradient-to-l from-primary/20 to-transparent"></div>
			</div>
		</section>

		<section class="py-20 bg-surface">
			<div class="max-w-3xl mx-auto px-6 lg:px-12">
				<?php if ( has_post_thumbnail() ) : ?>
					<div class="mb-10 rounded-xl overflow-hidden">
						<img src="<?php echo esc_url( get_the_post_thumbnail_url( get_the_ID(), 'large' ) ); ?>" alt="<?php the_title_attribute(); ?>" class="w-full">
					</div>
				<?php endif; ?>
				<article class="prose max-w-none">
					<?php the_content(); ?>
				</article>
				<div class="mt-12 pt-8 border-t border-outline-variant/50">
					<a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ?: home_url( '/noticias/' ) ); ?>" class="inline-flex items-center gap-3 text-sm font-medium tracking-wide uppercase hover:text-primary transition-colors group">
						<span class="material-symbols-outlined text-[20px] group-hover:-translate-x-1 transition-transform">arrow_back</span>
						<span><?php esc_html_e( 'Volver a noticias', 'whs-realhomes-child' ); ?></span>
					</a>
				</div>
			</div>
		</section>
	<?php endwhile; ?>
</main>

<?php get_footer(); ?>
