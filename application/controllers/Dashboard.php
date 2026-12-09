<?php

defined('BASEPATH') or exit('No direct script access allowed');

use App\Services\GoogleMapsMonitorService;

class Dashboard extends Public_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->database();
		$this->db->db_debug = false;
		$this->load->model('Outlet_model', 'outlets');
		$this->load->model('Outlet_monitor_model', 'outletMonitor');
	}

	/**
	 * Display live Google Maps monitoring dashboard for all 3 Satuan Kopi outlets.
	 */
	public function index(): void
	{
		$outletParam = filter_var($this->input->get('outlet'), FILTER_VALIDATE_INT, [
			'options' => ['min_range' => 1],
		]);
		$selectedOutletId = $outletParam !== false ? (int) $outletParam : null;

		$starParam = filter_var($this->input->get('star'), FILTER_VALIDATE_INT, [
			'options' => ['min_range' => 1, 'max_range' => 5],
		]);
		$selectedStar = $starParam !== false ? (int) $starParam : null;

		$allOutlets = $this->outletMonitor->getLatestSnapshotsByOutlets();

		$scopedOutlets = [];
		$selectedOutletObj = null;
		foreach ($allOutlets as $row) {
			if ($selectedOutletId === null || (int) $row->outlet_id === $selectedOutletId) {
				$scopedOutlets[] = $row;
				if ($selectedOutletId !== null) {
					$selectedOutletObj = $row;
				}
			}
		}
		if ($selectedOutletId !== null && $selectedOutletObj === null) {
			$selectedOutletId = null;
			$scopedOutlets    = $allOutlets;
		}

		$totalReviews   = 0;
		$weightedSum    = 0.0;
		$openCount      = 0;
		$syncedCount    = 0;
		$latestSyncAt   = null;
		$starTotals     = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];

		foreach ($scopedOutlets as $row) {
			$revCount = (int) $row->total_reviews;
			$totalReviews += $revCount;
			$weightedSum  += ((float) $row->rating) * $revCount;

			$starTotals[5] += (int) $row->star_5;
			$starTotals[4] += (int) $row->star_4;
			$starTotals[3] += (int) $row->star_3;
			$starTotals[2] += (int) $row->star_2;
			$starTotals[1] += (int) $row->star_1;

			if (!empty($row->synced_at)) {
				$syncedCount++;
				if ($latestSyncAt === null || $row->synced_at > $latestSyncAt) {
					$latestSyncAt = $row->synced_at;
				}
			}

			if (stripos((string) $row->open_state, 'Buka') === 0) {
				$openCount++;
			}
		}

		$avgRating = $totalReviews > 0 ? round($weightedSum / $totalReviews, 2) : 0.0;
		$starSum   = array_sum($starTotals);
		$star5Pct  = $starSum > 0 ? round(($starTotals[5] / $starSum) * 100, 1) : 0.0;

		$aspectStats = $this->outletMonitor->getAspectAverages($selectedOutletId);
		$dailyTrend  = $this->outletMonitor->getDailyHistory($selectedOutletId, 14);
		$paging      = $this->paginationParams(5);
		$reviewsPage = $this->outletMonitor->paginateReviews($paging['per_page'], $paging['page'], $selectedOutletId, $selectedStar);

		$compLabels  = [];
		$compReviews = [];
		$compRatings = [];
		foreach ($allOutlets as $row) {
			$compLabels[]  = (string) $row->city;
			$compReviews[] = (int) $row->total_reviews;
			$compRatings[] = round((float) $row->rating, 2);
		}

		$chartPayload = [
			'hasRatingData'      => $starSum > 0,
			'ratingDistribution' => [
				$starTotals[5],
				$starTotals[4],
				$starTotals[3],
				$starTotals[2],
				$starTotals[1],
			],
			'outletComparison'   => [
				'labels'  => $compLabels,
				'reviews' => $compReviews,
				'ratings' => $compRatings,
			],
			'aspectScores'       => [
				'labels' => ['Makanan', 'Layanan', 'Suasana'],
				'scores' => [
					$aspectStats['makanan'],
					$aspectStats['layanan'],
					$aspectStats['suasana'],
				],
			],
			'dailyTrend'         => $dailyTrend,
		];

		$this->renderLayout('dashboard/index', [
			'title'            => 'Dashboard',
			'active_menu'      => 'dashboard',
			'allOutlets'       => $allOutlets,
			'scopedOutlets'    => $scopedOutlets,
			'selectedOutletId' => $selectedOutletId,
			'selectedStar'     => $selectedStar,
			'latestSyncAt'     => $latestSyncAt,
			'syncedCount'      => $syncedCount,
			'summary'          => [
				'avg_rating'    => $avgRating,
				'total_reviews' => $totalReviews,
				'open_count'    => $openCount,
				'outlet_total'  => count($scopedOutlets),
				'star_totals'   => $starTotals,
				'star_sum'      => $starSum,
				'star_5_pct'    => $star5Pct,
				'photo_count'   => $aspectStats['photo_count'],
				'aspect'        => $aspectStats,
			],
			'reviewsPagination' => $reviewsPage,
			'chartPayload'      => $chartPayload,
		]);
	}

	/**
	 * Trigger live Google Maps sync from panel button (POST + CSRF).
	 */
	public function sync(): void
	{
		if (strtoupper($this->input->method()) !== 'POST') {
			redirect('dashboard', 'location', 303);
			return;
		}

		$outletIdParam = filter_var($this->input->post('outlet_id'), FILTER_VALIDATE_INT, [
			'options' => ['min_range' => 1],
		]);
		$targetOutletId = $outletIdParam !== false ? (int) $outletIdParam : null;
		$redirectUrl    = $targetOutletId !== null ? 'dashboard?outlet=' . $targetOutletId : 'dashboard';

		$service = new GoogleMapsMonitorService();
		if (!$service->isConfigured()) {
			$this->session->set_flashdata('error', 'SERPAPI_KEY belum dikonfigurasi di file .env.');
			redirect($redirectUrl, 'location', 303);
			return;
		}

		if ($targetOutletId !== null) {
			$outlet = $this->outlets->find($targetOutletId);
			$targets = $outlet ? [$outlet] : [];
		} else {
			$targets = $this->outlets->getOrdered(true);
		}

		if (empty($targets)) {
			$this->session->set_flashdata('error', 'Outlet tidak ditemukan untuk disinkronkan.');
			redirect($redirectUrl, 'location', 303);
			return;
		}

		$synced  = [];
		$errors  = [];
		$newRevs = 0;

		foreach ($targets as $outlet) {
			try {
				$result   = $service->syncOutlet($outlet, $this->outletMonitor, $this->outlets);
				$synced[] = $result['outlet'] . ' (' . number_format($result['rating'], 1) . '★ / ' . number_format($result['total_reviews']) . ' ulasan)';
				$newRevs += (int) $result['new_reviews'];
			} catch (\Throwable $e) {
				$errors[] = $outlet->name . ': ' . $e->getMessage();
			}
		}

		if (!empty($synced)) {
			$msg = 'Sync Google selesai untuk ' . implode(', ', $synced) . '.';
			if ($newRevs > 0) {
				$msg .= ' +' . $newRevs . ' ulasan baru tersimpan.';
			}
			$this->session->set_flashdata('success', $msg);
		}
		if (!empty($errors)) {
			$this->session->set_flashdata('error', implode(' | ', $errors));
		}

		redirect($redirectUrl, 'location', 303);
	}

	/**
	 * CLI sync command: php public/index.php dashboard sync_cli
	 */
	public function sync_cli(): void
	{
		if (!is_cli()) {
			show_404();
			return;
		}

		$service = new GoogleMapsMonitorService();
		$outlets = $this->outlets->getOrdered(true);

		foreach ($outlets as $outlet) {
			try {
				$res = $service->syncOutlet($outlet, $this->outletMonitor, $this->outlets);
				fwrite(STDOUT, sprintf(
					"[OK] %s | rating=%s | total_reviews=%d | fetched=%d | new=%d\n",
					$res['outlet'],
					$res['rating'],
					$res['total_reviews'],
					$res['total_fetched'],
					$res['new_reviews']
				));
			} catch (\Throwable $e) {
				fwrite(STDERR, '[ERROR] ' . $outlet->name . ': ' . $e->getMessage() . PHP_EOL);
				exit(1);
			}
		}
	}
}
