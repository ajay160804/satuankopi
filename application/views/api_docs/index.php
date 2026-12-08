<div class="page-title-bar">
	<h1 class="page-title">Dokumentasi API</h1>
	<ol class="breadcrumb-custom">
		<li><a href="<?= e(base_url()) ?>">Satuan Kopi</a></li>
		<li><i class="ti ti-chevron-right" style="font-size: 12px;"></i></li>
		<li>Dokumentasi API</li>
	</ol>
</div>

<div class="row g-3">
	<div class="col-12 col-xl-7">
		<div class="z-card">
			<div class="z-card-header">
				<div>
					<h2 class="z-card-title">Public REST API Endpoints</h2>
					<p class="z-card-subtitle">Endpoint JSON siap pakai untuk frontend landing page Satuan Kopi (CORS aktif)</p>
				</div>
			</div>

			<div class="table-responsive">
				<table class="z-table">
					<thead>
						<tr>
							<th scope="col">Method</th>
							<th scope="col">Endpoint</th>
							<th scope="col">Keterangan</th>
							<th scope="col" class="text-end">Uji</th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ($endpoints as $ep): ?>
							<?php $fullUrl = site_url($ep['path']); ?>
							<tr>
								<td><span class="api-method-badge"><?= e($ep['method']) ?></span></td>
								<td>
									<div class="fw-semibold"><code>/<?= e($ep['path']) ?></code></div>
									<?php if ($ep['params'] !== '-'): ?>
										<div class="text-muted" style="font-size: 0.74rem;">Query: <code><?= e($ep['params']) ?></code></div>
									<?php endif; ?>
								</td>
								<td style="font-size: 0.8rem;">
									<div class="fw-semibold"><?= e($ep['title']) ?></div>
									<div class="text-muted"><?= e($ep['description']) ?></div>
								</td>
								<td class="text-end" style="white-space: nowrap;">
									<button type="button" class="btn btn-sm btn-satkop js-test-api" data-url="<?= e($fullUrl) ?>">
										<i class="ti ti-player-play"></i> Test
									</button>
									<a href="<?= e($fullUrl) ?>" target="_blank" class="btn btn-sm btn-satkop-subtle" title="Buka URL">
										<i class="ti ti-external-link"></i>
									</a>
								</td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>

			<div class="z-card-footer">
				<span>Base URL: <code><?= e(base_url()) ?></code></span>
				<span>Format Response: JSON UTF-8</span>
			</div>
		</div>
	</div>

	<div class="col-12 col-xl-5">
		<div class="z-card">
			<div class="z-card-header">
				<div>
					<h2 class="z-card-title">Live Response Preview</h2>
					<p class="z-card-subtitle" id="apiPreviewUrl">Klik tombol "Test" pada salah satu endpoint</p>
				</div>
				<button type="button" class="btn btn-sm btn-satkop-subtle" id="btnCopyApiUrl" disabled>
					<i class="ti ti-copy"></i> Copy URL
				</button>
			</div>
			<div class="z-card-body">
				<pre class="api-preview-box" id="apiPreviewOutput">// Response JSON akan tampil di sini...</pre>
			</div>
		</div>
	</div>
</div>

<script>
(function () {
	var previewOut = document.getElementById('apiPreviewOutput');
	var previewUrl = document.getElementById('apiPreviewUrl');
	var copyBtn = document.getElementById('btnCopyApiUrl');
	var activeUrl = '';

	document.querySelectorAll('.js-test-api').forEach(function (btn) {
		btn.addEventListener('click', function () {
			var url = btn.getAttribute('data-url');
			activeUrl = url;
			previewUrl.textContent = 'GET ' + url;
			copyBtn.disabled = false;
			previewOut.textContent = 'Loading...';

			fetch(url, { headers: { 'Accept': 'application/json' } })
				.then(function (res) { return res.json(); })
				.then(function (json) {
					previewOut.textContent = JSON.stringify(json, null, 2);
				})
				.catch(function (err) {
					previewOut.textContent = 'Error: ' + err.message;
				});
		});
	});

	if (copyBtn) {
		copyBtn.addEventListener('click', function () {
			if (!activeUrl || !navigator.clipboard) {
				return;
			}
			navigator.clipboard.writeText(activeUrl);
			copyBtn.innerHTML = '<i class="ti ti-check"></i> Copied';
			setTimeout(function () {
				copyBtn.innerHTML = '<i class="ti ti-copy"></i> Copy URL';
			}, 1500);
		});
	}
})();
</script>
