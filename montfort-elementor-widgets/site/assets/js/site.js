/**
 * PIONER — site interactions.
 * Vanilla JS, no dependencies. All motion respects prefers-reduced-motion.
 */
(function () {
	'use strict';

	var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var doc = document;

	function $(selector, scope) {
		return (scope || doc).querySelector(selector);
	}

	function $$(selector, scope) {
		return Array.prototype.slice.call((scope || doc).querySelectorAll(selector));
	}

	/* ------------------------------------------------------------------
	 * Header state + scroll progress
	 * ------------------------------------------------------------------ */
	var header = $('[data-header]');
	var progress = $('[data-progress]');
	var statusScroll = $('[data-status-scroll]');

	function onScroll() {
		var y = window.pageYOffset || doc.documentElement.scrollTop;
		if (header) {
			header.classList.toggle('is-stuck', y > 24);
		}

		var height = doc.documentElement.scrollHeight - window.innerHeight;
		var pct = height > 0 ? Math.min(100, Math.round((y / height) * 100)) : 0;

		if (progress) {
			progress.style.width = pct + '%';
		}
		if (statusScroll) {
			statusScroll.textContent = ('00' + pct).slice(-3);
		}
	}

	window.addEventListener('scroll', onScroll, { passive: true });
	onScroll();

	/* ------------------------------------------------------------------
	 * Mobile drawer
	 * ------------------------------------------------------------------ */
	var drawer = $('[data-drawer]');
	var menuOpen = $('[data-menu-open]');
	var menuClose = $('[data-menu-close]');
	var lastFocus = null;

	function setDrawer(open) {
		if (!drawer || !menuOpen) {
			return;
		}
		drawer.hidden = !open;
		menuOpen.setAttribute('aria-expanded', open ? 'true' : 'false');
		doc.body.style.overflow = open ? 'hidden' : '';

		if (open) {
			lastFocus = doc.activeElement;
			var first = $('button, a', drawer);
			if (first) {
				first.focus();
			}
		} else if (lastFocus) {
			lastFocus.focus();
		}
	}

	if (menuOpen) {
		menuOpen.addEventListener('click', function () {
			setDrawer(true);
		});
	}
	if (menuClose) {
		menuClose.addEventListener('click', function () {
			setDrawer(false);
		});
	}

	$$('[data-accordion]').forEach(function (button) {
		button.addEventListener('click', function () {
			var panel = button.nextElementSibling;
			var open = button.getAttribute('aria-expanded') === 'true';
			button.setAttribute('aria-expanded', open ? 'false' : 'true');
			if (panel) {
				panel.hidden = open;
			}
		});
	});

	/* ------------------------------------------------------------------
	 * Search overlay
	 * ------------------------------------------------------------------ */
	var search = $('[data-search]');
	var searchOpen = $('[data-search-open]');
	var searchClose = $('[data-search-close]');

	function setSearch(open) {
		if (!search) {
			return;
		}
		search.hidden = !open;
		doc.body.style.overflow = open ? 'hidden' : '';
		if (open) {
			var input = $('#mt-search-input');
			if (input) {
				input.focus();
			}
		}
	}

	if (searchOpen) {
		searchOpen.addEventListener('click', function () {
			setSearch(true);
		});
	}
	if (searchClose) {
		searchClose.addEventListener('click', function () {
			setSearch(false);
		});
	}

	doc.addEventListener('keydown', function (event) {
		if (event.key !== 'Escape') {
			return;
		}
		if (search && !search.hidden) {
			setSearch(false);
		}
		if (drawer && !drawer.hidden) {
			setDrawer(false);
		}
	});

	/* ------------------------------------------------------------------
	 * Product rail controls
	 * ------------------------------------------------------------------ */
	$$('[data-rail]').forEach(function (rail) {
		var wrap = rail.closest('.mt-rail-wrap');
		if (!wrap) {
			return;
		}
		var prev = $('[data-rail-prev]', wrap);
		var next = $('[data-rail-next]', wrap);
		// Right-to-left layouts scroll the other way, so the buttons follow the text direction.
		var rtl = 'rtl' === document.documentElement.getAttribute('dir') ? -1 : 1;

		function step() {
			var card = rail.firstElementChild;
			return card ? card.getBoundingClientRect().width + 24 : 320;
		}

		if (prev) {
			prev.addEventListener('click', function () {
				rail.scrollBy({ left: -step() * rtl, behavior: reduceMotion ? 'auto' : 'smooth' });
			});
		}
		if (next) {
			next.addEventListener('click', function () {
				rail.scrollBy({ left: step() * rtl, behavior: reduceMotion ? 'auto' : 'smooth' });
			});
		}

		// Keyboard support when the rail itself has focus.
		rail.setAttribute('tabindex', '0');
		rail.addEventListener('keydown', function (event) {
			if (event.key === 'ArrowRight') {
				event.preventDefault();
				rail.scrollBy({ left: step(), behavior: 'smooth' });
			}
			if (event.key === 'ArrowLeft') {
				event.preventDefault();
				rail.scrollBy({ left: -step(), behavior: 'smooth' });
			}
		});
	});

	/* ------------------------------------------------------------------
	 * Reveal on scroll
	 * ------------------------------------------------------------------ */
	var reveals = $$('.reveal');

	if ('IntersectionObserver' in window && !reduceMotion) {
		var revealObserver = new IntersectionObserver(
			function (entries) {
				entries.forEach(function (entry) {
					if (entry.isIntersecting) {
						entry.target.classList.add('is-visible');
						revealObserver.unobserve(entry.target);
					}
				});
			},
			{ rootMargin: '0px 0px -8% 0px', threshold: 0.08 }
		);
		reveals.forEach(function (el) {
			revealObserver.observe(el);
		});
	} else {
		reveals.forEach(function (el) {
			el.classList.add('is-visible');
		});
	}

	/* ------------------------------------------------------------------
	 * Count-up statistics
	 * ------------------------------------------------------------------ */
	function animateCount(el) {
		var target = parseInt(el.getAttribute('data-count'), 10);
		if (isNaN(target)) {
			return;
		}
		if (reduceMotion) {
			el.textContent = String(target);
			return;
		}

		var duration = 1400;
		var start = null;

		function frame(timestamp) {
			if (!start) {
				start = timestamp;
			}
			var progressValue = Math.min((timestamp - start) / duration, 1);
			var eased = 1 - Math.pow(1 - progressValue, 3);
			el.textContent = String(Math.round(target * eased));
			if (progressValue < 1) {
				window.requestAnimationFrame(frame);
			}
		}

		window.requestAnimationFrame(frame);
	}

	var counters = $$('.mt-count');
	if ('IntersectionObserver' in window) {
		var countObserver = new IntersectionObserver(
			function (entries) {
				entries.forEach(function (entry) {
					if (entry.isIntersecting) {
						animateCount(entry.target);
						countObserver.unobserve(entry.target);
					}
				});
			},
			{ threshold: 0.4 }
		);
		counters.forEach(function (el) {
			countObserver.observe(el);
		});
	}

	/* ------------------------------------------------------------------
	 * Digital twin scrub
	 * ------------------------------------------------------------------ */
	$$('[data-scrub]').forEach(function (scrub) {
		var input = $('[data-scrub-input]', scrub);
		var overlay = $('[data-scrub-overlay]', scrub);
		if (!input || !overlay) {
			return;
		}

		function apply() {
			overlay.style.setProperty('--reveal', input.value + '%');
		}

		input.addEventListener('input', apply);
		apply();
	});

	/* ------------------------------------------------------------------
	 * Status rail section label
	 * ------------------------------------------------------------------ */
	var sections = $$('[data-section]');
	var sectionLabel = $('[data-status-section]');

	if (sections.length && sectionLabel && 'IntersectionObserver' in window) {
		var sectionObserver = new IntersectionObserver(
			function (entries) {
				entries.forEach(function (entry) {
					if (entry.isIntersecting) {
						var index = sections.indexOf(entry.target) + 1;
						var label = entry.target.getAttribute('data-section');
						sectionLabel.textContent =
							'بخش ' + ('0' + index).slice(-2) + ' — ' + label;
					}
				});
			},
			{ rootMargin: '-45% 0px -45% 0px' }
		);
		sections.forEach(function (section) {
			sectionObserver.observe(section);
		});
	}

	/* ------------------------------------------------------------------
	 * Smooth in-page anchors with header offset
	 * ------------------------------------------------------------------ */
	$$('a[href^="#"]').forEach(function (link) {
		link.addEventListener('click', function (event) {
			var id = link.getAttribute('href');
			if (!id || id === '#') {
				return;
			}
			var target = doc.getElementById(id.slice(1));
			if (!target) {
				return;
			}
			event.preventDefault();
			var top = target.getBoundingClientRect().top + window.pageYOffset - 96;
			window.scrollTo({ top: top, behavior: reduceMotion ? 'auto' : 'smooth' });
		});
	});
})();
