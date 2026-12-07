/**
 * Fresh Consultant — Catalog AJAX Search, Filter, Sort & Pagination
 */
(function () {
	'use strict';

	document.addEventListener('DOMContentLoaded', function () {
		var form = document.getElementById('fc-catalog-filter-form');
		if (!form || !window.fcData) return;

		var searchInput = document.getElementById('fc-filter-search');
		var kategoriSel = document.getElementById('fc-filter-kategori');
		var metodeSel = document.getElementById('fc-filter-metode');
		var sertSel = document.getElementById('fc-filter-sertifikasi');
		var lokasiSel = document.getElementById('fc-filter-lokasi');
		var sortSel = document.getElementById('fc-filter-sort');
		var resetBtn = document.getElementById('fc-filter-reset');

		var secCert = document.getElementById('section-sertifikasi');
		var secNonCert = document.getElementById('section-non-sertifikasi');
		var gridCert = document.getElementById('fc-grid-sertifikasi');
		var gridNonCert = document.getElementById('fc-grid-non-sertifikasi');
		var pagCert = document.getElementById('fc-pagination-sertifikasi');
		var pagNonCert = document.getElementById('fc-pagination-non-sertifikasi');
		var countCert = document.getElementById('fc-count-sertifikasi');
		var countNonCert = document.getElementById('fc-count-non-sertifikasi');

		var state = {
			certPage: 1,
			nonCertPage: 1,
		};

		var debounceTimer = null;

		function updateSelectVisuals() {
			var selects = [kategoriSel, metodeSel, sertSel, lokasiSel, sortSel];
			var hasFilter = !!(searchInput && searchInput.value.trim());

			selects.forEach(function (sel) {
				if (!sel) return;
				var active = sel.value !== '' && sel.value !== 'default';
				sel.classList.toggle('is-active', active);
				if (active) hasFilter = true;
			});

			if (resetBtn) {
				resetBtn.hidden = !hasFilter;
			}
		}

		function setLoading(target, isLoading) {
			if (target === 'all' || target === 'sertifikasi') {
				if (gridCert) gridCert.classList.toggle('is-loading', isLoading);
			}
			if (target === 'all' || target === 'non-sertifikasi') {
				if (gridNonCert) gridNonCert.classList.toggle('is-loading', isLoading);
			}
		}

		function fetchCatalog(target, scrollSection) {
			target = target || 'all';
			updateSelectVisuals();
			setLoading(target, true);

			var body = new URLSearchParams();
			body.append('action', 'fc_filter_trainings');
			body.append('nonce', window.fcData.nonce);
			body.append('search', searchInput ? searchInput.value.trim() : '');
			body.append('kategori', kategoriSel ? kategoriSel.value : '');
			body.append('metode', metodeSel ? metodeSel.value : '');
			body.append('sertifikasi', sertSel ? sertSel.value : '');
			body.append('lokasi', lokasiSel ? lokasiSel.value : '');
			body.append('sort', sortSel ? sortSel.value : 'default');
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
						pagCert.innerHTML = data.sertifikasi.pagination;
						if (countCert) {
							countCert.textContent = data.sertifikasi.found_posts + ' program';
						}
						if (window.FC && window.FC.initReveal) window.FC.initReveal(gridCert);
					}

					if (data.non_sertifikasi && gridNonCert && pagNonCert) {
						gridNonCert.innerHTML = data.non_sertifikasi.cards;
						pagNonCert.innerHTML = data.non_sertifikasi.pagination;
						if (countNonCert) {
							countNonCert.textContent = data.non_sertifikasi.found_posts + ' program';
						}
						if (window.FC && window.FC.initReveal) window.FC.initReveal(gridNonCert);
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
					if (window.FC && window.FC.toast) {
						window.FC.toast('error', 'Gagal Memuat Data', window.fcData.i18n.networkError);
					}
				})
				.finally(function () {
					setLoading(target, false);
				});
		}

		// Form submit (Cari Pelatihan button or Enter key)
		form.addEventListener('submit', function (e) {
			e.preventDefault();
			state.certPage = 1;
			state.nonCertPage = 1;
			fetchCatalog('all');
		});

		// Live debounced search on typing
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

		// Reset all filters
		if (resetBtn) {
			resetBtn.addEventListener('click', function () {
				if (searchInput) searchInput.value = '';
				if (kategoriSel) kategoriSel.value = '';
				if (metodeSel) metodeSel.value = '';
				if (sertSel) sertSel.value = '';
				if (lokasiSel) lokasiSel.value = '';
				if (sortSel) sortSel.value = 'default';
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
	});
})();
