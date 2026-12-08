<div class="page-title-bar">
	<h1 class="page-title"><?= e($title) ?></h1>
	<ol class="breadcrumb-custom">
		<li><a href="<?= e(base_url()) ?>">Satuan Kopi</a></li>
		<li><i class="ti ti-chevron-right" style="font-size: 12px;"></i></li>
		<li><a href="<?= e(site_url('menus')) ?>">Daftar Menu</a></li>
		<li><i class="ti ti-chevron-right" style="font-size: 12px;"></i></li>
		<li><?= e($title) ?></li>
	</ol>
</div>

<?php if (!empty($errors)): ?>
	<div class="alert alert-danger" role="alert">
		<ul class="mb-0">
			<?php foreach ($errors as $err): ?>
				<li><?= e($err) ?></li>
			<?php endforeach; ?>
		</ul>
	</div>
<?php endif; ?>

<div class="z-card" style="max-width: 760px;">
	<form method="post" action="<?= e(site_url($action)) ?>" enctype="multipart/form-data">
		<?= csrf_field() ?>

		<div class="z-card-header">
			<div>
				<h2 class="z-card-title"><?= e($title) ?></h2>
				<p class="z-card-subtitle">Lengkapi detail menu yang akan tampil pada landing page &amp; API</p>
			</div>
		</div>

		<div class="z-card-body">
			<div class="row g-3">
				<div class="col-md-6">
					<label class="form-label" for="category_id">Kategori Menu</label>
					<select class="form-select" id="category_id" name="category_id" required>
						<?php foreach ($categories as $cat): ?>
							<option value="<?= e($cat->id) ?>" <?= (string) $values['category_id'] === (string) $cat->id ? 'selected' : '' ?>>
								<?= e($cat->name) ?>
							</option>
						<?php endforeach; ?>
					</select>
				</div>
				<div class="col-md-6">
					<label class="form-label" for="name">Nama Menu</label>
					<input type="text" class="form-control" id="name" name="name" value="<?= e($values['name']) ?>" required>
				</div>
				<div class="col-12">
					<label class="form-label" for="description">Deskripsi Singkat</label>
					<textarea class="form-control" id="description" name="description" rows="2" placeholder="Contoh: Espresso, susu segar, dan gula aren. Manis pas, tidak bikin enek."><?= e($values['description']) ?></textarea>
				</div>
				<div class="col-md-6">
					<label class="form-label" for="price">Harga (Rupiah, angka saja)</label>
					<input type="number" min="0" class="form-control" id="price" name="price" value="<?= e($values['price']) ?>" required>
					<div class="form-text">Contoh: 18000 (akan diformat otomatis menjadi Rp18.000 di API).</div>
				</div>
				<div class="col-md-6">
					<label class="form-label" for="sort_order">Urutan</label>
					<input type="number" class="form-control" id="sort_order" name="sort_order" value="<?= e($values['sort_order']) ?>" required>
				</div>
				<div class="col-12">
					<label class="form-label" for="image_file">Foto Menu (Opsional)</label>
					<input type="file" class="form-control" id="image_file" name="image_file" accept="image/jpeg,image/png,image/webp">
					<div class="form-text">Maksimal 4 MB (JPG, PNG, WEBP).</div>
					<?php if (!empty($values['image_path'])): ?>
						<div class="mt-2 d-flex align-items-center gap-3">
							<img src="<?= e(upload_url($values['image_path'])) ?>" alt="Menu Preview" class="thumb-preview">
							<div class="form-check">
								<input class="form-check-input" type="checkbox" id="remove_image" name="remove_image" value="1">
								<label class="form-check-label" for="remove_image">Hapus foto menu</label>
							</div>
						</div>
					<?php endif; ?>
				</div>

				<div class="col-12 d-flex flex-wrap gap-4 pt-2">
					<div class="form-check form-switch">
						<input class="form-check-input" type="checkbox" id="is_favorite" name="is_favorite" value="1" <?= $values['is_favorite'] === '1' ? 'checked' : '' ?>>
						<label class="form-check-label" for="is_favorite">Tandai Favorit</label>
					</div>
					<div class="form-check form-switch">
						<input class="form-check-input" type="checkbox" id="is_featured" name="is_featured" value="1" <?= $values['is_featured'] === '1' ? 'checked' : '' ?>>
						<label class="form-check-label" for="is_featured">Menu Andalan (Featured)</label>
					</div>
					<div class="form-check form-switch">
						<input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" <?= $values['is_active'] === '1' ? 'checked' : '' ?>>
						<label class="form-check-label" for="is_active">Aktif tampil di API</label>
					</div>
				</div>
			</div>
		</div>

		<div class="z-card-footer">
			<a href="<?= e(site_url('menus')) ?>" class="btn btn-satkop-subtle">Kembali</a>
			<button type="submit" class="btn btn-satkop px-3">
				<i class="ti ti-device-floppy"></i> Simpan Menu
			</button>
		</div>
	</form>
</div>
