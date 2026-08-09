<?php
/**
 * Header template — fixed glass nav (design system).
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php wp_head(); ?>
</head>
<body <?php body_class( 'font-body bg-surface text-on-surface antialiased' ); ?>>
<?php wp_body_open(); ?>

<!-- Skip to Content -->
<a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[60] focus:bg-primary focus:text-on-primary focus:px-4 focus:py-2 focus:rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2">
	<?php echo esc_html( whs_t( 'skip_link' ) ); ?>
</a>

<!-- Header -->
<header id="site-header" class="fixed top-0 left-0 right-0 z-50 bg-surface-container-low/90 backdrop-blur-md border-b border-outline-variant/50 transition-all duration-300">
	<div class="max-w-7xl mx-auto px-6 lg:px-12">
		<div class="flex items-center justify-between h-20">
			<!-- Logo -->
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex-shrink-0">
				<img src="<?php echo esc_url( whs_get_logo_url() ); ?>" alt="<?php bloginfo( 'name' ); ?>" class="h-12 w-auto brightness-0">
			</a>

			<?php whs_render_primary_nav(); ?>

			<!-- Language Switcher -->
			<div class="hidden md:flex items-center gap-6">
				<?php whs_language_switcher(); ?>
			</div>

			<!-- Mobile Menu Button -->
			<button id="open-mobile-nav" class="md:hidden p-2 text-on-surface" aria-label="<?php echo esc_attr( whs_t( 'open_menu' ) ); ?>" aria-expanded="false" aria-controls="mobile-nav">
				<span class="material-symbols-outlined text-[28px]">menu</span>
			</button>
		</div>
	</div>
</header>

<?php whs_render_mobile_nav(); ?>

<main id="main-content">
