<div class="page-title-bar">
	<h1 class="page-title">Daftar Menu</h1>
	<ol class="breadcrumb-custom">
		<li><a href="<?= e(base_url()) ?>">Satuan Kopi</a></li>
		<li><i class="ti ti-chevron-right" style="font-size: 12px;"></i></li>
		<li>Daftar Menu</li>
	</ol>
</div>

<?php if ($message = $this->session->flashdata('success')): ?>
	<div class="alert alert-success alert-dismissible fade show" role="alert">
		<i class="ti ti-circle-check me-1"></i> <?= e($message) ?>
		<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
	</div>
<?php endif; ?>

<div class="z-card">
	<div class="z-card-header align-items-center flex-wrap">
		<div>
			<h2 class="z-card-title">Daftar Menu Satuan Kopi</h2>
			<p class="z-card-subtitle">Kelola item menu, harga Rupiah, badge Favorit, dan tampil di landing page</p>
		</div>
		<div class="d-flex align-items-center gap-2 flex-wrap">
			<form method="get" action="<?= e(site_url('menus')) ?>" class="d-flex align-items-center gap-2">
				<select name="category" class="form-select form-select-sm" onchange="this.form.submit()" aria-label="Filter kategori">
					<option value="">Semua Kategori</option>
					<?php foreach ($categories as $cat): ?>
						<option value="<?= e($cat->slug) ?>" <?= $selectedCategory === (string) $cat->slug ? 'selected' : '' ?>>
							<?= e($cat->name) ?>
						</option>
					<?php endforeach; ?>
				</select>
			</form>
			<a href="<?= e(site_url('menus/create')) ?>" class="btn btn-satkop">
				<i class="ti ti-plus"></i>
				<span>Tambah Menu</span>
			</a>
		</div>
	</div>

	<div class="table-responsive">
		<table class="z-table">
			<thead>
				<tr>
					<th scope="col">Urutan</th>
					<th scope="col">Foto</th>
					<th scope="col">Menu</th>
					<th scope="col">Kategori</th>
					<th scope="col">Harga</th>
					<th scope="col">Label</th>
					<th scope="col">Status</th>
					<th scope="col" class="text-end">Aksi</th>
				</tr>
			</thead>
			<tbody>
				<?php if (empty($items)): ?>
					<tr>
						<td colspan="8" class="table-empty-state">
							<i class="ti ti-cup-off table-empty-icon"></i>
							Belum ada item menu pada filter ini.
						</td>
					</tr>
				<?php else: ?>
					<?php foreach ($items as $item): ?>
						<tr>
							<td><span class="badge badge-soft-maroon">#<?= e($item->sort_order) ?></span></td>
							<td>
								<?php if (!empty($item->image_path)): ?>
									<img src="<?= e(upload_url($item->image_path)) ?>" alt="<?= e($item->name) ?>" class="thumb-preview">
								<?php else: ?>
									<span class="thumb-placeholder"><i class="ti ti-cup"></i></span>
								<?php endif; ?>
							</td>
							<td>
								<div class="fw-semibold"><?= e($item->name) ?></div>
								<div class="text-muted" style="font-size: 0.78rem;"><?= e($item->description ?? '') ?></div>
							</td>
							<td><?= e($item->category_name ?? '-') ?></td>
							<td class="fw-semibold">Rp<?= e(number_format((int) $item->price, 0, ',', '.')) ?></td>
							<td>
								<?php if ((int) $item->is_favorite === 1): ?>
									<span class="badge badge-soft-maroon me-1">Favorit</span>
								<?php endif; ?>
								<?php if ((int) $item->is_featured === 1): ?>
									<span class="badge badge-soft-warning">Andalan</span>
								<?php endif; ?>
							</td>
							<td>
								<?php if ((int) $item->is_active === 1): ?>
									<span class="badge badge-soft-success">Aktif</span>
								<?php else: ?>
									<span class="badge badge-soft-secondary">Nonaktif</span>
								<?php endif; ?>
							</td>
							<td class="text-end">
								<div class="d-inline-flex gap-1">
									<a href="<?= e(site_url('menus/edit/' . $item->id)) ?>" class="btn btn-sm btn-satkop-subtle">
										<i class="ti ti-edit"></i> Edit
									</a>
									<form method="post" action="<?= e(site_url('menus/delete/' . $item->id)) ?>" onsubmit="return confirm('Hapus menu ini?')">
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
		<span>Total <?= count($items) ?> item menu</span>
		<a href="<?= e(site_url('api/menus')) ?>" target="_blank" class="btn btn-satkop-outline">
			<i class="ti ti-external-link"></i> Lihat JSON /api/menus
		</a>
	</div>
</div>
