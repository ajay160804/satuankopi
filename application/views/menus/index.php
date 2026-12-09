<?php
$items = $pagination['data'] ?? [];
?>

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

<?php if ($errMsg = $this->session->flashdata('error')): ?>
	<div class="alert alert-danger alert-dismissible fade show" role="alert">
		<i class="ti ti-alert-circle me-1"></i> <?= e($errMsg) ?>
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
				<input type="hidden" name="per_page" value="<?= e($pagination['per_page']) ?>">
				<select name="category" class="form-select form-select-sm" onchange="this.form.submit()" aria-label="Filter kategori">
					<option value="">Semua Kategori</option>
					<?php foreach ($categories as $cat): ?>
						<option value="<?= e($cat->slug) ?>" <?= $selectedCategory === (string) $cat->slug ? 'selected' : '' ?>>
							<?= e($cat->name) ?>
						</option>
					<?php endforeach; ?>
				</select>
			</form>
			<button type="button" class="btn btn-satkop" data-bs-toggle="modal" data-bs-target="#createMenuModal">
				<i class="ti ti-plus"></i>
				<span>Tambah Menu</span>
			</button>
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
						<?php
						$imgUrl = !empty($item->image_path) ? upload_url($item->image_path) : '';
						$priceFormatted = 'Rp' . number_format((int) $item->price, 0, ',', '.');
						$itemJson = json_encode([
							'id'              => (int) $item->id,
							'category_id'     => (int) $item->category_id,
							'category_name'   => (string) ($item->category_name ?? '-'),
							'name'            => (string) $item->name,
							'description'     => (string) ($item->description ?? ''),
							'price'           => (int) $item->price,
							'price_formatted' => $priceFormatted,
							'image_url'       => $imgUrl,
							'is_favorite'     => (int) $item->is_favorite,
							'is_featured'     => (int) $item->is_featured,
							'is_active'       => (int) $item->is_active,
							'sort_order'      => (int) $item->sort_order,
							'updated_at'      => (string) ($item->updated_at ?? '-'),
						], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
						?>
						<tr>
							<td><span class="badge badge-soft-maroon">#<?= e($item->sort_order) ?></span></td>
							<td>
								<?php if ($imgUrl !== ''): ?>
									<img src="<?= e($imgUrl) ?>" alt="<?= e($item->name) ?>" class="thumb-preview">
								<?php else: ?>
									<span class="thumb-placeholder"><i class="ti ti-cup"></i></span>
								<?php endif; ?>
							</td>
							<td>
								<div class="fw-semibold"><?= e($item->name) ?></div>
								<div class="text-muted" style="font-size: 0.78rem;"><?= e($item->description ?? '') ?></div>
							</td>
							<td><?= e($item->category_name ?? '-') ?></td>
							<td class="fw-semibold"><?= e($priceFormatted) ?></td>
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
							<td class="text-end" style="white-space: nowrap;">
								<div class="d-inline-flex gap-1">
									<button type="button" class="btn btn-sm btn-satkop-subtle js-menu-detail" data-item="<?= e($itemJson) ?>">
										<i class="ti ti-eye"></i> Detail
									</button>
									<button type="button" class="btn btn-sm btn-satkop-outline js-menu-edit" data-item="<?= e($itemJson) ?>">
										<i class="ti ti-edit"></i> Edit
									</button>
									<form method="post"
										action="<?= e(site_url('menus/delete/' . $item->id)) ?>"
										data-confirm="Apakah Anda setuju menghapus menu &quot;<?= e($item->name) ?>&quot;?"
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
		'pagination'  => $pagination,
		'baseUrl'     => site_url('menus'),
		'queryParams' => ['category' => $selectedCategory],
	]);
	?>
</div>

<!-- Modal Tambah Menu -->
<div class="modal fade" id="createMenuModal" tabindex="-1" aria-labelledby="createMenuLabel" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered modal-lg">
		<div class="modal-content">
			<form method="post"
				action="<?= e(site_url('menus/create')) ?>"
				enctype="multipart/form-data"
				data-confirm="Apakah Anda setuju menambahkan item menu baru ini?"
				data-confirm-title="Konfirmasi Tambah Menu"
				data-confirm-yes="Ya, Setuju"
				data-confirm-no="Tidak">
				<?= csrf_field() ?>
				<div class="modal-header">
					<h5 class="modal-title fw-semibold" id="createMenuLabel">Tambah Menu</h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body">
					<div class="row g-3">
						<div class="col-md-6">
							<label class="form-label" for="create_menu_category">Kategori Menu</label>
							<select class="form-select" id="create_menu_category" name="category_id" required>
								<?php foreach ($categories as $cat): ?>
									<option value="<?= e($cat->id) ?>"><?= e($cat->name) ?></option>
								<?php endforeach; ?>
							</select>
						</div>
						<div class="col-md-6">
							<label class="form-label" for="create_menu_name">Nama Menu</label>
							<input type="text" class="form-control" id="create_menu_name" name="name" required>
						</div>
						<div class="col-12">
							<label class="form-label" for="create_menu_desc">Deskripsi Singkat</label>
							<textarea class="form-control" id="create_menu_desc" name="description" rows="2"></textarea>
						</div>
						<div class="col-md-6">
							<label class="form-label" for="create_menu_price">Harga (Rupiah)</label>
							<div class="input-group">
								<span class="input-group-text">Rp</span>
								<input type="text" inputmode="numeric" autocomplete="off" class="form-control js-rupiah-input" id="create_menu_price" name="price" value="18.000" placeholder="0" required>
							</div>
						</div>
						<div class="col-md-6">
							<label class="form-label" for="create_menu_order">Urutan</label>
							<input type="number" class="form-control" id="create_menu_order" name="sort_order" value="1" required>
						</div>
						<div class="col-12">
							<label class="form-label" for="create_menu_file">Foto Menu (Opsional)</label>
							<input type="file" class="form-control" id="create_menu_file" name="image_file" accept="image/jpeg,image/png,image/webp">
						</div>
						<div class="col-12 d-flex flex-wrap gap-4 pt-1">
							<div class="form-check form-switch">
								<input class="form-check-input" type="checkbox" id="create_menu_fav" name="is_favorite" value="1">
								<label class="form-check-label" for="create_menu_fav">Tandai Favorit</label>
							</div>
							<div class="form-check form-switch">
								<input class="form-check-input" type="checkbox" id="create_menu_feat" name="is_featured" value="1" checked>
								<label class="form-check-label" for="create_menu_feat">Menu Andalan</label>
							</div>
							<div class="form-check form-switch">
								<input class="form-check-input" type="checkbox" id="create_menu_active" name="is_active" value="1" checked>
								<label class="form-check-label" for="create_menu_active">Aktif tampil di API</label>
							</div>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-satkop-subtle" data-bs-dismiss="modal">Batal</button>
					<button type="submit" class="btn btn-satkop"><i class="ti ti-device-floppy"></i> Simpan Menu</button>
				</div>
			</form>
		</div>
	</div>
</div>

<!-- Modal Detail Menu -->
<div class="modal fade" id="detailMenuModal" tabindex="-1" aria-labelledby="detailMenuLabel" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title fw-semibold" id="detailMenuLabel">Detail Menu</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<div class="detail-grid">
					<div>
						<div class="detail-label">Nama Menu</div>
						<div class="detail-value fw-semibold" id="detailMenuName">-</div>
					</div>
					<div>
						<div class="detail-label">Kategori</div>
						<div class="detail-value" id="detailMenuCategory">-</div>
					</div>
					<div>
						<div class="detail-label">Harga</div>
						<div class="detail-value fw-semibold" id="detailMenuPrice">-</div>
					</div>
					<div>
						<div class="detail-label">Status &amp; Label</div>
						<div class="detail-value" id="detailMenuFlags">-</div>
					</div>
					<div class="detail-item-full">
						<div class="detail-label">Deskripsi</div>
						<div class="detail-value" id="detailMenuDesc">-</div>
					</div>
					<div class="detail-item-full">
						<div class="detail-label">Foto</div>
						<div class="detail-value" id="detailMenuPhoto">-</div>
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-satkop-subtle" data-bs-dismiss="modal">Tutup</button>
			</div>
		</div>
	</div>
</div>

<!-- Modal Edit Menu -->
<div class="modal fade" id="editMenuModal" tabindex="-1" aria-labelledby="editMenuLabel" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered modal-lg">
		<div class="modal-content">
			<form method="post"
				id="editMenuForm"
				action=""
				enctype="multipart/form-data"
				data-confirm="Apakah Anda setuju menyimpan perubahan pada menu ini?"
				data-confirm-title="Konfirmasi Perubahan"
				data-confirm-yes="Ya, Setuju"
				data-confirm-no="Tidak">
				<?= csrf_field() ?>
				<div class="modal-header">
					<h5 class="modal-title fw-semibold" id="editMenuLabel">Edit Menu</h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body">
					<div class="row g-3">
						<div class="col-md-6">
							<label class="form-label" for="edit_menu_category">Kategori Menu</label>
							<select class="form-select" id="edit_menu_category" name="category_id" required>
								<?php foreach ($categories as $cat): ?>
									<option value="<?= e($cat->id) ?>"><?= e($cat->name) ?></option>
								<?php endforeach; ?>
							</select>
						</div>
						<div class="col-md-6">
							<label class="form-label" for="edit_menu_name">Nama Menu</label>
							<input type="text" class="form-control" id="edit_menu_name" name="name" required>
						</div>
						<div class="col-12">
							<label class="form-label" for="edit_menu_desc">Deskripsi Singkat</label>
							<textarea class="form-control" id="edit_menu_desc" name="description" rows="2"></textarea>
						</div>
						<div class="col-md-6">
							<label class="form-label" for="edit_menu_price">Harga (Rupiah)</label>
							<div class="input-group">
								<span class="input-group-text">Rp</span>
								<input type="text" inputmode="numeric" autocomplete="off" class="form-control js-rupiah-input" id="edit_menu_price" name="price" placeholder="0" required>
							</div>
						</div>
						<div class="col-md-6">
							<label class="form-label" for="edit_menu_order">Urutan</label>
							<input type="number" class="form-control" id="edit_menu_order" name="sort_order" required>
						</div>
						<div class="col-12">
							<label class="form-label" for="edit_menu_file">Ganti Foto Menu (Opsional)</label>
							<input type="file" class="form-control" id="edit_menu_file" name="image_file" accept="image/jpeg,image/png,image/webp">
							<div class="mt-2 d-none align-items-center gap-3" id="editMenuPreviewWrap">
								<img src="" alt="Preview" class="thumb-preview" id="editMenuPreviewImg">
								<div class="form-check">
									<input class="form-check-input" type="checkbox" id="edit_menu_remove_img" name="remove_image" value="1">
									<label class="form-check-label small" for="edit_menu_remove_img">Hapus foto menu</label>
								</div>
							</div>
						</div>
						<div class="col-12 d-flex flex-wrap gap-4 pt-1">
							<div class="form-check form-switch">
								<input class="form-check-input" type="checkbox" id="edit_menu_fav" name="is_favorite" value="1">
								<label class="form-check-label" for="edit_menu_fav">Tandai Favorit</label>
							</div>
							<div class="form-check form-switch">
								<input class="form-check-input" type="checkbox" id="edit_menu_feat" name="is_featured" value="1">
								<label class="form-check-label" for="edit_menu_feat">Menu Andalan</label>
							</div>
							<div class="form-check form-switch">
								<input class="form-check-input" type="checkbox" id="edit_menu_active" name="is_active" value="1">
								<label class="form-check-label" for="edit_menu_active">Aktif tampil di API</label>
							</div>
						</div>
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
	var editBaseUrl = <?= json_encode(site_url('menus/edit/')) ?>;

	function formatThousands(val) {
		var digits = String(val ?? '').replace(/\D/g, '');
		if (digits === '') {
			return '';
		}
		digits = digits.replace(/^0+(?=\d)/, '');
		return digits.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
	}

	document.querySelectorAll('.js-rupiah-input').forEach(function (input) {
		if (input.value !== '') {
			input.value = formatThousands(input.value);
		}
		input.addEventListener('input', function () {
			input.value = formatThousands(input.value);
		});
	});

	document.querySelectorAll('.js-menu-detail').forEach(function (btn) {
		btn.addEventListener('click', function () {
			var item = JSON.parse(btn.getAttribute('data-item'));
			document.getElementById('detailMenuName').textContent = item.name || '-';
			document.getElementById('detailMenuCategory').textContent = item.category_name || '-';
			document.getElementById('detailMenuPrice').textContent = item.price_formatted || '-';

			var flags = [item.is_active === 1 ? 'Aktif' : 'Nonaktif'];
			if (item.is_favorite === 1) { flags.push('Favorit'); }
			if (item.is_featured === 1) { flags.push('Andalan'); }
			document.getElementById('detailMenuFlags').textContent = flags.join(' • ');
			document.getElementById('detailMenuDesc').textContent = item.description || '-';

			var photoBox = document.getElementById('detailMenuPhoto');
			photoBox.innerHTML = '';
			if (item.image_url) {
				var img = document.createElement('img');
				img.src = item.image_url;
				img.alt = item.name;
				img.style.maxWidth = '100%';
				img.style.maxHeight = '160px';
				img.style.borderRadius = '6px';
				photoBox.appendChild(img);
			} else {
				photoBox.textContent = 'Belum ada foto';
			}

			new bootstrap.Modal(document.getElementById('detailMenuModal')).show();
		});
	});

	document.querySelectorAll('.js-menu-edit').forEach(function (btn) {
		btn.addEventListener('click', function () {
			var item = JSON.parse(btn.getAttribute('data-item'));
			document.getElementById('editMenuForm').action = editBaseUrl + item.id;
			document.getElementById('edit_menu_category').value = String(item.category_id);
			document.getElementById('edit_menu_name').value = item.name || '';
			document.getElementById('edit_menu_desc').value = item.description || '';
			document.getElementById('edit_menu_price').value = formatThousands(item.price ?? 0);
			document.getElementById('edit_menu_order').value = item.sort_order || 1;
			document.getElementById('edit_menu_fav').checked = item.is_favorite === 1;
			document.getElementById('edit_menu_feat').checked = item.is_featured === 1;
			document.getElementById('edit_menu_active').checked = item.is_active === 1;
			document.getElementById('edit_menu_file').value = '';
			document.getElementById('edit_menu_remove_img').checked = false;

			var wrap = document.getElementById('editMenuPreviewWrap');
			var img = document.getElementById('editMenuPreviewImg');
			if (item.image_url) {
				img.src = item.image_url;
				wrap.classList.remove('d-none');
				wrap.classList.add('d-flex');
			} else {
				wrap.classList.add('d-none');
				wrap.classList.remove('d-flex');
			}

			new bootstrap.Modal(document.getElementById('editMenuModal')).show();
		});
	});
})();
</script>
