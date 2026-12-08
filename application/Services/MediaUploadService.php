<?php

namespace App\Services;

defined('BASEPATH') or exit('No direct script access allowed');

class MediaUploadService
{
	/**
	 * Safely validate and store an uploaded media file under public/uploads/{folder}/.
	 *
	 * @param string                $fieldName
	 * @param string                $folder
	 * @param array<string, string> $allowedMimeToExt
	 * @param int                   $maxBytes
	 * @return array{ok: bool, path: ?string, error: ?string}
	 */
	public function upload(string $fieldName, string $folder, array $allowedMimeToExt, int $maxBytes): array
	{
		if (!isset($_FILES[$fieldName]) || !is_array($_FILES[$fieldName])) {
			return ['ok' => true, 'path' => null, 'error' => null];
		}

		$file = $_FILES[$fieldName];
		$errorCode = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);

		if ($errorCode === UPLOAD_ERR_NO_FILE) {
			return ['ok' => true, 'path' => null, 'error' => null];
		}

		if ($errorCode !== UPLOAD_ERR_OK) {
			return ['ok' => false, 'path' => null, 'error' => 'Gagal mengunggah file (kode error ' . $errorCode . ').'];
		}

		$tmpName = (string) ($file['tmp_name'] ?? '');
		if ($tmpName === '' || !is_uploaded_file($tmpName)) {
			return ['ok' => false, 'path' => null, 'error' => 'File upload tidak valid.'];
		}

		$size = (int) ($file['size'] ?? 0);
		if ($size <= 0 || $size > $maxBytes) {
			$maxMb = round($maxBytes / (1024 * 1024), 1);
			return ['ok' => false, 'path' => null, 'error' => 'Ukuran file melebihi batas maksimal (' . $maxMb . ' MB).'];
		}

		$finfo = finfo_open(FILEINFO_MIME_TYPE);
		$mime = $finfo !== false ? (string) finfo_file($finfo, $tmpName) : '';
		if ($finfo !== false) {
			finfo_close($finfo);
		}

		if (!isset($allowedMimeToExt[$mime])) {
			return ['ok' => false, 'path' => null, 'error' => 'Tipe file tidak didukung (' . $mime . ').'];
		}

		$safeFolder = trim(str_replace(['..', '\\'], ['', '/'], $folder), '/');
		$targetDir = upload_path($safeFolder);
		if (!is_dir($targetDir) && !mkdir($targetDir, 0755, true) && !is_dir($targetDir)) {
			return ['ok' => false, 'path' => null, 'error' => 'Direktori upload tidak dapat dibuat.'];
		}

		$filename = bin2hex(random_bytes(8)) . '.' . $allowedMimeToExt[$mime];
		$destination = $targetDir . DIRECTORY_SEPARATOR . $filename;

		if (!move_uploaded_file($tmpName, $destination)) {
			return ['ok' => false, 'path' => null, 'error' => 'Gagal menyimpan file ke direktori upload.'];
		}

		return [
			'ok'    => true,
			'path'  => $safeFolder . '/' . $filename,
			'error' => null,
		];
	}

	/**
	 * Delete a local file inside public/uploads/ if it is not an external URL.
	 *
	 * @param string|null $relativePath
	 * @return void
	 */
	public function deleteLocal(?string $relativePath): void
	{
		$path = trim((string) $relativePath);
		if ($path === '' || preg_match('#^https?://#i', $path)) {
			return;
		}

		$baseDir = realpath(upload_path());
		if ($baseDir === false) {
			return;
		}

		$candidate = realpath(upload_path($path));
		if ($candidate !== false && strpos($candidate, $baseDir . DIRECTORY_SEPARATOR) === 0 && is_file($candidate)) {
			@unlink($candidate);
		}
	}
}
