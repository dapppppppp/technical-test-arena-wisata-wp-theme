/**
 * Fresh Consultant — 3-Step Registration Wizard Controller
 * - Smooth 3-step transitions & clickable completed progress stepper
 * - Real-time validation with gentle shake animation on invalid fields
 * - Automatic draft persistence in localStorage (cleared on submit)
 * - Live confirmation summary, AJAX submission, and Copy Reference Code button
 */
(function () {
	'use strict';

	var DRAFT_KEY = 'fc_registration_draft_v1';

	document.addEventListener('DOMContentLoaded', function () {
		var form = document.getElementById('fc-multistep-form');
		if (!form || !window.fcData) return;

		var shell = document.getElementById('fc-multistep-shell');
		var successPanel = document.getElementById('fc-reg-success');
		var successMsg = document.getElementById('fc-reg-success-msg');
		var successCode = document.getElementById('fc-reg-success-code');
		var copyBtn = document.getElementById('fc-copy-ref-btn');
		var newBtn = document.getElementById('fc-reg-new-btn');
		var alertBox = document.getElementById('fc-reg-form-alert');
		var submitBtn = document.getElementById('fc-multistep-submit');
		var draftBadge = document.getElementById('fc-draft-badge');

		var steps = Array.prototype.slice.call(form.querySelectorAll('.fc-step'));
		var bars = Array.prototype.slice.call(document.querySelectorAll('[data-step-bar]'));
		var progressEl = document.querySelector('.fc-progress');
		var counterEl = document.getElementById('fc-step-counter');
		var labelEl = document.getElementById('fc-step-label');
		var summaryEl = document.getElementById('fc-reg-summary');

		var currentStep = 1;
		var totalSteps = steps.length;
		var draftFieldNames = [
			'judul_pelatihan',
			'jumlah_peserta',
			'nama_perusahaan',
			'nama_lengkap',
			'jabatan',
			'email',
			'no_hp',
			'metode_pelatihan',
			'rencana_tanggal',
			'kota_lokasi',
			'pesan',
		];

		function saveDraft() {
			try {
				var payload = {};
				var hasData = false;
				draftFieldNames.forEach(function (name) {
					var el = form.querySelector('[name="' + name + '"]');
					if (el && el.value.trim()) {
						payload[name] = el.value;
						if (name !== 'metode_pelatihan') hasData = true;
					}
				});
				if (hasData) {
					localStorage.setItem(DRAFT_KEY, JSON.stringify(payload));
					if (draftBadge) draftBadge.hidden = false;
				}
			} catch (err) {
				// Ignore storage quota / privacy mode errors
			}
		}

		function restoreDraft() {
			try {
				var raw = localStorage.getItem(DRAFT_KEY);
				if (!raw) return;
				var payload = JSON.parse(raw);
				if (!payload || typeof payload !== 'object') return;

				var restoredAny = false;
				draftFieldNames.forEach(function (name) {
					var el = form.querySelector('[name="' + name + '"]');
					// Preserve URL-prefilled judul_pelatihan if already populated
					if (el && payload[name] && !(name === 'judul_pelatihan' && el.value.trim())) {
						el.value = payload[name];
						restoredAny = true;
					}
				});

				if (restoredAny && draftBadge) {
					draftBadge.hidden = false;
				}
			} catch (err) {
				// Ignore malformed JSON
			}
		}

		function clearDraft() {
			try {
				localStorage.removeItem(DRAFT_KEY);
			} catch (err) {
				// Ignore
			}
			if (draftBadge) draftBadge.hidden = true;
		}

		// Restore saved draft before binding events
		restoreDraft();

		// Real-time validation & auto-save draft
		form.querySelectorAll('.fc-field').forEach(function (fieldWrap) {
			var input = fieldWrap.querySelector('input, select, textarea');
			if (!input) return;
			input.addEventListener('blur', function () {
				window.FC.validateField(fieldWrap);
				saveDraft();
			});
			input.addEventListener('input', function () {
				if (fieldWrap.classList.contains('is-invalid')) {
					window.FC.validateField(fieldWrap);
				}
				saveDraft();
			});
			input.addEventListener('change', saveDraft);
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
				if (window.FC && window.FC.shakeInvalidFields) {
					window.FC.shakeInvalidFields(stepEl);
				}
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
				bar.disabled = n > currentStep;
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

		// Clickable completed progress bars to jump back quickly
		bars.forEach(function (bar) {
			bar.addEventListener('click', function () {
				var targetStep = parseInt(bar.dataset.stepBar, 10);
				if (targetStep && targetStep < currentStep) {
					goToStep(targetStep);
				}
			});
		});

		// Live update summary on Step 3 changes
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
					saveDraft();
					goToStep(currentStep + 1);
				}
			});
		});

		form.querySelectorAll('.fc-prev-step').forEach(function (btn) {
			btn.addEventListener('click', function () {
				goToStep(currentStep - 1);
			});
		});

		// Copy Reference Code button on Success State
		if (copyBtn && successCode) {
			copyBtn.addEventListener('click', function () {
				var code = (successCode.textContent || '').trim();
				if (!code) return;

				var onCopied = function () {
					var label = copyBtn.querySelector('span');
					copyBtn.classList.add('is-copied');
					if (label) label.textContent = 'Tersalin!';
					window.FC.toast('success', 'Kode Disalin', 'Kode referensi ' + code + ' telah disalin ke clipboard.', 3200);
					setTimeout(function () {
						copyBtn.classList.remove('is-copied');
						if (label) label.textContent = 'Salin';
					}, 2200);
				};

				if (navigator.clipboard && navigator.clipboard.writeText) {
					navigator.clipboard.writeText(code).then(onCopied).catch(onCopied);
				} else {
					var tmp = document.createElement('input');
					tmp.value = code;
					document.body.appendChild(tmp);
					tmp.select();
					document.execCommand('copy');
					document.body.removeChild(tmp);
					onCopied();
				}
			});
		}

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
						clearDraft();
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
							if (window.FC && window.FC.shakeInvalidFields) {
								window.FC.shakeInvalidFields(form);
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
				clearDraft();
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
