/**
 * Home: technologies accordion + sectors slider (buttons, drag, keyboard; RTL-aware).
 */
(function () {
	'use strict';

	/* ---------- Technologies accordion ---------- */
	var tech = document.querySelector('[data-lodd-tech]');
	if (tech) {
		var panels = Array.prototype.slice.call(tech.querySelectorAll('[data-lodd-tech-panel]'));

		var activate = function (panel) {
			panels.forEach(function (other) {
				var isActive = other === panel;
				var toggle = other.querySelector('[data-lodd-tech-toggle]');
				var content = other.querySelector('.lodd-tech__content');
				other.classList.toggle('is-active', isActive);
				if (toggle) {
					toggle.setAttribute('aria-expanded', isActive ? 'true' : 'false');
				}
				if (content) {
					content.hidden = !isActive;
				}
			});
		};

		panels.forEach(function (panel, index) {
			var toggle = panel.querySelector('[data-lodd-tech-toggle]');
			if (!toggle) {
				return;
			}
			toggle.addEventListener('click', function () {
				activate(panel);
			});
			// Arrow keys move between panel toggles (direction-aware).
			toggle.addEventListener('keydown', function (event) {
				var rtl = document.documentElement.dir === 'rtl';
				var step = 0;
				if (event.key === 'ArrowDown' || event.key === (rtl ? 'ArrowLeft' : 'ArrowRight')) {
					step = 1;
				} else if (event.key === 'ArrowUp' || event.key === (rtl ? 'ArrowRight' : 'ArrowLeft')) {
					step = -1;
				}
				if (!step) {
					return;
				}
				event.preventDefault();
				var target = panels[(index + step + panels.length) % panels.length];
				var targetToggle = target.querySelector('[data-lodd-tech-toggle]');
				activate(target);
				if (targetToggle) {
					targetToggle.focus();
				}
			});
		});
	}

	/* ---------- Sectors slider ---------- */
	var track = document.querySelector('[data-lodd-sectors-track]');
	var prev = document.querySelector('[data-lodd-sectors-prev]');
	var next = document.querySelector('[data-lodd-sectors-next]');

	if (!track || !prev || !next) {
		return;
	}

	var isRtl = function () {
		return getComputedStyle(track).direction === 'rtl';
	};

	// Distance scrolled from the start edge (positive in both LTR and RTL;
	// RTL scrollLeft runs 0 → negative in all modern browsers).
	var progress = function () {
		return Math.abs(track.scrollLeft);
	};

	var maxScroll = function () {
		return track.scrollWidth - track.clientWidth;
	};

	var stepSize = function () {
		var card = track.querySelector('.lodd-sector-card');
		var gap = parseFloat(getComputedStyle(track).columnGap) || 0;
		return card ? card.offsetWidth + gap : track.clientWidth * 0.8;
	};

	var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	// direction: +1 = forward (towards the end edge), -1 = back.
	var go = function (direction) {
		var delta = direction * stepSize() * (isRtl() ? -1 : 1);
		track.scrollBy({ left: delta, behavior: reduceMotion ? 'auto' : 'smooth' });
	};

	var updateButtons = function () {
		var max = maxScroll();
		prev.disabled = progress() <= 2;
		next.disabled = progress() >= max - 2;
	};

	prev.addEventListener('click', function () {
		go(-1);
	});
	next.addEventListener('click', function () {
		go(1);
	});

	track.addEventListener('scroll', function () {
		window.requestAnimationFrame(updateButtons);
	}, { passive: true });
	window.addEventListener('resize', updateButtons);
	updateButtons();

	// Keyboard: arrow keys follow the visual direction.
	track.addEventListener('keydown', function (event) {
		if (event.key !== 'ArrowLeft' && event.key !== 'ArrowRight') {
			return;
		}
		event.preventDefault();
		var forwardKey = isRtl() ? 'ArrowLeft' : 'ArrowRight';
		go(event.key === forwardKey ? 1 : -1);
	});

	// Mouse drag (touch devices already scroll natively).
	var dragging = false;
	var moved = false;
	var startX = 0;
	var startScroll = 0;

	track.addEventListener('pointerdown', function (event) {
		if (event.pointerType !== 'mouse' || event.button !== 0) {
			return;
		}
		dragging = true;
		moved = false;
		startX = event.clientX;
		startScroll = track.scrollLeft;
	});

	window.addEventListener('pointermove', function (event) {
		if (!dragging) {
			return;
		}
		var dx = event.clientX - startX;
		if (!moved && Math.abs(dx) > 5) {
			moved = true;
			track.classList.add('is-dragging');
		}
		if (moved) {
			track.scrollLeft = startScroll - dx;
		}
	});

	var endDrag = function () {
		if (!dragging) {
			return;
		}
		dragging = false;
		if (!moved) {
			return;
		}
		// Snap to the nearest card once the drag ends.
		var step = stepSize();
		var index = Math.round(progress() / step);
		var target = Math.min(index * step, maxScroll()) * (isRtl() ? -1 : 1);
		track.classList.remove('is-dragging');
		track.scrollTo({ left: target, behavior: reduceMotion ? 'auto' : 'smooth' });
	};

	window.addEventListener('pointerup', endDrag);
	window.addEventListener('pointercancel', endDrag);

	// Swallow the click that ends a drag so card links don't fire.
	track.addEventListener('click', function (event) {
		if (moved) {
			event.preventDefault();
			event.stopPropagation();
			moved = false;
		}
	}, true);
})();
