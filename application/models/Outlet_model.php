<?php

defined('BASEPATH') or exit('No direct script access allowed');

#[\AllowDynamicProperties]
class Outlet_model extends MY_Model
{
	protected string $table = 'outlets';

	protected array $fillable = [
		'name',
		'city',
		'address',
		'opening_hours',
		'reservation_type',
		'reservation_label',
		'reservation_url',
		'maps_url',
		'google_data_id',
		'google_place_id',
		'google_query',
		'sort_order',
		'is_active',
	];

	/**
	 * Fetch outlets ordered by sort_order ASC, id ASC.
	 *
	 * @param bool $onlyActive
	 * @return array<int, object>
	 */
	public function getOrdered(bool $onlyActive = false): array
	{
		$conditions = $onlyActive ? ['is_active' => 1] : [];
		return $this->all($conditions, 'sort_order ASC, id ASC');
	}
}
