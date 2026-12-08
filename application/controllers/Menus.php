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
		$filters = [];
		if ($selectedCategory !== '') {
			$filters['category'] = $selectedCategory;
		}

		$items      = $this->menuItems->getWithCategory($filters);
		$categories = $this->menuCategories->getOrderedWithCount(false);

		$this->renderLayout('menus/index', [
			'title'            => 'Daftar Menu',
			'active_menu'      => 'menus',
			'items'            => $items,
			'categories'       => $categories,
			'selectedCategory' => $selectedCategory,
		]);
	}

	public function create(): void
	{
		$this->form(null);
	}

	public function edit($id = null): void
	{
		$item = $this->findItem($id);
		$this->form($item);
	}

	public function delete($id = null): void
	{
		if (strtoupper($this->input->method()) !== 'POST') {
			show_error('Metode request tidak diizinkan.', 405);
		}

		$item = $this->findItem($id);
		$uploader = new MediaUploadService();
		$uploader->deleteLocal($item->image_path ?? '');
		$this->menuItems->delete((int) $item->id);

		$this->session->set_flashdata('success', 'Item menu berhasil dihapus.');
		redirect('menus', 'location', 303);
	}

	protected function form(?object $item): void
	{
		$categories = $this->menuCategories->getOrderedWithCount(false);
		$defaultCatId = !empty($categories) ? (string) $categories[0]->id : '';

		$values = [
			'category_id' => $item ? (string) $item->category_id : $defaultCatId,
			'name'        => $item ? (string) $item->name : '',
			'description' => $item ? (string) ($item->description ?? '') : '',
			'price'       => $item ? (string) $item->price : '0',
			'image_path'  => $item ? (string) ($item->image_path ?? '') : '',
			'is_favorite' => $item ? ((int) $item->is_favorite === 1 ? '1' : '0') : '0',
			'is_featured' => $item ? ((int) $item->is_featured === 1 ? '1' : '0') : '1',
			'is_active'   => $item ? ((int) $item->is_active === 1 ? '1' : '0') : '1',
			'sort_order'  => $item ? (string) ($item->sort_order ?? '1') : '1',
		];
		$errors = [];

		if (strtoupper($this->input->method()) === 'POST') {
			$values['category_id'] = trim((string) $this->input->post('category_id'));
			$values['name']        = trim((string) $this->input->post('name'));
			$values['description'] = trim((string) $this->input->post('description'));
			$values['price']       = trim((string) $this->input->post('price'));
			$values['sort_order']  = trim((string) $this->input->post('sort_order'));
			$values['is_favorite'] = $this->input->post('is_favorite') === '1' ? '1' : '0';
			$values['is_featured'] = $this->input->post('is_featured') === '1' ? '1' : '0';
			$values['is_active']   = $this->input->post('is_active') === '1' ? '1' : '0';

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

				$uploader = new MediaUploadService();
				$uploadResult = $uploader->upload('image_file', 'menus', [
					'image/jpeg' => 'jpg',
					'image/png'  => 'png',
					'image/webp' => 'webp',
				], 4 * 1024 * 1024);

				if (!$uploadResult['ok']) {
					throw new ValidationException(['image_file' => (string) $uploadResult['error']]);
				}

				$imagePath = $values['image_path'];
				if ($uploadResult['path'] !== null) {
					$uploader->deleteLocal($imagePath);
					$imagePath = $uploadResult['path'];
				} elseif ($this->input->post('remove_image') === '1') {
					$uploader->deleteLocal($imagePath);
					$imagePath = '';
				}

				$payload = [
					'category_id' => (int) $validated['category_id'],
					'name'        => $validated['name'],
					'description' => $validated['description'],
					'price'       => (int) $validated['price'],
					'image_path'  => $imagePath,
					'is_favorite' => (int) $values['is_favorite'],
					'is_featured' => (int) $values['is_featured'],
					'is_active'   => (int) $values['is_active'],
					'sort_order'  => (int) $validated['sort_order'],
				];

				if ($item !== null) {
					$this->menuItems->update((int) $item->id, $payload);
				} else {
					$this->menuItems->create($payload);
				}

				$this->session->set_flashdata('success', 'Item menu berhasil disimpan.');
				redirect('menus', 'location', 303);
				return;
			} catch (ValidationException $e) {
				$this->output->set_status_header(422);
				$errors = $e->getErrors();
			}
		}

		$this->renderLayout('menus/form', [
			'title'       => $item ? 'Edit Menu' : 'Tambah Menu',
			'active_menu' => 'menus',
			'action'      => $item ? 'menus/edit/' . $item->id : 'menus/create',
			'item'        => $item,
			'categories'  => $categories,
			'values'      => $values,
			'errors'      => $errors,
		]);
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
