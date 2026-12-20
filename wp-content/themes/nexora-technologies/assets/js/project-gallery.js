(function () {
	'use strict';

	function mountGallery(root) {
		if (!root || root.getAttribute('data-nx-gallery-ready') === 'true') {
			return null;
		}

		var tabs = Array.prototype.slice.call(root.querySelectorAll('[data-nx-gallery-tab]'));
		var panels = Array.prototype.slice.call(root.querySelectorAll('[data-nx-gallery-panel]'));
		var activeKey = null;

		if (!tabs.length || !panels.length) {
			return null;
		}

		function keyFor(element) {
			return element.getAttribute('data-nx-gallery-tab') || element.getAttribute('data-nx-gallery-panel') || '';
		}

		function render(nextKey) {
			activeKey = nextKey;

			tabs.forEach(function (tab) {
				var isActive = keyFor(tab) === activeKey;

				tab.setAttribute('aria-expanded', isActive ? 'true' : 'false');
				tab.classList.toggle('is-active', isActive);
			});

			panels.forEach(function (panel) {
				panel.hidden = keyFor(panel) !== activeKey;
			});

			root.classList.toggle('has-active-panel', null !== activeKey);
		}

		var cleanups = [];

		function on(element, type, handler) {
			element.addEventListener(type, handler);
			cleanups.push(function () {
				element.removeEventListener(type, handler);
			});
		}

		tabs.forEach(function (tab) {
			on(tab, 'click', function () {
				var key = keyFor(tab);

				render(activeKey === key ? null : key);
			});
		});

		on(root, 'keydown', function (event) {
			if (event.key === 'Escape' && null !== activeKey) {
				var activeTab = tabs.filter(function (tab) {
					return keyFor(tab) === activeKey;
				})[0];

				render(null);

				if (activeTab) {
					activeTab.focus();
				}
			}
		});

		render(null);
		root.setAttribute('data-nx-gallery-ready', 'true');

		return {
			activate: render,
			destroy: function () {
				cleanups.forEach(function (remove) {
					remove();
				});

				render(null);
				root.removeAttribute('data-nx-gallery-ready');
			}
		};
	}

	function mountAll(scope) {
		var roots = (scope || document).querySelectorAll('[data-nx-project-gallery]');
		var controllers = [];

		for (var i = 0; i < roots.length; i++) {
			var controller = mountGallery(roots[i]);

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

	window.NexoraProjectGallery = {
		mount: mountGallery,
		mountAll: mountAll
	};
})();
