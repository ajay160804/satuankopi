<div class="page-title-bar">
	<h1 class="page-title">Hero &amp; Pengaturan</h1>
	<ol class="breadcrumb-custom">
		<li><a href="<?= e(base_url()) ?>">Satuan Kopi</a></li>
		<li><i class="ti ti-chevron-right" style="font-size: 12px;"></i></li>
		<li>Hero &amp; Pengaturan</li>
	</ol>
</div>

<?php if ($message = $this->session->flashdata('success')): ?>
	<div class="alert alert-success alert-dismissible fade show" role="alert">
		<i class="ti ti-circle-check me-1"></i> <?= e($message) ?>
		<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
	</div>
<?php endif; ?>

<?php if (!empty($errors)): ?>
	<div class="alert alert-danger" role="alert">
		<strong>Periksa kembali input Anda:</strong>
		<ul class="mb-0 mt-1">
			<?php foreach ($errors as $err): ?>
				<li><?= e($err) ?></li>
			<?php endforeach; ?>
		</ul>
	</div>
<?php endif; ?>

<form method="post" action="<?= e(site_url('settings')) ?>" enctype="multipart/form-data">
	<?= csrf_field() ?>

	<div class="row g-3">
		<div class="col-12 col-lg-6">
			<div class="z-card">
				<div class="z-card-header">
					<div>
						<h2 class="z-card-title">Bagian Hero (Beranda)</h2>
						<p class="z-card-subtitle">Teks utama dan visual di bagian atas landing page</p>
					</div>
				</div>
				<div class="z-card-body">
					<div class="mb-3">
						<label class="form-label" for="hero_eyebrow">Eyebrow / Subjudul Atas</label>
						<input type="text" class="form-control" id="hero_eyebrow" name="hero_eyebrow" value="<?= e($values['hero_eyebrow'] ?? '') ?>" required>
					</div>
					<div class="mb-3">
						<label class="form-label" for="hero_title">Judul Hero Utama</label>
						<textarea class="form-control" id="hero_title" name="hero_title" rows="2" required><?= e($values['hero_title'] ?? '') ?></textarea>
					</div>
					<div class="mb-3">
						<label class="form-label" for="hero_description">Deskripsi Hero</label>
						<textarea class="form-control" id="hero_description" name="hero_description" rows="3" required><?= e($values['hero_description'] ?? '') ?></textarea>
					</div>
					<div class="mb-3">
						<label class="form-label" for="hero_cities_caption">Caption Kota di Bawah Visual Hero</label>
						<input type="text" class="form-control" id="hero_cities_caption" name="hero_cities_caption" value="<?= e($values['hero_cities_caption'] ?? '') ?>" placeholder="Subang · Bintaro · Purwakarta">
					</div>
					<div class="mb-0">
						<label class="form-label" for="hero_image_file">Gambar Hero (Opsional)</label>
						<input type="file" class="form-control" id="hero_image_file" name="hero_image_file" accept="image/jpeg,image/png,image/webp">
						<div class="form-text">Kosongkan untuk memakai logo default Satuan Kopi. Maksimal 4 MB (JPG, PNG, WEBP).</div>
						<?php if (!empty($values['hero_image'])): ?>
							<div class="mt-2 d-flex align-items-center gap-3">
								<img src="<?= e(upload_url($values['hero_image'])) ?>" alt="Hero Preview" class="thumb-preview">
								<div class="form-check">
									<input class="form-check-input" type="checkbox" id="remove_hero_image" name="remove_hero_image" value="1">
									<label class="form-check-label" for="remove_hero_image">Hapus gambar kustom</label>
								</div>
							</div>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</div>

		<div class="col-12 col-lg-6">
			<div class="z-card">
				<div class="z-card-header">
					<div>
						<h2 class="z-card-title">Jam Buka, Menu &amp; Reservasi</h2>
						<p class="z-card-subtitle">Heading tiap section di landing page</p>
					</div>
				</div>
				<div class="z-card-body">
					<div class="row g-2 mb-3">
						<div class="col-md-6">
							<label class="form-label" for="opening_hours">Jam Buka</label>
							<input type="text" class="form-control" id="opening_hours" name="opening_hours" value="<?= e($values['opening_hours'] ?? '') ?>" required>
						</div>
						<div class="col-md-6">
							<label class="form-label" for="opening_hours_note">Catatan Jam Buka</label>
							<input type="text" class="form-control" id="opening_hours_note" name="opening_hours_note" value="<?= e($values['opening_hours_note'] ?? '') ?>">
						</div>
					</div>

					<hr class="my-3" style="border-color: var(--border-color);">

					<div class="row g-2 mb-2">
						<div class="col-md-4">
							<label class="form-label" for="menu_section_eyebrow">Eyebrow Menu</label>
							<input type="text" class="form-control" id="menu_section_eyebrow" name="menu_section_eyebrow" value="<?= e($values['menu_section_eyebrow'] ?? '') ?>">
						</div>
						<div class="col-md-8">
							<label class="form-label" for="menu_section_title">Judul Section Menu</label>
							<input type="text" class="form-control" id="menu_section_title" name="menu_section_title" value="<?= e($values['menu_section_title'] ?? '') ?>" required>
						</div>
					</div>
					<div class="mb-2">
						<label class="form-label" for="menu_section_description">Deskripsi Section Menu</label>
						<input type="text" class="form-control" id="menu_section_description" name="menu_section_description" value="<?= e($values['menu_section_description'] ?? '') ?>">
					</div>
					<div class="mb-3">
						<label class="form-label" for="menu_book_url">URL Buku Menu Lengkap</label>
						<input type="url" class="form-control" id="menu_book_url" name="menu_book_url" value="<?= e($values['menu_book_url'] ?? '') ?>" placeholder="https://...">
					</div>

					<hr class="my-3" style="border-color: var(--border-color);">

					<div class="row g-2 mb-2">
						<div class="col-md-4">
							<label class="form-label" for="reservation_section_eyebrow">Eyebrow Reservasi</label>
							<input type="text" class="form-control" id="reservation_section_eyebrow" name="reservation_section_eyebrow" value="<?= e($values['reservation_section_eyebrow'] ?? '') ?>">
						</div>
						<div class="col-md-8">
							<label class="form-label" for="reservation_section_title">Judul Section Reservasi</label>
							<input type="text" class="form-control" id="reservation_section_title" name="reservation_section_title" value="<?= e($values['reservation_section_title'] ?? '') ?>" required>
						</div>
					</div>
					<div class="mb-0">
						<label class="form-label" for="reservation_section_description">Deskripsi Section Reservasi</label>
						<input type="text" class="form-control" id="reservation_section_description" name="reservation_section_description" value="<?= e($values['reservation_section_description'] ?? '') ?>">
					</div>
				</div>
			</div>
		</div>

		<div class="col-12">
			<div class="z-card">
				<div class="z-card-header">
					<div>
						<h2 class="z-card-title">Footer, Sosial Media &amp; Karier</h2>
						<p class="z-card-subtitle">Informasi di bagian bawah maroon footer</p>
					</div>
				</div>
				<div class="z-card-body">
					<div class="row g-3">
						<div class="col-12 col-md-6">
							<label class="form-label" for="footer_tagline">Tagline Footer</label>
							<input type="text" class="form-control" id="footer_tagline" name="footer_tagline" value="<?= e($values['footer_tagline'] ?? '') ?>">
						</div>
						<div class="col-12 col-md-3">
							<label class="form-label" for="instagram_url">URL Instagram</label>
							<input type="url" class="form-control" id="instagram_url" name="instagram_url" value="<?= e($values['instagram_url'] ?? '') ?>" placeholder="https://instagram.com/satuankopi">
						</div>
						<div class="col-12 col-md-3">
							<label class="form-label" for="tiktok_url">URL TikTok</label>
							<input type="url" class="form-control" id="tiktok_url" name="tiktok_url" value="<?= e($values['tiktok_url'] ?? '') ?>" placeholder="https://tiktok.com/@satuankopi">
						</div>
						<div class="col-12 col-md-6">
							<label class="form-label" for="career_label">Teks Link Karier</label>
							<input type="text" class="form-control" id="career_label" name="career_label" value="<?= e($values['career_label'] ?? '') ?>">
						</div>
						<div class="col-12 col-md-6">
							<label class="form-label" for="career_url">URL Karier</label>
							<input type="url" class="form-control" id="career_url" name="career_url" value="<?= e($values['career_url'] ?? '') ?>" placeholder="https://instagram.com/satuangroup">
						</div>
					</div>
				</div>
				<div class="z-card-footer justify-content-end">
					<button type="submit" class="btn btn-satkop px-3 py-2">
						<i class="ti ti-device-floppy"></i>
						<span>Simpan Pengaturan</span>
					</button>
				</div>
			</div>
		</div>
	</div>
</form>
