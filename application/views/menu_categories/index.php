<div class="page-title-bar">
	<h1 class="page-title">Kategori Menu</h1>
	<ol class="breadcrumb-custom">
		<li><a href="<?= e(base_url()) ?>">Satuan Kopi</a></li>
		<li><i class="ti ti-chevron-right" style="font-size: 12px;"></i></li>
		<li>Kategori Menu</li>
	</ol>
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

<div class="z-card">
	<div class="z-card-header align-items-center">
		<div>
			<h2 class="z-card-title">Daftar Kategori Menu</h2>
			<p class="z-card-subtitle">Tab kategori di bagian "Yang paling sering dipesan"</p>
		</div>
		<a href="<?= e(site_url('menu-categories/create')) ?>" class="btn btn-satkop">
			<i class="ti ti-plus"></i>
			<span>Tambah Kategori</span>
		</a>
	</div>

	<div class="table-responsive">
		<table class="z-table">
			<thead>
				<tr>
					<th scope="col">Urutan</th>
					<th scope="col">Nama Kategori</th>
					<th scope="col">Slug</th>
					<th scope="col">Ikon</th>
					<th scope="col">Jumlah Item</th>
					<th scope="col">Status</th>
					<th scope="col" class="text-end">Aksi</th>
				</tr>
			</thead>
			<tbody>
				<?php if (empty($categories)): ?>
					<tr>
						<td colspan="7" class="table-empty-state">
							<i class="ti ti-category table-empty-icon"></i>
							Belum ada kategori menu.
						</td>
					</tr>
				<?php else: ?>
					<?php foreach ($categories as $cat): ?>
						<tr>
							<td><span class="badge badge-soft-maroon">#<?= e($cat->sort_order) ?></span></td>
							<td class="fw-semibold"><?= e($cat->name) ?></td>
							<td><code><?= e($cat->slug) ?></code></td>
							<td><?= e($cat->icon) ?></td>
							<td><?= e((int) ($cat->items_count ?? 0)) ?> item</td>
							<td>
								<?php if ((int) $cat->is_active === 1): ?>
									<span class="badge badge-soft-success">Aktif</span>
								<?php else: ?>
									<span class="badge badge-soft-secondary">Nonaktif</span>
								<?php endif; ?>
							</td>
							<td class="text-end">
								<div class="d-inline-flex gap-1">
									<a href="<?= e(site_url('menu-categories/edit/' . $cat->id)) ?>" class="btn btn-sm btn-satkop-subtle">
										<i class="ti ti-edit"></i> Edit
									</a>
									<form method="post" action="<?= e(site_url('menu-categories/delete/' . $cat->id)) ?>" onsubmit="return confirm('Hapus kategori ini?')">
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
		<span>Total <?= count($categories) ?> kategori</span>
		<a href="<?= e(site_url('api/menu-categories')) ?>" target="_blank" class="btn btn-satkop-outline">
			<i class="ti ti-external-link"></i> Lihat JSON /api/menu-categories
		</a>
	</div>
</div>
