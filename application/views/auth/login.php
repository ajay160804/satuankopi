<!DOCTYPE html>
<html lang="id" data-theme="light" data-bs-theme="light">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?= e($title ?? 'Login Admin') ?> | Satuan Kopi Culture</title>

	<link rel="icon" type="image/png" href="<?= e(base_url('favicon.png?v=2')) ?>">
	<link rel="shortcut icon" type="image/png" href="<?= e(base_url('favicon.png?v=2')) ?>">
	<link rel="apple-touch-icon" href="<?= e(base_url('favicon.png?v=2')) ?>">

	<script>
		(function () {
			try {
				var savedTheme = localStorage.getItem('satkop_theme');
				if (savedTheme === 'dark' || savedTheme === 'light') {
					document.documentElement.setAttribute('data-theme', savedTheme);
					document.documentElement.setAttribute('data-bs-theme', savedTheme);
				}
			} catch (e) {}
		})();
	</script>

	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
	<link href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.19.0/dist/tabler-icons.min.css" rel="stylesheet">
	<link href="<?= e(asset('css/panel.css')) ?>" rel="stylesheet">
	<style>
		.auth-shell {
			min-height: 100vh;
			display: flex;
			align-items: center;
			justify-content: center;
			padding: 1.5rem;
			background: radial-gradient(circle at top right, rgba(120, 20, 20, 0.09), transparent 45%), var(--app-bg);
		}
		.auth-card {
			width: 100%;
			max-width: 420px;
			background-color: var(--card-bg);
			border: 1px solid var(--border-color);
			border-radius: 10px;
			box-shadow: 0 14px 36px rgba(15, 23, 42, 0.08);
			overflow: hidden;
		}
		.auth-header {
			background: linear-gradient(135deg, var(--satkop-maroon) 0%, var(--satkop-maroon-dark) 100%);
			padding: 1.6rem 1.75rem;
			display: flex;
			align-items: center;
			gap: 0.9rem;
			color: #ffffff;
		}
		.auth-logo {
			width: 48px;
			height: 48px;
			border-radius: 50%;
			object-fit: cover;
			border: 1.5px solid rgba(244, 230, 216, 0.38);
			background-color: transparent;
		}
		.auth-body {
			padding: 1.65rem 1.75rem;
		}
	</style>
</head>
<body>
	<main class="auth-shell">
		<div class="auth-card">
			<div class="auth-header">
				<img src="<?= e(asset('images/logo-satkop.png?v=2')) ?>" alt="Satuan Kopi Culture" class="auth-logo">
				<div>
					<div class="brand-title" style="font-size: 16px;">SATUAN KOPI</div>
					<div class="brand-subtitle">CULTURE</div>
				</div>
			</div>

			<div class="auth-body">
				<h1 class="fw-bold mb-1" style="font-size: 1.15rem;">Masuk ke Panel Admin</h1>
				<p class="text-muted mb-3" style="font-size: 0.82rem;">Kelola konten landing page dan pantau 3 outlet Satuan Kopi Culture.</p>

				<?php if ($message = $this->session->flashdata('success')): ?>
					<div class="alert alert-success py-2 px-3" style="font-size: 0.82rem;" role="alert">
						<i class="ti ti-circle-check me-1"></i> <?= e($message) ?>
					</div>
				<?php endif; ?>

				<?php if (!empty($errorMsg)): ?>
					<div class="alert alert-danger py-2 px-3" style="font-size: 0.82rem;" role="alert">
						<i class="ti ti-alert-circle me-1"></i> <?= e($errorMsg) ?>
					</div>
				<?php endif; ?>

				<form method="post" action="<?= e(site_url('login')) ?>">
					<?= csrf_field() ?>

					<div class="mb-3">
						<label class="form-label" for="email">Email</label>
						<input type="email" class="form-control" id="email" name="email" value="<?= e($emailInput ?? '') ?>" placeholder="admin@satuankopi.com" required autofocus>
					</div>

					<div class="mb-3">
						<label class="form-label" for="password">Password</label>
						<div class="input-group">
							<input type="password" class="form-control" id="password" name="password" placeholder="Masukkan password" required>
							<button type="button" class="btn btn-satkop-subtle" id="btnTogglePassword" aria-label="Tampilkan password">
								<i class="ti ti-eye" id="togglePasswordIcon"></i>
							</button>
						</div>
					</div>

					<button type="submit" class="btn btn-satkop w-100 justify-content-center py-2 mt-2" style="font-size: 0.88rem;">
						<i class="ti ti-login"></i>
						<span>Masuk Panel</span>
					</button>
				</form>

			</div>
		</div>
	</main>

	<script>
		(function () {
			var btn = document.getElementById('btnTogglePassword');
			var input = document.getElementById('password');
			var icon = document.getElementById('togglePasswordIcon');
			if (btn && input && icon) {
				btn.addEventListener('click', function () {
					var isPwd = input.type === 'password';
					input.type = isPwd ? 'text' : 'password';
					icon.className = isPwd ? 'ti ti-eye-off' : 'ti ti-eye';
				});
			}
		})();
	</script>
</body>
</html>
