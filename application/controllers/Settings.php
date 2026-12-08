<?php

defined('BASEPATH') or exit('No direct script access allowed');

use App\Exceptions\ValidationException;
use App\Services\MediaUploadService;

class Settings extends Public_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->database();
		$this->db->db_debug = false;
		$this->load->model('Site_setting_model', 'siteSettings');
	}

	public function index(): void
	{
		$paging     = $this->paginationParams(10);
		$pagination = $this->siteSettings->paginate($paging['per_page'], $paging['page'], [], 'id ASC');

		foreach ($pagination['data'] as $row) {
			$meta = $this->siteSettings->getMetaForKey((string) $row->setting_key);
			$row->section = $meta['section'];
			$row->label   = $meta['label'];
		}

		$this->renderLayout('settings/index', [
			'title'       => 'Hero & Pengaturan',
			'active_menu' => 'settings',
			'pagination'  => $pagination,
		]);
	}

	public function create(): void
	{
		if (strtoupper($this->input->method()) !== 'POST') {
			redirect('settings', 'location', 303);
			return;
		}

		$values = [
			'setting_key'   => trim((string) $this->input->post('setting_key')),
			'setting_value' => trim((string) $this->input->post('setting_value')),
		];

		try {
			$validated = $this->validate([
				'setting_key'   => ['label' => 'Key Pengaturan', 'rules' => 'trim|required|alpha_dash|max_length[100]'],
				'setting_value' => ['label' => 'Nilai Pengaturan', 'rules' => 'trim|max_length[2000]'],
			], $values);

			if ($this->siteSettings->keyExists($validated['setting_key'])) {
				throw new ValidationException(['setting_key' => 'Key pengaturan "' . $validated['setting_key'] . '" sudah terdaftar.']);
			}

			$settingValue = $validated['setting_value'];
			if ($validated['setting_key'] === 'hero_image') {
				$uploader     = new MediaUploadService();
				$uploadResult = $uploader->upload('hero_image_file', 'hero', [
					'image/jpeg' => 'jpg',
					'image/png'  => 'png',
					'image/webp' => 'webp',
				], 4 * 1024 * 1024);

				if (!$uploadResult['ok']) {
					throw new ValidationException(['hero_image_file' => (string) $uploadResult['error']]);
				}
				if ($uploadResult['path'] !== null) {
					$settingValue = $uploadResult['path'];
				}
			}

			$this->siteSettings->create([
				'setting_key'   => $validated['setting_key'],
				'setting_value' => $settingValue,
			]);

			$this->session->set_flashdata('success', 'Pengaturan baru berhasil ditambahkan.');
		} catch (ValidationException $e) {
			$this->flashValidationErrors($e);
		}

		redirect('settings', 'location', 303);
	}

	public function edit($id = null): void
	{
		if (strtoupper($this->input->method()) !== 'POST') {
			redirect('settings', 'location', 303);
			return;
		}

		$setting = $this->findSetting($id);
		$values  = [
			'setting_value' => trim((string) $this->input->post('setting_value')),
		];

		try {
			$validated = $this->validate([
				'setting_value' => ['label' => 'Nilai Pengaturan', 'rules' => 'trim|max_length[2000]'],
			], $values);

			$newValue = $validated['setting_value'];

			if ((string) $setting->setting_key === 'hero_image') {
				$uploader     = new MediaUploadService();
				$uploadResult = $uploader->upload('hero_image_file', 'hero', [
					'image/jpeg' => 'jpg',
					'image/png'  => 'png',
					'image/webp' => 'webp',
				], 4 * 1024 * 1024);

				if (!$uploadResult['ok']) {
					throw new ValidationException(['hero_image_file' => (string) $uploadResult['error']]);
				}

				if ($this->input->post('remove_hero_image') === '1' && $uploadResult['path'] === null) {
					$uploader->deleteLocal($setting->setting_value ?? '');
					$newValue = '';
				} elseif ($uploadResult['path'] !== null) {
					$uploader->deleteLocal($setting->setting_value ?? '');
					$newValue = $uploadResult['path'];
				}
			}

			$this->siteSettings->update((int) $setting->id, [
				'setting_value' => $newValue,
			]);

			$this->session->set_flashdata('success', 'Pengaturan "' . $setting->setting_key . '" berhasil diperbarui.');
		} catch (ValidationException $e) {
			$this->flashValidationErrors($e);
		}

		redirect('settings', 'location', 303);
	}

	public function delete($id = null): void
	{
		if (strtoupper($this->input->method()) !== 'POST') {
			show_error('Metode request tidak diizinkan.', 405);
		}

		$setting = $this->findSetting($id);
		if ((string) $setting->setting_key === 'hero_image') {
			$uploader = new MediaUploadService();
			$uploader->deleteLocal($setting->setting_value ?? '');
		}

		$this->siteSettings->delete((int) $setting->id);
		$this->session->set_flashdata('success', 'Pengaturan "' . $setting->setting_key . '" berhasil dihapus.');
		redirect('settings', 'location', 303);
	}

	protected function findSetting($id): object
	{
		$id = filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
		if ($id === false) {
			show_404();
		}

		$setting = $this->siteSettings->find($id);
		if (!$setting) {
			show_404();
		}

		return $setting;
	}
}
