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
		$paging     = $this->paginationParams(10);
		$pagination = $this->heroSlides->paginate($paging['per_page'], $paging['page'], [], 'sort_order ASC, id ASC');

		$this->renderLayout('slides/index', [
			'title'       => 'Banner / Slide',
			'active_menu' => 'slides',
			'pagination'  => $pagination,
		]);
	}

	public function create(): void
	{
		$this->saveSlide(null);
	}

	public function edit($id = null): void
	{
		$slide = $this->findSlide($id);
		$this->saveSlide($slide);
	}

	public function delete($id = null): void
	{
		if (strtoupper($this->input->method()) !== 'POST') {
			show_error('Metode request tidak diizinkan.', 405);
		}

		$slide    = $this->findSlide($id);
		$uploader = new MediaUploadService();
		$uploader->deleteLocal($slide->media_path ?? '');
		$this->heroSlides->delete((int) $slide->id);

		$this->session->set_flashdata('success', 'Slide "' . $slide->title . '" berhasil dihapus.');
		redirect('slides', 'location', 303);
	}

	protected function saveSlide(?object $slide): void
	{
		if (strtoupper($this->input->method()) !== 'POST') {
			redirect('slides', 'location', 303);
			return;
		}

		$values = [
			'title'        => trim((string) $this->input->post('title')),
			'description'  => trim((string) $this->input->post('description')),
			'location_tag' => trim((string) $this->input->post('location_tag')),
			'media_type'   => trim((string) $this->input->post('media_type')),
			'sort_order'   => trim((string) $this->input->post('sort_order')),
		];
		$isActive      = $this->input->post('is_active') === '1' ? 1 : 0;
		$mediaUrlInput = trim((string) $this->input->post('media_url'));
		$currentPath   = $slide ? (string) ($slide->media_path ?? '') : '';

		try {
			$validated = $this->validate([
				'title'        => ['label' => 'Judul Slide', 'rules' => 'trim|required|max_length[120]'],
				'description'  => ['label' => 'Deskripsi', 'rules' => 'trim|max_length[300]'],
				'location_tag' => ['label' => 'Tag Lokasi', 'rules' => 'trim|max_length[60]'],
				'media_type'   => ['label' => 'Tipe Media', 'rules' => 'trim|required|in_list[image,video]'],
				'sort_order'   => ['label' => 'Urutan', 'rules' => 'trim|required|integer'],
			], $values);

			$uploader     = new MediaUploadService();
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

			$newMediaPath = $currentPath;
			if ($uploadResult['path'] !== null) {
				$uploader->deleteLocal($currentPath);
				$newMediaPath = $uploadResult['path'];
			} elseif ($this->input->post('remove_media') === '1') {
				$uploader->deleteLocal($currentPath);
				$newMediaPath = '';
			} elseif ($mediaUrlInput !== '') {
				if (!preg_match('#^https?://#i', $mediaUrlInput)) {
					throw new ValidationException(['media_url' => 'URL media harus diawali http:// atau https://.']);
				}
				$uploader->deleteLocal($currentPath);
				$newMediaPath = $mediaUrlInput;
			}

			$payload = [
				'title'        => $validated['title'],
				'description'  => $validated['description'],
				'location_tag' => $validated['location_tag'],
				'media_type'   => $validated['media_type'],
				'media_path'   => $newMediaPath,
				'sort_order'   => (int) $validated['sort_order'],
				'is_active'    => $isActive,
			];

			if ($slide !== null) {
				$this->heroSlides->update((int) $slide->id, $payload);
				$this->session->set_flashdata('success', 'Slide "' . $validated['title'] . '" berhasil diperbarui.');
			} else {
				$this->heroSlides->create($payload);
				$this->session->set_flashdata('success', 'Slide "' . $validated['title'] . '" berhasil ditambahkan.');
			}
		} catch (ValidationException $e) {
			$this->flashValidationErrors($e);
		}

		redirect('slides', 'location', 303);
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
