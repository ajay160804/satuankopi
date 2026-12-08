<div class="page-title-bar">
	<h1 class="page-title"><?= e($title) ?></h1>
	<ol class="breadcrumb-custom">
		<li><a href="<?= e(base_url()) ?>">Satuan Kopi</a></li>
		<li><i class="ti ti-chevron-right" style="font-size: 12px;"></i></li>
		<li><a href="<?= e(site_url('slides')) ?>">Banner / Slide</a></li>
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
	<form method="post" action="<?= e(site_url($action)) ?>" enctype="multipart/form-data">
		<?= csrf_field() ?>

		<div class="z-card-header">
			<div>
				<h2 class="z-card-title"><?= e($title) ?></h2>
				<p class="z-card-subtitle">Atur konten visual dan teks pada showcase slide</p>
			</div>
		</div>

		<div class="z-card-body">
			<div class="row g-3">
				<div class="col-md-8">
					<label class="form-label" for="title">Judul Slide</label>
					<input type="text" class="form-control" id="title" name="title" value="<?= e($values['title']) ?>" required>
				</div>
				<div class="col-md-4">
					<label class="form-label" for="location_tag">Tag Lokasi</label>
					<input type="text" class="form-control" id="location_tag" name="location_tag" value="<?= e($values['location_tag']) ?>" placeholder="Subang / Bintaro / Purwakarta">
				</div>
				<div class="col-12">
					<label class="form-label" for="description">Deskripsi Singkat</label>
					<textarea class="form-control" id="description" name="description" rows="2"><?= e($values['description']) ?></textarea>
				</div>
				<div class="col-md-4">
					<label class="form-label" for="media_type">Tipe Media</label>
					<select class="form-select" id="media_type" name="media_type">
						<option value="image" <?= $values['media_type'] === 'image' ? 'selected' : '' ?>>Image</option>
						<option value="video" <?= $values['media_type'] === 'video' ? 'selected' : '' ?>>Video</option>
					</select>
				</div>
				<div class="col-md-4">
					<label class="form-label" for="sort_order">Urutan</label>
					<input type="number" class="form-control" id="sort_order" name="sort_order" value="<?= e($values['sort_order']) ?>" required>
				</div>
				<div class="col-md-4 d-flex align-items-end">
					<div class="form-check form-switch mb-2">
						<input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" <?= $values['is_active'] === '1' ? 'checked' : '' ?>>
						<label class="form-check-label" for="is_active">Aktif tampil di API</label>
					</div>
				</div>
				<div class="col-12">
					<label class="form-label" for="media_file">Upload Gambar / Video (Opsional)</label>
					<input type="file" class="form-control" id="media_file" name="media_file" accept="image/jpeg,image/png,image/webp,video/mp4,video/webm">
					<div class="form-text">Maksimal 20 MB (JPG, PNG, WEBP, MP4, WEBM).</div>
				</div>
				<div class="col-12">
					<label class="form-label" for="media_url">Atau URL Media Eksternal (Opsional)</label>
					<?php
					$existingIsUrl = preg_match('#^https?://#i', (string) ($values['media_path'] ?? ''));
					?>
					<input type="url" class="form-control" id="media_url" name="media_url" value="<?= $existingIsUrl ? e($values['media_path']) : '' ?>" placeholder="https://...">
				</div>

				<?php if (!empty($values['media_path'])): ?>
					<div class="col-12">
						<div class="d-flex align-items-center gap-3 p-2 rounded border" style="border-color: var(--border-color) !important;">
							<?php
							$previewUrl = $existingIsUrl ? $values['media_path'] : upload_url($values['media_path']);
							?>
							<?php if ($values['media_type'] === 'image'): ?>
								<img src="<?= e($previewUrl) ?>" alt="Slide Preview" class="thumb-preview">
							<?php else: ?>
								<span class="badge badge-soft-secondary">Video tersimpan</span>
							<?php endif; ?>
							<div class="small text-muted text-truncate" style="max-width: 340px;"><?= e($previewUrl) ?></div>
							<div class="form-check ms-auto">
								<input class="form-check-input" type="checkbox" id="remove_media" name="remove_media" value="1">
								<label class="form-check-label small" for="remove_media">Hapus media</label>
							</div>
						</div>
					</div>
				<?php endif; ?>
			</div>
		</div>

		<div class="z-card-footer">
			<a href="<?= e(site_url('slides')) ?>" class="btn btn-satkop-subtle">Kembali</a>
			<button type="submit" class="btn btn-satkop px-3">
				<i class="ti ti-device-floppy"></i> Simpan Slide
			</button>
		</div>
	</form>
</div>
