<?php

namespace App\Services;

use DateTimeImmutable;
use DateTimeZone;
use RuntimeException;

defined('BASEPATH') or exit('No direct script access allowed');

class GoogleMapsMonitorService
{
	private string $apiKey;

	public function __construct(?string $apiKey = null)
	{
		$this->apiKey = trim((string) ($apiKey ?? env('SERPAPI_KEY', '')));
	}

	public function isConfigured(): bool
	{
		return $this->apiKey !== '';
	}

	/**
	 * Sync Google Maps place details (snapshot) and latest reviews for one outlet.
	 *
	 * @param object               $outlet
	 * @param \Outlet_monitor_model $monitorModel
	 * @param \Outlet_model         $outletModel
	 * @return array{ok: bool, outlet: string, new_reviews: int, total_fetched: int, rating: float, total_reviews: int}
	 */
	public function syncOutlet(object $outlet, \Outlet_monitor_model $monitorModel, \Outlet_model $outletModel): array
	{
		if (!$this->isConfigured()) {
			throw new RuntimeException('SERPAPI_KEY belum diisi di file .env.');
		}

		if (!function_exists('curl_init')) {
			throw new RuntimeException('Ekstensi PHP cURL belum aktif.');
		}

		$query = trim((string) ($outlet->google_query ?? ''));
		if ($query === '') {
			$query = trim($outlet->name . ' ' . $outlet->city);
		}

		$placeData = $this->fetchPlaceDetails($query, (string) ($outlet->google_data_id ?? ''));

		$dataId  = (string) ($placeData['data_id'] ?? ($outlet->google_data_id ?? ''));
		$placeId = (string) ($placeData['place_id'] ?? ($outlet->google_place_id ?? ''));

		$outletUpdates = [];
		if ($dataId !== '' && empty($outlet->google_data_id)) {
			$outletUpdates['google_data_id'] = $dataId;
		}
		if ($placeId !== '' && empty($outlet->google_place_id)) {
			$outletUpdates['google_place_id'] = $placeId;
		}
		if ($query !== '' && empty($outlet->google_query)) {
			$outletUpdates['google_query'] = $query;
		}
		if (!empty($outletUpdates)) {
			$outletModel->update((int) $outlet->id, $outletUpdates);
		}

		$stars = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
		if (!empty($placeData['rating_summary']) && is_array($placeData['rating_summary'])) {
			foreach ($placeData['rating_summary'] as $item) {
				$s = (int) ($item['stars'] ?? 0);
				if ($s >= 1 && $s <= 5) {
					$stars[$s] = max(0, (int) ($item['amount'] ?? 0));
				}
			}
		}

		$types = $placeData['type'] ?? [];
		$categoryLabel = '';
		if (is_array($types) && !empty($types)) {
			$categoryLabel = (string) $types[0];
		} elseif (is_string($types)) {
			$categoryLabel = $types;
		}

		$rating       = (float) ($placeData['rating'] ?? 0);
		$totalReviews = (int) ($placeData['reviews'] ?? 0);

		$monitorModel->upsertTodaySnapshot((int) $outlet->id, [
			'google_title'   => (string) ($placeData['title'] ?? $outlet->name),
			'rating'         => $rating,
			'total_reviews'  => $totalReviews,
			'star_5'         => $stars[5],
			'star_4'         => $stars[4],
			'star_3'         => $stars[3],
			'star_2'         => $stars[2],
			'star_1'         => $stars[1],
			'open_state'     => (string) ($placeData['open_state'] ?? ''),
			'price_range'    => (string) ($placeData['price'] ?? ''),
			'category_label' => $categoryLabel,
			'google_address' => (string) ($placeData['address'] ?? $outlet->address),
			'thumbnail_url'  => (string) ($placeData['thumbnail'] ?? ''),
			'synced_at'      => date('Y-m-d H:i:s'),
		]);

		$newReviews   = 0;
		$totalFetched = 0;

		if ($dataId !== '') {
			$reviewsRes = $this->requestSerpApi([
				'engine'  => 'google_maps_reviews',
				'data_id' => $dataId,
				'hl'      => 'id',
				'sort_by' => 'newestFirst',
			]);

			$reviews = $reviewsRes['reviews'] ?? [];
			if (is_array($reviews)) {
				$totalFetched = count($reviews);
				foreach ($reviews as $rev) {
					if (!is_array($rev)) {
						continue;
					}

					$user        = is_array($rev['user'] ?? null) ? $rev['user'] : [];
					$authorName  = trim((string) ($user['name'] ?? 'Pengulas Google'));
					$snippet     = trim((string) ($rev['snippet'] ?? ($rev['extracted_snippet']['original'] ?? '')));
					$dateLabel   = trim((string) ($rev['date'] ?? ''));
					$isoDate     = trim((string) ($rev['iso_date_of_last_edit'] ?? ($rev['iso_date'] ?? '')));
					$reviewId    = trim((string) ($rev['review_id'] ?? ''));

					if ($reviewId === '') {
						$reviewId = 'gen_' . sha1($outlet->id . '|' . $authorName . '|' . $isoDate . '|' . $snippet);
					}

					$images = [];
					if (!empty($rev['images']) && is_array($rev['images'])) {
						foreach ($rev['images'] as $imgUrl) {
							if (is_string($imgUrl) && $imgUrl !== '') {
								$images[] = $imgUrl;
							}
						}
					}

					$details = [];
					if (!empty($rev['details']) && is_array($rev['details'])) {
						foreach ($rev['details'] as $k => $v) {
							if (is_string($k)) {
								$details[strtolower($k)] = $v;
							}
						}
					}

					$isNew = $monitorModel->upsertReview((int) $outlet->id, [
						'review_id'         => $reviewId,
						'author_name'       => $authorName,
						'author_avatar'     => (string) ($user['thumbnail'] ?? ''),
						'rating'            => (int) round((float) ($rev['rating'] ?? 5)),
						'snippet'           => $snippet,
						'review_date_label' => $dateLabel,
						'reviewed_at'       => $this->toLocalDatetime($isoDate),
						'images_json'       => json_encode($images, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
						'details_json'      => json_encode($details, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
						'review_link'       => (string) ($rev['link'] ?? ''),
					]);

					if ($isNew) {
						$newReviews++;
					}
				}
			}
		}

		return [
			'ok'            => true,
			'outlet'        => (string) $outlet->name,
			'new_reviews'   => $newReviews,
			'total_fetched' => $totalFetched,
			'rating'        => $rating,
			'total_reviews' => $totalReviews,
		];
	}

	/**
	 * Fetch place details via SerpApi google_maps engine.
	 *
	 * @param string $query
	 * @param string $knownDataId
	 * @return array<string, mixed>
	 */
	private function fetchPlaceDetails(string $query, string $knownDataId = ''): array
	{
		$res = $this->requestSerpApi([
			'engine' => 'google_maps',
			'q'      => $query,
			'hl'     => 'id',
			'gl'     => 'id',
		]);

		$place = null;
		if (!empty($res['place_results']) && is_array($res['place_results'])) {
			$place = $res['place_results'];
		} elseif (!empty($res['local_results']) && is_array($res['local_results'])) {
			foreach ($res['local_results'] as $candidate) {
				if (is_array($candidate) && $knownDataId !== '' && ($candidate['data_id'] ?? '') === $knownDataId) {
					$place = $candidate;
					break;
				}
			}
			if ($place === null && is_array($res['local_results'][0] ?? null)) {
				$place = $res['local_results'][0];
			}
		}

		if ($place === null && $knownDataId !== '') {
			$placeRes = $this->requestSerpApi([
				'engine'  => 'google_maps',
				'type'    => 'place',
				'data_id' => $knownDataId,
				'hl'      => 'id',
				'gl'      => 'id',
			]);
			if (!empty($placeRes['place_results']) && is_array($placeRes['place_results'])) {
				$place = $placeRes['place_results'];
			}
		} elseif ($place !== null && empty($place['rating_summary'])) {
			$targetDataId = (string) ($place['data_id'] ?? $knownDataId);
			if ($targetDataId !== '') {
				$placeRes = $this->requestSerpApi([
					'engine'  => 'google_maps',
					'type'    => 'place',
					'data_id' => $targetDataId,
					'hl'      => 'id',
					'gl'      => 'id',
				]);
				if (!empty($placeRes['place_results']) && is_array($placeRes['place_results'])) {
					$place = $placeRes['place_results'];
				}
			}
		}

		if ($place === null) {
			throw new RuntimeException('Data Google Maps tidak ditemukan untuk pencarian "' . $query . '".');
		}

		return $place;
	}

	/**
	 * Perform a GET request against SerpApi and decode JSON response.
	 *
	 * @param array<string, string> $params
	 * @return array<string, mixed>
	 */
	private function requestSerpApi(array $params): array
	{
		$params['api_key'] = $this->apiKey;
		$url = 'https://serpapi.com/search.json?' . http_build_query($params);

		$ch = curl_init($url);
		if ($ch === false) {
			throw new RuntimeException('Gagal menginisialisasi cURL.');
		}

		$options = [
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_FOLLOWLOCATION => true,
			CURLOPT_TIMEOUT        => 25,
			CURLOPT_CONNECTTIMEOUT => 10,
			CURLOPT_SSL_VERIFYPEER => true,
			CURLOPT_USERAGENT      => 'SatkopCulturePanel/1.0',
		];

		$caInfo = ini_get('curl.cainfo');
		if (is_string($caInfo) && $caInfo !== '' && is_file($caInfo)) {
			$options[CURLOPT_CAINFO] = $caInfo;
		}

		curl_setopt_array($ch, $options);
		$body     = curl_exec($ch);
		$errno    = curl_errno($ch);
		$error    = curl_error($ch);
		$httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
		curl_close($ch);

		if ($body === false || $errno !== 0) {
			throw new RuntimeException('Koneksi ke SerpApi gagal: ' . $error);
		}

		$decoded = json_decode((string) $body, true);
		if (!is_array($decoded)) {
			throw new RuntimeException('Respons SerpApi tidak valid (HTTP ' . $httpCode . ').');
		}

		if ($httpCode >= 400 || !empty($decoded['error'])) {
			$errMsg = (string) ($decoded['error'] ?? ('HTTP error ' . $httpCode));
			throw new RuntimeException('SerpApi error: ' . $errMsg);
		}

		return $decoded;
	}

	private function toLocalDatetime(string $isoDate): ?string
	{
		if ($isoDate === '') {
			return null;
		}

		try {
			$dt = new DateTimeImmutable($isoDate);
			return $dt->setTimezone(new DateTimeZone('Asia/Jakarta'))->format('Y-m-d H:i:s');
		} catch (\Throwable $e) {
			return null;
		}
	}
}
