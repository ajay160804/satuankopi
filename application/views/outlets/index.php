<div class="page-title-bar">
	<h1 class="page-title">Outlet &amp; Reservasi</h1>
	<ol class="breadcrumb-custom">
		<li><a href="<?= e(base_url()) ?>">Satuan Kopi</a></li>
		<li><i class="ti ti-chevron-right" style="font-size: 12px;"></i></li>
		<li>Outlet &amp; Reservasi</li>
	</ol>
</div>

<?php if ($message = $this->session->flashdata('success')): ?>
	<div class="alert alert-success alert-dismissible fade show" role="alert">
		<i class="ti ti-circle-check me-1"></i> <?= e($message) ?>
		<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
	</div>
<?php endif; ?>

<div class="z-card">
	<div class="z-card-header align-items-center">
		<div>
			<h2 class="z-card-title">Daftar Outlet Satuan Kopi</h2>
			<p class="z-card-subtitle">Lokasi, jam operasional, jalur reservasi WhatsApp/Instagram, dan tautan Google Maps</p>
		</div>
		<a href="<?= e(site_url('outlets/create')) ?>" class="btn btn-satkop">
			<i class="ti ti-plus"></i>
			<span>Tambah Outlet</span>
		</a>
	</div>

	<div class="table-responsive">
		<table class="z-table">
			<thead>
				<tr>
					<th scope="col">Urutan</th>
					<th scope="col">Outlet &amp; Kota</th>
					<th scope="col">Alamat</th>
					<th scope="col">Jam Buka</th>
					<th scope="col">Jalur Reservasi</th>
					<th scope="col">Status</th>
					<th scope="col" class="text-end">Aksi</th>
				</tr>
			</thead>
			<tbody>
				<?php if (empty($outlets)): ?>
					<tr>
						<td colspan="7" class="table-empty-state">
							<i class="ti ti-map-pin-off table-empty-icon"></i>
							Belum ada data outlet.
						</td>
					</tr>
				<?php else: ?>
					<?php foreach ($outlets as $outlet): ?>
						<tr>
							<td><span class="badge badge-soft-maroon">#<?= e($outlet->sort_order) ?></span></td>
							<td>
								<div class="fw-semibold"><?= e($outlet->name) ?></div>
								<div class="text-muted" style="font-size: 0.78rem;"><?= e($outlet->city) ?></div>
							</td>
							<td style="max-width: 280px; font-size: 0.8rem;"><?= e($outlet->address) ?></td>
							<td style="white-space: nowrap;"><?= e($outlet->opening_hours) ?></td>
							<td>
								<span class="badge badge-soft-maroon text-uppercase"><?= e($outlet->reservation_type) ?></span>
								<div class="text-muted mt-1" style="font-size: 0.76rem;"><?= e($outlet->reservation_label) ?></div>
							</td>
							<td>
								<?php if ((int) $outlet->is_active === 1): ?>
									<span class="badge badge-soft-success">Aktif</span>
								<?php else: ?>
									<span class="badge badge-soft-secondary">Nonaktif</span>
								<?php endif; ?>
							</td>
							<td class="text-end">
								<div class="d-inline-flex gap-1">
									<a href="<?= e(site_url('outlets/edit/' . $outlet->id)) ?>" class="btn btn-sm btn-satkop-subtle">
										<i class="ti ti-edit"></i> Edit
									</a>
									<form method="post" action="<?= e(site_url('outlets/delete/' . $outlet->id)) ?>" onsubmit="return confirm('Hapus outlet ini?')">
										<?= csrf_field() ?>
										<button type="submit" class="btn btn-sm btn-outline-danger">
											<i class="ti ti-trash"></i>
										</button>
									</form>
								</div>
							</td>
						</tr>
					<?php endforeach; ?>
				<?php endif; ?>
			</tbody>
		</table>
	</div>

	<div class="z-card-footer">
		<span>Total <?= count($outlets) ?> outlet</span>
		<a href="<?= e(site_url('api/outlets')) ?>" target="_blank" class="btn btn-satkop-outline">
			<i class="ti ti-external-link"></i> Lihat JSON /api/outlets
		</a>
	</div>
</div>
