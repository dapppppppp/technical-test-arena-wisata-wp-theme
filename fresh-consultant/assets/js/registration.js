/**
 * Fresh Consultant — 3-Step Registration Wizard Controller
 * Handles step transitions, per-step validation, live summary rendering,
 * AJAX submission to WordPress, and success/error feedback states.
 */
(function () {
	'use strict';

	document.addEventListener('DOMContentLoaded', function () {
		var form = document.getElementById('fc-multistep-form');
		if (!form || !window.fcData) return;

		var shell = document.getElementById('fc-multistep-shell');
		var successPanel = document.getElementById('fc-reg-success');
		var successMsg = document.getElementById('fc-reg-success-msg');
		var successCode = document.getElementById('fc-reg-success-code');
		var newBtn = document.getElementById('fc-reg-new-btn');
		var alertBox = document.getElementById('fc-reg-form-alert');
		var submitBtn = document.getElementById('fc-multistep-submit');

		var steps = Array.prototype.slice.call(form.querySelectorAll('.fc-step'));
		var bars = Array.prototype.slice.call(document.querySelectorAll('[data-step-bar]'));
		var progressEl = document.querySelector('.fc-progress');
		var counterEl = document.getElementById('fc-step-counter');
		var labelEl = document.getElementById('fc-step-label');
		var summaryEl = document.getElementById('fc-reg-summary');

		var currentStep = 1;
		var totalSteps = steps.length;

		// Real-time blur/input validation across all fields
		form.querySelectorAll('.fc-field').forEach(function (fieldWrap) {
			var input = fieldWrap.querySelector('input, select, textarea');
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

		function clearAlert() {
			if (alertBox) alertBox.innerHTML = '';
		}

		function showAlert(type, message) {
			if (!alertBox) return;
			alertBox.innerHTML =
				'<div class="fc-alert fc-alert--' + type + '" role="alert">' +
					'<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>' +
					'<span></span>' +
				'</div>';
			alertBox.querySelector('span').textContent = message;
		}

		function validateStep(stepNum) {
			var stepEl = form.querySelector('.fc-step[data-step="' + stepNum + '"]');
			if (!stepEl) return true;

			var valid = true;
			var fieldWraps = stepEl.querySelectorAll('.fc-field');
			fieldWraps.forEach(function (fw) {
				if (!window.FC.validateField(fw)) {
					valid = false;
				}
			});

			if (!valid) {
				showAlert('error', 'Mohon lengkapi kolom wajib pada langkah ini terlebih dahulu.');
				var firstInvalid = stepEl.querySelector('.fc-field.is-invalid input, .fc-field.is-invalid select, .fc-field.is-invalid textarea');
				if (firstInvalid) firstInvalid.focus();
			} else {
				clearAlert();
			}

			return valid;
		}

		function updateSummary() {
			if (!summaryEl) return;
			var getVal = function (name, fallback) {
				var el = form.querySelector('[name="' + name + '"]');
				var v = el ? (el.value || '').trim() : '';
				return v || fallback;
			};

			var rows = [
				{ label: 'Program Pelatihan', value: getVal('judul_pelatihan', 'Konsultasi Program Pelatihan') },
				{ label: 'Jumlah Peserta', value: getVal('jumlah_peserta', '-') },
				{ label: 'Perusahaan', value: getVal('nama_perusahaan', '-') },
				{ label: 'Nama Pemohon', value: getVal('nama_lengkap', '-') },
				{ label: 'Email', value: getVal('email', '-') },
				{ label: 'No. HP / WhatsApp', value: getVal('no_hp', '-') },
				{ label: 'Metode', value: getVal('metode_pelatihan', 'Online') },
				{ label: 'Rencana Tanggal / Kota', value: getVal('rencana_tanggal', 'Fleksibel') + ' · ' + getVal('kota_lokasi', 'Menyesuaikan') },
			];

			summaryEl.innerHTML = '';
			rows.forEach(function (item) {
				var wrap = document.createElement('div');
				wrap.className = 'fc-summary-list__item';
				var dt = document.createElement('dt');
				dt.textContent = item.label;
				var dd = document.createElement('dd');
				dd.textContent = item.value;
				wrap.appendChild(dt);
				wrap.appendChild(dd);
				summaryEl.appendChild(wrap);
			});
		}

		function goToStep(stepNum) {
			if (stepNum < 1 || stepNum > totalSteps) return;
			currentStep = stepNum;

			steps.forEach(function (el) {
				var n = parseInt(el.dataset.step, 10);
				el.classList.toggle('is-active', n === currentStep);
			});

			bars.forEach(function (bar) {
				var n = parseInt(bar.dataset.stepBar, 10);
				bar.classList.toggle('is-active', n === currentStep);
				bar.classList.toggle('is-completed', n < currentStep);
			});

			var activeStepEl = form.querySelector('.fc-step[data-step="' + currentStep + '"]');
			if (progressEl) progressEl.setAttribute('aria-valuenow', String(currentStep));
			if (counterEl) counterEl.textContent = 'Langkah ' + currentStep + ' dari ' + totalSteps;
			if (labelEl && activeStepEl) labelEl.textContent = activeStepEl.dataset.stepLabel || '';

			if (currentStep === 3) {
				updateSummary();
			}

			clearAlert();
		}

		// Live update summary when changing fields in Step 3
		['metode_pelatihan', 'rencana_tanggal', 'kota_lokasi'].forEach(function (name) {
			var el = form.querySelector('[name="' + name + '"]');
			if (el) {
				el.addEventListener('change', updateSummary);
				el.addEventListener('input', updateSummary);
			}
		});

		// Next & Previous buttons
		form.querySelectorAll('.fc-next-step').forEach(function (btn) {
			btn.addEventListener('click', function () {
				if (validateStep(currentStep)) {
					goToStep(currentStep + 1);
				}
			});
		});

		form.querySelectorAll('.fc-prev-step').forEach(function (btn) {
			btn.addEventListener('click', function () {
				goToStep(currentStep - 1);
			});
		});

		// Submit handler
		form.addEventListener('submit', function (e) {
			e.preventDefault();
			if (!validateStep(1)) {
				goToStep(1);
				return;
			}
			if (!validateStep(2)) {
				goToStep(2);
				return;
			}
			if (!validateStep(3)) {
				return;
			}

			var originalBtn = submitBtn ? submitBtn.innerHTML : '';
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
						var msg = json.data.message || 'Pendaftaran berhasil dikirim.';
						var ref = json.data.ref_code || '';
						if (shell) shell.hidden = true;
						if (successPanel) successPanel.hidden = false;
						if (successMsg) successMsg.textContent = msg;
						if (successCode) successCode.textContent = ref;
						window.FC.toast('success', 'Pendaftaran Berhasil', msg, 7000);
					} else {
						var errMsg = (json && json.data && json.data.message) || 'Pendaftaran gagal dikirim.';
						showAlert('error', errMsg);
						window.FC.toast('error', 'Pendaftaran Gagal', errMsg);

						if (json && json.data && json.data.errors) {
							var firstErrStep = null;
							Object.keys(json.data.errors).forEach(function (fieldName) {
								var input = form.querySelector('[name="' + fieldName + '"]');
								var fw = input ? input.closest('.fc-field') : null;
								if (fw) {
									fw.classList.add('is-invalid');
									var errEl = fw.querySelector('.fc-field__error');
									if (errEl) errEl.textContent = json.data.errors[fieldName];
									var parentStep = fw.closest('.fc-step');
									if (parentStep && !firstErrStep) {
										firstErrStep = parseInt(parentStep.dataset.step, 10);
									}
								}
							});
							if (firstErrStep && firstErrStep !== currentStep) {
								goToStep(firstErrStep);
								showAlert('error', errMsg);
							}
						}
					}
				})
				.catch(function () {
					showAlert('error', window.fcData.i18n.networkError);
					window.FC.toast('error', 'Gangguan Koneksi', window.fcData.i18n.networkError);
				})
				.finally(function () {
					if (submitBtn) {
						submitBtn.disabled = false;
						submitBtn.innerHTML = originalBtn;
					}
				});
		});

		// Reset wizard to register another training
		if (newBtn) {
			newBtn.addEventListener('click', function () {
				form.reset();
				form.querySelectorAll('.fc-field').forEach(function (fw) {
					fw.classList.remove('is-valid', 'is-invalid');
				});
				if (successPanel) successPanel.hidden = true;
				if (shell) shell.hidden = false;
				goToStep(1);
			});
		}

		goToStep(1);
	});
})();
