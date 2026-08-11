<?php
/**
 * Generic page template — hero + content.
 * If the page content starts with its own <section> (full-page layout),
 * render it raw without the default hero wrapper.
 */
get_header();
?>

<main id="main-content" class="pt-20">
	<?php while ( have_posts() ) : the_post(); ?>
		<?php
			$content = get_the_content();
			$trimmed = ltrim( $content );
			// Check if content starts with wp:html block containing a section (full-page layout)
			$is_full_page = ( strpos( $trimmed, '<!-- wp:html -->' ) === 0 && strpos( $trimmed, '<section' ) !== false && strpos( $trimmed, 'h-[70svh]' ) !== false );
		?>
		<?php if ( $is_full_page ) : ?>
			<?php the_content(); ?>
		<?php else : ?>
			<section class="relative py-20 lg:py-28 bg-surface-container-low overflow-hidden">
				<div class="max-w-7xl mx-auto px-6 lg:px-12 relative z-10">
					<p class="text-sm font-medium tracking-[0.2em] uppercase text-on-surface/60 mb-4"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></p>
					<h1 class="font-display text-4xl md:text-5xl lg:text-6xl font-medium tracking-tight mb-6"><?php the_title(); ?></h1>
					<?php if ( has_excerpt() ) : ?>
						<p class="text-on-surface/70 max-w-xl text-lg leading-relaxed"><?php echo esc_html( get_the_excerpt() ); ?></p>
					<?php endif; ?>
				</div>
				<div class="absolute top-0 right-0 w-1/2 h-full opacity-20">
					<div class="w-full h-full bg-gradient-to-l from-primary/20 to-transparent"></div>
				</div>
			</section>

			<section class="py-20 lg:py-28 bg-surface">
				<div class="max-w-7xl mx-auto px-6 lg:px-12">
					<article class="prose max-w-none text-on-surface/75 leading-relaxed">
						<?php the_content(); ?>
					</article>
				</div>
			</section>
		<?php endif; ?>
	<?php endwhile; ?>
</main>

<?php get_footer(); ?>