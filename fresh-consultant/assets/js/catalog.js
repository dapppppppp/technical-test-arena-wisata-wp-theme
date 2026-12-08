/**
 * Fresh Consultant — Catalog Controller
 * - Interactive 3-Slide Hero Carousel (autoplay, pause-on-hover, arrows, dots, swipe, keyboard)
 * - AJAX Live Search, Filter, Sort & Pagination with Skeleton Shimmer Cards
 * - Active Filter Chips & URL Query History Sync
 * - Staggered Card Entrance Animations
 */
(function () {
	'use strict';

	document.addEventListener('DOMContentLoaded', function () {
		initHeroCarousel();
		initCatalogFilters();
	});

	/**
	 * Homepage Hero Carousel
	 */
	function initHeroCarousel() {
		var root = document.getElementById('fc-hero-carousel');
		if (!root) return;

		var slides = Array.prototype.slice.call(root.querySelectorAll('.fc-hero-slide'));
		var dots = Array.prototype.slice.call(root.querySelectorAll('.fc-hero-dot'));
		var prevBtn = root.querySelector('[data-hero-prev]');
		var nextBtn = root.querySelector('[data-hero-next]');
		var counterEl = document.getElementById('fc-hero-counter');

		if (slides.length <= 1) return;

		var current = 0;
		var intervalMs = parseInt(root.dataset.autoplay, 10) || 6000;
		var timer = null;
		var isPaused = false;
		var touchStartX = 0;

		function pad2(n) {
			return n < 10 ? '0' + n : String(n);
		}

		function restartDotAnimation(dot) {
			var fill = dot && dot.querySelector('.fc-hero-dot__fill');
			if (!fill) return;
			fill.style.animation = 'none';
			void fill.offsetWidth;
			fill.style.animation = '';
		}

		function goTo(index) {
			var nextIdx = (index + slides.length) % slides.length;
			current = nextIdx;

			slides.forEach(function (slide, i) {
				var active = i === current;
				slide.classList.toggle('is-active', active);
				slide.setAttribute('aria-hidden', active ? 'false' : 'true');
			});

			dots.forEach(function (dot, i) {
				var active = i === current;
				dot.classList.toggle('is-active', active);
				dot.setAttribute('aria-selected', active ? 'true' : 'false');
				if (active) restartDotAnimation(dot);
			});

			if (counterEl) {
				counterEl.textContent = pad2(current + 1) + ' / ' + pad2(slides.length);
			}
		}

		function startAutoplay() {
			clearInterval(timer);
			if (isPaused) return;
			timer = setInterval(function () {
				goTo(current + 1);
			}, intervalMs);
		}

		function setPaused(paused) {
			isPaused = paused;
			root.classList.toggle('is-paused', paused);
			if (paused) {
				clearInterval(timer);
			} else {
				startAutoplay();
			}
		}

		if (prevBtn) {
			prevBtn.addEventListener('click', function () {
				goTo(current - 1);
				startAutoplay();
			});
		}

		if (nextBtn) {
			nextBtn.addEventListener('click', function () {
				goTo(current + 1);
				startAutoplay();
			});
		}

		dots.forEach(function (dot) {
			dot.addEventListener('click', function () {
				var idx = parseInt(dot.dataset.slideTo, 10);
				if (!isNaN(idx)) {
					goTo(idx);
					startAutoplay();
				}
			});
		});

		// Pause on hover / focus
		root.addEventListener('mouseenter', function () {
			setPaused(true);
		});
		root.addEventListener('mouseleave', function () {
			setPaused(false);
		});

		// Pause when browser tab is hidden
		document.addEventListener('visibilitychange', function () {
			setPaused(document.hidden);
		});

		// Keyboard navigation when focused inside carousel
		root.addEventListener('keydown', function (e) {
			if (e.key === 'ArrowLeft') {
				goTo(current - 1);
				startAutoplay();
			} else if (e.key === 'ArrowRight') {
				goTo(current + 1);
				startAutoplay();
			}
		});

		// Touch swipe support on mobile
		root.addEventListener(
			'touchstart',
			function (e) {
				if (e.changedTouches && e.changedTouches[0]) {
					touchStartX = e.changedTouches[0].screenX;
				}
			},
			{ passive: true }
		);

		root.addEventListener(
			'touchend',
			function (e) {
				if (!e.changedTouches || !e.changedTouches[0]) return;
				var diff = e.changedTouches[0].screenX - touchStartX;
				if (Math.abs(diff) > 45) {
					goTo(diff > 0 ? current - 1 : current + 1);
					startAutoplay();
				}
			},
			{ passive: true }
		);

		startAutoplay();
	}

	/**
	 * AJAX Catalog Filtering, Shimmer Skeletons, Filter Chips & URL Sync
	 */
	function initCatalogFilters() {
		var form = document.getElementById('fc-catalog-filter-form');
		if (!form || !window.fcData) return;

		var searchInput = document.getElementById('fc-filter-search');
		var kategoriSel = document.getElementById('fc-filter-kategori');
		var metodeSel = document.getElementById('fc-filter-metode');
		var sertSel = document.getElementById('fc-filter-sertifikasi');
		var lokasiSel = document.getElementById('fc-filter-lokasi');
		var sortSel = document.getElementById('fc-filter-sort');
		var resetBtn = document.getElementById('fc-filter-reset');
		var chipsWrap = document.getElementById('fc-active-chips');
		var perPageSelects = Array.prototype.slice.call(document.querySelectorAll('[data-per-page-select]'));

		var secCert = document.getElementById('section-sertifikasi');
		var secNonCert = document.getElementById('section-non-sertifikasi');
		var gridCert = document.getElementById('fc-grid-sertifikasi');
		var gridNonCert = document.getElementById('fc-grid-non-sertifikasi');
		var pagCert = document.getElementById('fc-pagination-sertifikasi');
		var pagNonCert = document.getElementById('fc-pagination-non-sertifikasi');
		var countCert = document.getElementById('fc-count-sertifikasi');
		var countNonCert = document.getElementById('fc-count-non-sertifikasi');

		var paramsInit = new URLSearchParams(window.location.search);
		var initPerPage = perPageSelects[0] ? parseInt(perPageSelects[0].value, 10) : 12;
		var state = {
			certPage: parseInt(paramsInit.get('cert_page'), 10) || 1,
			nonCertPage: parseInt(paramsInit.get('noncert_page'), 10) || 1,
			perPage: initPerPage || 12,
		};

		var debounceTimer = null;

		function buildSkeletonHtml(count) {
			var html = '';
			for (var i = 0; i < count; i++) {
				html +=
					'<div class="fc-skeleton-card" aria-hidden="true">' +
						'<div class="fc-skeleton-thumb fc-shimmer"></div>' +
						'<div class="fc-skeleton-lines">' +
							'<div class="fc-skeleton-line fc-skeleton-line--title fc-shimmer"></div>' +
							'<div class="fc-skeleton-line fc-skeleton-line--short fc-shimmer"></div>' +
							'<div class="fc-skeleton-line fc-skeleton-line--meta fc-shimmer"></div>' +
						'</div>' +
					'</div>';
			}
			return html;
		}

		function applyCardStagger(gridEl) {
			if (!gridEl) return;
			var cards = gridEl.querySelectorAll('.fc-card');
			cards.forEach(function (card, idx) {
				card.classList.remove('fc-reveal');
				card.classList.add('fc-card--stagger');
				card.style.setProperty('--stagger-i', String(Math.min(idx, 11)));
			});
		}

		function syncUrlState() {
			if (!window.history || !window.history.replaceState) return;
			var qs = new URLSearchParams();
			var q = searchInput ? searchInput.value.trim() : '';
			if (q) qs.set('q', q);
			if (kategoriSel && kategoriSel.value) qs.set('kategori', kategoriSel.value);
			if (metodeSel && metodeSel.value) qs.set('metode', metodeSel.value);
			if (sertSel && sertSel.value) qs.set('sertifikasi', sertSel.value);
			if (lokasiSel && lokasiSel.value) qs.set('lokasi', lokasiSel.value);
			if (sortSel && sortSel.value && sortSel.value !== 'default') qs.set('sort', sortSel.value);
			if (state.perPage && state.perPage !== 12) qs.set('per_page', String(state.perPage));
			if (state.certPage > 1) qs.set('cert_page', String(state.certPage));
			if (state.nonCertPage > 1) qs.set('noncert_page', String(state.nonCertPage));

			var queryString = qs.toString();
			var newUrl = window.location.pathname + (queryString ? '?' + queryString : '') + window.location.hash;
			window.history.replaceState(null, '', newUrl);
		}

		function renderActiveChips() {
			if (!chipsWrap) return;
			var chips = [];

			var q = searchInput ? searchInput.value.trim() : '';
			if (q) {
				chips.push({ key: 'search', label: 'Pencarian: "' + q + '"' });
			}

			var dropdownDefs = [
				{ key: 'kategori', el: kategoriSel, prefix: 'Kategori' },
				{ key: 'metode', el: metodeSel, prefix: 'Metode' },
				{ key: 'sertifikasi', el: sertSel, prefix: 'Sertifikasi' },
				{ key: 'lokasi', el: lokasiSel, prefix: 'Lokasi' },
				{ key: 'sort', el: sortSel, prefix: 'Urutkan' },
			];

			dropdownDefs.forEach(function (d) {
				if (!d.el) return;
				var val = d.el.value;
				if (val && val !== 'default') {
					var selectedText = d.el.options[d.el.selectedIndex] ? d.el.options[d.el.selectedIndex].text : val;
					chips.push({ key: d.key, label: d.prefix + ': ' + selectedText });
				}
			});

			if (state.perPage && state.perPage !== 12) {
				chips.push({ key: 'per_page', label: 'Tampilkan: ' + state.perPage + ' / halaman' });
			}

			chipsWrap.innerHTML = '';
			if (!chips.length) {
				chipsWrap.hidden = true;
				return;
			}

			chipsWrap.hidden = false;
			chips.forEach(function (chip) {
				var span = document.createElement('span');
				span.className = 'fc-filter-chip';

				var txt = document.createElement('span');
				txt.textContent = chip.label;

				var btn = document.createElement('button');
				btn.type = 'button';
				btn.className = 'fc-filter-chip__remove';
				btn.setAttribute('aria-label', 'Hapus filter ' + chip.label);
				btn.innerHTML = '&times;';
				btn.dataset.removeFilter = chip.key;

				span.appendChild(txt);
				span.appendChild(btn);
				chipsWrap.appendChild(span);
			});
		}

		function updateSelectVisuals() {
			var selects = [kategoriSel, metodeSel, sertSel, lokasiSel, sortSel];
			var hasFilter = !!(searchInput && searchInput.value.trim());

			selects.forEach(function (sel) {
				if (!sel) return;
				var active = sel.value !== '' && sel.value !== 'default';
				sel.classList.toggle('is-active', active);
				if (active) hasFilter = true;
			});

			if (state.perPage && state.perPage !== 12) {
				hasFilter = true;
			}

			perPageSelects.forEach(function (sel) {
				sel.value = String(state.perPage);
				sel.classList.toggle('is-active', state.perPage !== 12);
			});

			if (resetBtn) {
				resetBtn.hidden = !hasFilter;
			}

			renderActiveChips();
		}

		function showSkeletons(target) {
			var skeletonCount = Math.min(state.perPage || 6, 9);
			var skeletonHtml = buildSkeletonHtml(skeletonCount);
			if ((target === 'all' || target === 'sertifikasi') && gridCert) {
				gridCert.setAttribute('aria-busy', 'true');
				gridCert.innerHTML = skeletonHtml;
			}
			if ((target === 'all' || target === 'non-sertifikasi') && gridNonCert) {
				gridNonCert.setAttribute('aria-busy', 'true');
				gridNonCert.innerHTML = skeletonHtml;
			}
		}

		function fetchCatalog(target, scrollSection) {
			target = target || 'all';
			updateSelectVisuals();
			syncUrlState();
			showSkeletons(target);

			var body = new URLSearchParams();
			body.append('action', 'fc_filter_trainings');
			body.append('nonce', window.fcData.nonce);
			body.append('search', searchInput ? searchInput.value.trim() : '');
			body.append('kategori', kategoriSel ? kategoriSel.value : '');
			body.append('metode', metodeSel ? metodeSel.value : '');
			body.append('sertifikasi', sertSel ? sertSel.value : '');
			body.append('lokasi', lokasiSel ? lokasiSel.value : '');
			body.append('sort', sortSel ? sortSel.value : 'default');
			body.append('per_page', String(state.perPage || 12));
			body.append('cert_page', String(state.certPage));
			body.append('noncert_page', String(state.nonCertPage));
			body.append('target', target);

			fetch(window.fcData.ajaxUrl, {
				method: 'POST',
				headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
				body: body.toString(),
			})
				.then(function (res) {
					return res.json();
				})
				.then(function (json) {
					if (!json || !json.success || !json.data) {
						throw new Error('Invalid AJAX response');
					}
					var data = json.data;

					if (secCert) secCert.hidden = !data.show_sertifikasi;
					if (secNonCert) secNonCert.hidden = !data.show_non_sertifikasi;

					if (data.sertifikasi && gridCert && pagCert) {
						gridCert.innerHTML = data.sertifikasi.cards;
						gridCert.removeAttribute('aria-busy');
						pagCert.innerHTML = data.sertifikasi.pagination;
						if (countCert) {
							countCert.textContent = data.sertifikasi.range_label || (data.sertifikasi.found_posts + ' program');
						}
						applyCardStagger(gridCert);
					}

					if (data.non_sertifikasi && gridNonCert && pagNonCert) {
						gridNonCert.innerHTML = data.non_sertifikasi.cards;
						gridNonCert.removeAttribute('aria-busy');
						pagNonCert.innerHTML = data.non_sertifikasi.pagination;
						if (countNonCert) {
							countNonCert.textContent = data.non_sertifikasi.range_label || (data.non_sertifikasi.found_posts + ' program');
						}
						applyCardStagger(gridNonCert);
					}

					if (scrollSection) {
						var el = document.getElementById('section-' + scrollSection);
						if (el) {
							var top = el.getBoundingClientRect().top + window.scrollY - 96;
							window.scrollTo({ top: top, behavior: 'smooth' });
						}
					}
				})
				.catch(function () {
					if (gridCert) gridCert.removeAttribute('aria-busy');
					if (gridNonCert) gridNonCert.removeAttribute('aria-busy');
					if (window.FC && window.FC.toast) {
						window.FC.toast('error', 'Gagal Memuat Data', window.fcData.i18n.networkError);
					}
				});
		}

		// Form submit
		form.addEventListener('submit', function (e) {
			e.preventDefault();
			state.certPage = 1;
			state.nonCertPage = 1;
			fetchCatalog('all');
		});

		// Live debounced search
		if (searchInput) {
			searchInput.addEventListener('input', function () {
				clearTimeout(debounceTimer);
				debounceTimer = setTimeout(function () {
					state.certPage = 1;
					state.nonCertPage = 1;
					fetchCatalog('all');
				}, 380);
			});
		}

		// Instant filter on dropdown change
		[kategoriSel, metodeSel, sertSel, lokasiSel, sortSel].forEach(function (sel) {
			if (!sel) return;
			sel.addEventListener('change', function () {
				state.certPage = 1;
				state.nonCertPage = 1;
				fetchCatalog('all');
			});
		});

		// Instant change on Per-Page dropdown (10 / 12 / 15 / 20)
		perPageSelects.forEach(function (sel) {
			sel.addEventListener('change', function () {
				state.perPage = parseInt(sel.value, 10) || 12;
				state.certPage = 1;
				state.nonCertPage = 1;
				fetchCatalog('all');
			});
		});

		// Remove individual filter via Active Filter Chip
		if (chipsWrap) {
			chipsWrap.addEventListener('click', function (e) {
				var btn = e.target.closest('[data-remove-filter]');
				if (!btn) return;
				var key = btn.dataset.removeFilter;
				if (key === 'search' && searchInput) searchInput.value = '';
				if (key === 'kategori' && kategoriSel) kategoriSel.value = '';
				if (key === 'metode' && metodeSel) metodeSel.value = '';
				if (key === 'sertifikasi' && sertSel) sertSel.value = '';
				if (key === 'lokasi' && lokasiSel) lokasiSel.value = '';
				if (key === 'sort' && sortSel) sortSel.value = 'default';
				if (key === 'per_page') state.perPage = 12;
				state.certPage = 1;
				state.nonCertPage = 1;
				fetchCatalog('all');
			});
		}

		// Reset all filters
		if (resetBtn) {
			resetBtn.addEventListener('click', function () {
				if (searchInput) searchInput.value = '';
				if (kategoriSel) kategoriSel.value = '';
				if (metodeSel) metodeSel.value = '';
				if (sertSel) sertSel.value = '';
				if (lokasiSel) lokasiSel.value = '';
				if (sortSel) sortSel.value = 'default';
				state.perPage = 12;
				state.certPage = 1;
				state.nonCertPage = 1;
				fetchCatalog('all');
			});
		}

		// Delegated click handler for circular pagination buttons
		document.addEventListener('click', function (e) {
			var btn = e.target.closest('.fc-page-btn[data-page]');
			if (!btn || btn.disabled) return;

			var nav = btn.closest('.fc-pagination');
			if (!nav) return;

			var section = nav.dataset.section;
			var page = parseInt(btn.dataset.page, 10) || 1;

			if (section === 'sertifikasi') {
				state.certPage = page;
				fetchCatalog('sertifikasi', 'sertifikasi');
			} else if (section === 'non-sertifikasi') {
				state.nonCertPage = page;
				fetchCatalog('non-sertifikasi', 'non-sertifikasi');
			}
		});

		updateSelectVisuals();
	}
})();
