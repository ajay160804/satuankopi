<?php

defined('BASEPATH') or exit('No direct script access allowed');

#[\AllowDynamicProperties]
class Menu_item_model extends MY_Model
{
	protected string $table = 'menu_items';

	protected array $fillable = [
		'category_id',
		'name',
		'description',
		'price',
		'image_path',
		'is_favorite',
		'is_featured',
		'is_active',
		'sort_order',
	];

	/**
	 * Fetch menu items joined with category metadata.
	 *
	 * @param array<string, mixed> $filters Supported keys: category, featured, favorite, only_active
	 * @return array<int, object>
	 */
	public function getWithCategory(array $filters = []): array
	{
		$this->db->select('menu_items.*, menu_categories.name AS category_name, menu_categories.slug AS category_slug');
		$this->db->from('menu_items');
		$this->db->join('menu_categories', 'menu_categories.id = menu_items.category_id', 'left');

		if (!empty($filters['only_active'])) {
			$this->db->where('menu_items.is_active', 1);
			$this->db->where('menu_categories.is_active', 1);
		}

		if (!empty($filters['category'])) {
			$catFilter = (string) $filters['category'];
			if (ctype_digit($catFilter)) {
				$this->db->where('menu_items.category_id', (int) $catFilter);
			} else {
				$this->db->where('menu_categories.slug', $catFilter);
			}
		}

		if (isset($filters['featured']) && $filters['featured'] !== '') {
			$this->db->where('menu_items.is_featured', (int) $filters['featured'] ? 1 : 0);
		}

		if (isset($filters['favorite']) && $filters['favorite'] !== '') {
			$this->db->where('menu_items.is_favorite', (int) $filters['favorite'] ? 1 : 0);
		}

		$this->db->order_by('menu_categories.sort_order ASC, menu_items.sort_order ASC, menu_items.id ASC');

		return $this->db->get()->result();
	}

	/**
	 * Paginate menu items joined with category metadata.
	 *
	 * @param int                  $perPage
	 * @param int                  $page
	 * @param array<string, mixed> $filters
	 * @return array{data: array<int, object>, total: int, per_page: int, current_page: int, last_page: int}
	 */
	public function paginateWithCategory(int $perPage = 10, int $page = 1, array $filters = []): array
	{
		$perPage = $this->clampPerPage($perPage);

		$applyFilters = function () use ($filters): void {
			$this->db->from('menu_items');
			$this->db->join('menu_categories', 'menu_categories.id = menu_items.category_id', 'left');

			if (!empty($filters['category'])) {
				$catFilter = (string) $filters['category'];
				if (ctype_digit($catFilter)) {
					$this->db->where('menu_items.category_id', (int) $catFilter);
				} else {
					$this->db->where('menu_categories.slug', $catFilter);
				}
			}
		};

		$applyFilters();
		$total    = (int) $this->db->count_all_results();
		$lastPage = max(1, (int) ceil($total / $perPage));
		$page     = min(max(1, $page), $lastPage);
		$offset   = ($page - 1) * $perPage;

		$this->db->select('menu_items.*, menu_categories.name AS category_name, menu_categories.slug AS category_slug');
		$applyFilters();
		$this->db->order_by('menu_categories.sort_order ASC, menu_items.sort_order ASC, menu_items.id ASC');
		$this->db->limit($perPage, $offset);

		return [
			'data'         => $this->db->get()->result(),
			'total'        => $total,
			'per_page'     => $perPage,
			'current_page' => $page,
			'last_page'    => $lastPage,
		];
	}

	/**
	 * Return the next sequential sort_order value for newly created menu items.
	 *
	 * @return int
	 */
	public function getNextSortOrder(): int
	{
		$row = $this->db->select_max('sort_order')->get($this->table)->row();
		return ((int) ($row->sort_order ?? 0)) + 1;
	}
}
