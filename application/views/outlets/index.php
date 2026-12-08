<?php
$outlets = $pagination['data'] ?? [];
?>

<div class="page-title-bar">
	<h1 class="page-title">Outlet &amp; Reservasi</h1>
	<ol class="breadcrumb-custom">
		<li><a href="<?= e(base_url()) ?>">Satuan Kopi</a></li>
		<li><i class="ti ti-chevron-right" style="font-size: 12px;"></i></li>
		<li>Outlet &amp; Reservasi</li>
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
			<h2 class="z-card-title">Daftar Outlet Satuan Kopi</h2>
			<p class="z-card-subtitle">Lokasi, jam operasional, jalur reservasi WhatsApp/Instagram, dan tautan Google Maps</p>
		</div>
		<button type="button" class="btn btn-satkop" data-bs-toggle="modal" data-bs-target="#createOutletModal">
			<i class="ti ti-plus"></i>
			<span>Tambah Outlet</span>
		</button>
	</div>

	<div class="table-responsive">
		<table class="z-table">
			<thead>
				<tr>
					<th scope="col">Urutan</th>
					<th scope="col">Outlet &amp; Kota</th>
					<th scope="col">Alamat</th>
					<th scope="col">Jam Buka</th>
					<th scope="col">Jalur Reservasi</th>
					<th scope="col">Status</th>
					<th scope="col" class="text-end">Aksi</th>
				</tr>
			</thead>
			<tbody>
				<?php if (empty($outlets)): ?>
					<tr>
						<td colspan="7" class="table-empty-state">
							<i class="ti ti-map-pin-off table-empty-icon"></i>
							Belum ada data outlet.
						</td>
					</tr>
				<?php else: ?>
					<?php foreach ($outlets as $outlet): ?>
						<?php
						$itemJson = json_encode([
							'id'                => (int) $outlet->id,
							'name'              => (string) $outlet->name,
							'city'              => (string) $outlet->city,
							'address'           => (string) $outlet->address,
							'opening_hours'     => (string) $outlet->opening_hours,
							'reservation_type'  => (string) $outlet->reservation_type,
							'reservation_label' => (string) $outlet->reservation_label,
							'reservation_url'   => (string) ($outlet->reservation_url ?? ''),
							'maps_url'          => (string) ($outlet->maps_url ?? ''),
							'sort_order'        => (int) $outlet->sort_order,
							'is_active'         => (int) $outlet->is_active,
							'updated_at'        => (string) ($outlet->updated_at ?? '-'),
						], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
						?>
						<tr>
							<td><span class="badge badge-soft-maroon">#<?= e($outlet->sort_order) ?></span></td>
							<td>
								<div class="fw-semibold"><?= e($outlet->name) ?></div>
								<div class="text-muted" style="font-size: 0.78rem;"><?= e($outlet->city) ?></div>
							</td>
							<td style="max-width: 280px; font-size: 0.8rem;"><?= e($outlet->address) ?></td>
							<td style="white-space: nowrap;"><?= e($outlet->opening_hours) ?></td>
							<td>
								<span class="badge badge-soft-maroon text-uppercase"><?= e($outlet->reservation_type) ?></span>
								<div class="text-muted mt-1" style="font-size: 0.76rem;"><?= e($outlet->reservation_label) ?></div>
							</td>
							<td>
								<?php if ((int) $outlet->is_active === 1): ?>
									<span class="badge badge-soft-success">Aktif</span>
								<?php else: ?>
									<span class="badge badge-soft-secondary">Nonaktif</span>
								<?php endif; ?>
							</td>
							<td class="text-end" style="white-space: nowrap;">
								<div class="d-inline-flex gap-1">
									<button type="button" class="btn btn-sm btn-satkop-subtle js-outlet-detail" data-item="<?= e($itemJson) ?>">
										<i class="ti ti-eye"></i> Detail
									</button>
									<button type="button" class="btn btn-sm btn-satkop-outline js-outlet-edit" data-item="<?= e($itemJson) ?>">
										<i class="ti ti-edit"></i> Edit
									</button>
									<form method="post"
										action="<?= e(site_url('outlets/delete/' . $outlet->id)) ?>"
										data-confirm="Apakah Anda setuju menghapus outlet &quot;<?= e($outlet->name) ?>&quot;?"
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
		'baseUrl'    => site_url('outlets'),
	]);
	?>
</div>

<!-- Modal Tambah Outlet -->
<div class="modal fade" id="createOutletModal" tabindex="-1" aria-labelledby="createOutletLabel" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered modal-lg">
		<div class="modal-content">
			<form method="post"
				action="<?= e(site_url('outlets/create')) ?>"
				data-confirm="Apakah Anda setuju menambahkan outlet baru ini?"
				data-confirm-title="Konfirmasi Tambah Outlet"
				data-confirm-yes="Ya, Setuju"
				data-confirm-no="Tidak">
				<?= csrf_field() ?>
				<div class="modal-header">
					<h5 class="modal-title fw-semibold" id="createOutletLabel">Tambah Outlet</h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body">
					<div class="row g-3">
						<div class="col-md-7">
							<label class="form-label" for="create_outlet_name">Nama Outlet</label>
							<input type="text" class="form-control" id="create_outlet_name" name="name" required>
						</div>
						<div class="col-md-5">
							<label class="form-label" for="create_outlet_city">Kota</label>
							<input type="text" class="form-control" id="create_outlet_city" name="city" required>
						</div>
						<div class="col-12">
							<label class="form-label" for="create_outlet_address">Alamat Lengkap</label>
							<textarea class="form-control" id="create_outlet_address" name="address" rows="2" required></textarea>
						</div>
						<div class="col-md-6">
							<label class="form-label" for="create_outlet_hours">Jam Buka</label>
							<input type="text" class="form-control" id="create_outlet_hours" name="opening_hours" value="07.00 – 00.00 WIB" required>
						</div>
						<div class="col-md-3">
							<label class="form-label" for="create_outlet_order">Urutan</label>
							<input type="number" class="form-control" id="create_outlet_order" name="sort_order" value="1" required>
						</div>
						<div class="col-md-3 d-flex align-items-end">
							<div class="form-check form-switch mb-2">
								<input class="form-check-input" type="checkbox" id="create_outlet_active" name="is_active" value="1" checked>
								<label class="form-check-label" for="create_outlet_active">Aktif</label>
							</div>
						</div>
						<div class="col-md-5">
							<label class="form-label" for="create_outlet_rtype">Jalur Reservasi</label>
							<select class="form-select" id="create_outlet_rtype" name="reservation_type">
								<option value="whatsapp">WhatsApp</option>
								<option value="instagram">Instagram</option>
							</select>
						</div>
						<div class="col-md-7">
							<label class="form-label" for="create_outlet_rlabel">Label Tombol Reservasi</label>
							<input type="text" class="form-control" id="create_outlet_rlabel" name="reservation_label" value="Reservasi via WhatsApp" required>
						</div>
						<div class="col-md-6">
							<label class="form-label" for="create_outlet_rurl">URL Reservasi</label>
							<input type="url" class="form-control" id="create_outlet_rurl" name="reservation_url" placeholder="https://wa.me/62...">
						</div>
						<div class="col-md-6">
							<label class="form-label" for="create_outlet_maps">URL Google Maps</label>
							<input type="url" class="form-control" id="create_outlet_maps" name="maps_url" placeholder="https://maps.google.com/...">
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-satkop-subtle" data-bs-dismiss="modal">Batal</button>
					<button type="submit" class="btn btn-satkop"><i class="ti ti-device-floppy"></i> Simpan Outlet</button>
				</div>
			</form>
		</div>
	</div>
</div>

<!-- Modal Detail Outlet -->
<div class="modal fade" id="detailOutletModal" tabindex="-1" aria-labelledby="detailOutletLabel" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title fw-semibold" id="detailOutletLabel">Detail Outlet</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<div class="detail-grid">
					<div>
						<div class="detail-label">Nama Outlet</div>
						<div class="detail-value fw-semibold" id="detailOutletName">-</div>
					</div>
					<div>
						<div class="detail-label">Kota</div>
						<div class="detail-value" id="detailOutletCity">-</div>
					</div>
					<div>
						<div class="detail-label">Jam Buka</div>
						<div class="detail-value" id="detailOutletHours">-</div>
					</div>
					<div>
						<div class="detail-label">Status &amp; Urutan</div>
						<div class="detail-value" id="detailOutletStatus">-</div>
					</div>
					<div class="detail-item-full">
						<div class="detail-label">Alamat Lengkap</div>
						<div class="detail-value" id="detailOutletAddress">-</div>
					</div>
					<div>
						<div class="detail-label">Jalur Reservasi</div>
						<div class="detail-value" id="detailOutletResType">-</div>
					</div>
					<div>
						<div class="detail-label">Link Reservasi</div>
						<div class="detail-value" id="detailOutletResUrl">-</div>
					</div>
					<div class="detail-item-full">
						<div class="detail-label">Google Maps</div>
						<div class="detail-value" id="detailOutletMapsUrl">-</div>
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-satkop-subtle" data-bs-dismiss="modal">Tutup</button>
			</div>
		</div>
	</div>
</div>

<!-- Modal Edit Outlet -->
<div class="modal fade" id="editOutletModal" tabindex="-1" aria-labelledby="editOutletLabel" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered modal-lg">
		<div class="modal-content">
			<form method="post"
				id="editOutletForm"
				action=""
				data-confirm="Apakah Anda setuju menyimpan perubahan pada outlet ini?"
				data-confirm-title="Konfirmasi Perubahan"
				data-confirm-yes="Ya, Setuju"
				data-confirm-no="Tidak">
				<?= csrf_field() ?>
				<div class="modal-header">
					<h5 class="modal-title fw-semibold" id="editOutletLabel">Edit Outlet</h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body">
					<div class="row g-3">
						<div class="col-md-7">
							<label class="form-label" for="edit_outlet_name">Nama Outlet</label>
							<input type="text" class="form-control" id="edit_outlet_name" name="name" required>
						</div>
						<div class="col-md-5">
							<label class="form-label" for="edit_outlet_city">Kota</label>
							<input type="text" class="form-control" id="edit_outlet_city" name="city" required>
						</div>
						<div class="col-12">
							<label class="form-label" for="edit_outlet_address">Alamat Lengkap</label>
							<textarea class="form-control" id="edit_outlet_address" name="address" rows="2" required></textarea>
						</div>
						<div class="col-md-6">
							<label class="form-label" for="edit_outlet_hours">Jam Buka</label>
							<input type="text" class="form-control" id="edit_outlet_hours" name="opening_hours" required>
						</div>
						<div class="col-md-3">
							<label class="form-label" for="edit_outlet_order">Urutan</label>
							<input type="number" class="form-control" id="edit_outlet_order" name="sort_order" required>
						</div>
						<div class="col-md-3 d-flex align-items-end">
							<div class="form-check form-switch mb-2">
								<input class="form-check-input" type="checkbox" id="edit_outlet_active" name="is_active" value="1">
								<label class="form-check-label" for="edit_outlet_active">Aktif</label>
							</div>
						</div>
						<div class="col-md-5">
							<label class="form-label" for="edit_outlet_rtype">Jalur Reservasi</label>
							<select class="form-select" id="edit_outlet_rtype" name="reservation_type">
								<option value="whatsapp">WhatsApp</option>
								<option value="instagram">Instagram</option>
							</select>
						</div>
						<div class="col-md-7">
							<label class="form-label" for="edit_outlet_rlabel">Label Tombol Reservasi</label>
							<input type="text" class="form-control" id="edit_outlet_rlabel" name="reservation_label" required>
						</div>
						<div class="col-md-6">
							<label class="form-label" for="edit_outlet_rurl">URL Reservasi</label>
							<input type="url" class="form-control" id="edit_outlet_rurl" name="reservation_url">
						</div>
						<div class="col-md-6">
							<label class="form-label" for="edit_outlet_maps">URL Google Maps</label>
							<input type="url" class="form-control" id="edit_outlet_maps" name="maps_url">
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
	var editBaseUrl = <?= json_encode(site_url('outlets/edit/')) ?>;

	function renderLink(container, url) {
		container.innerHTML = '';
		if (url) {
			var a = document.createElement('a');
			a.href = url;
			a.target = '_blank';
			a.rel = 'noopener noreferrer';
			a.textContent = url;
			container.appendChild(a);
		} else {
			container.textContent = '-';
		}
	}

	document.querySelectorAll('.js-outlet-detail').forEach(function (btn) {
		btn.addEventListener('click', function () {
			var item = JSON.parse(btn.getAttribute('data-item'));
			document.getElementById('detailOutletName').textContent = item.name || '-';
			document.getElementById('detailOutletCity').textContent = item.city || '-';
			document.getElementById('detailOutletHours').textContent = item.opening_hours || '-';
			document.getElementById('detailOutletStatus').textContent = (item.is_active === 1 ? 'Aktif' : 'Nonaktif') + ' • Urutan #' + item.sort_order;
			document.getElementById('detailOutletAddress').textContent = item.address || '-';
			document.getElementById('detailOutletResType').textContent = (item.reservation_type || '').toUpperCase() + ' (' + (item.reservation_label || '-') + ')';
			renderLink(document.getElementById('detailOutletResUrl'), item.reservation_url);
			renderLink(document.getElementById('detailOutletMapsUrl'), item.maps_url);
			new bootstrap.Modal(document.getElementById('detailOutletModal')).show();
		});
	});

	document.querySelectorAll('.js-outlet-edit').forEach(function (btn) {
		btn.addEventListener('click', function () {
			var item = JSON.parse(btn.getAttribute('data-item'));
			document.getElementById('editOutletForm').action = editBaseUrl + item.id;
			document.getElementById('edit_outlet_name').value = item.name || '';
			document.getElementById('edit_outlet_city').value = item.city || '';
			document.getElementById('edit_outlet_address').value = item.address || '';
			document.getElementById('edit_outlet_hours').value = item.opening_hours || '';
			document.getElementById('edit_outlet_order').value = item.sort_order || 1;
			document.getElementById('edit_outlet_active').checked = item.is_active === 1;
			document.getElementById('edit_outlet_rtype').value = item.reservation_type || 'whatsapp';
			document.getElementById('edit_outlet_rlabel').value = item.reservation_label || '';
			document.getElementById('edit_outlet_rurl').value = item.reservation_url || '';
			document.getElementById('edit_outlet_maps').value = item.maps_url || '';
			new bootstrap.Modal(document.getElementById('editOutletModal')).show();
		});
	});
})();
</script>
