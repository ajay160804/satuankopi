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

	/* Empty Zircos Chart Placeholders */
	function initCharts() {
		if (typeof Chart === 'undefined') {
			return;
		}

		const borderColor = getCssVar('--border-color', '#e9edf3');
		const mutedColor = getCssVar('--text-muted', '#8b95a7');

		const dailyEl = document.getElementById('chartDailySales');
		if (dailyEl) {
			charts.daily = new Chart(dailyEl.getContext('2d'), {
				type: 'doughnut',
				data: {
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
					cutout: '68%',
					plugins: {
						legend: { display: false },
						tooltip: { enabled: false }
					}
				}
			});
		}

		const statsEl = document.getElementById('chartStatistics');
		if (statsEl) {
			charts.stats = new Chart(statsEl.getContext('2d'), {
				type: 'bar',
				data: {
					labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
					datasets: [
						{
							label: 'Series A',
							data: [0, 0, 0, 0, 0, 0],
							backgroundColor: 'rgba(120, 20, 20, 0.45)',
							borderRadius: 3,
							barPercentage: 0.45
						},
						{
							label: 'Series B',
							data: [0, 0, 0, 0, 0, 0],
							backgroundColor: 'rgba(194, 142, 92, 0.55)',
							borderRadius: 3,
							barPercentage: 0.45
						}
					]
				},
				options: {
					responsive: true,
					maintainAspectRatio: false,
					plugins: {
						legend: { display: false },
						tooltip: { enabled: false }
					},
					scales: {
						x: {
							grid: { display: false },
							border: { display: false },
							ticks: { color: mutedColor, font: { size: 11 } }
						},
						y: {
							min: 0,
							max: 100,
							border: { display: false, dash: [4, 4] },
							grid: { color: borderColor, tickLength: 0 },
							ticks: { stepSize: 25, color: mutedColor, font: { size: 11 } }
						}
					}
				}
			});
		}

		const revenueEl = document.getElementById('chartTotalRevenue');
		if (revenueEl) {
			charts.revenue = new Chart(revenueEl.getContext('2d'), {
				type: 'line',
				data: {
					labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
					datasets: [
						{
							label: 'Series A',
							data: [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
							borderColor: 'rgba(120, 20, 20, 0.45)',
							borderWidth: 2,
							pointRadius: 0
						},
						{
							label: 'Series B',
							data: [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
							borderColor: 'rgba(194, 142, 92, 0.55)',
							borderDash: [4, 4],
							borderWidth: 2,
							pointRadius: 0
						}
					]
				},
				options: {
					responsive: true,
					maintainAspectRatio: false,
					plugins: {
						legend: { display: false },
						tooltip: { enabled: false }
					},
					scales: {
						x: {
							grid: { display: false },
							border: { display: false },
							ticks: { color: mutedColor, font: { size: 11 } }
						},
						y: {
							min: 0,
							max: 100,
							border: { display: false, dash: [4, 4] },
							grid: { color: borderColor, tickLength: 0 },
							ticks: { stepSize: 25, color: mutedColor, font: { size: 11 } }
						}
					}
				}
			});
		}
	}

	function updateChartTheme() {
		const borderColor = getCssVar('--border-color', '#e9edf3');
		const mutedColor = getCssVar('--text-muted', '#8b95a7');

		if (charts.daily) {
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
})();
