/**
 * Scroll reveal: fades/slides [data-lodd-reveal] elements in as they enter the viewport.
 * Hidden state is CSS-only under html.lodd-js, so content stays visible without JS.
 */
(function () {
	'use strict';

	var items = document.querySelectorAll('[data-lodd-reveal]');
	if (!items.length) {
		return;
	}

	var revealAll = function () {
		items.forEach(function (item) {
			item.classList.add('is-revealed');
		});
	};

	if (!('IntersectionObserver' in window) || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
		revealAll();
		return;
	}

	var observer = new IntersectionObserver(function (entries) {
		entries.forEach(function (entry) {
			if (entry.isIntersecting) {
				entry.target.classList.add('is-revealed');
				observer.unobserve(entry.target);
			}
		});
	}, { rootMargin: '0px 0px -10% 0px', threshold: 0.1 });

	items.forEach(function (item) {
		observer.observe(item);
	});
})();
