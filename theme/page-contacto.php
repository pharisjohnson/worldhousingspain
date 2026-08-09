<?php
/**
 * Template Name: Contacto (WHS Design)
 * Slug: contacto
 * Custom contact page matching the WHS design system.
 */
get_header();
?>

<main id="main-content">

  <!-- Hero -->
  <section class="relative h-[70svh] min-h-[480px] flex items-end">
    <div class="absolute inset-0">
      <img src="https://images.pexels.com/photos/2104152/pexels-photo-2104152.jpeg?auto=compress&w=1920&q=80" alt="Villa de lujo en la Costa Blanca" class="w-full h-full object-cover">
      <div class="absolute inset-0 bg-gradient-to-t from-surface via-surface/50 to-surface/10"></div>
    </div>
    <div class="relative z-10 max-w-7xl mx-auto px-6 lg:px-12 w-full pb-16 lg:pb-20">
      <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-8">
        <div class="max-w-xl">
          <p class="text-sm font-medium tracking-[0.2em] uppercase text-on-surface/60 mb-4"><?php esc_html_e( 'Ponte en contacto', 'whs-realhomes-child' ); ?></p>
          <h1 class="font-display text-4xl md:text-5xl lg:text-[3.5rem] leading-[1.1] font-medium tracking-tight mb-5">
            <?php esc_html_e( 'Nos encantar\u00eda', 'whs-realhomes-child' ); ?><br><span class="italic"><?php esc_html_e( 'escucharte', 'whs-realhomes-child' ); ?></span>
          </h1>
          <p class="text-on-surface/70 text-lg leading-relaxed max-w-lg">
            <?php esc_html_e( 'Ya est\u00e9s comprando, vendiendo, alquilando o simplemente explorando, nuestro equipo est\u00e1 listo para ayudarte a dar el siguiente paso.', 'whs-realhomes-child' ); ?>
          </p>
        </div>
        <!-- Quick Contact Cards -->
        <div class="flex gap-3">
          <a href="tel:<?php echo esc_attr( whs_get_phone_primary() ); ?>" class="flex items-center gap-2.5 px-5 py-3 bg-surface/90 backdrop-blur-sm rounded-xl border border-outline-variant/30 hover:border-primary/50 hover:bg-surface transition-all duration-300 group">
            <span class="material-symbols-outlined text-[20px] text-primary">call</span>
            <div class="text-left">
              <p class="text-[10px] uppercase tracking-wider text-on-surface/50"><?php esc_html_e( 'Llamar', 'whs-realhomes-child' ); ?></p>
              <p class="text-sm font-medium text-on-surface group-hover:text-primary transition-colors"><?php echo esc_html( whs_get_phone_primary() ); ?></p>
            </div>
          </a>
          <a href="<?php echo esc_url( 'https://wa.me/' . whs_get_whatsapp() ); ?>" target="_blank" rel="noopener noreferrer" class="flex items-center gap-2.5 px-5 py-3 bg-[#25D366]/10 backdrop-blur-sm rounded-xl border border-[#25D366]/30 hover:border-[#25D366]/60 hover:bg-[#25D366]/15 transition-all duration-300 group">
            <svg class="w-5 h-5 text-[#25D366]" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.513 2.262 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.739-1.458L0 24zm6.59-4.846c1.6.95 3.188 1.449 4.825 1.451 5.436 0 9.86-4.37 9.864-9.799.002-2.63-1.013-5.101-2.859-6.953C16.578 1.999 14.118.99 11.998.99c-5.441 0-9.866 4.372-9.87 9.802 0 1.714.473 3.391 1.369 4.869L2.512 21.99l6.135-1.836zM18.254 14.91c-.344-.173-2.035-1.004-2.348-1.118-.314-.115-.543-.173-.77.173-.228.347-.88 1.118-1.079 1.35-.198.232-.397.26-.74.088-.344-.173-1.45-.535-2.762-1.706-1.02-1.018-1.708-2.276-1.908-2.623-.198-.347-.021-.534.152-.706.156-.155.344-.36.516-.54.172-.18.229-.304.344-.508.115-.203.057-.383-.028-.556-.086-.173-.771-1.854-1.056-2.057-.278-.2-.56-.172-.77-.162-.198.009-.427.013-.656.013-.23 0-.602.087-.917.43-.314.343-1.199 1.15-1.199 2.802 0 1.652 1.2 3.25 1.369 3.48.17.23 2.362 3.633 5.722 5.093.801.348 1.424.555 1.912.712.805.257 1.537.221 2.115.141.644-.089 2.035-.83 2.319-1.63.284-.8 2.84-3.525.17-1.15z"/></svg>
            <div class="text-left">
              <p class="text-[10px] uppercase tracking-wider text-on-surface/50"><?php esc_html_e( 'WhatsApp', 'whs-realhomes-child' ); ?></p>
              <p class="text-sm font-medium text-on-surface group-hover:text-[#25D366] transition-colors"><?php esc_html_e( 'Chatear ahora', 'whs-realhomes-child' ); ?></p>
            </div>
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- Contact Info + Form -->
  <section class="py-20 lg:py-28 bg-surface">
    <div class="max-w-7xl mx-auto px-6 lg:px-12">
      <div class="grid lg:grid-cols-5 gap-12 lg:gap-20">
        <!-- Contact Info -->
        <div class="lg:col-span-2 space-y-10">
          <div>
            <h2 class="font-display text-2xl font-medium mb-6"><?php esc_html_e( 'Informaci\u00f3n de contacto', 'whs-realhomes-child' ); ?></h2>
            <div class="space-y-6">
              <div class="flex items-start gap-4">
                <span class="material-symbols-outlined text-primary flex-shrink-0 mt-0.5">call</span>
                <div>
                  <p class="font-medium text-sm"><?php esc_html_e( 'M\u00f3vil', 'whs-realhomes-child' ); ?></p>
                  <a href="tel:<?php echo esc_attr( whs_get_phone_primary() ); ?>" class="text-sm text-on-surface/70 hover:text-primary transition-colors"><?php echo esc_html( whs_get_phone_primary() ); ?></a>
                </div>
              </div>
              <div class="flex items-start gap-4">
                <span class="material-symbols-outlined text-primary flex-shrink-0 mt-0.5">call</span>
                <div>
                  <p class="font-medium text-sm"><?php esc_html_e( 'Fijo', 'whs-realhomes-child' ); ?></p>
                  <a href="tel:<?php echo esc_attr( whs_get_phone_secondary() ); ?>" class="text-sm text-on-surface/70 hover:text-primary transition-colors"><?php echo esc_html( whs_get_phone_secondary() ); ?></a>
                </div>
              </div>
              <div class="flex items-start gap-4">
                <span class="material-symbols-outlined text-primary flex-shrink-0 mt-0.5">mail</span>
                <div>
                  <p class="font-medium text-sm"><?php esc_html_e( 'Email', 'whs-realhomes-child' ); ?></p>
                  <a href="mailto:<?php echo esc_attr( whs_get_email() ); ?>" class="text-sm text-on-surface/70 hover:text-primary transition-colors"><?php echo esc_html( whs_get_email() ); ?></a>
                </div>
              </div>
              <div class="flex items-start gap-4">
                <span class="material-symbols-outlined text-primary flex-shrink-0 mt-0.5">chat</span>
                <div>
                  <p class="font-medium text-sm"><?php esc_html_e( 'WhatsApp', 'whs-realhomes-child' ); ?></p>
                  <a href="<?php echo esc_url( 'https://wa.me/' . whs_get_whatsapp() ); ?>" target="_blank" rel="noopener noreferrer" class="text-sm text-on-surface/70 hover:text-primary transition-colors"><?php echo esc_html( whs_get_phone_primary() ); ?></a>
                </div>
              </div>
              <div class="flex items-start gap-4">
                <span class="material-symbols-outlined text-primary flex-shrink-0 mt-0.5">location_on</span>
                <div>
                  <p class="font-medium text-sm"><?php esc_html_e( 'Oficina', 'whs-realhomes-child' ); ?></p>
                  <p class="text-sm text-on-surface/70">Calle Cervantes 25 Bajo<br>03130 Santa Pola (Alicante)</p>
                </div>
              </div>
              <div class="flex items-start gap-4">
                <span class="material-symbols-outlined text-primary flex-shrink-0 mt-0.5">schedule</span>
                <div>
                  <p class="font-medium text-sm"><?php esc_html_e( 'Horario de oficina', 'whs-realhomes-child' ); ?></p>
                  <p class="text-sm text-on-surface/70"><?php esc_html_e( 'Lunes a Viernes: 9:00 - 18:00', 'whs-realhomes-child' ); ?></p>
                  <p class="text-sm text-on-surface/70"><?php esc_html_e( 'S\u00e1bado: 10:00 - 14:00', 'whs-realhomes-child' ); ?></p>
                </div>
              </div>
            </div>
          </div>

          <div>
            <h2 class="font-display text-2xl font-medium mb-6"><?php esc_html_e( 'S\u00edguenos', 'whs-realhomes-child' ); ?></h2>
            <div class="flex items-center gap-4">
              <a href="https://instagram.com/worldhousingspain" target="_blank" rel="noopener noreferrer" class="w-12 h-12 rounded-full border border-outline-variant flex items-center justify-center text-on-surface/60 hover:text-primary hover:border-primary transition-colors" aria-label="Instagram">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
              </a>
              <a href="https://www.tiktok.com/@worldhousing.spain" target="_blank" rel="noopener noreferrer" class="w-12 h-12 rounded-full border border-outline-variant flex items-center justify-center text-on-surface/60 hover:text-primary hover:border-primary transition-colors" aria-label="TikTok">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/></svg>
              </a>
              <a href="https://www.facebook.com/WorldHousingSpain" target="_blank" rel="noopener noreferrer" class="w-12 h-12 rounded-full border border-outline-variant flex items-center justify-center text-on-surface/60 hover:text-primary hover:border-primary transition-colors" aria-label="Facebook">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
              </a>
              <a href="https://www.linkedin.com/company/world-housing-spain-3a1176385" target="_blank" rel="noopener noreferrer" class="w-12 h-12 rounded-full border border-outline-variant flex items-center justify-center text-on-surface/60 hover:text-primary hover:border-primary transition-colors" aria-label="LinkedIn">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
              </a>
            </div>
          </div>
        </div>

        <!-- Contact Forms -->
        <div class="lg:col-span-3">
          <!-- Form Tabs -->
          <div class="flex flex-wrap gap-2 mb-8">
            <button class="form-tab active px-4 py-2 text-sm font-medium rounded-lg bg-primary text-on-primary" data-form="sell"><?php esc_html_e( 'Vender propiedad', 'whs-realhomes-child' ); ?></button>
            <button class="form-tab px-4 py-2 text-sm font-medium rounded-lg bg-surface-container text-on-surface hover:bg-surface-container-high" data-form="find"><?php esc_html_e( 'Buscar propiedad', 'whs-realhomes-child' ); ?></button>
            <button class="form-tab px-4 py-2 text-sm font-medium rounded-lg bg-surface-container text-on-surface hover:bg-surface-container-high" data-form="rent"><?php esc_html_e( 'Alquilar', 'whs-realhomes-child' ); ?></button>
            <button class="form-tab px-4 py-2 text-sm font-medium rounded-lg bg-surface-container text-on-surface hover:bg-surface-container-high" data-form="quick"><?php esc_html_e( 'Llamada r\u00e1pida', 'whs-realhomes-child' ); ?></button>
          </div>

          <!-- Form 1: Vender propiedad -->
          <form id="form-sell" class="form-content bg-surface-container-low rounded-xl p-8 lg:p-10 shadow-elevation-1">
            <h2 class="font-display text-2xl font-medium mb-2"><?php esc_html_e( 'Vende tu propiedad', 'whs-realhomes-child' ); ?></h2>
            <p class="text-on-surface/60 text-sm mb-6"><?php esc_html_e( 'Obt\u00e9n una valoraci\u00f3n gratuita y d\u00e9janos ayudarte a vender tu propiedad al mejor precio.', 'whs-realhomes-child' ); ?></p>
            <div class="grid sm:grid-cols-2 gap-6">
              <div>
                <label for="sell-name" class="block text-xs font-medium text-on-surface/60 mb-1.5"><?php esc_html_e( 'Nombre completo', 'whs-realhomes-child' ); ?> <span class="text-primary">*</span></label>
                <input type="text" id="sell-name" required class="w-full bg-surface border border-outline-variant rounded-lg px-4 py-3 text-sm focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary">
              </div>
              <div>
                <label for="sell-email" class="block text-xs font-medium text-on-surface/60 mb-1.5"><?php esc_html_e( 'Email', 'whs-realhomes-child' ); ?> <span class="text-primary">*</span></label>
                <input type="email" id="sell-email" required class="w-full bg-surface border border-outline-variant rounded-lg px-4 py-3 text-sm focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary">
              </div>
              <div>
                <label for="sell-phone" class="block text-xs font-medium text-on-surface/60 mb-1.5"><?php esc_html_e( 'Tel\u00e9fono', 'whs-realhomes-child' ); ?> <span class="text-primary">*</span></label>
                <input type="tel" id="sell-phone" required class="w-full bg-surface border border-outline-variant rounded-lg px-4 py-3 text-sm focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary">
              </div>
              <div>
                <label for="sell-property-type" class="block text-xs font-medium text-on-surface/60 mb-1.5"><?php esc_html_e( 'Tipo de propiedad', 'whs-realhomes-child' ); ?></label>
                <select id="sell-property-type" class="w-full bg-surface border border-outline-variant rounded-lg px-4 py-3 text-sm focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary">
                  <option value="" disabled selected><?php esc_html_e( 'Selecciona tipo', 'whs-realhomes-child' ); ?></option>
                  <option value="villa">Villa</option>
                  <option value="apartment"><?php esc_html_e( 'Apartamento', 'whs-realhomes-child' ); ?></option>
                  <option value="penthouse"><?php esc_html_e( '\u00c1tico', 'whs-realhomes-child' ); ?></option>
                  <option value="townhouse"><?php esc_html_e( 'Adosado', 'whs-realhomes-child' ); ?></option>
                  <option value="finca">Finca</option>
                  <option value="plot"><?php esc_html_e( 'Parcela', 'whs-realhomes-child' ); ?></option>
                  <option value="other"><?php esc_html_e( 'Otro', 'whs-realhomes-child' ); ?></option>
                </select>
              </div>
              <div class="sm:col-span-2">
                <label for="sell-location" class="block text-xs font-medium text-on-surface/60 mb-1.5"><?php esc_html_e( 'Ubicaci\u00f3n de la propiedad', 'whs-realhomes-child' ); ?></label>
                <input type="text" id="sell-location" placeholder="<?php esc_attr_e( 'Ej. Moraira, J\u00e1vea, Altea...', 'whs-realhomes-child' ); ?>" class="w-full bg-surface border border-outline-variant rounded-lg px-4 py-3 text-sm focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary">
              </div>
              <div class="sm:col-span-2">
                <label for="sell-message" class="block text-xs font-medium text-on-surface/60 mb-1.5"><?php esc_html_e( 'Detalles adicionales', 'whs-realhomes-child' ); ?></label>
                <textarea id="sell-message" rows="4" placeholder="<?php esc_attr_e( 'Cu\u00e9ntanos sobre tu propiedad...', 'whs-realhomes-child' ); ?>" class="w-full bg-surface border border-outline-variant rounded-lg px-4 py-3 text-sm focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary resize-y"></textarea>
              </div>
            </div>
            <div class="mt-6">
              <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center gap-3 px-8 py-4 bg-primary text-on-primary text-sm font-medium tracking-wide uppercase rounded-lg hover:bg-[#235a3a] transition-colors shadow-elevation-1">
                <span><?php esc_html_e( 'Solicitar valoraci\u00f3n', 'whs-realhomes-child' ); ?></span>
                <span class="material-symbols-outlined text-[20px]">send</span>
              </button>
            </div>
          </form>

          <!-- Form 2: Buscar propiedad -->
          <form id="form-find" class="form-content bg-surface-container-low rounded-xl p-8 lg:p-10 shadow-elevation-1 hidden">
            <h2 class="font-display text-2xl font-medium mb-2"><?php esc_html_e( 'Encuentra tu propiedad ideal', 'whs-realhomes-child' ); ?></h2>
            <p class="text-on-surface/60 text-sm mb-6"><?php esc_html_e( 'Dinos qu\u00e9 buscas y encontraremos la coincidencia perfecta.', 'whs-realhomes-child' ); ?></p>
            <div class="grid sm:grid-cols-2 gap-6">
              <div>
                <label for="find-name" class="block text-xs font-medium text-on-surface/60 mb-1.5"><?php esc_html_e( 'Nombre completo', 'whs-realhomes-child' ); ?> <span class="text-primary">*</span></label>
                <input type="text" id="find-name" required class="w-full bg-surface border border-outline-variant rounded-lg px-4 py-3 text-sm focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary">
              </div>
              <div>
                <label for="find-email" class="block text-xs font-medium text-on-surface/60 mb-1.5"><?php esc_html_e( 'Email', 'whs-realhomes-child' ); ?> <span class="text-primary">*</span></label>
                <input type="email" id="find-email" required class="w-full bg-surface border border-outline-variant rounded-lg px-4 py-3 text-sm focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary">
              </div>
              <div>
                <label for="find-phone" class="block text-xs font-medium text-on-surface/60 mb-1.5"><?php esc_html_e( 'Tel\u00e9fono', 'whs-realhomes-child' ); ?></label>
                <input type="tel" id="find-phone" class="w-full bg-surface border border-outline-variant rounded-lg px-4 py-3 text-sm focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary">
              </div>
              <div>
                <label for="find-budget" class="block text-xs font-medium text-on-surface/60 mb-1.5"><?php esc_html_e( 'Presupuesto', 'whs-realhomes-child' ); ?></label>
                <select id="find-budget" class="w-full bg-surface border border-outline-variant rounded-lg px-4 py-3 text-sm focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary">
                  <option value="" disabled selected><?php esc_html_e( 'Selecciona rango', 'whs-realhomes-child' ); ?></option>
                  <option value="200-400">200.000 - 400.000 &euro;</option>
                  <option value="400-600">400.000 - 600.000 &euro;</option>
                  <option value="600-800">600.000 - 800.000 &euro;</option>
                  <option value="800-1m">800.000 - 1.000.000 &euro;</option>
                  <option value="1m-2m">1.000.000 - 2.000.000 &euro;</option>
                  <option value="2m+">+2.000.000 &euro;</option>
                </select>
              </div>
              <div>
                <label for="find-type" class="block text-xs font-medium text-on-surface/60 mb-1.5"><?php esc_html_e( 'Tipo de propiedad', 'whs-realhomes-child' ); ?></label>
                <select id="find-type" class="w-full bg-surface border border-outline-variant rounded-lg px-4 py-3 text-sm focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary">
                  <option value="" disabled selected><?php esc_html_e( 'Selecciona tipo', 'whs-realhomes-child' ); ?></option>
                  <option value="villa">Villa</option>
                  <option value="apartment"><?php esc_html_e( 'Apartamento', 'whs-realhomes-child' ); ?></option>
                  <option value="penthouse"><?php esc_html_e( '\u00c1tico', 'whs-realhomes-child' ); ?></option>
                  <option value="townhouse"><?php esc_html_e( 'Adosado', 'whs-realhomes-child' ); ?></option>
                  <option value="finca">Finca</option>
                  <option value="any"><?php esc_html_e( 'Cualquiera', 'whs-realhomes-child' ); ?></option>
                </select>
              </div>
              <div>
                <label for="find-location" class="block text-xs font-medium text-on-surface/60 mb-1.5"><?php esc_html_e( 'Ubicaci\u00f3n preferida', 'whs-realhomes-child' ); ?></label>
                <select id="find-location" class="w-full bg-surface border border-outline-variant rounded-lg px-4 py-3 text-sm focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary">
                  <option value="" disabled selected><?php esc_html_e( 'Selecciona zona', 'whs-realhomes-child' ); ?></option>
                  <option value="moraira">Moraira</option>
                  <option value="javea">J\u00e1vea</option>
                  <option value="altea">Altea</option>
                  <option value="benissa">Benissa</option>
                  <option value="calpe">Calpe</option>
                  <option value="denia">Denia</option>
                  <option value="santa-pola">Santa Pola</option>
                  <option value="other"><?php esc_html_e( 'Otra', 'whs-realhomes-child' ); ?></option>
                </select>
              </div>
              <div class="sm:col-span-2">
                <label for="find-requirements" class="block text-xs font-medium text-on-surface/60 mb-1.5"><?php esc_html_e( 'Tus requisitos', 'whs-realhomes-child' ); ?></label>
                <textarea id="find-requirements" rows="4" placeholder="<?php esc_attr_e( 'Dormitorios, ba\u00f1os, vistas al mar, piscina...', 'whs-realhomes-child' ); ?>" class="w-full bg-surface border border-outline-variant rounded-lg px-4 py-3 text-sm focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary resize-y"></textarea>
              </div>
            </div>
            <div class="mt-6">
              <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center gap-3 px-8 py-4 bg-primary text-on-primary text-sm font-medium tracking-wide uppercase rounded-lg hover:bg-[#235a3a] transition-colors shadow-elevation-1">
                <span><?php esc_html_e( 'Buscar propiedades', 'whs-realhomes-child' ); ?></span>
                <span class="material-symbols-outlined text-[20px]">send</span>
              </button>
            </div>
          </form>

          <!-- Form 3: Alquilar -->
          <form id="form-rent" class="form-content bg-surface-container-low rounded-xl p-8 lg:p-10 shadow-elevation-1 hidden">
            <h2 class="font-display text-2xl font-medium mb-2"><?php esc_html_e( 'Alquila tu propiedad', 'whs-realhomes-child' ); ?></h2>
            <p class="text-on-surface/60 text-sm mb-6"><?php esc_html_e( 'D\u00e9janos gestionar tu propiedad de alquiler vacacional o larga estancia.', 'whs-realhomes-child' ); ?></p>
            <div class="grid sm:grid-cols-2 gap-6">
              <div>
                <label for="rent-name" class="block text-xs font-medium text-on-surface/60 mb-1.5"><?php esc_html_e( 'Nombre completo', 'whs-realhomes-child' ); ?> <span class="text-primary">*</span></label>
                <input type="text" id="rent-name" required class="w-full bg-surface border border-outline-variant rounded-lg px-4 py-3 text-sm focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary">
              </div>
              <div>
                <label for="rent-email" class="block text-xs font-medium text-on-surface/60 mb-1.5"><?php esc_html_e( 'Email', 'whs-realhomes-child' ); ?> <span class="text-primary">*</span></label>
                <input type="email" id="rent-email" required class="w-full bg-surface border border-outline-variant rounded-lg px-4 py-3 text-sm focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary">
              </div>
              <div>
                <label for="rent-phone" class="block text-xs font-medium text-on-surface/60 mb-1.5"><?php esc_html_e( 'Tel\u00e9fono', 'whs-realhomes-child' ); ?> <span class="text-primary">*</span></label>
                <input type="tel" id="rent-phone" required class="w-full bg-surface border border-outline-variant rounded-lg px-4 py-3 text-sm focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary">
              </div>
              <div>
                <label for="rent-type" class="block text-xs font-medium text-on-surface/60 mb-1.5"><?php esc_html_e( 'Tipo de alquiler', 'whs-realhomes-child' ); ?></label>
                <select id="rent-type" class="w-full bg-surface border border-outline-variant rounded-lg px-4 py-3 text-sm focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary">
                  <option value="" disabled selected><?php esc_html_e( 'Selecciona tipo', 'whs-realhomes-child' ); ?></option>
                  <option value="holiday"><?php esc_html_e( 'Alquiler vacacional', 'whs-realhomes-child' ); ?></option>
                  <option value="long-term"><?php esc_html_e( 'Alquiler larga estancia', 'whs-realhomes-child' ); ?></option>
                  <option value="both"><?php esc_html_e( 'Ambos', 'whs-realhomes-child' ); ?></option>
                </select>
              </div>
              <div class="sm:col-span-2">
                <label for="rent-location" class="block text-xs font-medium text-on-surface/60 mb-1.5"><?php esc_html_e( 'Ubicaci\u00f3n de la propiedad', 'whs-realhomes-child' ); ?></label>
                <input type="text" id="rent-location" placeholder="<?php esc_attr_e( 'Ej. Moraira, J\u00e1vea, Altea...', 'whs-realhomes-child' ); ?>" class="w-full bg-surface border border-outline-variant rounded-lg px-4 py-3 text-sm focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary">
              </div>
              <div class="sm:col-span-2">
                <label for="rent-details" class="block text-xs font-medium text-on-surface/60 mb-1.5"><?php esc_html_e( 'Detalles de la propiedad', 'whs-realhomes-child' ); ?></label>
                <textarea id="rent-details" rows="4" placeholder="<?php esc_attr_e( 'Dormitorios, comodidades, disponibilidad...', 'whs-realhomes-child' ); ?>" class="w-full bg-surface border border-outline-variant rounded-lg px-4 py-3 text-sm focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary resize-y"></textarea>
              </div>
            </div>
            <div class="mt-6">
              <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center gap-3 px-8 py-4 bg-primary text-on-primary text-sm font-medium tracking-wide uppercase rounded-lg hover:bg-[#235a3a] transition-colors shadow-elevation-1">
                <span><?php esc_html_e( 'Publicar mi propiedad', 'whs-realhomes-child' ); ?></span>
                <span class="material-symbols-outlined text-[20px]">send</span>
              </button>
            </div>
          </form>

          <!-- Form 4: Llamada rapida -->
          <form id="form-quick" class="form-content bg-surface-container-low rounded-xl p-8 lg:p-10 shadow-elevation-1 hidden">
            <h2 class="font-display text-2xl font-medium mb-2"><?php esc_html_e( 'Solicita una llamada r\u00e1pida', 'whs-realhomes-child' ); ?></h2>
            <p class="text-on-surface/60 text-sm mb-6"><?php esc_html_e( 'Deja tus datos y te llamaremos en menos de 30 minutos durante el horario de oficina.', 'whs-realhomes-child' ); ?></p>
            <div class="grid sm:grid-cols-2 gap-6">
              <div>
                <label for="quick-name" class="block text-xs font-medium text-on-surface/60 mb-1.5"><?php esc_html_e( 'Nombre completo', 'whs-realhomes-child' ); ?> <span class="text-primary">*</span></label>
                <input type="text" id="quick-name" required class="w-full bg-surface border border-outline-variant rounded-lg px-4 py-3 text-sm focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary">
              </div>
              <div>
                <label for="quick-phone" class="block text-xs font-medium text-on-surface/60 mb-1.5"><?php esc_html_e( 'Tel\u00e9fono', 'whs-realhomes-child' ); ?> <span class="text-primary">*</span></label>
                <input type="tel" id="quick-phone" required class="w-full bg-surface border border-outline-variant rounded-lg px-4 py-3 text-sm focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary">
              </div>
              <div>
                <label for="quick-email" class="block text-xs font-medium text-on-surface/60 mb-1.5"><?php esc_html_e( 'Email', 'whs-realhomes-child' ); ?></label>
                <input type="email" id="quick-email" class="w-full bg-surface border border-outline-variant rounded-lg px-4 py-3 text-sm focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary">
              </div>
              <div>
                <label for="quick-subject" class="block text-xs font-medium text-on-surface/60 mb-1.5"><?php esc_html_e( 'Asunto', 'whs-realhomes-child' ); ?> <span class="text-primary">*</span></label>
                <select id="quick-subject" required class="w-full bg-surface border border-outline-variant rounded-lg px-4 py-3 text-sm focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary">
                  <option value="" disabled selected><?php esc_html_e( 'Selecciona asunto', 'whs-realhomes-child' ); ?></option>
                  <option value="buying"><?php esc_html_e( 'Comprar una propiedad', 'whs-realhomes-child' ); ?></option>
                  <option value="selling"><?php esc_html_e( 'Vender una propiedad', 'whs-realhomes-child' ); ?></option>
                  <option value="renting"><?php esc_html_e( 'Alquilar una propiedad', 'whs-realhomes-child' ); ?></option>
                  <option value="valuation"><?php esc_html_e( 'Valoraci\u00f3n de propiedad', 'whs-realhomes-child' ); ?></option>
                  <option value="legal"><?php esc_html_e( 'Asesoramiento legal', 'whs-realhomes-child' ); ?></option>
                  <option value="other"><?php esc_html_e( 'Otro', 'whs-realhomes-child' ); ?></option>
                </select>
              </div>
              <div>
                <label for="quick-time" class="block text-xs font-medium text-on-surface/60 mb-1.5"><?php esc_html_e( 'Mejor hora para llamar', 'whs-realhomes-child' ); ?></label>
                <select id="quick-time" class="w-full bg-surface border border-outline-variant rounded-lg px-4 py-3 text-sm focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary">
                  <option value="" disabled selected><?php esc_html_e( 'Selecciona hora', 'whs-realhomes-child' ); ?></option>
                  <option value="asap"><?php esc_html_e( 'Lo antes posible', 'whs-realhomes-child' ); ?></option>
                  <option value="morning"><?php esc_html_e( 'Ma\u00f1ana (9:00 - 12:00)', 'whs-realhomes-child' ); ?></option>
                  <option value="afternoon"><?php esc_html_e( 'Tarde (12:00 - 18:00)', 'whs-realhomes-child' ); ?></option>
                </select>
              </div>
              <div class="sm:col-span-2">
                <label for="quick-message" class="block text-xs font-medium text-on-surface/60 mb-1.5"><?php esc_html_e( 'Breve mensaje', 'whs-realhomes-child' ); ?></label>
                <textarea id="quick-message" rows="3" placeholder="<?php esc_attr_e( 'C\u00f3mo podemos ayudarte?', 'whs-realhomes-child' ); ?>" class="w-full bg-surface border border-outline-variant rounded-lg px-4 py-3 text-sm focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary resize-y"></textarea>
              </div>
            </div>
            <div class="mt-6">
              <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center gap-3 px-8 py-4 bg-primary text-on-primary text-sm font-medium tracking-wide uppercase rounded-lg hover:bg-[#235a3a] transition-colors shadow-elevation-1">
                <span><?php esc_html_e( 'Solicitar llamada', 'whs-realhomes-child' ); ?></span>
                <span class="material-symbols-outlined text-[20px]">call</span>
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </section>

  <!-- Office Locations -->
  <section class="py-20 lg:py-28 bg-surface-container-low">
    <div class="max-w-7xl mx-auto px-6 lg:px-12">
      <div class="text-center mb-16">
        <p class="text-sm font-medium tracking-[0.2em] uppercase text-on-surface/60 mb-4"><?php esc_html_e( 'Nuestras oficinas', 'whs-realhomes-child' ); ?></p>
        <h2 class="font-display text-3xl lg:text-4xl font-medium tracking-tight">
          <?php esc_html_e( 'Vis\u00edtanos en', 'whs-realhomes-child' ); ?> <span class="italic"><?php esc_html_e( 'persona', 'whs-realhomes-child' ); ?></span>
        </h2>
      </div>
      <div class="grid md:grid-cols-3 gap-8">
        <div class="bg-surface rounded-xl p-8 shadow-elevation-1">
          <span class="material-symbols-outlined text-3xl text-primary mb-4">location_on</span>
          <h3 class="font-display text-xl font-medium mb-2">Moraira <span class="text-sm font-normal text-on-surface/50"><?php esc_html_e( '(Sede central)', 'whs-realhomes-child' ); ?></span></h3>
          <p class="text-sm text-on-surface/60 leading-relaxed mb-4">Calle Mayor 42<br>03724 Moraira, Alicante<br>Espa&ntilde;a</p>
          <a href="tel:+34966146470" class="text-sm text-primary hover:underline">+34 966 14 64 70</a>
        </div>
        <div class="bg-surface rounded-xl p-8 shadow-elevation-1">
          <span class="material-symbols-outlined text-3xl text-primary mb-4">location_on</span>
          <h3 class="font-display text-xl font-medium mb-2">Elche</h3>
          <p class="text-sm text-on-surface/60 leading-relaxed mb-4">Calle Mayor 42<br>03724 Moraira, Alicante<br>Espa&ntilde;a</p>
          <a href="tel:+34966146470" class="text-sm text-primary hover:underline">+34 966 14 64 70</a>
        </div>
        <div class="bg-surface rounded-xl p-8 shadow-elevation-1">
          <span class="material-symbols-outlined text-3xl text-primary mb-4">location_on</span>
          <h3 class="font-display text-xl font-medium mb-2">Santa Pola</h3>
          <p class="text-sm text-on-surface/60 leading-relaxed mb-4">Calle Cervantes 25 Bajo<br>03130 Santa Pola, Alicante<br>Espa&ntilde;a</p>
          <a href="tel:+34966146470" class="text-sm text-primary hover:underline">+34 966 14 64 70</a>
        </div>
      </div>
    </div>
  </section>

  <!-- Map -->
  <section class="py-20 lg:py-28 bg-surface">
    <div class="max-w-7xl mx-auto px-6 lg:px-12">
      <div class="text-center mb-12">
        <p class="text-sm font-medium tracking-[0.2em] uppercase text-on-surface/60 mb-4"><?php esc_html_e( 'Encu\u00e9ntranos', 'whs-realhomes-child' ); ?></p>
        <h2 class="font-display text-3xl lg:text-4xl font-medium tracking-tight">
          <?php esc_html_e( 'Nuestra', 'whs-realhomes-child' ); ?> <span class="italic"><?php esc_html_e( 'ubicaci\u00f3n', 'whs-realhomes-child' ); ?></span>
        </h2>
      </div>
      <div class="aspect-[21/9] bg-surface-container-highest rounded-xl overflow-hidden">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d199292.4013728902!2d-0.0055555555555555!3d38.5!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xd63b0b77e5ebd5b%3A0x62a6b48eea7f0f0!2sAlicante%2C%20Spain!5e0!3m2!1sen!2s!4v1" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="<?php esc_attr_e( 'Mapa de la Costa Blanca', 'whs-realhomes-child' ); ?>"></iframe>
      </div>
    </div>
  </section>

</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
  var formTabs = document.querySelectorAll('.form-tab');
  var formContents = document.querySelectorAll('.form-content');
  formTabs.forEach(function(tab) {
    tab.addEventListener('click', function() {
      var targetForm = tab.getAttribute('data-form');
      formTabs.forEach(function(t) {
        t.classList.remove('active', 'bg-primary', 'text-on-primary');
        t.classList.add('bg-surface-container', 'text-on-surface');
      });
      tab.classList.add('active', 'bg-primary', 'text-on-primary');
      tab.classList.remove('bg-surface-container', 'text-on-surface');
      formContents.forEach(function(form) {
        form.classList.add('hidden');
      });
      var el = document.getElementById('form-' + targetForm);
      if (el) { el.classList.remove('hidden'); }
    });
  });
});
</script>

<?php get_footer(); ?>