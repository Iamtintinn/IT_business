/**
 * Nexora Contact form — asynchronous submission with inline validation.
 */
(function () {
	'use strict';

	function mountContact(form) {
		if (!form || form.getAttribute('data-nx-contact-ready') === 'true') {
			return null;
		}

		form.setAttribute('data-nx-contact-ready', 'true');

		var endpoint = form.getAttribute('data-nx-contact-endpoint') || '';
		var statusEl = form.querySelector('[data-nx-contact-status]');
		var submit = form.querySelector('[data-nx-contact-submit]');
		var submitLabel = form.querySelector('[data-nx-contact-submit-label]');
		var originalLabel = submitLabel ? submitLabel.textContent : '';
		var fields = ['name', 'email', 'company', 'service', 'message'];
		var submitting = false;

		function setStatus(type, message) {
			if (!statusEl) {
				return;
			}

			statusEl.hidden = !message;
			statusEl.className = 'nx-contact__status' + (type ? ' is-' + type : '');
			statusEl.textContent = message || '';
		}

		function clearFieldError(field) {
			var input = form.elements[field];
			var error = form.querySelector('[data-nx-contact-error="' + field + '"]');

			if (input) {
				input.removeAttribute('aria-invalid');
			}

			if (error) {
				error.hidden = true;
				error.textContent = '';
			}
		}

		function clearErrors() {
			for (var i = 0; i < fields.length; i++) {
				clearFieldError(fields[i]);
			}
		}

		function showFieldErrors(errors) {
			var firstInvalid = null;

			clearErrors();

			if (!errors || typeof errors !== 'object') {
				return;
			}

			for (var field in errors) {
				if (!Object.prototype.hasOwnProperty.call(errors, field)) {
					continue;
				}

				var input = form.elements[field];
				var error = form.querySelector('[data-nx-contact-error="' + field + '"]');

				if (input) {
					input.setAttribute('aria-invalid', 'true');

					if (!firstInvalid) {
						firstInvalid = input;
					}
				}

				if (error) {
					error.textContent = String(errors[field]);
					error.hidden = false;
				}
			}

			if (firstInvalid && firstInvalid.focus) {
				firstInvalid.focus();
			}
		}

		function setBusy(busy) {
			submitting = busy;

			if (submit) {
				submit.disabled = busy;
				submit.classList.toggle('is-loading', busy);
				submit.setAttribute('aria-busy', busy ? 'true' : 'false');
			}

			if (submitLabel) {
				submitLabel.textContent = busy ? 'Sending...' : originalLabel;
			}
		}

		form.addEventListener('submit', function (event) {
			if (submitting) {
				event.preventDefault();
				return;
			}

			if (!window.fetch || !window.FormData || !endpoint) {
				return;
			}

			if (!form.checkValidity()) {
				return;
			}

			event.preventDefault();
			clearErrors();
			setStatus('pending', 'Sending your message...');
			setBusy(true);

			var data = new FormData(form);

			window.fetch(endpoint, {
				method: 'POST',
				credentials: 'same-origin',
				headers: {
					Accept: 'application/json'
				},
				body: data
			})
				.then(function (response) {
					return response
						.json()
						.catch(function () {
							return {};
						})
						.then(function (payload) {
							return {
								ok: response.ok,
								payload: payload && typeof payload === 'object' ? payload : {}
							};
						});
				})
				.then(function (result) {
					var payload = result.payload;

					if (result.ok && payload.success) {
						form.reset();
						clearErrors();
						setStatus('success', payload.message || 'Thank you. Your message has been received.');
					} else {
						if (payload.errors) {
							showFieldErrors(payload.errors);
						}

						setStatus('error', payload.message || 'We could not process your message. Please try again.');
					}

					setBusy(false);
				})
				.catch(function () {
					setStatus('error', 'We could not send your message. Please try again.');
					setBusy(false);
				});
		});

		form.addEventListener('input', function (event) {
			if (event.target && event.target.name) {
				clearFieldError(event.target.name);
			}
		});

		form.addEventListener('change', function (event) {
			if (event.target && event.target.name) {
				clearFieldError(event.target.name);
			}
		});

		return {
			form: form,
			resetStatus: function () {
				setStatus('', '');
			}
		};
	}

	function mountAll() {
		var forms = document.querySelectorAll('[data-nx-contact-form]');
		var controllers = [];

		for (var i = 0; i < forms.length; i++) {
			var controller = mountContact(forms[i]);

			if (controller) {
				controllers.push(controller);
			}
		}

		return controllers;
	}

	function init() {
		mountAll();
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init, { once: true });
	} else {
		init();
	}

	window.NexoraContact = {
		mount: mountContact,
		mountAll: mountAll
	};
})();
