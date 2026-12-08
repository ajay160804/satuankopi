<?php
$categories = $pagination['data'] ?? [];
?>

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
	<div class="z-card-header align-items-center flex-wrap">
		<div>
			<h2 class="z-card-title">Daftar Kategori Menu</h2>
			<p class="z-card-subtitle">Tab kategori di bagian "Yang paling sering dipesan"</p>
		</div>
		<button type="button" class="btn btn-satkop" data-bs-toggle="modal" data-bs-target="#createCategoryModal">
			<i class="ti ti-plus"></i>
			<span>Tambah Kategori</span>
		</button>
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
						<?php
						$itemJson = json_encode([
							'id'          => (int) $cat->id,
							'name'        => (string) $cat->name,
							'slug'        => (string) $cat->slug,
							'icon'        => (string) ($cat->icon ?? 'coffee'),
							'sort_order'  => (int) $cat->sort_order,
							'items_count' => (int) ($cat->items_count ?? 0),
							'is_active'   => (int) $cat->is_active,
							'updated_at'  => (string) ($cat->updated_at ?? '-'),
						], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
						?>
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
							<td class="text-end" style="white-space: nowrap;">
								<div class="d-inline-flex gap-1">
									<button type="button" class="btn btn-sm btn-satkop-subtle js-cat-detail" data-item="<?= e($itemJson) ?>">
										<i class="ti ti-eye"></i> Detail
									</button>
									<button type="button" class="btn btn-sm btn-satkop-outline js-cat-edit" data-item="<?= e($itemJson) ?>">
										<i class="ti ti-edit"></i> Edit
									</button>
									<form method="post"
										action="<?= e(site_url('menu-categories/delete/' . $cat->id)) ?>"
										data-confirm="Apakah Anda setuju menghapus kategori &quot;<?= e($cat->name) ?>&quot;?"
										data-confirm-title="Konfirmasi Hapus"
										data-confirm-yes="Ya, Hapus"
										data-confirm-no="Tidak"
										data-confirm-variant="danger">
										<?= csrf_field() ?>
										<button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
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

	<?php
	$this->load->view('partials/pagination', [
		'pagination' => $pagination,
		'baseUrl'    => site_url('menu-categories'),
	]);
	?>
</div>

<!-- Modal Tambah Kategori -->
<div class="modal fade" id="createCategoryModal" tabindex="-1" aria-labelledby="createCategoryLabel" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered">
		<div class="modal-content">
			<form method="post"
				action="<?= e(site_url('menu-categories/create')) ?>"
				data-confirm="Apakah Anda setuju menambahkan kategori menu baru ini?"
				data-confirm-title="Konfirmasi Tambah Kategori"
				data-confirm-yes="Ya, Setuju"
				data-confirm-no="Tidak">
				<?= csrf_field() ?>
				<div class="modal-header">
					<h5 class="modal-title fw-semibold" id="createCategoryLabel">Tambah Kategori Menu</h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body">
					<div class="mb-3">
						<label class="form-label" for="create_cat_name">Nama Kategori</label>
						<input type="text" class="form-control" id="create_cat_name" name="name" required>
					</div>
					<div class="mb-3">
						<label class="form-label" for="create_cat_slug">Slug URL (Opsional)</label>
						<input type="text" class="form-control" id="create_cat_slug" name="slug" placeholder="Otomatis dari nama jika dikosongkan">
					</div>
					<div class="row g-3">
						<div class="col-md-6">
							<label class="form-label" for="create_cat_icon">Ikon</label>
							<select class="form-select" id="create_cat_icon" name="icon">
								<option value="coffee">coffee (Kopi)</option>
								<option value="cup">cup (Non-Coffee)</option>
								<option value="utensils">utensils (Makanan &amp; Snack)</option>
								<option value="cake">cake (Pastry / Dessert)</option>
							</select>
						</div>
						<div class="col-md-6">
							<label class="form-label" for="create_cat_order">Urutan</label>
							<input type="number" class="form-control" id="create_cat_order" name="sort_order" value="1" required>
						</div>
					</div>
					<div class="form-check form-switch mt-3">
						<input class="form-check-input" type="checkbox" id="create_cat_active" name="is_active" value="1" checked>
						<label class="form-check-label" for="create_cat_active">Aktif tampil di API</label>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-satkop-subtle" data-bs-dismiss="modal">Batal</button>
					<button type="submit" class="btn btn-satkop"><i class="ti ti-device-floppy"></i> Simpan Kategori</button>
				</div>
			</form>
		</div>
	</div>
</div>

<!-- Modal Detail Kategori -->
<div class="modal fade" id="detailCategoryModal" tabindex="-1" aria-labelledby="detailCategoryLabel" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title fw-semibold" id="detailCategoryLabel">Detail Kategori Menu</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<div class="detail-grid">
					<div>
						<div class="detail-label">Nama Kategori</div>
						<div class="detail-value fw-semibold" id="detailCatName">-</div>
					</div>
					<div>
						<div class="detail-label">Slug</div>
						<div class="detail-value"><code id="detailCatSlug">-</code></div>
					</div>
					<div>
						<div class="detail-label">Ikon &amp; Urutan</div>
						<div class="detail-value" id="detailCatIconOrder">-</div>
					</div>
					<div>
						<div class="detail-label">Jumlah Item</div>
						<div class="detail-value" id="detailCatCount">-</div>
					</div>
					<div>
						<div class="detail-label">Status</div>
						<div class="detail-value" id="detailCatStatus">-</div>
					</div>
					<div>
						<div class="detail-label">Diperbarui</div>
						<div class="detail-value" id="detailCatUpdated">-</div>
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-satkop-subtle" data-bs-dismiss="modal">Tutup</button>
			</div>
		</div>
	</div>
</div>

<!-- Modal Edit Kategori -->
<div class="modal fade" id="editCategoryModal" tabindex="-1" aria-labelledby="editCategoryLabel" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered">
		<div class="modal-content">
			<form method="post"
				id="editCategoryForm"
				action=""
				data-confirm="Apakah Anda setuju menyimpan perubahan pada kategori menu ini?"
				data-confirm-title="Konfirmasi Perubahan"
				data-confirm-yes="Ya, Setuju"
				data-confirm-no="Tidak">
				<?= csrf_field() ?>
				<div class="modal-header">
					<h5 class="modal-title fw-semibold" id="editCategoryLabel">Edit Kategori Menu</h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body">
					<div class="mb-3">
						<label class="form-label" for="edit_cat_name">Nama Kategori</label>
						<input type="text" class="form-control" id="edit_cat_name" name="name" required>
					</div>
					<div class="mb-3">
						<label class="form-label" for="edit_cat_slug">Slug URL</label>
						<input type="text" class="form-control" id="edit_cat_slug" name="slug">
					</div>
					<div class="row g-3">
						<div class="col-md-6">
							<label class="form-label" for="edit_cat_icon">Ikon</label>
							<select class="form-select" id="edit_cat_icon" name="icon">
								<option value="coffee">coffee (Kopi)</option>
								<option value="cup">cup (Non-Coffee)</option>
								<option value="utensils">utensils (Makanan &amp; Snack)</option>
								<option value="cake">cake (Pastry / Dessert)</option>
							</select>
						</div>
						<div class="col-md-6">
							<label class="form-label" for="edit_cat_order">Urutan</label>
							<input type="number" class="form-control" id="edit_cat_order" name="sort_order" required>
						</div>
					</div>
					<div class="form-check form-switch mt-3">
						<input class="form-check-input" type="checkbox" id="edit_cat_active" name="is_active" value="1">
						<label class="form-check-label" for="edit_cat_active">Aktif tampil di API</label>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-satkop-subtle" data-bs-dismiss="modal">Batal</button>
					<button type="submit" class="btn btn-satkop"><i class="ti ti-device-floppy"></i> Simpan Perubahan</button>
				</div>
			</form>
		</div>
	</div>
</div>

<script>
(function () {
	var editBaseUrl = <?= json_encode(site_url('menu-categories/edit/')) ?>;

	document.querySelectorAll('.js-cat-detail').forEach(function (btn) {
		btn.addEventListener('click', function () {
			var item = JSON.parse(btn.getAttribute('data-item'));
			document.getElementById('detailCatName').textContent = item.name || '-';
			document.getElementById('detailCatSlug').textContent = item.slug || '-';
			document.getElementById('detailCatIconOrder').textContent = (item.icon || '-') + ' • Urutan #' + item.sort_order;
			document.getElementById('detailCatCount').textContent = (item.items_count || 0) + ' item';
			document.getElementById('detailCatStatus').textContent = item.is_active === 1 ? 'Aktif' : 'Nonaktif';
			document.getElementById('detailCatUpdated').textContent = item.updated_at || '-';
			new bootstrap.Modal(document.getElementById('detailCategoryModal')).show();
		});
	});

	document.querySelectorAll('.js-cat-edit').forEach(function (btn) {
		btn.addEventListener('click', function () {
			var item = JSON.parse(btn.getAttribute('data-item'));
			document.getElementById('editCategoryForm').action = editBaseUrl + item.id;
			document.getElementById('edit_cat_name').value = item.name || '';
			document.getElementById('edit_cat_slug').value = item.slug || '';
			document.getElementById('edit_cat_icon').value = item.icon || 'coffee';
			document.getElementById('edit_cat_order').value = item.sort_order || 1;
			document.getElementById('edit_cat_active').checked = item.is_active === 1;
			new bootstrap.Modal(document.getElementById('editCategoryModal')).show();
		});
	});
})();
</script>
