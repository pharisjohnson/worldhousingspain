<?php
/**
 * Footer template — 4-column with real contact info + floating WhatsApp.
 */
?>
</main>

<!-- Footer -->
<footer class="py-16 bg-surface-container-low border-t border-outline-variant/50">
	<div class="max-w-7xl mx-auto px-6 lg:px-12">
		<div class="grid md:grid-cols-2 lg:grid-cols-4 gap-12 mb-12">
			<div>
				<img src="<?php echo esc_url( whs_get_logo_url() ); ?>" alt="<?php bloginfo( 'name' ); ?>" class="h-10 w-auto brightness-0 mb-6">
				<p class="text-on-surface/60 text-sm leading-relaxed">
					<?php esc_html_e( 'Inmobiliaria de lujo en la Costa Blanca. Seleccionamos propiedades excepcionales desde 2005.', 'whs-realhomes-child' ); ?>
				</p>
				<p class="text-on-surface/50 text-xs mt-4"><?php echo esc_html( whs_get_phone_primary() ); ?> · <?php echo esc_html( whs_get_phone_secondary() ); ?></p>
				<p class="text-on-surface/50 text-xs"><?php echo esc_html( whs_get_email() ); ?></p>
			</div>
			<div>
				<h4 class="font-medium mb-4"><?php esc_html_e( 'Propiedades', 'whs-realhomes-child' ); ?></h4>
				<ul class="space-y-3 text-sm text-on-surface/60">
					<li><a href="<?php echo esc_url( get_post_type_archive_link( 'property' ) ); ?>" class="hover:text-primary transition-colors"><?php esc_html_e( 'Comprar', 'whs-realhomes-child' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/vender/' ) ); ?>" class="hover:text-primary transition-colors"><?php esc_html_e( 'Vender', 'whs-realhomes-child' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/coleccion-de-lujo/' ) ); ?>" class="hover:text-primary transition-colors"><?php esc_html_e( 'Lujo', 'whs-realhomes-child' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/nuevos-desarrollos/' ) ); ?>" class="hover:text-primary transition-colors"><?php esc_html_e( 'Nuevos Desarrollos', 'whs-realhomes-child' ); ?></a></li>
				</ul>
			</div>
			<div>
				<h4 class="font-medium mb-4"><?php esc_html_e( 'Empresa', 'whs-realhomes-child' ); ?></h4>
				<ul class="space-y-3 text-sm text-on-surface/60">
					<li><a href="<?php echo esc_url( home_url( '/nosotros/' ) ); ?>" class="hover:text-primary transition-colors"><?php esc_html_e( 'Sobre Nosotros', 'whs-realhomes-child' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/zonas/' ) ); ?>" class="hover:text-primary transition-colors"><?php esc_html_e( 'Zonas', 'whs-realhomes-child' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/contacto/' ) ); ?>" class="hover:text-primary transition-colors"><?php esc_html_e( 'Contacto', 'whs-realhomes-child' ); ?></a></li>
				</ul>
			</div>
			<div>
				<h4 class="font-medium mb-4"><?php esc_html_e( 'Legal', 'whs-realhomes-child' ); ?></h4>
				<ul class="space-y-3 text-sm text-on-surface/60">
					<li><a href="<?php echo esc_url( home_url( '/politica-de-privacidad/' ) ); ?>" class="hover:text-primary transition-colors"><?php esc_html_e( 'Política de Privacidad', 'whs-realhomes-child' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/politica-de-cookies/' ) ); ?>" class="hover:text-primary transition-colors"><?php esc_html_e( 'Política de Cookies', 'whs-realhomes-child' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/aviso-legal/' ) ); ?>" class="hover:text-primary transition-colors"><?php esc_html_e( 'Aviso Legal', 'whs-realhomes-child' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/terminos-del-servicio/' ) ); ?>" class="hover:text-primary transition-colors"><?php esc_html_e( 'Términos del Servicio', 'whs-realhomes-child' ); ?></a></li>
				</ul>
			</div>
		</div>
		<div class="pt-8 border-t border-outline-variant/50 flex flex-col md:flex-row justify-between items-center gap-4">
			<p class="text-sm text-on-surface/50">&copy; <?php echo esc_html( date_i18n( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'Todos los derechos reservados.', 'whs-realhomes-child' ); ?></p>
			<div class="flex items-center gap-6">
				<a href="https://instagram.com/worldhousingspain" class="text-on-surface/50 hover:text-primary transition-colors" aria-label="Instagram"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg></a>
				<a href="https://www.tiktok.com/@worldhousing.spain" target="_blank" rel="noopener noreferrer" class="text-on-surface/50 hover:text-primary transition-colors" aria-label="TikTok"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/></svg></a>
				<a href="https://www.facebook.com/WorldHousingSpain" target="_blank" rel="noopener noreferrer" class="text-on-surface/50 hover:text-primary transition-colors" aria-label="Facebook"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg></a>
				<a href="https://www.linkedin.com/company/world-housing-spain-3a1176385" target="_blank" rel="noopener noreferrer" class="text-on-surface/50 hover:text-primary transition-colors" aria-label="LinkedIn"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg></a>
			</div>
		</div>
	</div>
</footer>

<!-- Floating WhatsApp Button -->
<a href="https://wa.me/<?php echo esc_attr( whs_get_whatsapp() ); ?>" target="_blank" rel="noopener noreferrer" class="fixed bottom-6 right-6 z-50 flex items-center justify-center w-14 h-14 bg-[#25D366] text-white rounded-full shadow-elevation-3 hover:scale-110 transition-transform duration-300" aria-label="<?php esc_attr_e( 'Contáctanos por WhatsApp', 'whs-realhomes-child' ); ?>">
	<svg class="w-7 h-7" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.513 2.262 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.739-1.458L0 24zm6.59-4.846c1.6.95 3.188 1.449 4.825 1.451 5.436 0 9.86-4.37 9.864-9.799.002-2.63-1.013-5.101-2.859-6.953C16.578 1.999 14.118.99 11.998.99c-5.441 0-9.866 4.372-9.87 9.802 0 1.714.473 3.391 1.369 4.869L2.512 21.99l6.135-1.836zM18.254 14.91c-.344-.173-2.035-1.004-2.348-1.118-.314-.115-.543-.173-.77.173-.228.347-.88 1.118-1.079 1.35-.198.232-.397.26-.74.088-.344-.173-1.45-.535-2.762-1.706-1.02-1.018-1.708-2.276-1.908-2.623-.198-.347-.021-.534.152-.706.156-.155.344-.36.516-.54.172-.18.229-.304.344-.508.115-.203.057-.383-.028-.556-.086-.173-.771-1.854-1.056-2.057-.278-.2-.56-.172-.77-.162-.198.009-.427.013-.656.013-.23 0-.602.087-.917.43-.314.343-1.199 1.15-1.199 2.802 0 1.652 1.2 3.25 1.369 3.48.17.23 2.362 3.633 5.722 5.093.801.348 1.424.555 1.912.712.805.257 1.537.221 2.115.141.644-.089 2.035-.83 2.319-1.63.284-.8 2.84-3.525.17-1.15z"/></svg>
</a>

<?php wp_footer(); ?>
</body>
</html>