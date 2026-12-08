<div class="page-title-bar">
	<h1 class="page-title"><?= e($title) ?></h1>
	<ol class="breadcrumb-custom">
		<li><a href="<?= e(base_url()) ?>">Satuan Kopi</a></li>
		<li><i class="ti ti-chevron-right" style="font-size: 12px;"></i></li>
		<li><a href="<?= e(site_url('outlets')) ?>">Outlet &amp; Reservasi</a></li>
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

<div class="z-card" style="max-width: 780px;">
	<form method="post" action="<?= e(site_url($action)) ?>">
		<?= csrf_field() ?>

		<div class="z-card-header">
			<div>
				<h2 class="z-card-title"><?= e($title) ?></h2>
				<p class="z-card-subtitle">Atur informasi lokasi dan tombol reservasi tiap outlet</p>
			</div>
		</div>

		<div class="z-card-body">
			<div class="row g-3">
				<div class="col-md-7">
					<label class="form-label" for="name">Nama Outlet</label>
					<input type="text" class="form-control" id="name" name="name" value="<?= e($values['name']) ?>" required>
				</div>
				<div class="col-md-5">
					<label class="form-label" for="city">Kota</label>
					<input type="text" class="form-control" id="city" name="city" value="<?= e($values['city']) ?>" required>
				</div>
				<div class="col-12">
					<label class="form-label" for="address">Alamat Lengkap</label>
					<textarea class="form-control" id="address" name="address" rows="2" required><?= e($values['address']) ?></textarea>
				</div>
				<div class="col-md-6">
					<label class="form-label" for="opening_hours">Jam Buka</label>
					<input type="text" class="form-control" id="opening_hours" name="opening_hours" value="<?= e($values['opening_hours']) ?>" required>
				</div>
				<div class="col-md-3">
					<label class="form-label" for="sort_order">Urutan</label>
					<input type="number" class="form-control" id="sort_order" name="sort_order" value="<?= e($values['sort_order']) ?>" required>
				</div>
				<div class="col-md-3 d-flex align-items-end">
					<div class="form-check form-switch mb-2">
						<input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" <?= $values['is_active'] === '1' ? 'checked' : '' ?>>
						<label class="form-check-label" for="is_active">Aktif</label>
					</div>
				</div>
				<div class="col-md-5">
					<label class="form-label" for="reservation_type">Jalur Reservasi</label>
					<select class="form-select" id="reservation_type" name="reservation_type">
						<option value="whatsapp" <?= $values['reservation_type'] === 'whatsapp' ? 'selected' : '' ?>>WhatsApp</option>
						<option value="instagram" <?= $values['reservation_type'] === 'instagram' ? 'selected' : '' ?>>Instagram</option>
					</select>
				</div>
				<div class="col-md-7">
					<label class="form-label" for="reservation_label">Label Tombol Reservasi</label>
					<input type="text" class="form-control" id="reservation_label" name="reservation_label" value="<?= e($values['reservation_label']) ?>" required>
				</div>
				<div class="col-md-6">
					<label class="form-label" for="reservation_url">URL Reservasi (WhatsApp / Instagram)</label>
					<input type="url" class="form-control" id="reservation_url" name="reservation_url" value="<?= e($values['reservation_url']) ?>" placeholder="https://wa.me/62...">
				</div>
				<div class="col-md-6">
					<label class="form-label" for="maps_url">URL Google Maps</label>
					<input type="url" class="form-control" id="maps_url" name="maps_url" value="<?= e($values['maps_url']) ?>" placeholder="https://maps.google.com/...">
				</div>
			</div>
		</div>

		<div class="z-card-footer">
			<a href="<?= e(site_url('outlets')) ?>" class="btn btn-satkop-subtle">Kembali</a>
			<button type="submit" class="btn btn-satkop px-3">
				<i class="ti ti-device-floppy"></i> Simpan Outlet
			</button>
		</div>
	</form>
</div>
