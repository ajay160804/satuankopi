<?php

defined('BASEPATH') or exit('No direct script access allowed');

use App\Exceptions\ValidationException;

class Menu_categories extends Public_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->database();
		$this->db->db_debug = false;
		$this->load->model('Menu_category_model', 'menuCategories');
		$this->load->model('Menu_item_model', 'menuItems');
	}

	public function index(): void
	{
		$categories = $this->menuCategories->getOrderedWithCount(false);

		$this->renderLayout('menu_categories/index', [
			'title'       => 'Kategori Menu',
			'active_menu' => 'menu_categories',
			'categories'  => $categories,
		]);
	}

	public function create(): void
	{
		$this->form(null);
	}

	public function edit($id = null): void
	{
		$category = $this->findCategory($id);
		$this->form($category);
	}

	public function delete($id = null): void
	{
		if (strtoupper($this->input->method()) !== 'POST') {
			show_error('Metode request tidak diizinkan.', 405);
		}

		$category = $this->findCategory($id);
		$itemsCount = $this->menuItems->count(['category_id' => (int) $category->id]);
		if ($itemsCount > 0) {
			$this->session->set_flashdata('error', 'Kategori tidak dapat dihapus karena masih memiliki ' . $itemsCount . ' item menu.');
			redirect('menu-categories', 'location', 303);
			return;
		}

		$this->menuCategories->delete((int) $category->id);
		$this->session->set_flashdata('success', 'Kategori menu berhasil dihapus.');
		redirect('menu-categories', 'location', 303);
	}

	protected function form(?object $category): void
	{
		$values = [
			'name'       => $category ? (string) $category->name : '',
			'slug'       => $category ? (string) $category->slug : '',
			'icon'       => $category ? (string) ($category->icon ?? 'coffee') : 'coffee',
			'sort_order' => $category ? (string) ($category->sort_order ?? '1') : '1',
			'is_active'  => $category ? ((int) $category->is_active === 1 ? '1' : '0') : '1',
		];
		$errors = [];

		if (strtoupper($this->input->method()) === 'POST') {
			$values['name']       = trim((string) $this->input->post('name'));
			$values['slug']       = trim((string) $this->input->post('slug'));
			$values['icon']       = trim((string) $this->input->post('icon'));
			$values['sort_order'] = trim((string) $this->input->post('sort_order'));
			$values['is_active']  = $this->input->post('is_active') === '1' ? '1' : '0';

			if ($values['slug'] === '' && $values['name'] !== '') {
				$values['slug'] = $this->slugify($values['name']);
			} else {
				$values['slug'] = $this->slugify($values['slug']);
			}

			try {
				$validated = $this->validate([
					'name'       => ['label' => 'Nama Kategori', 'rules' => 'trim|required|max_length[100]'],
					'slug'       => ['label' => 'Slug', 'rules' => 'trim|required|max_length[120]'],
					'icon'       => ['label' => 'Ikon', 'rules' => 'trim|required|max_length[50]'],
					'sort_order' => ['label' => 'Urutan', 'rules' => 'trim|required|integer'],
				], $values);

				$excludeId = $category ? (int) $category->id : null;
				if ($this->menuCategories->slugExists($validated['slug'], $excludeId)) {
					throw new ValidationException(['slug' => 'Slug kategori sudah digunakan. Gunakan nama/slug lain.']);
				}

				$payload = [
					'name'       => $validated['name'],
					'slug'       => $validated['slug'],
					'icon'       => $validated['icon'],
					'sort_order' => (int) $validated['sort_order'],
					'is_active'  => (int) $values['is_active'],
				];

				if ($category !== null) {
					$this->menuCategories->update((int) $category->id, $payload);
				} else {
					$this->menuCategories->create($payload);
				}

				$this->session->set_flashdata('success', 'Kategori menu berhasil disimpan.');
				redirect('menu-categories', 'location', 303);
				return;
			} catch (ValidationException $e) {
				$this->output->set_status_header(422);
				$errors = $e->getErrors();
			}
		}

		$this->renderLayout('menu_categories/form', [
			'title'       => $category ? 'Edit Kategori Menu' : 'Tambah Kategori Menu',
			'active_menu' => 'menu_categories',
			'action'      => $category ? 'menu-categories/edit/' . $category->id : 'menu-categories/create',
			'category'    => $category,
			'values'      => $values,
			'errors'      => $errors,
		]);
	}

	protected function findCategory($id): object
	{
		$id = filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
		if ($id === false) {
			show_404();
		}

		$category = $this->menuCategories->find($id);
		if (!$category) {
			show_404();
		}

		return $category;
	}

	protected function slugify(string $text): string
	{
		$text = strtolower(trim($text));
		$text = preg_replace('/[^a-z0-9]+/', '-', $text);
		return trim((string) $text, '-');
	}
}
