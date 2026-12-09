<?php
$userName = trim((string) ($user->name ?? 'Admin'));
$initials = 'SK';
$words = preg_split('/\s+/', $userName);
if (is_array($words) && count($words) >= 2) {
	$initials = strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1));
} elseif ($userName !== '') {
	$initials = strtoupper(substr($userName, 0, 2));
}
?>

<div class="page-title-bar">
	<h1 class="page-title">Profile Admin</h1>
	<ol class="breadcrumb-custom">
		<li><a href="<?= e(base_url()) ?>">Satuan Kopi</a></li>
		<li><i class="ti ti-chevron-right" style="font-size: 12px;"></i></li>
		<li>Profile</li>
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

<div class="row g-3">
	<div class="col-12 col-lg-6">
		<div class="z-card">
			<div class="z-card-header">
				<div class="d-flex align-items-center gap-3">
					<span class="topbar-avatar" style="width: 48px; height: 48px; font-size: 1rem;"><?= e($initials) ?></span>
					<div>
						<h2 class="z-card-title"><?= e($user->name) ?></h2>
						<p class="z-card-subtitle mb-0">
							<span class="badge badge-soft-maroon me-1"><?= e($user->role ?: 'Administrator') ?></span>
							<?= e($user->email) ?>
						</p>
					</div>
				</div>
			</div>

			<form method="post"
				action="<?= e(site_url('profile/update')) ?>"
				data-confirm="Apakah Anda setuju menyimpan perubahan profil admin?"
				data-confirm-title="Konfirmasi Update Profil"
				data-confirm-yes="Ya, Setuju"
				data-confirm-no="Tidak">
				<?= csrf_field() ?>
				<div class="z-card-body">
					<div class="mb-3">
						<label class="form-label" for="profile_name">Nama Lengkap</label>
						<input type="text" class="form-control" id="profile_name" name="name" value="<?= e($user->name) ?>" required>
					</div>
					<div class="mb-0">
						<label class="form-label" for="profile_email">Email</label>
						<input type="email" class="form-control" id="profile_email" name="email" value="<?= e($user->email) ?>" required>
					</div>
				</div>
				<div class="z-card-footer justify-content-end">
					<button type="submit" class="btn btn-satkop">
						<i class="ti ti-device-floppy"></i> Simpan Profil
					</button>
				</div>
			</form>
		</div>
	</div>

	<div class="col-12 col-lg-6">
		<div class="z-card">
			<div class="z-card-header">
				<div>
					<h2 class="z-card-title">Ubah Password</h2>
					<p class="z-card-subtitle">Ganti password akun admin secara berkala untuk keamanan</p>
				</div>
			</div>

			<form method="post"
				action="<?= e(site_url('profile/password')) ?>"
				data-confirm="Apakah Anda setuju mengganti password akun admin ini?"
				data-confirm-title="Konfirmasi Ganti Password"
				data-confirm-yes="Ya, Ganti Password"
				data-confirm-no="Tidak">
				<?= csrf_field() ?>
				<div class="z-card-body">
					<div class="mb-3">
						<label class="form-label" for="current_password">Password Saat Ini</label>
						<input type="password" class="form-control" id="current_password" name="current_password" required>
					</div>
					<div class="mb-3">
						<label class="form-label" for="new_password">Password Baru</label>
						<input type="password" class="form-control" id="new_password" name="new_password" minlength="6" required>
						<div class="form-text">Minimal 6 karakter.</div>
					</div>
					<div class="mb-0">
						<label class="form-label" for="confirm_password">Konfirmasi Password Baru</label>
						<input type="password" class="form-control" id="confirm_password" name="confirm_password" minlength="6" required>
					</div>
				</div>
				<div class="z-card-footer justify-content-end">
					<button type="submit" class="btn btn-satkop">
						<i class="ti ti-lock"></i> Perbarui Password
					</button>
				</div>
			</form>
		</div>
	</div>
</div>
