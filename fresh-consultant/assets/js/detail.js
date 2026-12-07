/**
 * Fresh Consultant — Training Detail Interactions
 * - Collapsible curriculum accordions
 * - Sticky sub-navigation smooth scroll & scroll-spy
 * - Quick registration form validation & AJAX submission
 */
(function () {
	'use strict';

	document.addEventListener('DOMContentLoaded', function () {
		initAccordions();
		initScrollSpyTabs();
		initQuickRegistrationForm();
		initScrollToFormCta();
	});

	function initAccordions() {
		var triggers = document.querySelectorAll('.fc-accordion__trigger');
		triggers.forEach(function (btn) {
			btn.addEventListener('click', function () {
				var card = btn.closest('.fc-accordion');
				if (!card) return;
				var isOpen = card.classList.toggle('is-open');
				btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
			});
		});
	}

	function initScrollToFormCta() {
		var cta = document.querySelector('.fc-scroll-to-form');
		var formCard = document.getElementById('fc-quick-register-card');
		if (!cta || !formCard) return;

		cta.addEventListener('click', function (e) {
			e.preventDefault();
			var offset = formCard.getBoundingClientRect().top + window.scrollY - 120;
			window.scrollTo({ top: offset, behavior: 'smooth' });
			var firstInput = formCard.querySelector('input[type="text"]');
			if (firstInput) {
				setTimeout(function () {
					firstInput.focus({ preventScroll: true });
				}, 450);
			}
		});
	}

	function initScrollSpyTabs() {
		var tabLinks = Array.prototype.slice.call(document.querySelectorAll('.fc-tab-link'));
		if (!tabLinks.length) return;

		var sections = tabLinks
			.map(function (link) {
				return document.getElementById(link.dataset.target);
			})
			.filter(Boolean);

		tabLinks.forEach(function (link) {
			link.addEventListener('click', function (e) {
				var target = document.getElementById(link.dataset.target);
				if (!target) return;
				e.preventDefault();
				var top = target.getBoundingClientRect().top + window.scrollY - 148;
				window.scrollTo({ top: top, behavior: 'smooth' });
				setActiveTab(link.dataset.target);
			});
		});

		function setActiveTab(id) {
			tabLinks.forEach(function (link) {
				link.classList.toggle('is-active', link.dataset.target === id);
			});
		}

		var onScroll = function () {
			var scrollPos = window.scrollY + 175;
			var currentId = sections[0] ? sections[0].id : '';
			sections.forEach(function (sec) {
				if (sec.offsetTop <= scrollPos) {
					currentId = sec.id;
				}
			});
			if (currentId) setActiveTab(currentId);
		};

		window.addEventListener('scroll', onScroll, { passive: true });
	}

	function initQuickRegistrationForm() {
		var form = document.getElementById('fc-quick-register-form');
		var submitBtn = document.getElementById('fc-quick-submit');
		var alertBox = document.getElementById('fc-quick-form-alert');
		if (!form || !window.fcData) return;

		var fields = Array.prototype.slice.call(form.querySelectorAll('.fc-field'));

		fields.forEach(function (fieldWrap) {
			var input = fieldWrap.querySelector('input, textarea, select');
			if (!input) return;
			input.addEventListener('blur', function () {
				window.FC.validateField(fieldWrap);
			});
			input.addEventListener('input', function () {
				if (fieldWrap.classList.contains('is-invalid')) {
					window.FC.validateField(fieldWrap);
				}
			});
		});

		function showInlineAlert(type, message) {
			if (!alertBox) return;
			var icon =
				type === 'success'
					? '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>'
					: '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>';

			alertBox.innerHTML =
				'<div class="fc-alert fc-alert--' + type + '" role="alert">' +
					icon +
					'<span></span>' +
				'</div>';
			alertBox.querySelector('span').textContent = message;
		}

		form.addEventListener('submit', function (e) {
			e.preventDefault();
			if (alertBox) alertBox.innerHTML = '';

			var allValid = true;
			fields.forEach(function (fieldWrap) {
				if (!window.FC.validateField(fieldWrap)) {
					allValid = false;
				}
			});

			if (!allValid) {
				showInlineAlert('error', 'Mohon lengkapi seluruh kolom wajib dengan format yang benar.');
				var firstInvalid = form.querySelector('.fc-field.is-invalid input');
				if (firstInvalid) firstInvalid.focus();
				return;
			}

			var originalLabel = submitBtn ? submitBtn.innerHTML : '';
			if (submitBtn) {
				submitBtn.disabled = true;
				submitBtn.innerHTML = '<span class="fc-spinner"></span> <span>' + window.fcData.i18n.submitting + '</span>';
			}

			var formData = new FormData(form);
			formData.append('action', 'fc_submit_registration');
			formData.append('nonce', window.fcData.nonce);

			fetch(window.fcData.ajaxUrl, {
				method: 'POST',
				body: formData,
			})
				.then(function (res) {
					return res.json();
				})
				.then(function (json) {
					if (json && json.success) {
						var msg = json.data.message || 'Pendaftaran berhasil dikirim!';
						showInlineAlert('success', msg);
						window.FC.toast('success', 'Pendaftaran Berhasil', msg, 6500);

						// Keep prefilled training title, clear user inputs
						var trainingField = form.querySelector('#fc_q_training');
						var trainingVal = trainingField ? trainingField.value : '';
						form.reset();
						if (trainingField) trainingField.value = trainingVal;
						fields.forEach(function (fw) {
							fw.classList.remove('is-valid', 'is-invalid');
						});
					} else {
						var errMsg = (json && json.data && json.data.message) || 'Terjadi kesalahan validasi.';
						showInlineAlert('error', errMsg);
						window.FC.toast('error', 'Pendaftaran Gagal', errMsg);

						if (json && json.data && json.data.errors) {
							Object.keys(json.data.errors).forEach(function (fieldName) {
								var input = form.querySelector('[name="' + fieldName + '"]');
								var fw = input ? input.closest('.fc-field') : null;
								if (fw) {
									fw.classList.add('is-invalid');
									var errEl = fw.querySelector('.fc-field__error');
									if (errEl) errEl.textContent = json.data.errors[fieldName];
								}
							});
						}
					}
				})
				.catch(function () {
					showInlineAlert('error', window.fcData.i18n.networkError);
					window.FC.toast('error', 'Gangguan Koneksi', window.fcData.i18n.networkError);
				})
				.finally(function () {
					if (submitBtn) {
						submitBtn.disabled = false;
						submitBtn.innerHTML = originalLabel;
					}
				});
		});
	}
})();
