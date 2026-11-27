/**
 * Home hero: autoplaying background video with an accessible play/pause toggle.
 * Labels come from PHP (wp_localize_script → loddHeroI18n) so they are translated.
 */
(function () {
	'use strict';

	var toggle = document.querySelector('[data-lodd-hero-toggle]');
	var video = document.getElementById('lodd-hero-video');

	if (!toggle || !video) {
		return;
	}

	var i18n = window.loddHeroI18n || { play: 'Play background video', pause: 'Pause background video' };
	var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

	function setPlaying(playing) {
		toggle.classList.toggle('is-paused', !playing);
		toggle.setAttribute('aria-pressed', playing ? 'true' : 'false');
		toggle.setAttribute('aria-label', playing ? i18n.pause : i18n.play);
	}

	function play() {
		var promise = video.play();
		if (promise && typeof promise.catch === 'function') {
			// Autoplay can be blocked (e.g. low-power mode): show the play state instead.
			promise.catch(function () {
				setPlaying(false);
			});
		}
	}

	toggle.addEventListener('click', function () {
		if (video.paused) {
			play();
		} else {
			video.pause();
		}
	});

	video.addEventListener('play', function () {
		setPlaying(true);
	});

	video.addEventListener('pause', function () {
		setPlaying(false);
	});

	if (reduceMotion.matches) {
		video.removeAttribute('autoplay');
		video.pause();
		setPlaying(false);
	} else {
		play();
		setPlaying(!video.paused);
	}

	// Save CPU/battery: pause while the hero is off-screen, resume when it returns
	// (unless the visitor paused it themselves).
	var userPaused = false;
	toggle.addEventListener('click', function () {
		userPaused = video.paused;
	});

	if ('IntersectionObserver' in window && !reduceMotion.matches) {
		new IntersectionObserver(function (entries) {
			entries.forEach(function (entry) {
				if (entry.isIntersecting && !userPaused) {
					play();
				} else if (!entry.isIntersecting && !video.paused) {
					video.pause();
				}
			});
		}).observe(video);
	}
})();
