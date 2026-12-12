<!DOCTYPE html>
<html lang="id" data-theme="light" data-bs-theme="light">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?= e($title ?? 'Dashboard') ?> | Satuan Kopi Culture</title>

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
</head>
<body>
	<div class="satkop-page-loader is-visible" id="satkopPageLoader" role="status" aria-live="polite" aria-label="Memuat halaman">
		<div class="satkop-loader-content">
			<div class="satkop-loader-brand">
				<img class="satkop-loader-logo" src="<?= e(asset('images/logo-satkop.png?v=2')) ?>" alt="Satuan Kopi Culture">
				<div class="satkop-loader-text">
					<span class="satkop-loader-title">Satuan Kopi</span>
					<span class="satkop-loader-subtitle">CULTURE</span>
				</div>
			</div>
			<div class="satkop-loader-track" aria-hidden="true">
				<span class="satkop-loader-bar"></span>
			</div>
		</div>
	</div>

	<div class="sidebar-backdrop" id="sidebarBackdrop"></div>

	<aside class="app-sidebar" aria-label="Sidebar Navigation">
		<a class="sidebar-brand" href="<?= e(base_url()) ?>">
			<img class="sidebar-brand-logo" src="<?= e(asset('images/logo-satkop.png?v=2')) ?>" alt="Satuan Kopi Culture Logo">
			<span class="sidebar-brand-text">
				<span class="brand-title">SATUAN KOPI</span>
				<span class="brand-subtitle">CULTURE</span>
			</span>
		</a>

		<nav class="sidebar-nav-wrap">
			<div class="sidebar-section-label">Navigation</div>
			<ul class="sidebar-menu mb-3">
				<li>
					<a class="sidebar-link <?= ($active_menu ?? 'dashboard') === 'dashboard' ? 'active' : '' ?>" href="<?= e(base_url()) ?>">
						<i class="ti ti-home"></i>
						<span>Dashboard</span>
					</a>
				</li>
			</ul>

			<div class="sidebar-section-label">Landing Content</div>
			<ul class="sidebar-menu">
				<li>
					<a class="sidebar-link <?= ($active_menu ?? '') === 'settings' ? 'active' : '' ?>" href="<?= e(site_url('settings')) ?>">
						<i class="ti ti-adjustments-horizontal"></i>
						<span>Hero &amp; Pengaturan</span>
					</a>
				</li>
				<li>
					<a class="sidebar-link <?= ($active_menu ?? '') === 'slides' ? 'active' : '' ?>" href="<?= e(site_url('slides')) ?>">
						<i class="ti ti-slideshow"></i>
						<span>Banner / Slide</span>
					</a>
				</li>
				<li>
					<a class="sidebar-link <?= ($active_menu ?? '') === 'menu_categories' ? 'active' : '' ?>" href="<?= e(site_url('menu-categories')) ?>">
						<i class="ti ti-category"></i>
						<span>Kategori Menu</span>
					</a>
				</li>
				<li>
					<a class="sidebar-link <?= ($active_menu ?? '') === 'menus' ? 'active' : '' ?>" href="<?= e(site_url('menus')) ?>">
						<i class="ti ti-cup"></i>
						<span>Daftar Menu</span>
					</a>
				</li>
				<li>
					<a class="sidebar-link <?= ($active_menu ?? '') === 'outlets' ? 'active' : '' ?>" href="<?= e(site_url('outlets')) ?>">
						<i class="ti ti-map-pin"></i>
						<span>Outlet &amp; Reservasi</span>
					</a>
				</li>
			</ul>
		</nav>
	</aside>

	<div class="app-main">
		<header class="app-topbar">
			<div class="topbar-left">
				<button type="button" class="topbar-icon-btn" id="btnSidebarToggle" aria-label="Toggle Sidebar">
					<i class="ti ti-menu-2"></i>
				</button>
			</div>

			<div class="topbar-right">
				<div class="dropdown">
					<button type="button" class="topbar-icon-btn" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Notifications">
						<i class="ti ti-bell"></i>
					</button>
					<div class="dropdown-menu dropdown-menu-end p-0" style="width: 260px;">
						<div class="px-3 py-2 border-bottom fw-semibold" style="font-size: 0.8rem;">Notifikasi</div>
						<div class="p-4 text-center text-muted" style="font-size: 0.8rem;">
							<i class="ti ti-bell-off d-block fs-4 mb-1 opacity-50"></i>
							Belum ada notifikasi
						</div>
					</div>
				</div>

				<button type="button" class="topbar-icon-btn" id="btnFullscreen" aria-label="Toggle Fullscreen">
					<i class="ti ti-maximize" id="fullscreenIcon"></i>
				</button>

				<button type="button" class="topbar-icon-btn" id="btnThemeToggle" aria-label="Toggle Theme">
					<i class="ti ti-moon" id="themeToggleIcon"></i>
				</button>

				<?php
				$curName = trim((string) ($current_user['name'] ?? 'Admin'));
				$curRole = (string) ($current_user['role'] ?? 'Satuan Kopi Culture');
				$curInitials = 'SK';
				$parts = preg_split('/\s+/', $curName);
				if (is_array($parts) && count($parts) >= 2) {
					$curInitials = strtoupper(substr($parts[0], 0, 1) . substr($parts[1], 0, 1));
				} elseif ($curName !== '') {
					$curInitials = strtoupper(substr($curName, 0, 2));
				}
				?>
				<div class="dropdown ms-1">
					<button type="button" class="topbar-user-btn" data-bs-toggle="dropdown" aria-expanded="false">
						<span class="topbar-avatar"><?= e($curInitials) ?></span>
						<span class="topbar-username d-none d-sm-inline"><?= e($curName) ?></span>
						<i class="ti ti-chevron-down text-muted" style="font-size: 14px;"></i>
					</button>
					<ul class="dropdown-menu dropdown-menu-end">
						<li>
							<h6 class="dropdown-header">
								<?= e($curName) ?>
								<div class="fw-normal text-muted" style="font-size: 0.72rem;"><?= e($curRole) ?></div>
							</h6>
						</li>
						<li><a class="dropdown-item d-flex align-items-center gap-2" href="<?= e(site_url('profile')) ?>"><i class="ti ti-user"></i><span>Profile</span></a></li>
						<li><a class="dropdown-item d-flex align-items-center gap-2" href="<?= e(site_url('settings')) ?>"><i class="ti ti-settings"></i><span>Settings</span></a></li>
						<li><hr class="dropdown-divider"></li>
						<li>
							<form method="post"
								action="<?= e(site_url('logout')) ?>"
								data-confirm="Apakah Anda yakin ingin keluar dari panel admin?"
								data-confirm-title="Konfirmasi Logout"
								data-confirm-yes="Ya, Logout"
								data-confirm-no="Tidak"
								data-confirm-variant="danger">
								<?= csrf_field() ?>
								<button type="submit" class="dropdown-item d-flex align-items-center gap-2 text-danger">
									<i class="ti ti-logout"></i><span>Logout</span>
								</button>
							</form>
						</li>
					</ul>
				</div>
			</div>
		</header>

		<main class="app-content">
			<?= $content ?? '' ?>
		</main>

		<footer class="app-footer">
			<span>2026 &copy; Satuan Kopi Culture</span>
			<span>Satkop Panel</span>
		</footer>
	</div>

	<!-- Global Yes/Tidak Confirmation Modal -->
	<div class="modal fade" id="satkopConfirmModal" tabindex="-1" aria-labelledby="satkopConfirmTitle" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered" style="max-width: 410px;">
			<div class="modal-content">
				<div class="modal-body text-center p-4">
					<div class="confirm-icon-circle mx-auto mb-3" id="satkopConfirmIconWrap">
						<i class="ti ti-help-circle" id="satkopConfirmIcon"></i>
					</div>
					<h5 class="modal-title fw-bold mb-2" id="satkopConfirmTitle">Konfirmasi</h5>
					<p class="text-muted mb-4" id="satkopConfirmMessage" style="font-size: 0.875rem;">
						Apakah Anda setuju untuk melanjutkan tindakan ini?
					</p>
					<div class="d-flex justify-content-center gap-2">
						<button type="button" class="btn btn-satkop-subtle px-4" id="satkopConfirmNoBtn" data-bs-dismiss="modal">Tidak</button>
						<button type="button" class="btn btn-satkop px-4" id="satkopConfirmYesBtn">Ya, Setuju</button>
					</div>
				</div>
			</div>
		</div>
	</div>

	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
	<script src="<?= e(asset('js/panel.js')) ?>"></script>
</body>
</html>
