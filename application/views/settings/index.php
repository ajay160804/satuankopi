<?php
$rows = $pagination['data'] ?? [];
$startNo = (($pagination['current_page'] - 1) * $pagination['per_page']) + 1;
?>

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

<?php if ($errMsg = $this->session->flashdata('error')): ?>
	<div class="alert alert-danger alert-dismissible fade show" role="alert">
		<i class="ti ti-alert-circle me-1"></i> <?= e($errMsg) ?>
		<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
	</div>
<?php endif; ?>

<div class="z-card">
	<div class="z-card-header align-items-center flex-wrap">
		<div>
			<h2 class="z-card-title">Daftar Pengaturan Landing Page</h2>
			<p class="z-card-subtitle">Kelola teks Hero, jam buka, judul section, footer, dan tautan sosial media</p>
		</div>
		<button type="button" class="btn btn-satkop" data-bs-toggle="modal" data-bs-target="#createSettingModal">
			<i class="ti ti-plus"></i>
			<span>Tambah Pengaturan</span>
		</button>
	</div>

	<div class="table-responsive">
		<table class="z-table">
			<thead>
				<tr>
					<th scope="col">No</th>
					<th scope="col">Bagian</th>
					<th scope="col">Key &amp; Label</th>
					<th scope="col">Nilai</th>
					<th scope="col">Diperbarui</th>
					<th scope="col" class="text-end">Aksi</th>
				</tr>
			</thead>
			<tbody>
				<?php if (empty($rows)): ?>
					<tr>
						<td colspan="6" class="table-empty-state">
							<i class="ti ti-adjustments-off table-empty-icon"></i>
							Belum ada data pengaturan.
						</td>
					</tr>
				<?php else: ?>
					<?php foreach ($rows as $idx => $row): ?>
						<?php
						$val = (string) ($row->setting_value ?? '');
						$isImageKey = ((string) $row->setting_key === 'hero_image');
						$previewUrl = ($isImageKey && $val !== '') ? (preg_match('#^https?://#i', $val) ? $val : upload_url($val)) : '';
						$itemJson = json_encode([
							'id'          => (int) $row->id,
							'section'     => (string) ($row->section ?? 'Lainnya'),
							'label'       => (string) ($row->label ?? $row->setting_key),
							'setting_key' => (string) $row->setting_key,
							'setting_value' => $val,
							'preview_url' => $previewUrl,
							'updated_at'  => (string) ($row->updated_at ?? '-'),
						], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
						?>
						<tr>
							<td><?= e($startNo + $idx) ?></td>
							<td><span class="badge badge-soft-maroon"><?= e($row->section ?? 'Lainnya') ?></span></td>
							<td>
								<div class="fw-semibold"><?= e($row->label ?? $row->setting_key) ?></div>
								<code style="font-size: 0.74rem;"><?= e($row->setting_key) ?></code>
							</td>
							<td style="max-width: 320px;">
								<?php if ($isImageKey && $previewUrl !== ''): ?>
									<img src="<?= e($previewUrl) ?>" alt="Hero Image" class="thumb-preview">
								<?php elseif ($val === ''): ?>
									<span class="text-muted fst-italic">(Kosong / Default)</span>
								<?php else: ?>
									<div class="text-truncate" style="max-width: 300px;" title="<?= e($val) ?>"><?= e($val) ?></div>
								<?php endif; ?>
							</td>
							<td style="white-space: nowrap; font-size: 0.78rem; color: var(--text-muted);"><?= e($row->updated_at ?? '-') ?></td>
							<td class="text-end" style="white-space: nowrap;">
								<div class="d-inline-flex gap-1">
									<button type="button" class="btn btn-sm btn-satkop-subtle js-setting-detail" data-item="<?= e($itemJson) ?>" title="Detail">
										<i class="ti ti-eye"></i> Detail
									</button>
									<button type="button" class="btn btn-sm btn-satkop-outline js-setting-edit" data-item="<?= e($itemJson) ?>" title="Edit">
										<i class="ti ti-edit"></i> Edit
									</button>
									<form method="post"
										action="<?= e(site_url('settings/delete/' . $row->id)) ?>"
										data-confirm="Apakah Anda setuju menghapus pengaturan &quot;<?= e($row->setting_key) ?>&quot;?"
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
		'baseUrl'    => site_url('settings'),
	]);
	?>
</div>

<!-- Modal Tambah Pengaturan -->
<div class="modal fade" id="createSettingModal" tabindex="-1" aria-labelledby="createSettingLabel" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered">
		<div class="modal-content">
			<form method="post"
				action="<?= e(site_url('settings/create')) ?>"
				enctype="multipart/form-data"
				data-confirm="Apakah Anda setuju menambahkan pengaturan baru ini?"
				data-confirm-title="Konfirmasi Simpan"
				data-confirm-yes="Ya, Setuju"
				data-confirm-no="Tidak">
				<?= csrf_field() ?>
				<div class="modal-header">
					<h5 class="modal-title fw-semibold" id="createSettingLabel">Tambah Pengaturan</h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body">
					<div class="mb-3">
						<label class="form-label" for="create_setting_key">Key Pengaturan</label>
						<input type="text" class="form-control" id="create_setting_key" name="setting_key" placeholder="contoh: promo_banner_text" pattern="[A-Za-z0-9_-]+" required>
						<div class="form-text">Gunakan huruf, angka, garis bawah (_), atau strip (-).</div>
					</div>
					<div class="mb-0">
						<label class="form-label" for="create_setting_value">Nilai Pengaturan</label>
						<textarea class="form-control" id="create_setting_value" name="setting_value" rows="3"></textarea>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-satkop-subtle" data-bs-dismiss="modal">Batal</button>
					<button type="submit" class="btn btn-satkop"><i class="ti ti-device-floppy"></i> Simpan</button>
				</div>
			</form>
		</div>
	</div>
</div>

<!-- Modal Detail Pengaturan -->
<div class="modal fade" id="detailSettingModal" tabindex="-1" aria-labelledby="detailSettingLabel" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title fw-semibold" id="detailSettingLabel">Detail Pengaturan</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<div class="detail-grid">
					<div>
						<div class="detail-label">Bagian</div>
						<div class="detail-value" id="detailSettingSection">-</div>
					</div>
					<div>
						<div class="detail-label">Diperbarui</div>
						<div class="detail-value" id="detailSettingUpdated">-</div>
					</div>
					<div>
						<div class="detail-label">Label</div>
						<div class="detail-value fw-semibold" id="detailSettingLabelText">-</div>
					</div>
					<div>
						<div class="detail-label">Key</div>
						<div class="detail-value"><code id="detailSettingKey">-</code></div>
					</div>
					<div class="detail-item-full">
						<div class="detail-label">Nilai</div>
						<div class="detail-value p-2 rounded border" style="border-color: var(--border-color) !important; background: var(--strip-bg);" id="detailSettingValue">-</div>
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-satkop-subtle" data-bs-dismiss="modal">Tutup</button>
			</div>
		</div>
	</div>
</div>

<!-- Modal Edit Pengaturan -->
<div class="modal fade" id="editSettingModal" tabindex="-1" aria-labelledby="editSettingLabel" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered">
		<div class="modal-content">
			<form method="post"
				id="editSettingForm"
				action=""
				enctype="multipart/form-data"
				data-confirm="Apakah Anda setuju menyimpan perubahan pengaturan ini?"
				data-confirm-title="Konfirmasi Perubahan"
				data-confirm-yes="Ya, Setuju"
				data-confirm-no="Tidak">
				<?= csrf_field() ?>
				<div class="modal-header">
					<h5 class="modal-title fw-semibold" id="editSettingLabel">Edit Pengaturan</h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body">
					<div class="mb-3">
						<label class="form-label">Key &amp; Label</label>
						<div class="p-2 rounded border" style="border-color: var(--border-color) !important; background: var(--strip-bg);">
							<div class="fw-semibold" id="editSettingLabelText">-</div>
							<code style="font-size: 0.76rem;" id="editSettingKeyText">-</code>
						</div>
					</div>
					<div class="mb-3" id="editSettingTextWrap">
						<label class="form-label" for="edit_setting_value">Nilai Pengaturan</label>
						<textarea class="form-control" id="edit_setting_value" name="setting_value" rows="4"></textarea>
					</div>
					<div class="d-none" id="editSettingImageWrap">
						<label class="form-label" for="edit_hero_image_file">Upload Gambar Hero Baru (Opsional)</label>
						<input type="file" class="form-control" id="edit_hero_image_file" name="hero_image_file" accept="image/jpeg,image/png,image/webp">
						<div class="form-text">Maksimal 4 MB (JPG, PNG, WEBP). Kosongkan untuk mempertahankan nilai saat ini.</div>
						<div class="mt-2 d-none align-items-center gap-3" id="editSettingImagePreviewBox">
							<img src="" alt="Preview" class="thumb-preview" id="editSettingImagePreview">
							<div class="form-check">
								<input class="form-check-input" type="checkbox" id="edit_remove_hero_image" name="remove_hero_image" value="1">
								<label class="form-check-label" for="edit_remove_hero_image">Hapus gambar kustom</label>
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
	var editBaseUrl = <?= json_encode(site_url('settings/edit/')) ?>;

	document.querySelectorAll('.js-setting-detail').forEach(function (btn) {
		btn.addEventListener('click', function () {
			var item = JSON.parse(btn.getAttribute('data-item'));
			document.getElementById('detailSettingSection').textContent = item.section || '-';
			document.getElementById('detailSettingUpdated').textContent = item.updated_at || '-';
			document.getElementById('detailSettingLabelText').textContent = item.label || '-';
			document.getElementById('detailSettingKey').textContent = item.setting_key || '-';

			var valBox = document.getElementById('detailSettingValue');
			valBox.innerHTML = '';
			if (item.preview_url) {
				var img = document.createElement('img');
				img.src = item.preview_url;
				img.alt = 'Preview';
				img.className = 'thumb-preview me-2';
				valBox.appendChild(img);
			}
			var span = document.createElement('span');
			span.textContent = item.setting_value !== '' ? item.setting_value : '(Kosong / Default)';
			valBox.appendChild(span);

			new bootstrap.Modal(document.getElementById('detailSettingModal')).show();
		});
	});

	document.querySelectorAll('.js-setting-edit').forEach(function (btn) {
		btn.addEventListener('click', function () {
			var item = JSON.parse(btn.getAttribute('data-item'));
			document.getElementById('editSettingForm').action = editBaseUrl + item.id;
			document.getElementById('editSettingLabelText').textContent = item.label || '-';
			document.getElementById('editSettingKeyText').textContent = item.setting_key || '-';
			document.getElementById('edit_setting_value').value = item.setting_value || '';
			document.getElementById('edit_remove_hero_image').checked = false;
			document.getElementById('edit_hero_image_file').value = '';

			var imageWrap = document.getElementById('editSettingImageWrap');
			var previewBox = document.getElementById('editSettingImagePreviewBox');
			var previewImg = document.getElementById('editSettingImagePreview');

			if (item.setting_key === 'hero_image') {
				imageWrap.classList.remove('d-none');
				if (item.preview_url) {
					previewImg.src = item.preview_url;
					previewBox.classList.remove('d-none');
					previewBox.classList.add('d-flex');
				} else {
					previewBox.classList.add('d-none');
					previewBox.classList.remove('d-flex');
				}
			} else {
				imageWrap.classList.add('d-none');
			}

			new bootstrap.Modal(document.getElementById('editSettingModal')).show();
		});
	});
})();
</script>
