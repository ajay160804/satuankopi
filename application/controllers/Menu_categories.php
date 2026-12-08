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
		$paging     = $this->paginationParams(10);
		$pagination = $this->menuCategories->paginateWithCount($paging['per_page'], $paging['page']);

		$this->renderLayout('menu_categories/index', [
			'title'       => 'Kategori Menu',
			'active_menu' => 'menu_categories',
			'pagination'  => $pagination,
		]);
	}

	public function create(): void
	{
		$this->saveCategory(null);
	}

	public function edit($id = null): void
	{
		$category = $this->findCategory($id);
		$this->saveCategory($category);
	}

	public function delete($id = null): void
	{
		if (strtoupper($this->input->method()) !== 'POST') {
			show_error('Metode request tidak diizinkan.', 405);
		}

		$category   = $this->findCategory($id);
		$itemsCount = $this->menuItems->count(['category_id' => (int) $category->id]);
		if ($itemsCount > 0) {
			$this->session->set_flashdata('error', 'Kategori "' . $category->name . '" tidak dapat dihapus karena masih memiliki ' . $itemsCount . ' item menu.');
			redirect('menu-categories', 'location', 303);
			return;
		}

		$this->menuCategories->delete((int) $category->id);
		$this->session->set_flashdata('success', 'Kategori menu "' . $category->name . '" berhasil dihapus.');
		redirect('menu-categories', 'location', 303);
	}

	protected function saveCategory(?object $category): void
	{
		if (strtoupper($this->input->method()) !== 'POST') {
			redirect('menu-categories', 'location', 303);
			return;
		}

		$name      = trim((string) $this->input->post('name'));
		$slugInput = trim((string) $this->input->post('slug'));
		$values    = [
			'name'       => $name,
			'slug'       => $this->slugify($slugInput !== '' ? $slugInput : $name),
			'icon'       => trim((string) $this->input->post('icon')),
			'sort_order' => trim((string) $this->input->post('sort_order')),
		];
		$isActive = $this->input->post('is_active') === '1' ? 1 : 0;

		try {
			$validated = $this->validate([
				'name'       => ['label' => 'Nama Kategori', 'rules' => 'trim|required|max_length[100]'],
				'slug'       => ['label' => 'Slug', 'rules' => 'trim|required|max_length[120]'],
				'icon'       => ['label' => 'Ikon', 'rules' => 'trim|required|max_length[50]'],
				'sort_order' => ['label' => 'Urutan', 'rules' => 'trim|required|integer'],
			], $values);

			$excludeId = $category ? (int) $category->id : null;
			if ($this->menuCategories->slugExists($validated['slug'], $excludeId)) {
				throw new ValidationException(['slug' => 'Slug "' . $validated['slug'] . '" sudah digunakan. Gunakan nama atau slug lain.']);
			}

			$payload = [
				'name'       => $validated['name'],
				'slug'       => $validated['slug'],
				'icon'       => $validated['icon'],
				'sort_order' => (int) $validated['sort_order'],
				'is_active'  => $isActive,
			];

			if ($category !== null) {
				$this->menuCategories->update((int) $category->id, $payload);
				$this->session->set_flashdata('success', 'Kategori "' . $validated['name'] . '" berhasil diperbarui.');
			} else {
				$this->menuCategories->create($payload);
				$this->session->set_flashdata('success', 'Kategori "' . $validated['name'] . '" berhasil ditambahkan.');
			}
		} catch (ValidationException $e) {
			$this->flashValidationErrors($e);
		}

		redirect('menu-categories', 'location', 303);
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
