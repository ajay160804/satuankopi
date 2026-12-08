<?php
$stats = $stats ?? [
	'total_visitors' => [
		'label' => 'TOTAL VISITORS',
		'value' => '0',
		'delta' => '0%',
		'caption' => 'Since last month',
		'icon' => 'globe',
	],
	'unique_visitors' => [
		'label' => 'UNIQUE VISITORS',
		'value' => '0',
		'delta' => '0%',
		'caption' => 'Compared to last week',
		'icon' => 'eye',
	],
	'page_views' => [
		'label' => 'PAGE VIEWS',
		'value' => '0',
		'delta' => '0%',
		'caption' => 'Compared to last month',
		'icon' => 'bars',
	],
	'bounce_rate' => [
		'label' => 'BOUNCE RATE',
		'value' => '0%',
		'delta' => '0%',
		'caption' => 'Compared to last month',
		'icon' => 'return',
	],
];

$brands = $brands ?? [];
$signups = $signups ?? [];
?>

<div class="page-title-bar">
	<h1 class="page-title">Dashboard</h1>
	<ol class="breadcrumb-custom">
		<li><a href="<?= e(base_url()) ?>">Satuan Kopi</a></li>
		<li><i class="ti ti-chevron-right" style="font-size: 12px;"></i></li>
		<li>Dashboard</li>
	</ol>
</div>

<!-- Row 1: 4 KPI Stat Cards -->
<div class="row g-3 mb-3">
	<?php foreach ($stats as $stat): ?>
		<div class="col-12 col-sm-6 col-xl-3">
			<div class="z-card kpi-card flex-row">
				<div>
					<div class="kpi-label"><?= e($stat['label']) ?></div>
					<div class="kpi-value"><?= e($stat['value']) ?></div>
					<div class="kpi-trend">
						<span class="kpi-trend-badge"><?= e($stat['delta']) ?></span>
						<span>&bull; <?= e($stat['caption']) ?></span>
					</div>
				</div>
				<div class="kpi-watermark" aria-hidden="true">
					<?php if ($stat['icon'] === 'globe'): ?>
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
							<circle cx="12" cy="12" r="9"></circle>
							<path d="M3.6 9h16.8"></path>
							<path d="M3.6 15h16.8"></path>
							<path d="M11.5 3a17 17 0 0 0 0 18"></path>
							<path d="M12.5 3a17 17 0 0 1 0 18"></path>
						</svg>
					<?php elseif ($stat['icon'] === 'eye'): ?>
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
							<path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"></path>
							<path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"></path>
						</svg>
					<?php elseif ($stat['icon'] === 'bars'): ?>
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
							<path d="M3 12m0 1a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v6a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1z"></path>
							<path d="M9 8m0 1a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v10a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1z"></path>
							<path d="M15 4m0 1a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v14a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1z"></path>
							<path d="M4 20h14"></path>
						</svg>
					<?php else: ?>
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
							<path d="M9 14l-4 -4l4 -4"></path>
							<path d="M5 10h11a4 4 0 1 1 0 8h-1"></path>
						</svg>
					<?php endif; ?>
				</div>
			</div>
		</div>
	<?php endforeach; ?>
</div>

<!-- Row 2: 3 Chart Cards -->
<div class="row g-3 mb-3">
	<div class="col-12 col-lg-4">
		<div class="z-card">
			<div class="z-card-header">
				<div>
					<h2 class="z-card-title">Daily Sales</h2>
					<p class="z-card-subtitle">Belum ada periode</p>
				</div>
				<div class="dropdown">
					<button type="button" class="z-card-menu-btn" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Daily Sales Menu">
						<i class="ti ti-dots-vertical"></i>
					</button>
					<ul class="dropdown-menu dropdown-menu-end">
						<li><a class="dropdown-item" href="javascript:void(0)">Refresh</a></li>
						<li><a class="dropdown-item" href="javascript:void(0)">Export</a></li>
					</ul>
				</div>
			</div>
			<div class="z-card-body d-flex flex-column justify-content-between">
				<div class="chart-stage">
					<canvas id="chartDailySales"></canvas>
					<div class="chart-empty-overlay">
						<span class="chart-empty-pill">Belum ada data</span>
					</div>
				</div>
				<div class="chart-legend-row">
					<span class="legend-item"><span class="legend-dot"></span>Category A</span>
					<span class="legend-item"><span class="legend-dot"></span>Category B</span>
					<span class="legend-item"><span class="legend-dot"></span>Category C</span>
				</div>
			</div>
		</div>
	</div>

	<div class="col-12 col-lg-4">
		<div class="z-card">
			<div class="z-card-header">
				<div>
					<h2 class="z-card-title">Statistics</h2>
					<p class="z-card-subtitle">Belum ada periode</p>
				</div>
				<div class="dropdown">
					<button type="button" class="z-card-menu-btn" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Statistics Menu">
						<i class="ti ti-dots-vertical"></i>
					</button>
					<ul class="dropdown-menu dropdown-menu-end">
						<li><a class="dropdown-item" href="javascript:void(0)">Refresh</a></li>
						<li><a class="dropdown-item" href="javascript:void(0)">Export</a></li>
					</ul>
				</div>
			</div>
			<div class="z-card-body d-flex flex-column justify-content-between">
				<div class="chart-stage">
					<canvas id="chartStatistics"></canvas>
					<div class="chart-empty-overlay">
						<span class="chart-empty-pill">Belum ada data</span>
					</div>
				</div>
				<div class="chart-legend-row">
					<span class="legend-item"><span class="legend-dot legend-dot-maroon"></span>Open Campaign</span>
					<span class="legend-item"><span class="legend-dot legend-dot-cream"></span>Marketing Cost</span>
				</div>
			</div>
		</div>
	</div>

	<div class="col-12 col-lg-4">
		<div class="z-card">
			<div class="z-card-header">
				<div>
					<h2 class="z-card-title">Total Revenue</h2>
					<p class="z-card-subtitle">Belum ada periode</p>
				</div>
				<div class="dropdown">
					<button type="button" class="z-card-menu-btn" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Total Revenue Menu">
						<i class="ti ti-dots-vertical"></i>
					</button>
					<ul class="dropdown-menu dropdown-menu-end">
						<li><a class="dropdown-item" href="javascript:void(0)">Refresh</a></li>
						<li><a class="dropdown-item" href="javascript:void(0)">Export</a></li>
					</ul>
				</div>
			</div>
			<div class="z-card-body d-flex flex-column justify-content-between">
				<div class="chart-stage">
					<canvas id="chartTotalRevenue"></canvas>
					<div class="chart-empty-overlay">
						<span class="chart-empty-pill">Belum ada data</span>
					</div>
				</div>
				<div class="chart-legend-row">
					<span class="legend-item"><span class="legend-dot legend-dot-maroon"></span>Orders</span>
					<span class="legend-item"><span class="legend-dot legend-dot-cream"></span>Delivered</span>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- Row 3: 2 Listing Table Cards -->
<div class="row g-3">
	<div class="col-12 col-xl-6">
		<div class="z-card">
			<div class="z-card-header align-items-center">
				<h2 class="z-card-title">Brands Listing</h2>
				<button type="button" class="btn btn-satkop">
					<span>Add Brand</span>
					<i class="ti ti-plus"></i>
				</button>
			</div>

			<div class="table-summary-strip">
				0 Active brands out of 0
			</div>

			<div class="table-responsive">
				<table class="z-table">
					<thead>
						<tr>
							<th scope="col">Name / Category</th>
							<th scope="col">Established</th>
							<th scope="col">Stores</th>
							<th scope="col">Products</th>
							<th scope="col">Status</th>
						</tr>
					</thead>
					<tbody>
						<?php if (empty($brands)): ?>
							<tr>
								<td colspan="5" class="table-empty-state">
									<i class="ti ti-database-off table-empty-icon"></i>
									Belum ada data
								</td>
							</tr>
						<?php else: ?>
							<?php foreach ($brands as $brand): ?>
								<tr>
									<td><?= e($brand['name'] ?? '') ?></td>
									<td><?= e($brand['established'] ?? '-') ?></td>
									<td><?= e($brand['stores'] ?? 0) ?></td>
									<td><?= e($brand['products'] ?? 0) ?></td>
									<td><?= e($brand['status'] ?? '-') ?></td>
								</tr>
							<?php endforeach; ?>
						<?php endif; ?>
					</tbody>
				</table>
			</div>

			<div class="z-card-footer">
				<span>Showing <?= count($brands) ?> of <?= count($brands) ?> Results</span>
				<div class="z-pagination" aria-label="Brands Pagination">
					<button type="button" class="z-page-btn" disabled aria-label="Previous"><i class="ti ti-chevron-left"></i></button>
					<button type="button" class="z-page-btn active">1</button>
					<button type="button" class="z-page-btn" disabled aria-label="Next"><i class="ti ti-chevron-right"></i></button>
				</div>
			</div>
		</div>
	</div>

	<div class="col-12 col-xl-6">
		<div class="z-card">
			<div class="z-card-header align-items-center">
				<h2 class="z-card-title">Recent New Signup</h2>
				<div class="d-flex align-items-center gap-2">
					<button type="button" class="btn btn-satkop-subtle">
						<span>Import</span>
						<i class="ti ti-upload"></i>
					</button>
					<button type="button" class="btn btn-satkop">
						<span>Export</span>
						<i class="ti ti-download"></i>
					</button>
				</div>
			</div>

			<div class="table-summary-strip">
				0 Active users out of 0
			</div>

			<div class="table-responsive">
				<table class="z-table">
					<thead>
						<tr>
							<th scope="col">Name</th>
							<th scope="col">Email</th>
							<th scope="col">Role</th>
							<th scope="col">Status</th>
						</tr>
					</thead>
					<tbody>
						<?php if (empty($signups)): ?>
							<tr>
								<td colspan="4" class="table-empty-state">
									<i class="ti ti-users-minus table-empty-icon"></i>
									Belum ada data
								</td>
							</tr>
						<?php else: ?>
							<?php foreach ($signups as $signup): ?>
								<tr>
									<td><?= e($signup['name'] ?? '') ?></td>
									<td><?= e($signup['email'] ?? '') ?></td>
									<td><?= e($signup['role'] ?? '') ?></td>
									<td><?= e($signup['status'] ?? '') ?></td>
								</tr>
							<?php endforeach; ?>
						<?php endif; ?>
					</tbody>
				</table>
			</div>

			<div class="z-card-footer">
				<span>Showing <?= count($signups) ?> of <?= count($signups) ?> Results</span>
				<div class="z-pagination" aria-label="Signups Pagination">
					<button type="button" class="z-page-btn" disabled aria-label="Previous"><i class="ti ti-chevron-left"></i></button>
					<button type="button" class="z-page-btn active">1</button>
					<button type="button" class="z-page-btn" disabled aria-label="Next"><i class="ti ti-chevron-right"></i></button>
				</div>
			</div>
		</div>
	</div>
</div>
