/**
 * Nexora Services Carousel — circular service showcase.
 *
 * Adapted from the Circular Testimonials React component for the Nexora
 * Technologies WordPress theme. Exposes window.NexoraServicesCarousel and
 * auto-mounts every [data-nx-services] element on the page.
 */
(function () {
	'use strict';

	var AUTOPLAY_DELAY = 5000;

	function mountCarousel(root) {
		if (!root || root.getAttribute('data-nx-services-ready') === 'true') {
			return null;
		}

		var stage = root.querySelector('[data-nx-services-stage]');
		var images = Array.prototype.slice.call(root.querySelectorAll('[data-nx-service-image]'));
		var panels = Array.prototype.slice.call(root.querySelectorAll('[data-nx-service-panel]'));
		var prevButton = root.querySelector('[data-nx-services-prev]');
		var nextButton = root.querySelector('[data-nx-services-next]');
		var counter = root.querySelector('[data-nx-services-counter]');
		var dots = Array.prototype.slice.call(root.querySelectorAll('[data-nx-services-dot]'));
		var dotHandlers = [];
		var total = images.length;

		if (!stage || !total || panels.length !== total) {
			return null;
		}

		var activeIndex = 0;
		var timer = null;
		var paused = false;
		var pointerInside = false;
		var focusInside = false;
		var inView = true;
		var autoplay = root.getAttribute('data-nx-services-autoplay') !== 'false';
		var reduceMotion = window.matchMedia
			? window.matchMedia('(prefers-reduced-motion: reduce)')
			: null;
		var resizeObserver = null;
		var intersectionObserver = null;

		function formatNumber(value) {
			return value < 9 ? '0' + (value + 1) : String(value + 1);
		}

		function updateGap() {
			var width = stage.getBoundingClientRect().width;

			if (!width) {
				return;
			}

			var gap = Math.max(44, Math.min(96, width * 0.15));
			root.style.setProperty('--nx-services-gap', gap.toFixed(1) + 'px');
		}

		function setImagePosition(index, position) {
			var image = images[index];

			if (!image) {
				return;
			}

			image.classList.remove('is-active', 'is-left', 'is-right', 'is-hidden');
			image.classList.add(position);
			image.setAttribute('aria-hidden', position === 'is-active' ? 'false' : 'true');
		}

		function render(index) {
			activeIndex = ((index % total) + total) % total;

			var leftIndex = (activeIndex - 1 + total) % total;
			var rightIndex = (activeIndex + 1) % total;

			for (var i = 0; i < total; i++) {
				var position = 'is-hidden';

				if (i === activeIndex) {
					position = 'is-active';
				} else if (i === leftIndex) {
					position = 'is-left';
				} else if (i === rightIndex) {
					position = 'is-right';
				}

				setImagePosition(i, position);
			}

			for (var j = 0; j < panels.length; j++) {
				var isActive = j === activeIndex;
				panels[j].classList.toggle('is-active', isActive);
				panels[j].setAttribute('aria-hidden', isActive ? 'false' : 'true');
			}

			if (counter) {
				counter.textContent = formatNumber(activeIndex) + ' / ' + formatNumber(total - 1);
			}

			for (var k = 0; k < dots.length; k++) {
				var isDotActive = k === activeIndex;
				dots[k].classList.toggle('is-active', isDotActive);

				if (isDotActive) {
					dots[k].setAttribute('aria-current', 'true');
				} else {
					dots[k].removeAttribute('aria-current');
				}
			}

			root.setAttribute('data-nx-services-active', String(activeIndex));
		}

		function shouldAutoplay() {
			if (!autoplay || paused || !inView || document.hidden) {
				return false;
			}

			if (reduceMotion && reduceMotion.matches) {
				return false;
			}

			return true;
		}

		function stopTimer() {
			if (timer !== null) {
				window.clearInterval(timer);
				timer = null;
			}
		}

		function startTimer() {
			stopTimer();

			if (!shouldAutoplay()) {
				return;
			}

			timer = window.setInterval(function () {
				render(activeIndex + 1);
			}, AUTOPLAY_DELAY);
		}

		function pauseStateChanged() {
			paused = pointerInside || focusInside;

			if (paused) {
				stopTimer();
			} else {
				startTimer();
			}
		}

		function goTo(index) {
			render(index);
			startTimer();
		}

		function handlePrev() {
			goTo(activeIndex - 1);
		}

		function handleNext() {
			goTo(activeIndex + 1);
		}

		function onPrevClick(event) {
			event.preventDefault();
			handlePrev();
		}

		function onNextClick(event) {
			event.preventDefault();
			handleNext();
		}

		function onKeydown(event) {
			if (event.key === 'ArrowLeft') {
				event.preventDefault();
				handlePrev();
			} else if (event.key === 'ArrowRight') {
				event.preventDefault();
				handleNext();
			}
		}

		function onPointerEnter() {
			pointerInside = true;
			pauseStateChanged();
		}

		function onPointerLeave() {
			pointerInside = false;
			pauseStateChanged();
		}

		function onFocusIn(event) {
			var target = event.target;

			if (target && typeof target.matches === 'function' && !target.matches(':focus-visible')) {
				return;
			}

			focusInside = true;
			pauseStateChanged();
		}

		function onFocusOut(event) {
			if (event.relatedTarget && root.contains(event.relatedTarget)) {
				return;
			}

			focusInside = false;
			pauseStateChanged();
		}

		function onVisibilityChange() {
			if (document.hidden) {
				stopTimer();
			} else {
				startTimer();
			}
		}

		function onMotionChange() {
			if (reduceMotion && reduceMotion.matches) {
				stopTimer();
			} else {
				startTimer();
			}
		}

		if (prevButton) {
			prevButton.addEventListener('click', onPrevClick);
		}

		if (nextButton) {
			nextButton.addEventListener('click', onNextClick);
		}

		for (var d = 0; d < dots.length; d++) {
			(function (dot, dotIndex) {
				var handler = function (event) {
					event.preventDefault();
					goTo(dotIndex);
				};

				dot.addEventListener('click', handler);
				dotHandlers.push({ dot: dot, handler: handler });
			})(dots[d], d);
		}

		root.addEventListener('keydown', onKeydown);
		root.addEventListener('mouseenter', onPointerEnter);
		root.addEventListener('mouseleave', onPointerLeave);
		root.addEventListener('focusin', onFocusIn);
		root.addEventListener('focusout', onFocusOut);
		document.addEventListener('visibilitychange', onVisibilityChange);

		if (reduceMotion) {
			if (typeof reduceMotion.addEventListener === 'function') {
				reduceMotion.addEventListener('change', onMotionChange);
			} else if (typeof reduceMotion.addListener === 'function') {
				reduceMotion.addListener(onMotionChange);
			}
		}

		if ('ResizeObserver' in window) {
			resizeObserver = new ResizeObserver(updateGap);
			resizeObserver.observe(stage);
		} else {
			window.addEventListener('resize', updateGap);
		}

		if ('IntersectionObserver' in window) {
			intersectionObserver = new IntersectionObserver(
				function (entries) {
					inView = entries[0].isIntersecting;

					if (inView) {
						startTimer();
					} else {
						stopTimer();
					}
				},
				{ threshold: 0.15 }
			);
			intersectionObserver.observe(root);
		}

		root.setAttribute('data-nx-services-ready', 'true');
		updateGap();
		render(0);
		startTimer();

		function destroy() {
			stopTimer();

			if (prevButton) {
				prevButton.removeEventListener('click', onPrevClick);
			}

			if (nextButton) {
				nextButton.removeEventListener('click', onNextClick);
			}

			for (var h = 0; h < dotHandlers.length; h++) {
				dotHandlers[h].dot.removeEventListener('click', dotHandlers[h].handler);
			}

			root.removeEventListener('keydown', onKeydown);
			root.removeEventListener('mouseenter', onPointerEnter);
			root.removeEventListener('mouseleave', onPointerLeave);
			root.removeEventListener('focusin', onFocusIn);
			root.removeEventListener('focusout', onFocusOut);
			document.removeEventListener('visibilitychange', onVisibilityChange);

			if (reduceMotion) {
				if (typeof reduceMotion.removeEventListener === 'function') {
					reduceMotion.removeEventListener('change', onMotionChange);
				} else if (typeof reduceMotion.removeListener === 'function') {
					reduceMotion.removeListener(onMotionChange);
				}
			}

			if (resizeObserver) {
				resizeObserver.disconnect();
			} else {
				window.removeEventListener('resize', updateGap);
			}

			if (intersectionObserver) {
				intersectionObserver.disconnect();
			}

			root.removeAttribute('data-nx-services-ready');
			root.removeAttribute('data-nx-services-active');
			root.style.removeProperty('--nx-services-gap');
		}

		return {
			next: handleNext,
			prev: handlePrev,
			goTo: goTo,
			destroy: destroy
		};
	}

	function mountAll(scope) {
		var roots = (scope || document).querySelectorAll('[data-nx-services]');
		var controllers = [];

		for (var i = 0; i < roots.length; i++) {
			var controller = mountCarousel(roots[i]);

			if (controller) {
				controllers.push(controller);
			}
		}

		return controllers;
	}

	if (document.readyState === 'loading') {
		document.addEventListener(
			'DOMContentLoaded',
			function () {
				mountAll(document);
			},
			{ once: true }
		);
	} else {
		mountAll(document);
	}

	window.NexoraServicesCarousel = {
		mount: mountCarousel,
		mountAll: mountAll
	};
})();
