<?php
$reviews     = $reviewsPagination['data'] ?? [];
$starTotals  = $summary['star_totals'] ?? [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
$starSum     = (int) ($summary['star_sum'] ?? 0);
$hasStarData = $starSum > 0;

$buildDashUrl = static function (?int $outletId, ?int $star = null): string {
	$params = [];
	if ($outletId !== null) {
		$params['outlet'] = $outletId;
	}
	if ($star !== null) {
		$params['star'] = $star;
	}
	return site_url('dashboard') . (!empty($params) ? '?' . http_build_query($params) : '');
};

$renderStars = static function (int $rating): string {
	$html = '<span class="star-row" aria-label="' . e($rating) . ' dari 5 bintang">';
	for ($i = 1; $i <= 5; $i++) {
		$cls = $i <= $rating ? 'ti ti-star-filled star-gold' : 'ti ti-star star-muted';
		$html .= '<i class="' . $cls . '"></i>';
	}
	$html .= '</span>';
	return $html;
};
?>

<div class="page-title-bar">
	<div>
		<h1 class="page-title">Dashboard Monitoring Outlet</h1>
		<div class="text-muted" style="font-size: 0.78rem;">
			<?php if (!empty($latestSyncAt)): ?>
				<i class="ti ti-clock-check me-1"></i> Terakhir sinkron: <strong><?= e($latestSyncAt) ?> WIB</strong>
			<?php else: ?>
				<i class="ti ti-alert-circle me-1"></i> Belum pernah sinkronisasi data Google Maps
			<?php endif; ?>
		</div>
	</div>

	<div class="d-flex align-items-center gap-2 flex-wrap">
		<div class="outlet-filter-group" role="group" aria-label="Filter Outlet">
			<a href="<?= e($buildDashUrl(null, $selectedStar)) ?>"
				class="outlet-pill <?= $selectedOutletId === null ? 'active' : '' ?>">
				Semua (<?= e(count($allOutlets)) ?>)
			</a>
			<?php foreach ($allOutlets as $out): ?>
				<a href="<?= e($buildDashUrl((int) $out->outlet_id, $selectedStar)) ?>"
					class="outlet-pill <?= $selectedOutletId === (int) $out->outlet_id ? 'active' : '' ?>">
					<?= e($out->city) ?>
				</a>
			<?php endforeach; ?>
		</div>

		<form method="post"
			action="<?= e(site_url('dashboard/sync')) ?>"
			data-confirm="Apakah Anda setuju menarik data rating, ulasan, dan foto terbaru dari Google Maps untuk <?= $selectedOutletId !== null ? 'outlet yang dipilih' : 'seluruh 3 outlet' ?>?"
			data-confirm-title="Konfirmasi Sync Live"
			data-confirm-yes="Ya, Sync Sekarang"
			data-confirm-no="Tidak">
			<?= csrf_field() ?>
			<?php if ($selectedOutletId !== null): ?>
				<input type="hidden" name="outlet_id" value="<?= e($selectedOutletId) ?>">
			<?php endif; ?>
			<button type="submit" class="btn btn-satkop">
				<i class="ti ti-refresh"></i>
				<span>Sync Live Google</span>
			</button>
		</form>
	</div>
</div>

<?php if ($message = $this->session->flashdata('success')): ?>
	<div class="alert alert-success alert-dismissible fade show" role="alert">
		<i class="ti ti-circle-check me-1"></i> <?= e($message) ?>
		<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
	</div>
<?php endif; ?>

<?php if ($errMsg = $this->session->flashdata('error')): ?>
	<div class="alert alert-danger alert-dismissible fade show" role="alert">
		<i class="ti ti-alert-circle me-1"></i> <?= e($errMsg) ?>
		<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
	</div>
<?php endif; ?>

<!-- Row 1: 4 KPI Cards -->
<div class="row g-3 mb-3">
	<div class="col-12 col-sm-6 col-xl-3">
		<div class="z-card kpi-card flex-row">
			<div>
				<div class="kpi-label">Rating Rata-rata</div>
				<div class="kpi-value"><?= e(number_format((float) $summary['avg_rating'], 2)) ?> <span style="font-size: 1rem; color: #f59e0b;">★</span></div>
				<div class="kpi-trend">
					<span class="kpi-trend-badge"><?= e($summary['outlet_total']) ?> outlet</span>
					<span>&bull; Google Maps</span>
				</div>
			</div>
			<div class="kpi-watermark" aria-hidden="true">
				<i class="ti ti-star" style="font-size: 40px;"></i>
			</div>
		</div>
	</div>

	<div class="col-12 col-sm-6 col-xl-3">
		<div class="z-card kpi-card flex-row">
			<div>
				<div class="kpi-label">Total Ulasan Google</div>
				<div class="kpi-value"><?= e(number_format((int) $summary['total_reviews'], 0, ',', '.')) ?></div>
				<div class="kpi-trend">
					<span class="kpi-trend-badge"><?= e($summary['aspect']['review_count']) ?></span>
					<span>ulasan tersimpan lokal</span>
				</div>
			</div>
			<div class="kpi-watermark" aria-hidden="true">
				<i class="ti ti-message-circle-2" style="font-size: 40px;"></i>
			</div>
		</div>
	</div>

	<div class="col-12 col-sm-6 col-xl-3">
		<div class="z-card kpi-card flex-row">
			<div>
				<div class="kpi-label">Status Outlet Live</div>
				<div class="kpi-value"><?= e($summary['open_count']) ?> / <?= e($summary['outlet_total']) ?> Buka</div>
				<div class="kpi-trend">
					<span class="kpi-trend-badge"><?= e($syncedCount) ?> tersinkron</span>
					<span>&bull; Operasional</span>
				</div>
			</div>
			<div class="kpi-watermark" aria-hidden="true">
				<i class="ti ti-building-store" style="font-size: 40px;"></i>
			</div>
		</div>
	</div>

	<div class="col-12 col-sm-6 col-xl-3">
		<div class="z-card kpi-card flex-row">
			<div>
				<div class="kpi-label">Ulasan Bintang 5 &amp; Foto</div>
				<div class="kpi-value"><?= e(number_format((float) $summary['star_5_pct'], 1)) ?>%</div>
				<div class="kpi-trend">
					<span class="kpi-trend-badge"><?= e($summary['photo_count']) ?> foto</span>
					<span>dari pelanggan</span>
				</div>
			</div>
			<div class="kpi-watermark" aria-hidden="true">
				<i class="ti ti-camera" style="font-size: 40px;"></i>
			</div>
		</div>
	</div>
</div>

<!-- Row 2: 3 Live Monitoring Chart Cards -->
<div class="row g-3 mb-3">
	<div class="col-12 col-lg-4">
		<div class="z-card">
			<div class="z-card-header">
				<div>
					<h2 class="z-card-title">Distribusi Rating Bintang</h2>
					<p class="z-card-subtitle">Proporsi bintang 5★ sampai 1★ dari total <?= e(number_format($starSum, 0, ',', '.')) ?> ulasan</p>
				</div>
			</div>
			<div class="z-card-body d-flex flex-column justify-content-between">
				<div class="chart-stage">
					<canvas id="chartDailySales"></canvas>
					<?php if (!$hasStarData): ?>
						<div class="chart-empty-overlay">
							<span class="chart-empty-pill">Klik "Sync Live Google"</span>
						</div>
					<?php endif; ?>
				</div>
				<div class="chart-legend-row">
					<span class="legend-item"><span class="legend-dot" style="background:#781414;"></span>5★ (<?= e(number_format($starTotals[5], 0, ',', '.')) ?>)</span>
					<span class="legend-item"><span class="legend-dot" style="background:#a33629;"></span>4★ (<?= e(number_format($starTotals[4], 0, ',', '.')) ?>)</span>
					<span class="legend-item"><span class="legend-dot" style="background:#c28e5c;"></span>3★ (<?= e(number_format($starTotals[3], 0, ',', '.')) ?>)</span>
					<span class="legend-item"><span class="legend-dot" style="background:#94a3b8;"></span>1–2★ (<?= e(number_format($starTotals[2] + $starTotals[1], 0, ',', '.')) ?>)</span>
				</div>
			</div>
		</div>
	</div>

	<div class="col-12 col-lg-4">
		<div class="z-card">
			<div class="z-card-header">
				<div>
					<h2 class="z-card-title">Perbandingan 3 Outlet</h2>
					<p class="z-card-subtitle">Jumlah ulasan Google per cabang</p>
				</div>
			</div>
			<div class="z-card-body d-flex flex-column justify-content-between">
				<div class="chart-stage">
					<canvas id="chartStatistics"></canvas>
					<?php if ($syncedCount === 0): ?>
						<div class="chart-empty-overlay">
							<span class="chart-empty-pill">Belum ada data sync</span>
						</div>
					<?php endif; ?>
				</div>
				<div class="chart-legend-row">
					<?php foreach ($allOutlets as $out): ?>
						<span class="legend-item">
							<span class="legend-dot legend-dot-maroon"></span>
							<?= e($out->city) ?>: <strong><?= e(number_format((float) $out->rating, 1)) ?>★</strong>
						</span>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</div>

	<div class="col-12 col-lg-4">
		<div class="z-card">
			<div class="z-card-header">
				<div>
					<h2 class="z-card-title">Skor Keterangan Pelanggan</h2>
					<p class="z-card-subtitle">Rata-rata penilaian Makanan, Layanan, dan Suasana (skala 5)</p>
				</div>
			</div>
			<div class="z-card-body d-flex flex-column justify-content-between">
				<div class="chart-stage">
					<canvas id="chartTotalRevenue"></canvas>
					<?php if ($summary['aspect']['review_count'] === 0): ?>
						<div class="chart-empty-overlay">
							<span class="chart-empty-pill">Belum ada data ulasan</span>
						</div>
					<?php endif; ?>
				</div>
				<div class="chart-legend-row">
					<span class="legend-item"><span class="legend-dot" style="background:#781414;"></span>Makanan: <strong><?= e($summary['aspect']['makanan']) ?></strong></span>
					<span class="legend-item"><span class="legend-dot" style="background:#a33629;"></span>Layanan: <strong><?= e($summary['aspect']['layanan']) ?></strong></span>
					<span class="legend-item"><span class="legend-dot" style="background:#c28e5c;"></span>Suasana: <strong><?= e($summary['aspect']['suasana']) ?></strong></span>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- Row 3: Live 3 Outlets Status & Live Customer Reviews + Photos -->
<div class="row g-3">
	<div class="col-12 col-xl-5">
		<div class="z-card">
			<div class="z-card-header align-items-center">
				<div>
					<h2 class="z-card-title">Status Live 3 Outlet</h2>
					<p class="z-card-subtitle">Rating, jam buka/tutup, foto utama &amp; alamat Google Maps</p>
				</div>
				<a href="<?= e(site_url('outlets')) ?>" class="btn btn-sm btn-satkop-subtle">Kelola Outlet</a>
			</div>

			<div class="z-card-body pt-0">
				<?php foreach ($scopedOutlets as $out): ?>
					<?php
					$isOpen = stripos((string) $out->open_state, 'Buka') === 0;
					$isClosed = stripos((string) $out->open_state, 'Tutup') === 0;
					?>
					<div class="outlet-monitor-card">
						<div class="d-flex gap-3">
							<?php if (!empty($out->thumbnail_url)): ?>
								<img src="<?= e($out->thumbnail_url) ?>" alt="<?= e($out->google_title) ?>" class="outlet-thumb">
							<?php else: ?>
								<div class="outlet-thumb outlet-thumb-empty"><i class="ti ti-building-store"></i></div>
							<?php endif; ?>

							<div class="flex-grow-1 min-w-0">
								<div class="d-flex justify-content-between align-items-start gap-2 flex-wrap">
									<div>
										<div class="fw-semibold" style="font-size: 0.92rem;"><?= e($out->google_title ?: $out->name) ?></div>
										<div class="text-muted" style="font-size: 0.75rem;"><?= e($out->city) ?><?= $out->category_label ? ' • ' . e($out->category_label) : '' ?></div>
									</div>
									<?php if (!empty($out->open_state)): ?>
										<span class="badge <?= $isOpen ? 'badge-soft-success' : ($isClosed ? 'badge-soft-danger' : 'badge-soft-secondary') ?>">
											<?= e($out->open_state) ?>
										</span>
									<?php else: ?>
										<span class="badge badge-soft-secondary">Belum sync</span>
									<?php endif; ?>
								</div>

								<div class="d-flex align-items-center gap-2 mt-2 flex-wrap">
									<span class="fw-bold" style="font-size: 0.92rem;"><?= e(number_format((float) $out->rating, 1)) ?></span>
									<?= $renderStars((int) round((float) $out->rating)) ?>
									<span class="text-muted" style="font-size: 0.78rem;">(<?= e(number_format((int) $out->total_reviews, 0, ',', '.')) ?> ulasan)</span>
									<?php if (!empty($out->price_range)): ?>
										<span class="aspect-chip"><?= e($out->price_range) ?></span>
									<?php endif; ?>
								</div>

								<div class="text-muted mt-1" style="font-size: 0.76rem;"><?= e($out->google_address) ?></div>

								<div class="d-flex align-items-center justify-content-between gap-2 mt-2 pt-2 border-top flex-wrap" style="border-color: var(--border-color) !important;">
									<span class="text-muted" style="font-size: 0.72rem;">
										<?= $out->synced_at ? 'Sync: ' . e($out->synced_at) : 'Belum pernah disinkron' ?>
									</span>
									<div class="d-inline-flex gap-1">
										<?php if (!empty($out->maps_url)): ?>
											<a href="<?= e($out->maps_url) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-satkop-subtle" style="font-size: 0.72rem; padding: 0.22rem 0.55rem;">
												<i class="ti ti-map-pin"></i> Maps
											</a>
										<?php endif; ?>
										<form method="post"
											action="<?= e(site_url('dashboard/sync')) ?>"
											data-confirm="Sinkronkan data live Google Maps untuk <?= e($out->name) ?>?"
											data-confirm-title="Konfirmasi Sync"
											data-confirm-yes="Ya, Sync"
											data-confirm-no="Tidak">
											<?= csrf_field() ?>
											<input type="hidden" name="outlet_id" value="<?= e($out->outlet_id) ?>">
											<button type="submit" class="btn btn-sm btn-satkop-outline" style="font-size: 0.72rem; padding: 0.22rem 0.55rem;">
												<i class="ti ti-refresh"></i> Sync
											</button>
										</form>
									</div>
								</div>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>

	<div class="col-12 col-xl-7">
		<div class="z-card">
			<div class="z-card-header align-items-center flex-wrap">
				<div>
					<h2 class="z-card-title">Ulasan, Keterangan &amp; Foto Pelanggan</h2>
					<p class="z-card-subtitle">Komentar terbaru lengkap dengan skor Makanan/Layanan/Suasana dan foto pengunjung</p>
				</div>

				<div class="outlet-filter-group" role="group" aria-label="Filter Bintang">
					<a href="<?= e($buildDashUrl($selectedOutletId, null)) ?>" class="outlet-pill <?= $selectedStar === null ? 'active' : '' ?>">Semua</a>
					<?php for ($s = 5; $s >= 1; $s--): ?>
						<a href="<?= e($buildDashUrl($selectedOutletId, $s)) ?>" class="outlet-pill <?= $selectedStar === $s ? 'active' : '' ?>"><?= e($s) ?>★</a>
					<?php endfor; ?>
				</div>
			</div>

			<div class="z-card-body pt-0">
				<?php if (empty($reviews)): ?>
					<div class="text-center py-5 text-muted">
						<i class="ti ti-message-off d-block fs-2 mb-2 opacity-50"></i>
						Belum ada ulasan pada filter ini. Klik <strong>Sync Live Google</strong> untuk mengambil ulasan terbaru.
					</div>
				<?php else: ?>
					<div class="review-list">
						<?php foreach ($reviews as $rev): ?>
							<div class="review-item">
								<div class="d-flex justify-content-between align-items-start gap-2 flex-wrap">
									<div class="d-flex align-items-center gap-2">
										<?php if (!empty($rev->author_avatar)): ?>
											<img src="<?= e($rev->author_avatar) ?>" alt="<?= e($rev->author_name) ?>" class="review-avatar">
										<?php else: ?>
											<span class="review-avatar review-avatar-fallback"><?= e(strtoupper(substr((string) $rev->author_name, 0, 1))) ?></span>
										<?php endif; ?>
										<div>
											<div class="fw-semibold" style="font-size: 0.86rem;"><?= e($rev->author_name) ?></div>
											<div class="d-flex align-items-center gap-2 flex-wrap" style="font-size: 0.74rem;">
												<?= $renderStars((int) $rev->rating) ?>
												<span class="text-muted"><?= e($rev->review_date_label ?: ($rev->reviewed_at ?? '-')) ?></span>
											</div>
										</div>
									</div>

									<div class="d-flex align-items-center gap-2">
										<span class="badge badge-soft-maroon"><?= e($rev->outlet_city ?: $rev->outlet_name) ?></span>
										<?php if (!empty($rev->review_link)): ?>
											<a href="<?= e($rev->review_link) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-satkop-subtle" style="padding: 0.18rem 0.45rem; font-size: 0.72rem;" title="Buka di Google Maps">
												<i class="ti ti-external-link"></i>
											</a>
										<?php endif; ?>
									</div>
								</div>

								<?php if (!empty($rev->snippet)): ?>
									<p class="mt-2 mb-0" style="font-size: 0.84rem; line-height: 1.5;"><?= e($rev->snippet) ?></p>
								<?php endif; ?>

								<?php if (!empty($rev->details)): ?>
									<div class="d-flex flex-wrap gap-1 mt-2">
										<?php foreach ($rev->details as $aspectKey => $aspectVal): ?>
											<span class="aspect-chip">
												<?= e(ucfirst((string) $aspectKey)) ?>: <strong><?= e(is_scalar($aspectVal) ? (string) $aspectVal : '') ?></strong>
											</span>
										<?php endforeach; ?>
									</div>
								<?php endif; ?>

								<?php if (!empty($rev->images)): ?>
									<div class="d-flex flex-wrap gap-2 mt-2">
										<?php foreach ($rev->images as $imgUrl): ?>
											<button type="button"
												class="review-photo-btn js-review-photo"
												data-photo="<?= e($imgUrl) ?>"
												data-caption="<?= e($rev->author_name . ' • ' . ($rev->outlet_name ?? '')) ?>">
												<img src="<?= e($imgUrl) ?>" alt="Foto ulasan <?= e($rev->author_name) ?>" class="review-photo-thumb">
											</button>
										<?php endforeach; ?>
									</div>
								<?php endif; ?>
							</div>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>

			<?php
			$this->load->view('partials/pagination', [
				'pagination'  => $reviewsPagination,
				'baseUrl'     => site_url('dashboard'),
				'queryParams' => [
					'outlet' => $selectedOutletId,
					'star'   => $selectedStar,
				],
			]);
			?>
		</div>
	</div>
</div>

<!-- Modal Preview Foto Pelanggan -->
<div class="modal fade" id="photoPreviewModal" tabindex="-1" aria-labelledby="photoPreviewTitle" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title fw-semibold" id="photoPreviewTitle">Foto Pelanggan</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body text-center p-3">
				<img src="" alt="Preview Foto Ulasan" id="photoPreviewImg" style="max-width: 100%; max-height: 70vh; border-radius: 6px;">
			</div>
		</div>
	</div>
</div>

<script>
window.SATKOP_DASHBOARD_CHARTS = <?= json_encode($chartPayload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;

(function () {
	var modalEl = document.getElementById('photoPreviewModal');
	if (!modalEl) {
		return;
	}
	document.querySelectorAll('.js-review-photo').forEach(function (btn) {
		btn.addEventListener('click', function () {
			document.getElementById('photoPreviewImg').src = btn.getAttribute('data-photo') || '';
			document.getElementById('photoPreviewTitle').textContent = btn.getAttribute('data-caption') || 'Foto Pelanggan';
			new bootstrap.Modal(modalEl).show();
		});
	});
})();
</script>
