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

<div class="z-card">
	<div class="z-card-header align-items-center">
		<div>
			<h2 class="z-card-title">Daftar Slide Showcase</h2>
			<p class="z-card-subtitle">Slide cerita bar &amp; suasana outlet untuk carousel utama</p>
		</div>
		<a href="<?= e(site_url('slides/create')) ?>" class="btn btn-satkop">
			<i class="ti ti-plus"></i>
			<span>Tambah Slide</span>
		</a>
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
							<td class="text-end">
								<div class="d-inline-flex gap-1">
									<a href="<?= e(site_url('slides/edit/' . $slide->id)) ?>" class="btn btn-sm btn-satkop-subtle">
										<i class="ti ti-edit"></i> Edit
									</a>
									<form method="post" action="<?= e(site_url('slides/delete/' . $slide->id)) ?>" onsubmit="return confirm('Hapus slide ini?')">
										<?= csrf_field() ?>
										<button type="submit" class="btn btn-sm btn-outline-danger">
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

	<div class="z-card-footer">
		<span>Total <?= count($slides) ?> slide</span>
		<a href="<?= e(site_url('api/slides')) ?>" target="_blank" class="btn btn-satkop-outline">
			<i class="ti ti-external-link"></i> Lihat JSON /api/slides
		</a>
	</div>
</div>
