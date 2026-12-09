<?php

defined('BASEPATH') or exit('No direct script access allowed');

use App\Exceptions\ValidationException;
use App\Services\MediaUploadService;

class Menus extends Public_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->database();
		$this->db->db_debug = false;
		$this->load->model('Menu_item_model', 'menuItems');
		$this->load->model('Menu_category_model', 'menuCategories');
	}

	public function index(): void
	{
		$selectedCategory = trim((string) $this->input->get('category', true));
		$filters          = [];
		if ($selectedCategory !== '') {
			$filters['category'] = $selectedCategory;
		}

		$paging     = $this->paginationParams(10);
		$pagination = $this->menuItems->paginateWithCategory($paging['per_page'], $paging['page'], $filters);
		$categories = $this->menuCategories->getOrderedWithCount(false);

		$this->renderLayout('menus/index', [
			'title'            => 'Daftar Menu',
			'active_menu'      => 'menus',
			'pagination'       => $pagination,
			'categories'       => $categories,
			'selectedCategory' => $selectedCategory,
		]);
	}

	public function create(): void
	{
		$this->saveMenu(null);
	}

	public function edit($id = null): void
	{
		$item = $this->findItem($id);
		$this->saveMenu($item);
	}

	public function delete($id = null): void
	{
		if (strtoupper($this->input->method()) !== 'POST') {
			show_error('Metode request tidak diizinkan.', 405);
		}

		$item     = $this->findItem($id);
		$uploader = new MediaUploadService();
		$uploader->deleteLocal($item->image_path ?? '');
		$this->menuItems->delete((int) $item->id);

		$this->session->set_flashdata('success', 'Menu "' . $item->name . '" berhasil dihapus.');
		redirect('menus', 'location', 303);
	}

	protected function saveMenu(?object $item): void
	{
		if (strtoupper($this->input->method()) !== 'POST') {
			redirect('menus', 'location', 303);
			return;
		}

		$rawPrice = trim((string) $this->input->post('price'));
		$values   = [
			'category_id' => trim((string) $this->input->post('category_id')),
			'name'        => trim((string) $this->input->post('name')),
			'description' => trim((string) $this->input->post('description')),
			'price'       => (string) preg_replace('/[\.\s]+/', '', $rawPrice),
			'sort_order'  => trim((string) $this->input->post('sort_order')),
		];
		$isFavorite  = $this->input->post('is_favorite') === '1' ? 1 : 0;
		$isFeatured  = $this->input->post('is_featured') === '1' ? 1 : 0;
		$isActive    = $this->input->post('is_active') === '1' ? 1 : 0;
		$currentPath = $item ? (string) ($item->image_path ?? '') : '';

		try {
			$validated = $this->validate([
				'category_id' => ['label' => 'Kategori', 'rules' => 'trim|required|is_natural_no_zero'],
				'name'        => ['label' => 'Nama Menu', 'rules' => 'trim|required|max_length[120]'],
				'description' => ['label' => 'Deskripsi', 'rules' => 'trim|max_length[300]'],
				'price'       => ['label' => 'Harga', 'rules' => 'trim|required|is_natural'],
				'sort_order'  => ['label' => 'Urutan', 'rules' => 'trim|required|integer'],
			], $values);

			if (!$this->menuCategories->find((int) $validated['category_id'])) {
				throw new ValidationException(['category_id' => 'Kategori yang dipilih tidak ditemukan.']);
			}

			$uploader     = new MediaUploadService();
			$uploadResult = $uploader->upload('image_file', 'menus', [
				'image/jpeg' => 'jpg',
				'image/png'  => 'png',
				'image/webp' => 'webp',
			], 4 * 1024 * 1024);

			if (!$uploadResult['ok']) {
				throw new ValidationException(['image_file' => (string) $uploadResult['error']]);
			}

			$imagePath = $currentPath;
			if ($uploadResult['path'] !== null) {
				$uploader->deleteLocal($currentPath);
				$imagePath = $uploadResult['path'];
			} elseif ($this->input->post('remove_image') === '1') {
				$uploader->deleteLocal($currentPath);
				$imagePath = '';
			}

			$payload = [
				'category_id' => (int) $validated['category_id'],
				'name'        => $validated['name'],
				'description' => $validated['description'],
				'price'       => (int) $validated['price'],
				'image_path'  => $imagePath,
				'is_favorite' => $isFavorite,
				'is_featured' => $isFeatured,
				'is_active'   => $isActive,
				'sort_order'  => (int) $validated['sort_order'],
			];

			if ($item !== null) {
				$this->menuItems->update((int) $item->id, $payload);
				$this->session->set_flashdata('success', 'Menu "' . $validated['name'] . '" berhasil diperbarui.');
			} else {
				$this->menuItems->create($payload);
				$this->session->set_flashdata('success', 'Menu "' . $validated['name'] . '" berhasil ditambahkan.');
			}
		} catch (ValidationException $e) {
			$this->flashValidationErrors($e);
		}

		redirect('menus', 'location', 303);
	}

	protected function findItem($id): object
	{
		$id = filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
		if ($id === false) {
			show_404();
		}

		$item = $this->menuItems->find($id);
		if (!$item) {
			show_404();
		}

		return $item;
	}
}
