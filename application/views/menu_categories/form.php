<div class="page-title-bar">
	<h1 class="page-title"><?= e($title) ?></h1>
	<ol class="breadcrumb-custom">
		<li><a href="<?= e(base_url()) ?>">Satuan Kopi</a></li>
		<li><i class="ti ti-chevron-right" style="font-size: 12px;"></i></li>
		<li><a href="<?= e(site_url('menu-categories')) ?>">Kategori Menu</a></li>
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

<div class="z-card" style="max-width: 640px;">
	<form method="post" action="<?= e(site_url($action)) ?>">
		<?= csrf_field() ?>

		<div class="z-card-header">
			<div>
				<h2 class="z-card-title"><?= e($title) ?></h2>
				<p class="z-card-subtitle">Kategori digunakan sebagai filter tab menu di landing page &amp; API</p>
			</div>
		</div>

		<div class="z-card-body">
			<div class="mb-3">
				<label class="form-label" for="name">Nama Kategori</label>
				<input type="text" class="form-control" id="name" name="name" value="<?= e($values['name']) ?>" required>
			</div>
			<div class="mb-3">
				<label class="form-label" for="slug">Slug URL (Opsional)</label>
				<input type="text" class="form-control" id="slug" name="slug" value="<?= e($values['slug']) ?>" placeholder="Otomatis dari nama jika dikosongkan">
			</div>
			<div class="row g-3">
				<div class="col-md-6">
					<label class="form-label" for="icon">Ikon</label>
					<select class="form-select" id="icon" name="icon">
						<option value="coffee" <?= $values['icon'] === 'coffee' ? 'selected' : '' ?>>coffee (Kopi)</option>
						<option value="cup" <?= $values['icon'] === 'cup' ? 'selected' : '' ?>>cup (Non-Coffee / Minuman)</option>
						<option value="utensils" <?= $values['icon'] === 'utensils' ? 'selected' : '' ?>>utensils (Makanan &amp; Snack)</option>
						<option value="cake" <?= $values['icon'] === 'cake' ? 'selected' : '' ?>>cake (Pastry / Dessert)</option>
					</select>
				</div>
				<div class="col-md-6">
					<label class="form-label" for="sort_order">Urutan</label>
					<input type="number" class="form-control" id="sort_order" name="sort_order" value="<?= e($values['sort_order']) ?>" required>
				</div>
			</div>
			<div class="form-check form-switch mt-3">
				<input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" <?= $values['is_active'] === '1' ? 'checked' : '' ?>>
				<label class="form-check-label" for="is_active">Aktif tampil di API</label>
			</div>
		</div>

		<div class="z-card-footer">
			<a href="<?= e(site_url('menu-categories')) ?>" class="btn btn-satkop-subtle">Kembali</a>
			<button type="submit" class="btn btn-satkop px-3">
				<i class="ti ti-device-floppy"></i> Simpan Kategori
			</button>
		</div>
	</form>
</div>
