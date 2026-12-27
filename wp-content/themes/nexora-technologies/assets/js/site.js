/**
 * Nexora Technologies — global site interactions.
 *
 * Header scroll state, mobile navigation, scroll spy and scroll reveals.
 */
(function () {
	'use strict';

	var header = document.querySelector('[data-nx-header]');
	var toggle = document.querySelector('[data-nx-nav-toggle]');
	var panel = document.querySelector('[data-nx-mobile-nav]');
	var reduceMotion = window.matchMedia
		? window.matchMedia('(prefers-reduced-motion: reduce)')
		: { matches: false };

	function syncHeader() {
		if (!header) {
			return;
		}

		header.classList.toggle('is-scrolled', window.scrollY > 16);
	}

	syncHeader();
	window.addEventListener('scroll', syncHeader, { passive: true });

	function setMenu(open) {
		if (!header || !toggle || !panel) {
			return;
		}

		header.classList.toggle('is-open', open);
		toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
		document.body.style.overflow = open ? 'hidden' : '';
	}

	if (header && toggle && panel) {
		toggle.addEventListener('click', function () {
			setMenu(!header.classList.contains('is-open'));
		});

		panel.addEventListener('click', function (event) {
			var link = event.target.closest ? event.target.closest('a') : null;
			if (link) {
				setMenu(false);
			}
		});

		document.addEventListener('keydown', function (event) {
			if (event.key === 'Escape' && header.classList.contains('is-open')) {
				setMenu(false);
				toggle.focus();
			}
		});

		document.addEventListener('click', function (event) {
			if (!header.classList.contains('is-open')) {
				return;
			}

			if (!header.contains(event.target)) {
				setMenu(false);
			}
		});

		window.addEventListener('resize', function () {
			if (window.innerWidth > 1080) {
				setMenu(false);
			}
		});
	}

	/* ---------- Scroll spy ---------- */

	var navLinks = Array.prototype.slice.call(document.querySelectorAll('[data-nx-nav-link]'));
	var spySections = [];

	navLinks.forEach(function (link) {
		var id = link.getAttribute('data-nx-nav-link');
		var section = id ? document.getElementById(id) : null;

		if (section && spySections.indexOf(section) === -1) {
			spySections.push(section);
		}
	});

	function setActive(id) {
		navLinks.forEach(function (link) {
			link.classList.toggle('is-active', link.getAttribute('data-nx-nav-link') === id);
		});
	}

	if (spySections.length && 'IntersectionObserver' in window) {
		var spyObserver = new IntersectionObserver(
			function (entries) {
				entries.forEach(function (entry) {
					if (entry.isIntersecting) {
						setActive(entry.target.id);
					}
				});
			},
			{ rootMargin: '-42% 0px -52% 0px', threshold: 0 }
		);

		spySections.forEach(function (section) {
			spyObserver.observe(section);
		});

		window.addEventListener(
			'scroll',
			function () {
				if (window.scrollY < 120) {
					setActive('');
				}
			},
			{ passive: true }
		);
	}

	/* ---------- Scroll reveals ---------- */

	var revealItems = Array.prototype.slice.call(document.querySelectorAll('[data-nx-reveal]'));

	revealItems.forEach(function (item) {
		var group = item.parentElement;

		if (!group || !group.hasAttribute('data-nx-stagger')) {
			return;
		}

		if (item.style.getPropertyValue('--nx-reveal-delay')) {
			return;
		}

		var siblings = Array.prototype.slice.call(group.querySelectorAll(':scope > [data-nx-reveal]'));
		var index = Math.max(0, siblings.indexOf(item));

		item.style.setProperty('--nx-reveal-delay', Math.min(index * 70, 420) + 'ms');
	});

	if (!revealItems.length) {
		return;
	}

	if (reduceMotion.matches || !('IntersectionObserver' in window)) {
		revealItems.forEach(function (item) {
			item.classList.add('is-visible');
		});
		return;
	}

	var revealObserver = new IntersectionObserver(
		function (entries, observer) {
			entries.forEach(function (entry) {
				if (entry.isIntersecting) {
					entry.target.classList.add('is-visible');
					observer.unobserve(entry.target);
				}
			});
		},
		{ rootMargin: '0px 0px -8% 0px', threshold: 0.08 }
	);

	revealItems.forEach(function (item) {
		revealObserver.observe(item);
	});
})();
