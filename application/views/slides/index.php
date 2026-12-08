<?php
$slides = $pagination['data'] ?? [];
?>

<div class="page-title-bar">
	<h1 class="page-title">Banner / Slide Showcase</h1>
	<ol class="breadcrumb-custom">
		<li><a href="<?= e(base_url()) ?>">Satuan Kopi</a></li>
		<li><i class="ti ti-chevron-right" style="font-size: 12px;"></i></li>
		<li>Banner / Slide</li>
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
			<h2 class="z-card-title">Daftar Slide Showcase</h2>
			<p class="z-card-subtitle">Slide cerita bar &amp; suasana outlet untuk carousel utama</p>
		</div>
		<button type="button" class="btn btn-satkop" data-bs-toggle="modal" data-bs-target="#createSlideModal">
			<i class="ti ti-plus"></i>
			<span>Tambah Slide</span>
		</button>
	</div>

	<div class="table-responsive">
		<table class="z-table">
			<thead>
				<tr>
					<th scope="col">Urutan</th>
					<th scope="col">Media</th>
					<th scope="col">Judul &amp; Deskripsi</th>
					<th scope="col">Lokasi</th>
					<th scope="col">Status</th>
					<th scope="col" class="text-end">Aksi</th>
				</tr>
			</thead>
			<tbody>
				<?php if (empty($slides)): ?>
					<tr>
						<td colspan="6" class="table-empty-state">
							<i class="ti ti-slideshow table-empty-icon"></i>
							Belum ada slide showcase.
						</td>
					</tr>
				<?php else: ?>
					<?php foreach ($slides as $slide): ?>
						<?php
						$mediaPath = trim((string) ($slide->media_path ?? ''));
						$mediaUrl = '';
						if ($mediaPath !== '') {
							$mediaUrl = preg_match('#^https?://#i', $mediaPath) ? $mediaPath : upload_url($mediaPath);
						}
						$itemJson = json_encode([
							'id'           => (int) $slide->id,
							'title'        => (string) $slide->title,
							'description'  => (string) ($slide->description ?? ''),
							'location_tag' => (string) ($slide->location_tag ?? ''),
							'media_type'   => (string) ($slide->media_type ?? 'image'),
							'media_path'   => $mediaPath,
							'media_url'    => $mediaUrl,
							'sort_order'   => (int) $slide->sort_order,
							'is_active'    => (int) $slide->is_active,
							'updated_at'   => (string) ($slide->updated_at ?? '-'),
						], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
						?>
						<tr>
							<td><span class="badge badge-soft-maroon">#<?= e($slide->sort_order) ?></span></td>
							<td>
								<?php if ($mediaUrl !== '' && ($slide->media_type ?? 'image') === 'image'): ?>
									<img src="<?= e($mediaUrl) ?>" alt="<?= e($slide->title) ?>" class="thumb-preview">
								<?php elseif ($mediaUrl !== '' && ($slide->media_type ?? 'image') === 'video'): ?>
									<span class="badge badge-soft-secondary"><i class="ti ti-video me-1"></i>Video</span>
								<?php else: ?>
									<span class="thumb-placeholder" title="Default gradient maroon"><i class="ti ti-photo"></i></span>
								<?php endif; ?>
							</td>
							<td>
								<div class="fw-semibold"><?= e($slide->title) ?></div>
								<div class="text-muted" style="font-size: 0.78rem;"><?= e($slide->description ?? '') ?></div>
							</td>
							<td><?= e($slide->location_tag ?: '-') ?></td>
							<td>
								<?php if ((int) $slide->is_active === 1): ?>
									<span class="badge badge-soft-success">Aktif</span>
								<?php else: ?>
									<span class="badge badge-soft-secondary">Nonaktif</span>
								<?php endif; ?>
							</td>
							<td class="text-end" style="white-space: nowrap;">
								<div class="d-inline-flex gap-1">
									<button type="button" class="btn btn-sm btn-satkop-subtle js-slide-detail" data-item="<?= e($itemJson) ?>">
										<i class="ti ti-eye"></i> Detail
									</button>
									<button type="button" class="btn btn-sm btn-satkop-outline js-slide-edit" data-item="<?= e($itemJson) ?>">
										<i class="ti ti-edit"></i> Edit
									</button>
									<form method="post"
										action="<?= e(site_url('slides/delete/' . $slide->id)) ?>"
										data-confirm="Apakah Anda setuju menghapus slide &quot;<?= e($slide->title) ?>&quot;?"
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
		'baseUrl'    => site_url('slides'),
	]);
	?>
</div>

<!-- Modal Tambah Slide -->
<div class="modal fade" id="createSlideModal" tabindex="-1" aria-labelledby="createSlideLabel" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered modal-lg">
		<div class="modal-content">
			<form method="post"
				action="<?= e(site_url('slides/create')) ?>"
				enctype="multipart/form-data"
				data-confirm="Apakah Anda setuju menambahkan slide showcase baru ini?"
				data-confirm-title="Konfirmasi Tambah Slide"
				data-confirm-yes="Ya, Setuju"
				data-confirm-no="Tidak">
				<?= csrf_field() ?>
				<div class="modal-header">
					<h5 class="modal-title fw-semibold" id="createSlideLabel">Tambah Slide</h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body">
					<div class="row g-3">
						<div class="col-md-8">
							<label class="form-label" for="create_slide_title">Judul Slide</label>
							<input type="text" class="form-control" id="create_slide_title" name="title" required>
						</div>
						<div class="col-md-4">
							<label class="form-label" for="create_slide_location">Tag Lokasi</label>
							<input type="text" class="form-control" id="create_slide_location" name="location_tag" placeholder="Subang / Bintaro">
						</div>
						<div class="col-12">
							<label class="form-label" for="create_slide_desc">Deskripsi Singkat</label>
							<textarea class="form-control" id="create_slide_desc" name="description" rows="2"></textarea>
						</div>
						<div class="col-md-4">
							<label class="form-label" for="create_slide_type">Tipe Media</label>
							<select class="form-select" id="create_slide_type" name="media_type">
								<option value="image" selected>Image</option>
								<option value="video">Video</option>
							</select>
						</div>
						<div class="col-md-4">
							<label class="form-label" for="create_slide_order">Urutan</label>
							<input type="number" class="form-control" id="create_slide_order" name="sort_order" value="1" required>
						</div>
						<div class="col-md-4 d-flex align-items-end">
							<div class="form-check form-switch mb-2">
								<input class="form-check-input" type="checkbox" id="create_slide_active" name="is_active" value="1" checked>
								<label class="form-check-label" for="create_slide_active">Aktif tampil di API</label>
							</div>
						</div>
						<div class="col-12">
							<label class="form-label" for="create_slide_file">Upload Gambar / Video (Opsional)</label>
							<input type="file" class="form-control" id="create_slide_file" name="media_file" accept="image/jpeg,image/png,image/webp,video/mp4,video/webm">
							<div class="form-text">Maksimal 20 MB (JPG, PNG, WEBP, MP4, WEBM).</div>
						</div>
						<div class="col-12">
							<label class="form-label" for="create_slide_url">Atau URL Media Eksternal (Opsional)</label>
							<input type="url" class="form-control" id="create_slide_url" name="media_url" placeholder="https://...">
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-satkop-subtle" data-bs-dismiss="modal">Batal</button>
					<button type="submit" class="btn btn-satkop"><i class="ti ti-device-floppy"></i> Simpan Slide</button>
				</div>
			</form>
		</div>
	</div>
</div>

<!-- Modal Detail Slide -->
<div class="modal fade" id="detailSlideModal" tabindex="-1" aria-labelledby="detailSlideLabel" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title fw-semibold" id="detailSlideLabel">Detail Slide</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<div class="detail-grid">
					<div>
						<div class="detail-label">Judul Slide</div>
						<div class="detail-value fw-semibold" id="detailSlideTitle">-</div>
					</div>
					<div>
						<div class="detail-label">Tag Lokasi</div>
						<div class="detail-value" id="detailSlideLocation">-</div>
					</div>
					<div>
						<div class="detail-label">Tipe &amp; Urutan</div>
						<div class="detail-value" id="detailSlideOrder">-</div>
					</div>
					<div>
						<div class="detail-label">Status</div>
						<div class="detail-value" id="detailSlideStatus">-</div>
					</div>
					<div class="detail-item-full">
						<div class="detail-label">Deskripsi</div>
						<div class="detail-value" id="detailSlideDesc">-</div>
					</div>
					<div class="detail-item-full">
						<div class="detail-label">Preview Media</div>
						<div class="detail-value" id="detailSlideMedia">-</div>
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-satkop-subtle" data-bs-dismiss="modal">Tutup</button>
			</div>
		</div>
	</div>
</div>

<!-- Modal Edit Slide -->
<div class="modal fade" id="editSlideModal" tabindex="-1" aria-labelledby="editSlideLabel" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered modal-lg">
		<div class="modal-content">
			<form method="post"
				id="editSlideForm"
				action=""
				enctype="multipart/form-data"
				data-confirm="Apakah Anda setuju menyimpan perubahan pada slide ini?"
				data-confirm-title="Konfirmasi Perubahan"
				data-confirm-yes="Ya, Setuju"
				data-confirm-no="Tidak">
				<?= csrf_field() ?>
				<div class="modal-header">
					<h5 class="modal-title fw-semibold" id="editSlideLabel">Edit Slide</h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body">
					<div class="row g-3">
						<div class="col-md-8">
							<label class="form-label" for="edit_slide_title">Judul Slide</label>
							<input type="text" class="form-control" id="edit_slide_title" name="title" required>
						</div>
						<div class="col-md-4">
							<label class="form-label" for="edit_slide_location">Tag Lokasi</label>
							<input type="text" class="form-control" id="edit_slide_location" name="location_tag">
						</div>
						<div class="col-12">
							<label class="form-label" for="edit_slide_desc">Deskripsi Singkat</label>
							<textarea class="form-control" id="edit_slide_desc" name="description" rows="2"></textarea>
						</div>
						<div class="col-md-4">
							<label class="form-label" for="edit_slide_type">Tipe Media</label>
							<select class="form-select" id="edit_slide_type" name="media_type">
								<option value="image">Image</option>
								<option value="video">Video</option>
							</select>
						</div>
						<div class="col-md-4">
							<label class="form-label" for="edit_slide_order">Urutan</label>
							<input type="number" class="form-control" id="edit_slide_order" name="sort_order" required>
						</div>
						<div class="col-md-4 d-flex align-items-end">
							<div class="form-check form-switch mb-2">
								<input class="form-check-input" type="checkbox" id="edit_slide_active" name="is_active" value="1">
								<label class="form-check-label" for="edit_slide_active">Aktif tampil di API</label>
							</div>
						</div>
						<div class="col-12">
							<label class="form-label" for="edit_slide_file">Ganti Gambar / Video (Opsional)</label>
							<input type="file" class="form-control" id="edit_slide_file" name="media_file" accept="image/jpeg,image/png,image/webp,video/mp4,video/webm">
						</div>
						<div class="col-12">
							<label class="form-label" for="edit_slide_url">Atau URL Media Eksternal (Opsional)</label>
							<input type="url" class="form-control" id="edit_slide_url" name="media_url" placeholder="https://...">
						</div>
						<div class="col-12 d-none" id="editSlidePreviewWrap">
							<div class="d-flex align-items-center gap-3 p-2 rounded border" style="border-color: var(--border-color) !important;">
								<img src="" alt="Slide Preview" class="thumb-preview d-none" id="editSlidePreviewImg">
								<span class="small text-muted text-truncate" id="editSlidePreviewText" style="max-width: 340px;"></span>
								<div class="form-check ms-auto">
									<input class="form-check-input" type="checkbox" id="edit_remove_media" name="remove_media" value="1">
									<label class="form-check-label small" for="edit_remove_media">Hapus media</label>
								</div>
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
	var editBaseUrl = <?= json_encode(site_url('slides/edit/')) ?>;

	document.querySelectorAll('.js-slide-detail').forEach(function (btn) {
		btn.addEventListener('click', function () {
			var item = JSON.parse(btn.getAttribute('data-item'));
			document.getElementById('detailSlideTitle').textContent = item.title || '-';
			document.getElementById('detailSlideLocation').textContent = item.location_tag || '-';
			document.getElementById('detailSlideOrder').textContent = (item.media_type || 'image').toUpperCase() + ' • Urutan #' + item.sort_order;
			document.getElementById('detailSlideStatus').textContent = item.is_active === 1 ? 'Aktif' : 'Nonaktif';
			document.getElementById('detailSlideDesc').textContent = item.description || '-';

			var mediaBox = document.getElementById('detailSlideMedia');
			mediaBox.innerHTML = '';
			if (item.media_url && item.media_type === 'image') {
				var img = document.createElement('img');
				img.src = item.media_url;
				img.alt = item.title;
				img.style.maxWidth = '100%';
				img.style.maxHeight = '180px';
				img.style.borderRadius = '6px';
				mediaBox.appendChild(img);
			} else if (item.media_url) {
				var a = document.createElement('a');
				a.href = item.media_url;
				a.target = '_blank';
				a.textContent = item.media_url;
				mediaBox.appendChild(a);
			} else {
				mediaBox.textContent = 'Default gradient maroon';
			}

			new bootstrap.Modal(document.getElementById('detailSlideModal')).show();
		});
	});

	document.querySelectorAll('.js-slide-edit').forEach(function (btn) {
		btn.addEventListener('click', function () {
			var item = JSON.parse(btn.getAttribute('data-item'));
			document.getElementById('editSlideForm').action = editBaseUrl + item.id;
			document.getElementById('edit_slide_title').value = item.title || '';
			document.getElementById('edit_slide_location').value = item.location_tag || '';
			document.getElementById('edit_slide_desc').value = item.description || '';
			document.getElementById('edit_slide_type').value = item.media_type || 'image';
			document.getElementById('edit_slide_order').value = item.sort_order || 1;
			document.getElementById('edit_slide_active').checked = item.is_active === 1;
			document.getElementById('edit_slide_file').value = '';
			document.getElementById('edit_remove_media').checked = false;

			var isExternal = /^https?:\/\//i.test(item.media_path || '');
			document.getElementById('edit_slide_url').value = isExternal ? item.media_path : '';

			var previewWrap = document.getElementById('editSlidePreviewWrap');
			var previewImg = document.getElementById('editSlidePreviewImg');
			var previewTxt = document.getElementById('editSlidePreviewText');

			if (item.media_url) {
				previewWrap.classList.remove('d-none');
				previewTxt.textContent = item.media_url;
				if (item.media_type === 'image') {
					previewImg.src = item.media_url;
					previewImg.classList.remove('d-none');
				} else {
					previewImg.classList.add('d-none');
				}
			} else {
				previewWrap.classList.add('d-none');
			}

			new bootstrap.Modal(document.getElementById('editSlideModal')).show();
		});
	});
})();
</script>
