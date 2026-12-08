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
		$values = $this->siteSettings->getAllAsMap();
		$errors = [];

		if (strtoupper($this->input->method()) === 'POST') {
			$fields = [
				'hero_eyebrow',
				'hero_title',
				'hero_description',
				'hero_cities_caption',
				'opening_hours',
				'opening_hours_note',
				'menu_section_eyebrow',
				'menu_section_title',
				'menu_section_description',
				'menu_book_url',
				'reservation_section_eyebrow',
				'reservation_section_title',
				'reservation_section_description',
				'footer_tagline',
				'instagram_url',
				'tiktok_url',
				'career_label',
				'career_url',
			];

			foreach ($fields as $field) {
				$posted = $this->input->post($field);
				$values[$field] = is_string($posted) ? trim($posted) : '';
			}

			try {
				$this->validate([
					'hero_eyebrow'        => ['label' => 'Hero Eyebrow', 'rules' => 'trim|required|max_length[150]'],
					'hero_title'          => ['label' => 'Hero Title', 'rules' => 'trim|required|max_length[250]'],
					'hero_description'    => ['label' => 'Hero Description', 'rules' => 'trim|required|max_length[500]'],
					'hero_cities_caption' => ['label' => 'Caption Kota', 'rules' => 'trim|max_length[150]'],
					'opening_hours'       => ['label' => 'Jam Buka', 'rules' => 'trim|required|max_length[100]'],
					'opening_hours_note'  => ['label' => 'Catatan Jam Buka', 'rules' => 'trim|max_length[150]'],
					'menu_section_title'  => ['label' => 'Judul Section Menu', 'rules' => 'trim|required|max_length[150]'],
					'reservation_section_title' => ['label' => 'Judul Section Reservasi', 'rules' => 'trim|required|max_length[150]'],
					'footer_tagline'      => ['label' => 'Footer Tagline', 'rules' => 'trim|max_length[250]'],
					'menu_book_url'       => ['label' => 'URL Buku Menu', 'rules' => 'trim|max_length[255]'],
					'instagram_url'       => ['label' => 'URL Instagram', 'rules' => 'trim|max_length[255]'],
					'tiktok_url'          => ['label' => 'URL TikTok', 'rules' => 'trim|max_length[255]'],
					'career_label'        => ['label' => 'Label Karier', 'rules' => 'trim|max_length[150]'],
					'career_url'          => ['label' => 'URL Karier', 'rules' => 'trim|max_length[255]'],
				], $values);

				$uploader = new MediaUploadService();
				$uploadResult = $uploader->upload('hero_image_file', 'hero', [
					'image/jpeg' => 'jpg',
					'image/png'  => 'png',
					'image/webp' => 'webp',
				], 4 * 1024 * 1024);

				if (!$uploadResult['ok']) {
					throw new ValidationException(['hero_image_file' => (string) $uploadResult['error']]);
				}

				if ($this->input->post('remove_hero_image') === '1' && $uploadResult['path'] === null) {
					$uploader->deleteLocal($values['hero_image'] ?? '');
					$values['hero_image'] = '';
				} elseif ($uploadResult['path'] !== null) {
					$uploader->deleteLocal($values['hero_image'] ?? '');
					$values['hero_image'] = $uploadResult['path'];
				}

				$this->siteSettings->upsertMany($values);
				$this->session->set_flashdata('success', 'Pengaturan landing page berhasil disimpan.');
				redirect('settings', 'location', 303);
				return;
			} catch (ValidationException $e) {
				$this->output->set_status_header(422);
				$errors = $e->getErrors();
			}
		}

		$this->renderLayout('settings/index', [
			'title'       => 'Hero & Pengaturan',
			'active_menu' => 'settings',
			'values'      => $values,
			'errors'      => $errors,
		]);
	}
}
