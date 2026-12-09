(function () {
	'use strict';

	const THEME_KEY = 'satkop_theme';
	const SIDEBAR_KEY = 'satkop_sidebar_collapsed';
	const charts = {};

	function isMobile() {
		return window.innerWidth < 992;
	}

	function getCssVar(name, fallback) {
		const val = getComputedStyle(document.documentElement).getPropertyValue(name).trim();
		return val || fallback;
	}

	/* Sidebar Toggle */
	const body = document.body;
	const toggleBtn = document.getElementById('btnSidebarToggle');
	const backdrop = document.getElementById('sidebarBackdrop');

	if (!isMobile() && localStorage.getItem(SIDEBAR_KEY) === '1') {
		body.classList.add('sidebar-collapsed');
	}

	if (toggleBtn) {
		toggleBtn.addEventListener('click', function () {
			if (isMobile()) {
				body.classList.toggle('sidebar-mobile-open');
			} else {
				const collapsed = body.classList.toggle('sidebar-collapsed');
				localStorage.setItem(SIDEBAR_KEY, collapsed ? '1' : '0');
			}
		});
	}

	if (backdrop) {
		backdrop.addEventListener('click', function () {
			body.classList.remove('sidebar-mobile-open');
		});
	}

	document.addEventListener('keydown', function (event) {
		if (event.key === 'Escape') {
			body.classList.remove('sidebar-mobile-open');
		}
	});

	window.addEventListener('resize', function () {
		if (!isMobile()) {
			body.classList.remove('sidebar-mobile-open');
		}
	});

	/* Theme Toggle */
	const themeBtn = document.getElementById('btnThemeToggle');
	const themeIcon = document.getElementById('themeToggleIcon');

	function applyTheme(theme) {
		const normalized = theme === 'dark' ? 'dark' : 'light';
		document.documentElement.setAttribute('data-theme', normalized);
		document.documentElement.setAttribute('data-bs-theme', normalized);
		localStorage.setItem(THEME_KEY, normalized);

		if (themeIcon) {
			themeIcon.className = normalized === 'dark' ? 'ti ti-sun' : 'ti ti-moon';
		}

		updateChartTheme();
	}

	if (themeBtn) {
		themeBtn.addEventListener('click', function () {
			const current = document.documentElement.getAttribute('data-theme') || 'light';
			applyTheme(current === 'dark' ? 'light' : 'dark');
		});
	}

	/* Fullscreen Toggle */
	const fullscreenBtn = document.getElementById('btnFullscreen');
	const fullscreenIcon = document.getElementById('fullscreenIcon');

	if (fullscreenBtn) {
		fullscreenBtn.addEventListener('click', function () {
			if (!document.fullscreenElement) {
				document.documentElement.requestFullscreen?.().catch(function () {});
			} else {
				document.exitFullscreen?.().catch(function () {});
			}
		});

		document.addEventListener('fullscreenchange', function () {
			if (fullscreenIcon) {
				fullscreenIcon.className = document.fullscreenElement ? 'ti ti-arrows-minimize' : 'ti ti-maximize';
			}
		});
	}

	/* Dashboard Charts (Live Google Maps Monitoring or Empty Placeholder) */
	function initCharts() {
		if (typeof Chart === 'undefined') {
			return;
		}

		const borderColor = getCssVar('--border-color', '#e9edf3');
		const mutedColor = getCssVar('--text-muted', '#8b95a7');
		const payload = window.SATKOP_DASHBOARD_CHARTS || null;
		const hasRatingData = Boolean(payload && payload.hasRatingData);
		charts.dailyHasData = hasRatingData;

		const dailyEl = document.getElementById('chartDailySales');
		if (dailyEl) {
			charts.daily = new Chart(dailyEl.getContext('2d'), {
				type: 'doughnut',
				data: hasRatingData ? {
					labels: ['5 Bintang', '4 Bintang', '3 Bintang', '2 Bintang', '1 Bintang'],
					datasets: [{
						data: payload.ratingDistribution,
						backgroundColor: ['#781414', '#a33629', '#c28e5c', '#94a3b8', '#cbd5e1'],
						borderWidth: 0,
						hoverOffset: 4
					}]
				} : {
					labels: ['Belum ada data'],
					datasets: [{
						data: [1],
						backgroundColor: [borderColor],
						borderWidth: 0,
						hoverOffset: 0
					}]
				},
				options: {
					responsive: true,
					maintainAspectRatio: false,
					cutout: '66%',
					plugins: {
						legend: { display: false },
						tooltip: { enabled: hasRatingData }
					}
				}
			});
		}

		const statsEl = document.getElementById('chartStatistics');
		if (statsEl) {
			const comp = payload && payload.outletComparison ? payload.outletComparison : null;
			const hasComp = Boolean(comp && comp.reviews && comp.reviews.some(function (v) { return v > 0; }));

			charts.stats = new Chart(statsEl.getContext('2d'), {
				type: 'bar',
				data: hasComp ? {
					labels: comp.labels,
					datasets: [{
						label: 'Total Ulasan',
						data: comp.reviews,
						backgroundColor: ['#781414', '#a33629', '#c28e5c'],
						borderRadius: 5,
						barPercentage: 0.48
					}]
				} : {
					labels: ['Subang', 'Bintaro', 'Purwakarta'],
					datasets: [{
						label: 'Total Ulasan',
						data: [0, 0, 0],
						backgroundColor: 'rgba(120, 20, 20, 0.45)',
						borderRadius: 4,
						barPercentage: 0.45
					}]
				},
				options: {
					responsive: true,
					maintainAspectRatio: false,
					plugins: {
						legend: { display: false },
						tooltip: {
							enabled: hasComp,
							callbacks: {
								afterLabel: function (ctx) {
									if (!comp || !comp.ratings) { return ''; }
									return 'Rating: ' + comp.ratings[ctx.dataIndex] + ' ★';
								}
							}
						}
					},
					scales: {
						x: {
							grid: { display: false },
							border: { display: false },
							ticks: { color: mutedColor, font: { size: 11 } }
						},
						y: {
							beginAtZero: true,
							suggestedMax: hasComp ? undefined : 100,
							border: { display: false, dash: [4, 4] },
							grid: { color: borderColor, tickLength: 0 },
							ticks: { color: mutedColor, font: { size: 11 } }
						}
					}
				}
			});
		}

		const revenueEl = document.getElementById('chartTotalRevenue');
		if (revenueEl) {
			const aspect = payload && payload.aspectScores ? payload.aspectScores : null;
			const hasAspect = Boolean(aspect && aspect.scores && aspect.scores.some(function (v) { return v > 0; }));

			charts.revenue = new Chart(revenueEl.getContext('2d'), {
				type: 'bar',
				data: {
					labels: aspect ? aspect.labels : ['Makanan', 'Layanan', 'Suasana'],
					datasets: [{
						label: 'Skor Rata-rata (Maks 5)',
						data: hasAspect ? aspect.scores : [0, 0, 0],
						backgroundColor: ['#781414', '#a33629', '#c28e5c'],
						borderRadius: 5,
						barPercentage: 0.46
					}]
				},
				options: {
					responsive: true,
					maintainAspectRatio: false,
					plugins: {
						legend: { display: false },
						tooltip: { enabled: hasAspect }
					},
					scales: {
						x: {
							grid: { display: false },
							border: { display: false },
							ticks: { color: mutedColor, font: { size: 11 } }
						},
						y: {
							min: 0,
							max: 5,
							border: { display: false, dash: [4, 4] },
							grid: { color: borderColor, tickLength: 0 },
							ticks: { stepSize: 1, color: mutedColor, font: { size: 11 } }
						}
					}
				}
			});
		}
	}

	function updateChartTheme() {
		const borderColor = getCssVar('--border-color', '#e9edf3');
		const mutedColor = getCssVar('--text-muted', '#8b95a7');

		if (charts.daily && !charts.dailyHasData) {
			charts.daily.data.datasets[0].backgroundColor = [borderColor];
			charts.daily.update('none');
		}

		[charts.stats, charts.revenue].forEach(function (chart) {
			if (!chart) {
				return;
			}
			chart.options.scales.x.ticks.color = mutedColor;
			chart.options.scales.y.ticks.color = mutedColor;
			chart.options.scales.y.grid.color = borderColor;
			chart.update('none');
		});
	}

	applyTheme(localStorage.getItem(THEME_KEY) || 'light');
	initCharts();

	/* Global Yes/Tidak Confirmation Popup for <form data-confirm="..."> */
	var confirmModalEl = document.getElementById('satkopConfirmModal');
	if (confirmModalEl && typeof bootstrap !== 'undefined') {
		var confirmModal = new bootstrap.Modal(confirmModalEl);
		var confirmTitleEl = document.getElementById('satkopConfirmTitle');
		var confirmMsgEl = document.getElementById('satkopConfirmMessage');
		var confirmYesBtn = document.getElementById('satkopConfirmYesBtn');
		var confirmNoBtn = document.getElementById('satkopConfirmNoBtn');
		var confirmIconWrap = document.getElementById('satkopConfirmIconWrap');
		var confirmIcon = document.getElementById('satkopConfirmIcon');
		var pendingForm = null;

		document.addEventListener('submit', function (event) {
			var form = event.target;
			if (!(form instanceof HTMLFormElement)) {
				return;
			}

			var message = form.getAttribute('data-confirm');
			if (!message) {
				return;
			}

			if (form.dataset.confirmed === '1') {
				delete form.dataset.confirmed;
				return;
			}

			event.preventDefault();
			event.stopPropagation();

			if (!form.checkValidity()) {
				form.reportValidity();
				return;
			}

			pendingForm = form;
			var title = form.getAttribute('data-confirm-title') || 'Konfirmasi';
			var yesLabel = form.getAttribute('data-confirm-yes') || 'Ya, Setuju';
			var noLabel = form.getAttribute('data-confirm-no') || 'Tidak';
			var variant = form.getAttribute('data-confirm-variant') || 'primary';

			confirmTitleEl.textContent = title;
			confirmMsgEl.textContent = message;
			confirmYesBtn.textContent = yesLabel;
			confirmNoBtn.textContent = noLabel;

			if (variant === 'danger') {
				confirmYesBtn.className = 'btn btn-danger px-4';
				confirmIconWrap.className = 'confirm-icon-circle is-danger mx-auto mb-3';
				confirmIcon.className = 'ti ti-alert-triangle';
			} else {
				confirmYesBtn.className = 'btn btn-satkop px-4';
				confirmIconWrap.className = 'confirm-icon-circle mx-auto mb-3';
				confirmIcon.className = 'ti ti-help-circle';
			}

			confirmModal.show();

			// Elevate the backdrop created for the confirm modal above any underlying modal
			var backdrops = document.querySelectorAll('.modal-backdrop');
			if (backdrops.length > 0) {
				backdrops[backdrops.length - 1].classList.add('confirm-backdrop');
			}
		}, true);

		confirmYesBtn.addEventListener('click', function () {
			if (!pendingForm) {
				return;
			}
			var formToSubmit = pendingForm;
			pendingForm = null;
			formToSubmit.dataset.confirmed = '1';
			confirmModal.hide();

			if (typeof formToSubmit.requestSubmit === 'function') {
				formToSubmit.requestSubmit();
			} else {
				formToSubmit.submit();
			}
		});

		confirmModalEl.addEventListener('hidden.bs.modal', function () {
			pendingForm = null;
			if (document.querySelector('.modal.show')) {
				document.body.classList.add('modal-open');
			}
		});
	}

	/* Page Transition Loader (Satuan Kopi Culture) */
	function initPageLoader() {
		var loader = document.getElementById('satkopPageLoader');
		if (!loader) {
			return;
		}

		var NAV_KEY = 'satkop_nav_transition';
		var isFromMenu = false;
		try {
			isFromMenu = sessionStorage.getItem(NAV_KEY) === '1';
			sessionStorage.removeItem(NAV_KEY);
		} catch (e) {}

		function hideLoader() {
			loader.classList.remove('is-visible');
		}

		var revealDelay = isFromMenu ? 240 : 140;
		if (document.readyState === 'loading') {
			document.addEventListener('DOMContentLoaded', function () {
				setTimeout(hideLoader, revealDelay);
			});
		} else {
			setTimeout(hideLoader, revealDelay);
		}

		setTimeout(hideLoader, 2000);
		window.addEventListener('pageshow', hideLoader);

		document.addEventListener('click', function (event) {
			if (event.defaultPrevented || event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) {
				return;
			}

			var link = event.target.closest('a.sidebar-link, a.sidebar-brand, .breadcrumb-custom a, .z-pagination a, .z-card-footer a.z-page-btn, .dropdown-menu a.dropdown-item');
			if (!link) {
				return;
			}

			var rawHref = link.getAttribute('href') || '';
			if (rawHref === '' || rawHref.charAt(0) === '#' || rawHref.indexOf('javascript:') === 0) {
				return;
			}

			if (link.target === '_blank' || link.hasAttribute('download')) {
				return;
			}

			if (link.origin !== window.location.origin || link.href === window.location.href) {
				return;
			}

			event.preventDefault();
			body.classList.remove('sidebar-mobile-open');

			try {
				sessionStorage.setItem(NAV_KEY, '1');
			} catch (e) {}

			loader.classList.add('is-visible');
			setTimeout(function () {
				window.location.href = link.href;
			}, 150);
		});
	}

	initPageLoader();
})();
