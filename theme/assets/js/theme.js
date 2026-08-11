/**
 * WHS child theme — design system interactions.
 */
(function () {
	'use strict';

	var header = document.getElementById('site-header');
	var openBtn = document.getElementById('open-mobile-nav');
	var closeBtn = document.getElementById('close-mobile-nav');
	var mobileNav = document.getElementById('mobile-nav');

	// Sticky header shadow on scroll.
	function onScroll() {
		if (header && window.scrollY > 10) {
			header.classList.add('shadow-elevation-1');
		} else if (header) {
			header.classList.remove('shadow-elevation-1');
		}
	}
	window.addEventListener('scroll', onScroll, { passive: true });
	onScroll();

	// Mobile nav.
	function openMobile() {
		if (!mobileNav) return;
		mobileNav.classList.remove('hidden');
		mobileNav.classList.add('flex');
		document.body.style.overflow = 'hidden';
		if (openBtn) openBtn.setAttribute('aria-expanded', 'true');
	}
	function closeMobile() {
		if (!mobileNav) return;
		mobileNav.classList.add('hidden');
		mobileNav.classList.remove('flex');
		document.body.style.overflow = '';
		if (openBtn) openBtn.setAttribute('aria-expanded', 'false');
	}
	if (openBtn) openBtn.addEventListener('click', openMobile);
	if (closeBtn) closeBtn.addEventListener('click', closeMobile);

	// Close on Escape.
	document.addEventListener('keydown', function (e) {
		if (e.key === 'Escape') closeMobile();
	});

	// Mobile dropdown accordions.
	var dropdownBtns = document.querySelectorAll('.mobile-dropdown-btn');
	dropdownBtns.forEach(function (btn) {
		btn.addEventListener('click', function () {
			var content = btn.nextElementSibling;
			var expanded = btn.getAttribute('aria-expanded') === 'true';
			btn.setAttribute('aria-expanded', String(!expanded));
			var icon = btn.querySelector('.material-symbols-outlined:last-child');
			if (!expanded) {
				content.classList.remove('hidden');
				content.style.maxHeight = content.scrollHeight + 'px';
				if (icon) icon.style.transform = 'rotate(180deg)';
			} else {
				content.style.maxHeight = '0px';
				if (icon) icon.style.transform = 'rotate(0deg)';
				setTimeout(function () { content.classList.add('hidden'); }, 300);
			}
		});
	});

	// Fade-in on scroll (IntersectionObserver).
	var fadeEls = document.querySelectorAll('.fade-in, .fade-in-stagger > *');
	if ('IntersectionObserver' in window) {
		var observer = new IntersectionObserver(function (entries) {
			entries.forEach(function (entry) {
				if (entry.isIntersecting) {
					entry.target.classList.add('fade-in-visible');
					observer.unobserve(entry.target);
				}
			});
		}, { threshold: 0.12 });
		fadeEls.forEach(function (el) { observer.observe(el); });
	} else {
		fadeEls.forEach(function (el) { el.classList.add('fade-in-visible'); });
	}
})();
