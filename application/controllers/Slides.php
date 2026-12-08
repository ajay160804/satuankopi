<?php

defined('BASEPATH') or exit('No direct script access allowed');

use App\Exceptions\ValidationException;
use App\Services\MediaUploadService;

class Slides extends Public_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->database();
		$this->db->db_debug = false;
		$this->load->model('Hero_slide_model', 'heroSlides');
	}

	public function index(): void
	{
		$slides = $this->heroSlides->getOrdered(false);

		$this->renderLayout('slides/index', [
			'title'       => 'Banner / Slide',
			'active_menu' => 'slides',
			'slides'      => $slides,
		]);
	}

	public function create(): void
	{
		$this->form(null);
	}

	public function edit($id = null): void
	{
		$slide = $this->findSlide($id);
		$this->form($slide);
	}

	public function delete($id = null): void
	{
		if (strtoupper($this->input->method()) !== 'POST') {
			show_error('Metode request tidak diizinkan.', 405);
		}

		$slide = $this->findSlide($id);
		$uploader = new MediaUploadService();
		$uploader->deleteLocal($slide->media_path ?? '');
		$this->heroSlides->delete((int) $slide->id);

		$this->session->set_flashdata('success', 'Slide berhasil dihapus.');
		redirect('slides', 'location', 303);
	}

	protected function form(?object $slide): void
	{
		$values = [
			'title'        => $slide ? (string) $slide->title : '',
			'description'  => $slide ? (string) ($slide->description ?? '') : '',
			'location_tag' => $slide ? (string) ($slide->location_tag ?? '') : '',
			'media_type'   => $slide ? (string) ($slide->media_type ?? 'image') : 'image',
			'media_path'   => $slide ? (string) ($slide->media_path ?? '') : '',
			'sort_order'   => $slide ? (string) ($slide->sort_order ?? '1') : '1',
			'is_active'    => $slide ? ((int) $slide->is_active === 1 ? '1' : '0') : '1',
		];
		$errors = [];

		if (strtoupper($this->input->method()) === 'POST') {
			$values['title']        = trim((string) $this->input->post('title'));
			$values['description']  = trim((string) $this->input->post('description'));
			$values['location_tag'] = trim((string) $this->input->post('location_tag'));
			$values['media_type']   = trim((string) $this->input->post('media_type'));
			$mediaUrlInput          = trim((string) $this->input->post('media_url'));
			$values['sort_order']   = trim((string) $this->input->post('sort_order'));
			$values['is_active']    = $this->input->post('is_active') === '1' ? '1' : '0';

			try {
				$validated = $this->validate([
					'title'        => ['label' => 'Judul Slide', 'rules' => 'trim|required|max_length[120]'],
					'description'  => ['label' => 'Deskripsi', 'rules' => 'trim|max_length[300]'],
					'location_tag' => ['label' => 'Tag Lokasi', 'rules' => 'trim|max_length[60]'],
					'media_type'   => ['label' => 'Tipe Media', 'rules' => 'trim|required|in_list[image,video]'],
					'sort_order'   => ['label' => 'Urutan', 'rules' => 'trim|required|integer'],
				], $values);

				$uploader = new MediaUploadService();
				$uploadResult = $uploader->upload('media_file', 'slides', [
					'image/jpeg' => 'jpg',
					'image/png'  => 'png',
					'image/webp' => 'webp',
					'video/mp4'  => 'mp4',
					'video/webm' => 'webm',
				], 20 * 1024 * 1024);

				if (!$uploadResult['ok']) {
					throw new ValidationException(['media_file' => (string) $uploadResult['error']]);
				}

				$newMediaPath = $values['media_path'];
				if ($uploadResult['path'] !== null) {
					$uploader->deleteLocal($values['media_path']);
					$newMediaPath = $uploadResult['path'];
				} elseif ($this->input->post('remove_media') === '1') {
					$uploader->deleteLocal($values['media_path']);
					$newMediaPath = '';
				} elseif ($mediaUrlInput !== '') {
					if (!preg_match('#^https?://#i', $mediaUrlInput)) {
						throw new ValidationException(['media_url' => 'URL media harus diawali http:// atau https://.']);
					}
					$uploader->deleteLocal($values['media_path']);
					$newMediaPath = $mediaUrlInput;
				}

				$payload = [
					'title'        => $validated['title'],
					'description'  => $validated['description'],
					'location_tag' => $validated['location_tag'],
					'media_type'   => $validated['media_type'],
					'media_path'   => $newMediaPath,
					'sort_order'   => (int) $validated['sort_order'],
					'is_active'    => (int) $values['is_active'],
				];

				if ($slide !== null) {
					$this->heroSlides->update((int) $slide->id, $payload);
				} else {
					$this->heroSlides->create($payload);
				}

				$this->session->set_flashdata('success', 'Slide berhasil disimpan.');
				redirect('slides', 'location', 303);
				return;
			} catch (ValidationException $e) {
				$this->output->set_status_header(422);
				$errors = $e->getErrors();
				if ($mediaUrlInput !== '') {
					$values['media_path'] = $mediaUrlInput;
				}
			}
		}

		$this->renderLayout('slides/form', [
			'title'       => $slide ? 'Edit Slide' : 'Tambah Slide',
			'active_menu' => 'slides',
			'action'      => $slide ? 'slides/edit/' . $slide->id : 'slides/create',
			'slide'       => $slide,
			'values'      => $values,
			'errors'      => $errors,
		]);
	}

	protected function findSlide($id): object
	{
		$id = filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
		if ($id === false) {
			show_404();
		}

		$slide = $this->heroSlides->find($id);
		if (!$slide) {
			show_404();
		}

		return $slide;
	}
}
