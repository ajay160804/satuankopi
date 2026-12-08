<?php

defined('BASEPATH') or exit('No direct script access allowed');

#[\AllowDynamicProperties]
class Hero_slide_model extends MY_Model
{
	protected string $table = 'hero_slides';

	protected array $fillable = [
		'title',
		'description',
		'location_tag',
		'media_type',
		'media_path',
		'sort_order',
		'is_active',
	];

	/**
	 * Fetch slides ordered by sort_order ASC, id ASC.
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
