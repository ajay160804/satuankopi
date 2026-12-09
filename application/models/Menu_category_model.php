<?php

defined('BASEPATH') or exit('No direct script access allowed');

#[\AllowDynamicProperties]
class Menu_category_model extends MY_Model
{
	protected string $table = 'menu_categories';

	protected array $fillable = [
		'name',
		'slug',
		'icon',
		'sort_order',
		'is_active',
	];

	/**
	 * Fetch menu categories ordered by sort_order ASC with item counts.
	 *
	 * @param bool $onlyActive
	 * @return array<int, object>
	 */
	public function getOrderedWithCount(bool $onlyActive = false): array
	{
		$this->db->select('menu_categories.*, COUNT(menu_items.id) AS items_count', false);
		$this->db->from('menu_categories');

		if ($onlyActive) {
			$this->db->join('menu_items', 'menu_items.category_id = menu_categories.id AND menu_items.is_active = 1', 'left', false);
			$this->db->where('menu_categories.is_active', 1);
		} else {
			$this->db->join('menu_items', 'menu_items.category_id = menu_categories.id', 'left');
		}

		$this->db->group_by('menu_categories.id');
		$this->db->order_by('menu_categories.sort_order ASC, menu_categories.id ASC');

		return $this->db->get()->result();
	}

	/**
	 * Paginate menu categories with item counts.
	 *
	 * @param int $perPage
	 * @param int $page
	 * @return array{data: array<int, object>, total: int, per_page: int, current_page: int, last_page: int}
	 */
	public function paginateWithCount(int $perPage = 10, int $page = 1): array
	{
		$perPage  = $this->clampPerPage($perPage);
		$total    = $this->count();
		$lastPage = max(1, (int) ceil($total / $perPage));
		$page     = min(max(1, $page), $lastPage);
		$offset   = ($page - 1) * $perPage;

		$this->db->select('menu_categories.*, COUNT(menu_items.id) AS items_count', false);
		$this->db->from('menu_categories');
		$this->db->join('menu_items', 'menu_items.category_id = menu_categories.id', 'left');
		$this->db->group_by('menu_categories.id');
		$this->db->order_by('menu_categories.sort_order ASC, menu_categories.id ASC');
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
	 * Check whether a category slug already exists (optionally excluding an ID).
	 *
	 * @param string   $slug
	 * @param int|null $excludeId
	 * @return bool
	 */
	public function slugExists(string $slug, ?int $excludeId = null): bool
	{
		$this->db->where('slug', $slug);
		if ($excludeId !== null) {
			$this->db->where('id !=', $excludeId);
		}

		return $this->db->count_all_results($this->table) > 0;
	}

	/**
	 * Return the next sequential sort_order value for newly created categories.
	 *
	 * @return int
	 */
	public function getNextSortOrder(): int
	{
		$row = $this->db->select_max('sort_order')->get($this->table)->row();
		return ((int) ($row->sort_order ?? 0)) + 1;
	}
}
