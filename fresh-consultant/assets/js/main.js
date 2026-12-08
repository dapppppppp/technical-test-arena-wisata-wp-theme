/**
 * Fresh Consultant — Global UI Controller
 * Handles sticky header transition, mobile drawer, search modal,
 * scroll-reveal animations, and live toast notifications.
 */
(function () {
	'use strict';

	window.FC = window.FC || {};

	/**
	 * Display a dismissible toast notification.
	 * @param {'success'|'error'|'info'} type
	 * @param {string} title
	 * @param {string} message
	 * @param {number} duration
	 */
	window.FC.toast = function (type, title, message, duration) {
		var container = document.getElementById('fc-toast-container');
		if (!container) return;

		var ms = typeof duration === 'number' ? duration : 5000;
		var toast = document.createElement('div');
		toast.className = 'fc-toast fc-toast--' + (type || 'info');
		toast.setAttribute('role', 'status');

		var iconSvg =
			type === 'success'
				? '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>'
				: '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>';

		toast.innerHTML =
			'<span class="fc-toast__icon">' + iconSvg + '</span>' +
			'<div class="fc-toast__body">' +
				'<div class="fc-toast__title"></div>' +
				'<p class="fc-toast__msg"></p>' +
			'</div>' +
			'<button type="button" class="fc-toast__close" aria-label="Tutup">&times;</button>' +
			(ms > 0 ? '<span class="fc-toast__progress" style="animation-duration:' + ms + 'ms"></span>' : '');

		toast.querySelector('.fc-toast__title').textContent = title;
		toast.querySelector('.fc-toast__msg').textContent = message;

		var removeToast = function () {
			toast.style.opacity = '0';
			toast.style.transform = 'translateX(24px)';
			toast.style.transition = 'opacity 0.2s ease, transform 0.2s ease';
			setTimeout(function () {
				if (toast.parentNode) toast.parentNode.removeChild(toast);
			}, 220);
		};

		toast.querySelector('.fc-toast__close').addEventListener('click', removeToast);
		container.appendChild(toast);

		if (ms > 0) {
			setTimeout(removeToast, ms);
		}
	};

	/**
	 * Reusable field validation helper.
	 */
	window.FC.validateField = function (fieldWrap) {
		if (!fieldWrap) return true;
		var input = fieldWrap.querySelector('input, select, textarea');
		var errorEl = fieldWrap.querySelector('.fc-field__error');
		if (!input) return true;

		var value = (input.value || '').trim();
		var isRequired = input.hasAttribute('required');
		var type = input.getAttribute('type') || '';
		var i18n = (window.fcData && window.fcData.i18n) || {};
		var errorMsg = '';

		if (isRequired && !value) {
			errorMsg = input.dataset.errorRequired || i18n.requiredField || 'Kolom ini wajib diisi.';
		} else if (value && type === 'email') {
			var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
			if (!emailRegex.test(value)) {
				errorMsg = i18n.invalidEmail || 'Format alamat email tidak valid.';
			}
		} else if (value && (type === 'tel' || input.dataset.validate === 'phone')) {
			var digits = value.replace(/[^0-9]/g, '');
			if (digits.length < 9 || digits.length > 15) {
				errorMsg = i18n.invalidPhone || 'Nomor HP harus berupa angka (9–15 digit).';
			}
		} else if (value && input.dataset.validate === 'positive-int') {
			var num = parseInt(value.replace(/[^0-9]/g, ''), 10);
			if (isNaN(num) || num < 1) {
				errorMsg = 'Masukkan jumlah peserta minimal 1 orang.';
			}
		}

		if (errorMsg) {
			fieldWrap.classList.add('is-invalid');
			fieldWrap.classList.remove('is-valid');
			if (errorEl) errorEl.textContent = errorMsg;
			return false;
		}

		fieldWrap.classList.remove('is-invalid');
		if (value) {
			fieldWrap.classList.add('is-valid');
		} else {
			fieldWrap.classList.remove('is-valid');
		}
		if (errorEl) errorEl.textContent = '';
		return true;
	};

	/**
	 * Initialize sticky transparent header scroll transition.
	 */
	function initStickyHeader() {
		var header = document.getElementById('fc-site-header');
		if (!header || header.dataset.transparent !== 'true') return;

		var update = function () {
			if (window.scrollY > 36) {
				header.classList.add('is-scrolled');
			} else {
				header.classList.remove('is-scrolled');
			}
		};

		update();
		window.addEventListener('scroll', update, { passive: true });
	}

	/**
	 * Initialize mobile slide-out drawer & submenu accordion.
	 */
	function initMobileDrawer() {
		var drawer = document.getElementById('fc-mobile-drawer');
		var toggleBtn = document.querySelector('.fc-mobile-toggle');
		if (!drawer || !toggleBtn) return;

		var setOpen = function (open) {
			drawer.classList.toggle('is-open', open);
			drawer.setAttribute('aria-hidden', open ? 'false' : 'true');
			toggleBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
			document.body.style.overflow = open ? 'hidden' : '';
		};

		toggleBtn.addEventListener('click', function () {
			setOpen(!drawer.classList.contains('is-open'));
		});

		drawer.querySelectorAll('[data-close-drawer]').forEach(function (el) {
			el.addEventListener('click', function () {
				setOpen(false);
			});
		});

		// Submenu toggle inside drawer
		drawer.querySelectorAll('.menu-item-has-children > a').forEach(function (link) {
			link.addEventListener('click', function (e) {
				e.preventDefault();
				var parent = link.parentElement;
				var isOpen = parent.classList.toggle('is-open');
				link.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
			});
		});

		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && drawer.classList.contains('is-open')) {
				setOpen(false);
			}
		});
	}

	/**
	 * Initialize global search modal.
	 */
	function initSearchModal() {
		var modal = document.getElementById('fc-search-modal');
		var triggers = document.querySelectorAll('.fc-search-trigger');
		if (!modal || !triggers.length) return;

		var input = modal.querySelector('input[type="search"]');

		var setOpen = function (open) {
			modal.classList.toggle('is-open', open);
			modal.setAttribute('aria-hidden', open ? 'false' : 'true');
			triggers.forEach(function (btn) {
				btn.setAttribute('aria-expanded', open ? 'true' : 'false');
			});
			document.body.style.overflow = open ? 'hidden' : '';
			if (open && input) {
				setTimeout(function () {
					input.focus();
				}, 80);
			}
		};

		triggers.forEach(function (btn) {
			btn.addEventListener('click', function () {
				setOpen(true);
			});
		});

		modal.querySelectorAll('[data-close-modal]').forEach(function (el) {
			el.addEventListener('click', function () {
				setOpen(false);
			});
		});

		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && modal.classList.contains('is-open')) {
				setOpen(false);
			}
		});
	}

	/**
	 * Subtle scroll-reveal observer for sections & cards.
	 */
	window.FC.initReveal = function (scope) {
		var root = scope || document;
		var items = root.querySelectorAll('.fc-reveal:not(.is-visible)');
		if (!items.length) return;

		if (!('IntersectionObserver' in window)) {
			items.forEach(function (el) {
				el.classList.add('is-visible');
			});
			return;
		}

		var observer = new IntersectionObserver(
			function (entries) {
				entries.forEach(function (entry) {
					if (entry.isIntersecting) {
						entry.target.classList.add('is-visible');
						observer.unobserve(entry.target);
					}
				});
			},
			{ threshold: 0.01, rootMargin: '0px 0px 80px 0px' }
		);

		items.forEach(function (el) {
			observer.observe(el);
		});
	};

	/**
	 * Trigger subtle shake animation on invalid fields.
	 */
	window.FC.shakeInvalidFields = function (scope) {
		var root = scope || document;
		var invalids = root.querySelectorAll('.fc-field.is-invalid');
		invalids.forEach(function (fw) {
			fw.classList.remove('is-shaking');
			// Force reflow to restart animation reliably
			void fw.offsetWidth;
			fw.classList.add('is-shaking');
			setTimeout(function () {
				fw.classList.remove('is-shaking');
			}, 400);
		});
	};

	/**
	 * Initialize floating Back-to-Top button.
	 */
	function initBackToTop() {
		var btn = document.getElementById('fc-back-to-top');
		if (!btn) return;

		var onScroll = function () {
			btn.classList.toggle('is-visible', window.scrollY > 420);
		};

		onScroll();
		window.addEventListener('scroll', onScroll, { passive: true });
		btn.addEventListener('click', function () {
			window.scrollTo({ top: 0, behavior: 'smooth' });
		});
	}

	document.addEventListener('DOMContentLoaded', function () {
		initStickyHeader();
		initMobileDrawer();
		initSearchModal();
		initBackToTop();
		window.FC.initReveal(document);
	});
})();
