<?php

defined('BASEPATH') or exit('No direct script access allowed');

#[\AllowDynamicProperties]
class Outlet_monitor_model extends MY_Model
{
	protected string $table = 'outlet_google_snapshots';

	/**
	 * Insert or update today's snapshot for an outlet.
	 *
	 * @param int                  $outletId
	 * @param array<string, mixed> $data
	 * @return void
	 */
	public function upsertTodaySnapshot(int $outletId, array $data): void
	{
		$today = date('Y-m-d');
		$now   = date('Y-m-d H:i:s');

		$existing = $this->db
			->where('outlet_id', $outletId)
			->where('snapshot_date', $today)
			->limit(1)
			->get('outlet_google_snapshots')
			->row();

		$payload = [
			'outlet_id'      => $outletId,
			'snapshot_date'  => $today,
			'google_title'   => (string) ($data['google_title'] ?? ''),
			'rating'         => round((float) ($data['rating'] ?? 0), 2),
			'total_reviews'  => max(0, (int) ($data['total_reviews'] ?? 0)),
			'star_5'         => max(0, (int) ($data['star_5'] ?? 0)),
			'star_4'         => max(0, (int) ($data['star_4'] ?? 0)),
			'star_3'         => max(0, (int) ($data['star_3'] ?? 0)),
			'star_2'         => max(0, (int) ($data['star_2'] ?? 0)),
			'star_1'         => max(0, (int) ($data['star_1'] ?? 0)),
			'open_state'     => (string) ($data['open_state'] ?? ''),
			'price_range'    => (string) ($data['price_range'] ?? ''),
			'category_label' => (string) ($data['category_label'] ?? ''),
			'google_address' => (string) ($data['google_address'] ?? ''),
			'thumbnail_url'  => (string) ($data['thumbnail_url'] ?? ''),
			'synced_at'      => (string) ($data['synced_at'] ?? $now),
			'updated_at'     => $now,
		];

		if ($existing) {
			$this->db
				->where('id', (int) $existing->id)
				->update('outlet_google_snapshots', $payload);
		} else {
			$payload['created_at'] = $now;
			$this->db->insert('outlet_google_snapshots', $payload);
		}
	}

	/**
	 * Insert or update a Google review by unique review_id.
	 * Returns true if newly inserted, false if updated.
	 *
	 * @param int                  $outletId
	 * @param array<string, mixed> $data
	 * @return bool
	 */
	public function upsertReview(int $outletId, array $data): bool
	{
		$now      = date('Y-m-d H:i:s');
		$reviewId = (string) ($data['review_id'] ?? '');

		$existing = $this->db
			->where('review_id', $reviewId)
			->limit(1)
			->get('outlet_google_reviews')
			->row();

		$payload = [
			'outlet_id'         => $outletId,
			'review_id'         => $reviewId,
			'author_name'       => (string) ($data['author_name'] ?? 'Pengulas Google'),
			'author_avatar'     => (string) ($data['author_avatar'] ?? ''),
			'rating'            => max(1, min(5, (int) ($data['rating'] ?? 5))),
			'snippet'           => (string) ($data['snippet'] ?? ''),
			'review_date_label' => (string) ($data['review_date_label'] ?? ''),
			'reviewed_at'       => $data['reviewed_at'] ?? null,
			'images_json'       => (string) ($data['images_json'] ?? '[]'),
			'details_json'      => (string) ($data['details_json'] ?? '{}'),
			'review_link'       => (string) ($data['review_link'] ?? ''),
			'updated_at'        => $now,
		];

		if ($existing) {
			$this->db
				->where('id', (int) $existing->id)
				->update('outlet_google_reviews', $payload);
			return false;
		}

		$payload['created_at'] = $now;
		$this->db->insert('outlet_google_reviews', $payload);
		return true;
	}

	/**
	 * Fetch all active outlets paired with their latest Google snapshot.
	 *
	 * @return array<int, object>
	 */
	public function getLatestSnapshotsByOutlets(): array
	{
		$outlets = $this->db
			->where('is_active', 1)
			->order_by('sort_order ASC, id ASC')
			->get('outlets')
			->result();

		$snapshots = $this->db
			->order_by('snapshot_date DESC, id DESC')
			->get('outlet_google_snapshots')
			->result();

		$latestByOutlet = [];
		foreach ($snapshots as $snap) {
			$oid = (int) $snap->outlet_id;
			if (!isset($latestByOutlet[$oid])) {
				$latestByOutlet[$oid] = $snap;
			}
		}

		$rows = [];
		foreach ($outlets as $outlet) {
			$oid  = (int) $outlet->id;
			$snap = $latestByOutlet[$oid] ?? null;

			$rows[] = (object) [
				'outlet_id'       => $oid,
				'name'            => (string) $outlet->name,
				'city'            => (string) $outlet->city,
				'address'         => (string) $outlet->address,
				'opening_hours'   => (string) $outlet->opening_hours,
				'maps_url'        => (string) ($outlet->maps_url ?? ''),
				'google_data_id'  => (string) ($outlet->google_data_id ?? ''),
				'google_place_id' => (string) ($outlet->google_place_id ?? ''),
				'google_query'    => (string) ($outlet->google_query ?? ''),
				'google_title'    => $snap ? (string) ($snap->google_title ?? $outlet->name) : (string) $outlet->name,
				'rating'          => $snap ? (float) $snap->rating : 0.0,
				'total_reviews'   => $snap ? (int) $snap->total_reviews : 0,
				'star_5'          => $snap ? (int) $snap->star_5 : 0,
				'star_4'          => $snap ? (int) $snap->star_4 : 0,
				'star_3'          => $snap ? (int) $snap->star_3 : 0,
				'star_2'          => $snap ? (int) $snap->star_2 : 0,
				'star_1'          => $snap ? (int) $snap->star_1 : 0,
				'open_state'      => $snap ? (string) ($snap->open_state ?? '') : '',
				'price_range'     => $snap ? (string) ($snap->price_range ?? '') : '',
				'category_label'  => $snap ? (string) ($snap->category_label ?? '') : '',
				'google_address'  => $snap ? (string) ($snap->google_address ?? $outlet->address) : (string) $outlet->address,
				'thumbnail_url'   => $snap ? (string) ($snap->thumbnail_url ?? '') : '',
				'synced_at'       => $snap ? (string) $snap->synced_at : null,
			];
		}

		return $rows;
	}

	/**
	 * Return chronological daily snapshot totals & weighted ratings.
	 *
	 * @param int|null $outletId
	 * @param int      $limitDays
	 * @return array<int, array{date: string, total_reviews: int, avg_rating: float}>
	 */
	public function getDailyHistory(?int $outletId = null, int $limitDays = 14): array
	{
		$this->db->select('snapshot_date, SUM(total_reviews) AS sum_reviews, SUM(rating * total_reviews) AS weighted_rating, AVG(rating) AS avg_plain', false);
		$this->db->from('outlet_google_snapshots');
		if ($outletId !== null) {
			$this->db->where('outlet_id', $outletId);
		}
		$this->db->group_by('snapshot_date');
		$this->db->order_by('snapshot_date DESC');
		$this->db->limit($limitDays);

		$rows = array_reverse($this->db->get()->result());
		$out  = [];

		foreach ($rows as $row) {
			$sumRev = (int) ($row->sum_reviews ?? 0);
			$avg    = $sumRev > 0
				? round(((float) $row->weighted_rating) / $sumRev, 2)
				: round((float) ($row->avg_plain ?? 0), 2);

			$out[] = [
				'date'          => date('d M', strtotime((string) $row->snapshot_date)),
				'total_reviews' => $sumRev,
				'avg_rating'    => $avg,
			];
		}

		return $out;
	}

	/**
	 * Paginate stored Google reviews with optional outlet & star filters.
	 *
	 * @param int      $perPage
	 * @param int      $page
	 * @param int|null $outletId
	 * @param int|null $star
	 * @return array{data: array<int, object>, total: int, per_page: int, current_page: int, last_page: int}
	 */
	public function paginateReviews(int $perPage = 5, int $page = 1, ?int $outletId = null, ?int $star = null): array
	{
		$perPage = $this->clampPerPage($perPage);

		$applyFilters = function () use ($outletId, $star): void {
			$this->db->from('outlet_google_reviews');
			$this->db->join('outlets', 'outlets.id = outlet_google_reviews.outlet_id', 'left');
			if ($outletId !== null) {
				$this->db->where('outlet_google_reviews.outlet_id', $outletId);
			}
			if ($star !== null && $star >= 1 && $star <= 5) {
				$this->db->where('outlet_google_reviews.rating', $star);
			}
		};

		$applyFilters();
		$total    = (int) $this->db->count_all_results();
		$lastPage = max(1, (int) ceil($total / $perPage));
		$page     = min(max(1, $page), $lastPage);
		$offset   = ($page - 1) * $perPage;

		$this->db->select('outlet_google_reviews.*, outlets.name AS outlet_name, outlets.city AS outlet_city');
		$applyFilters();
		$this->db->order_by('outlet_google_reviews.reviewed_at DESC, outlet_google_reviews.id DESC');
		$this->db->limit($perPage, $offset);

		$rows = $this->db->get()->result();
		foreach ($rows as $row) {
			$decodedImages  = json_decode((string) ($row->images_json ?? '[]'), true);
			$decodedDetails = json_decode((string) ($row->details_json ?? '{}'), true);
			$row->images    = is_array($decodedImages) ? $decodedImages : [];
			$row->details   = is_array($decodedDetails) ? $decodedDetails : [];
		}

		return [
			'data'         => $rows,
			'total'        => $total,
			'per_page'     => $perPage,
			'current_page' => $page,
			'last_page'    => $lastPage,
		];
	}

	/**
	 * Compute average aspect scores (makanan, layanan, suasana) and total photo count from stored reviews.
	 *
	 * @param int|null $outletId
	 * @return array{makanan: float, layanan: float, suasana: float, photo_count: int, review_count: int}
	 */
	public function getAspectAverages(?int $outletId = null): array
	{
		$this->db->select('images_json, details_json');
		$this->db->from('outlet_google_reviews');
		if ($outletId !== null) {
			$this->db->where('outlet_id', $outletId);
		}
		$rows = $this->db->get()->result();

		$sums = ['makanan' => 0.0, 'layanan' => 0.0, 'suasana' => 0.0];
		$cnts = ['makanan' => 0, 'layanan' => 0, 'suasana' => 0];
		$photoCount = 0;

		foreach ($rows as $row) {
			$imgs = json_decode((string) ($row->images_json ?? '[]'), true);
			if (is_array($imgs)) {
				$photoCount += count($imgs);
			}

			$details = json_decode((string) ($row->details_json ?? '{}'), true);
			if (is_array($details)) {
				foreach (['makanan', 'layanan', 'suasana'] as $key) {
					if (isset($details[$key]) && is_numeric($details[$key])) {
						$sums[$key] += (float) $details[$key];
						$cnts[$key]++;
					}
				}
			}
		}

		return [
			'makanan'      => $cnts['makanan'] > 0 ? round($sums['makanan'] / $cnts['makanan'], 2) : 0.0,
			'layanan'      => $cnts['layanan'] > 0 ? round($sums['layanan'] / $cnts['layanan'], 2) : 0.0,
			'suasana'      => $cnts['suasana'] > 0 ? round($sums['suasana'] / $cnts['suasana'], 2) : 0.0,
			'photo_count'  => $photoCount,
			'review_count' => count($rows),
		];
	}
}
