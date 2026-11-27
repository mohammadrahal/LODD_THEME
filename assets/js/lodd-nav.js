/**
 * Mobile nav toggle (replaces Bootstrap collapse).
 */
(function () {
	'use strict';

	var toggle = document.querySelector('[data-lodd-nav-toggle]');
	var panel = document.getElementById('loddMainNav');

	if (!toggle || !panel) {
		return;
	}

	var mq = window.matchMedia('(min-width: 1024px)');

	var setOpen = function (open) {
		panel.classList.toggle('is-open', open);
		panel.hidden = mq.matches ? false : !open;
		toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
		document.body.classList.toggle('lodd-nav-open', !mq.matches && open);
	};

	setOpen(mq.matches);

	toggle.addEventListener('click', function () {
		setOpen(!panel.classList.contains('is-open'));
	});

	mq.addEventListener('change', function (event) {
		setOpen(event.matches ? true : false);
	});
})();
