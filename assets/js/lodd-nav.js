/**
 * Mobile nav: slide-in panel from the left, dimmed backdrop, close on escape/backdrop.
 */
(function () {
	'use strict';

	var toggle = document.querySelector('[data-lodd-nav-toggle]');
	var panel = document.getElementById('loddMainNav');
	var backdrop = document.querySelector('[data-lodd-nav-backdrop]');

	if (!toggle || !panel) {
		return;
	}

	var mq = window.matchMedia('(min-width: 1024px)');

	var setOpen = function (open) {
		var mobile = !mq.matches;
		panel.classList.toggle('is-open', open);
		if (mobile) {
			if (open) {
				panel.removeAttribute('hidden');
			} else {
				panel.setAttribute('hidden', '');
			}
		} else {
			panel.removeAttribute('hidden');
		}
		panel.setAttribute('aria-hidden', mobile && !open ? 'true' : 'false');
		toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
		document.body.classList.toggle('lodd-nav-open', mobile && open);

		if (backdrop) {
			if (mobile && open) {
				backdrop.removeAttribute('hidden');
			} else {
				backdrop.setAttribute('hidden', '');
			}
			backdrop.classList.toggle('is-visible', mobile && open);
		}
	};

	var close = function () {
		setOpen(false);
	};

	setOpen(mq.matches);

	toggle.addEventListener('click', function () {
		setOpen(!panel.classList.contains('is-open'));
	});

	if (backdrop) {
		backdrop.addEventListener('click', close);
	}

	document.addEventListener('keydown', function (event) {
		if (event.key === 'Escape' && panel.classList.contains('is-open') && !mq.matches) {
			close();
			toggle.focus();
		}
	});

	panel.querySelectorAll('a').forEach(function (link) {
		link.addEventListener('click', function () {
			if (!mq.matches) {
				close();
			}
		});
	});

	mq.addEventListener('change', function (event) {
		setOpen(event.matches ? true : false);
	});
})();