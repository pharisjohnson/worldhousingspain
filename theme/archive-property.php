<?php
/**
 * Property archive — listings grid with filters.
 */
get_header();

$archive_url = get_post_type_archive_link( 'property' );

// Filter state from GET.
$f_loc  = isset( $_GET['loc'] ) ? sanitize_text_field( wp_unslash( $_GET['loc'] ) ) : '';
$f_type = isset( $_GET['tipo'] ) ? sanitize_text_field( wp_unslash( $_GET['tipo'] ) ) : '';
$f_beds = isset( $_GET['beds'] ) ? absint( $_GET['beds'] ) : 0;
$f_max  = isset( $_GET['max'] ) ? absint( $_GET['max'] ) : 0;
$f_sort = isset( $_GET['sort'] ) ? sanitize_text_field( wp_unslash( $_GET['sort'] ) ) : 'date';

$tax_query = array( 'relation' => 'AND' );
if ( $f_loc ) {
	$tax_query[] = array(
		'taxonomy' => 'property-location',
		'field'    => 'slug',
		'terms'    => $f_loc,
	);
}
if ( $f_type ) {
	$tax_query[] = array(
		'taxonomy' => 'property-type',
		'field'    => 'slug',
		'terms'    => $f_type,
	);
}

$meta_query = array();
if ( $f_beds ) {
	$meta_query[] = array(
		'key'     => 'REAL_HOMES_property_bedrooms',
		'value'   => $f_beds,
		'compare' => '>=',
		'type'    => 'NUMERIC',
	);
}
if ( $f_max ) {
	$meta_query[] = array(
		'key'     => 'REAL_HOMES_property_price',
		'value'   => $f_max,
		'compare' => '<=',
		'type'    => 'NUMERIC',
	);
}

$orderby = 'date';
$order   = 'DESC';
if ( 'price-asc' === $f_sort ) {
	$orderby = 'meta_value_num';
	$meta_query[] = array( 'key' => 'REAL_HOMES_property_price', 'type' => 'NUMERIC' );
	$order   = 'ASC';
} elseif ( 'price-desc' === $f_sort ) {
	$orderby = 'meta_value_num';
	$meta_query[] = array( 'key' => 'REAL_HOMES_property_price', 'type' => 'NUMERIC' );
	$order   = 'DESC';
}

$paged = max( 1, get_query_var( 'paged' ) );
$args  = array(
	'post_type'      => 'property',
	'posts_per_page' => 9,
	'paged'          => $paged,
	'post_status'    => 'publish',
	'orderby'        => $orderby,
	'order'          => $order,
);
if ( ! empty( $tax_query ) && count( $tax_query ) > 1 ) { $args['tax_query'] = $tax_query; }
if ( ! empty( $meta_query ) ) { $args['meta_query'] = $meta_query; }

$the_query = new WP_Query( $args );

// Location + type options for filters.
$locations = get_terms( array( 'taxonomy' => 'property-location', 'hide_empty' => true ) );
$types     = get_terms( array( 'taxonomy' => 'property-type', 'hide_empty' => true ) );

function whs_filter_url( $archive_url, $key, $value ) {
	$params = $_GET;
	$params = array_map( 'sanitize_text_field', $params );
	if ( $value ) {
		$params[ $key ] = $value;
	} else {
		unset( $params[ $key ] );
	}
	unset( $params['paged'] );
	return add_query_arg( $params, $archive_url );
}
?>

<main id="main-content" class="pt-20">
	<!-- Hero -->
	<section class="relative py-20 lg:py-28 bg-surface-container-low overflow-hidden">
		<div class="max-w-7xl mx-auto px-6 lg:px-12 relative z-10">
			<p class="text-sm font-medium tracking-[0.2em] uppercase text-on-surface/60 mb-4"><?php esc_html_e( 'Propiedades', 'whs-realhomes-child' ); ?></p>
			<h1 class="font-display text-4xl md:text-5xl lg:text-6xl font-medium tracking-tight mb-6">
				<?php esc_html_e( 'Encuentra tu', 'whs-realhomes-child' ); ?> <span class="italic"><?php esc_html_e( 'refugio', 'whs-realhomes-child' ); ?></span>
			</h1>
			<p class="text-on-surface/70 max-w-xl text-lg leading-relaxed">
				<?php esc_html_e( 'Explora nuestra colección curada de propiedades premium en la Costa Blanca. Cada inmueble es una selección personal de World Housing Spain.', 'whs-realhomes-child' ); ?>
			</p>
		</div>
		<div class="absolute top-0 right-0 w-1/2 h-full opacity-20">
			<div class="w-full h-full bg-gradient-to-l from-primary/20 to-transparent"></div>
		</div>
	</section>

	<!-- Filter Bar -->
	<section class="sticky top-20 z-30 bg-surface-container-low border-b border-outline-variant/50 py-4">
		<div class="max-w-7xl mx-auto px-6 lg:px-12">
			<form class="flex flex-wrap items-center gap-4" method="get" action="<?php echo esc_url( $archive_url ); ?>">
				<div class="relative">
					<select name="loc" class="appearance-none bg-surface border border-outline-variant rounded-lg px-4 py-2.5 pr-10 text-sm font-medium focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary cursor-pointer">
						<option value=""><?php esc_html_e( 'Todas las zonas', 'whs-realhomes-child' ); ?></option>
						<?php if ( ! is_wp_error( $locations ) ) : foreach ( $locations as $loc ) : ?>
							<option value="<?php echo esc_attr( $loc->slug ); ?>" <?php selected( $f_loc, $loc->slug ); ?>><?php echo esc_html( $loc->name ); ?></option>
						<?php endforeach; endif; ?>
					</select>
					<span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-on-surface/50 text-[18px] pointer-events-none">expand_more</span>
				</div>

				<div class="relative">
					<select name="tipo" class="appearance-none bg-surface border border-outline-variant rounded-lg px-4 py-2.5 pr-10 text-sm font-medium focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary cursor-pointer">
						<option value=""><?php esc_html_e( 'Todos los tipos', 'whs-realhomes-child' ); ?></option>
						<?php if ( ! is_wp_error( $types ) ) : foreach ( $types as $type ) : ?>
							<option value="<?php echo esc_attr( $type->slug ); ?>" <?php selected( $f_type, $type->slug ); ?>><?php echo esc_html( $type->name ); ?></option>
						<?php endforeach; endif; ?>
					</select>
					<span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-on-surface/50 text-[18px] pointer-events-none">expand_more</span>
				</div>

				<div class="relative">
					<select name="beds" class="appearance-none bg-surface border border-outline-variant rounded-lg px-4 py-2.5 pr-10 text-sm font-medium focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary cursor-pointer">
						<option value=""><?php esc_html_e( 'Cualquier nº de habs.', 'whs-realhomes-child' ); ?></option>
						<?php for ( $b = 1; $b <= 7; $b++ ) : ?>
							<option value="<?php echo esc_attr( $b ); ?>" <?php selected( $f_beds, $b ); ?>><?php echo esc_html( $b ); ?>+</option>
						<?php endfor; ?>
					</select>
					<span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-on-surface/50 text-[18px] pointer-events-none">expand_more</span>
				</div>

				<div class="relative">
					<select name="max" class="appearance-none bg-surface border border-outline-variant rounded-lg px-4 py-2.5 pr-10 text-sm font-medium focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary cursor-pointer">
						<option value=""><?php esc_html_e( 'Precio máximo', 'whs-realhomes-child' ); ?></option>
						<option value="300000" <?php selected( $f_max, 300000 ); ?>>300.000 €</option>
						<option value="500000" <?php selected( $f_max, 500000 ); ?>>500.000 €</option>
						<option value="1000000" <?php selected( $f_max, 1000000 ); ?>>1.000.000 €</option>
						<option value="2000000" <?php selected( $f_max, 2000000 ); ?>>2.000.000 €</option>
						<option value="5000000" <?php selected( $f_max, 5000000 ); ?>>5.000.000 €</option>
					</select>
					<span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-on-surface/50 text-[18px] pointer-events-none">expand_more</span>
				</div>

				<div class="relative">
					<select name="sort" class="appearance-none bg-surface border border-outline-variant rounded-lg px-4 py-2.5 pr-10 text-sm font-medium focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary cursor-pointer">
						<option value="date" <?php selected( $f_sort, 'date' ); ?>><?php esc_html_e( 'Más recientes', 'whs-realhomes-child' ); ?></option>
						<option value="price-asc" <?php selected( $f_sort, 'price-asc' ); ?>><?php esc_html_e( 'Precio: menor a mayor', 'whs-realhomes-child' ); ?></option>
						<option value="price-desc" <?php selected( $f_sort, 'price-desc' ); ?>><?php esc_html_e( 'Precio: mayor a menor', 'whs-realhomes-child' ); ?></option>
					</select>
					<span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-on-surface/50 text-[18px] pointer-events-none">expand_more</span>
				</div>

				<button type="submit" class="flex items-center gap-2 px-5 py-2.5 text-sm font-medium bg-primary text-on-primary rounded-lg hover:bg-primary/90 transition-colors">
					<span class="material-symbols-outlined text-[18px]">search</span>
					<?php esc_html_e( 'Filtrar', 'whs-realhomes-child' ); ?>
				</button>

				<div class="ml-auto text-sm text-on-surface/60">
					<span class="font-medium text-on-surface"><?php echo esc_html( $the_query->found_posts ); ?></span>
					<?php esc_html_e( 'propiedades', 'whs-realhomes-child' ); ?>
				</div>
			</form>
		</div>
	</section>

	<!-- Property Grid -->
	<section class="py-20 lg:py-28 bg-surface-container-low">
		<div class="max-w-7xl mx-auto px-6 lg:px-12">
			<?php if ( $the_query->have_posts() ) : ?>
				<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
					<?php
					$i = 0;
					while ( $the_query->have_posts() ) :
						$the_query->the_post();
						$img    = get_the_post_thumbnail_url( get_the_ID(), 'large' );
						$img    = $img ? $img : 'https://images.pexels.com/photos/1396122/pexels-photo-1396122.jpeg?auto=compress&cs=tinysrgb&w=800';
						$loc    = whs_get_property_location();
						$type   = whs_get_property_type();
						$price  = whs_get_property_price();
						$beds   = whs_get_property_beds();
						$baths  = whs_get_property_baths();
						$size   = whs_get_property_size();
						$status = whs_get_property_status();
						$featured = ( 0 === $i && ! $f_loc && ! $f_type && ! $f_beds && ! $f_max );
						?>
						<a href="<?php the_permalink(); ?>" class="group <?php echo $featured ? 'lg:col-span-2 lg:row-span-2' : ''; ?> bg-surface-container-low rounded-xl overflow-hidden shadow-elevation-1 hover:shadow-elevation-2 transition-all duration-300 relative">
							<div class="relative <?php echo $featured ? 'aspect-[16/10] lg:aspect-auto lg:h-full' : 'aspect-[4/3]'; ?> overflow-hidden">
								<img src="<?php echo esc_url( $img ); ?>" alt="<?php the_title_attribute(); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
								<div class="absolute inset-0 <?php echo $featured ? 'bg-gradient-to-t from-surface/90 via-surface/20 to-transparent' : ''; ?>"></div>
								<?php if ( $featured && $status ) : ?>
									<div class="absolute top-4 left-4 flex gap-2">
										<span class="inline-block px-3 py-1.5 text-xs font-semibold tracking-wider uppercase bg-primary text-on-primary rounded-full"><?php echo esc_html( $status ); ?></span>
									</div>
								<?php elseif ( $type ) : ?>
									<div class="absolute top-4 left-4">
										<span class="inline-block px-3 py-1.5 text-xs font-medium tracking-wide uppercase bg-primary text-on-primary rounded-full"><?php echo esc_html( $type ); ?></span>
									</div>
								<?php endif; ?>
								<div class="absolute bottom-0 left-0 right-0 p-6 <?php echo $featured ? 'lg:p-8' : ''; ?>">
									<div class="flex items-center gap-2 mb-2">
										<span class="material-symbols-outlined text-[16px] text-primary">location_on</span>
										<p class="text-sm text-on-surface/70"><?php echo esc_html( $loc ? $loc : whs_get_property_address() ); ?></p>
									</div>
									<h3 class="font-display <?php echo $featured ? 'text-2xl lg:text-3xl' : 'text-xl'; ?> font-medium mb-3 group-hover:text-primary transition-colors duration-300"><?php the_title(); ?></h3>
									<p class="text-sm text-on-surface/60 mb-4 flex flex-wrap gap-x-4 gap-y-1">
										<?php if ( $beds ) : ?><span class="flex items-center gap-1.5"><span class="material-symbols-outlined text-[14px]">bed</span> <?php echo esc_html( $beds ); ?> <?php esc_html_e( 'Hab', 'whs-realhomes-child' ); ?></span><?php endif; ?>
										<?php if ( $baths ) : ?><span class="flex items-center gap-1.5"><span class="material-symbols-outlined text-[14px]">bathtub</span> <?php echo esc_html( $baths ); ?> <?php esc_html_e( 'Baños', 'whs-realhomes-child' ); ?></span><?php endif; ?>
										<?php if ( $size ) : ?><span class="flex items-center gap-1.5"><span class="material-symbols-outlined text-[14px]">square_foot</span> <?php echo esc_html( $size ); ?> m²</span><?php endif; ?>
									</p>
									<div class="flex items-end justify-between">
										<p class="font-display <?php echo $featured ? 'text-3xl' : 'text-2xl'; ?> font-medium"><?php echo esc_html( $price ); ?></p>
										<span class="text-sm text-primary font-medium flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
											<?php esc_html_e( 'Ver detalles', 'whs-realhomes-child' ); ?>
											<span class="material-symbols-outlined text-[18px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
										</span>
									</div>
								</div>
							</div>
						</a>
						<?php
						$i++;
					endwhile;
					wp_reset_postdata();
					?>
				</div>

				<?php if ( $the_query->max_num_pages > 1 ) : ?>
					<nav class="mt-16 flex justify-center" aria-label="<?php esc_attr_e( 'Pagination', 'whs-realhomes-child' ); ?>">
						<div class="flex items-center gap-2">
							<?php
							echo paginate_links( array(
								'total'     => $the_query->max_num_pages,
								'current'   => $paged,
								'prev_text' => '<span class="material-symbols-outlined text-[18px]">chevron_left</span>',
								'next_text' => '<span class="material-symbols-outlined text-[18px]">chevron_right</span>',
								'type'      => 'list',
								'before_page_number' => '<span class="px-3 py-2">',
								'after_page_number'  => '</span>',
							) );
							?>
						</div>
					</nav>
				<?php endif; ?>

			<?php else : ?>
				<div class="text-center py-20">
					<span class="material-symbols-outlined text-[48px] text-on-surface/30 mb-4">search_off</span>
					<h2 class="font-display text-2xl font-medium mb-3"><?php esc_html_e( 'No se encontraron propiedades', 'whs-realhomes-child' ); ?></h2>
					<p class="text-on-surface/60 mb-8"><?php esc_html_e( 'Prueba a ajustar los filtros o contacta con nosotros.', 'whs-realhomes-child' ); ?></p>
					<a href="<?php echo esc_url( $archive_url ); ?>" class="inline-block px-6 py-3 bg-primary text-on-primary font-medium rounded-lg hover:bg-primary/90 transition-colors">
						<?php esc_html_e( 'Ver todas las propiedades', 'whs-realhomes-child' ); ?>
					</a>
				</div>
			<?php endif; ?>
		</div>
	</section>
</main>

<?php get_footer(); ?>
