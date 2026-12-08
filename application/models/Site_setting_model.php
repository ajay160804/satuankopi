<?php

defined('BASEPATH') or exit('No direct script access allowed');

#[\AllowDynamicProperties]
class Site_setting_model extends MY_Model
{
	protected string $table = 'site_settings';

	protected array $fillable = [
		'setting_key',
		'setting_value',
	];

	/**
	 * Default fallback values for site settings.
	 *
	 * @return array<string, string>
	 */
	public function defaults(): array
	{
		return [
			'hero_eyebrow'                    => 'Kopi, makan, dan nongkrong nyaman',
			'hero_title'                      => 'Tempat pulang setelah penat, secangkir demi secangkir',
			'hero_description'                => 'Kopi racikan lokal dan sajian pengganjal lapar, dari pagi sampai tengah malam. Duduk dulu, urusan lain menyusul.',
			'hero_image'                      => '',
			'hero_cities_caption'             => 'Subang · Bintaro · Purwakarta',
			'opening_hours'                   => '07.00 – 00.00 WIB',
			'opening_hours_note'              => 'Setiap hari, semua outlet',
			'menu_section_eyebrow'            => 'Menu',
			'menu_section_title'              => 'Yang paling sering dipesan',
			'menu_section_description'        => 'Sebagian menu andalan kami. Daftar lengkap ada di buku menu.',
			'menu_book_url'                   => '',
			'reservation_section_eyebrow'     => 'Reservasi',
			'reservation_section_title'       => 'Pilih outlet terdekatmu',
			'reservation_section_description' => 'Tiap outlet punya jalur reservasinya sendiri. Satu ketukan, langsung chat',
			'footer_tagline'                  => 'Tempat pulang setelah penat, secangkir demi secangkir.',
			'instagram_url'                   => '',
			'tiktok_url'                      => '',
			'career_label'                    => 'Gabung tim via @satuangroup',
			'career_url'                      => '',
		];
	}

	/**
	 * Fetch all site settings as an associative key => value map merged with defaults.
	 *
	 * @return array<string, string>
	 */
	public function getAllAsMap(): array
	{
		$map = $this->defaults();
		$rows = $this->all([], 'id ASC');

		foreach ($rows as $row) {
			$key = (string) ($row->setting_key ?? '');
			if ($key !== '') {
				$map[$key] = (string) ($row->setting_value ?? '');
			}
		}

		return $map;
	}

	/**
	 * Atomically update or insert multiple setting pairs.
	 *
	 * @param array<string, string> $pairs
	 * @return void
	 */
	public function upsertMany(array $pairs): void
	{
		$this->transaction(function () use ($pairs): void {
			foreach ($pairs as $key => $value) {
				$existing = $this->findBy('setting_key', $key);
				if ($existing !== null) {
					$this->update((int) $existing->id, [
						'setting_value' => (string) $value,
					]);
				} else {
					$this->create([
						'setting_key'   => (string) $key,
						'setting_value' => (string) $value,
					]);
				}
			}
		});
	}

	/**
	 * Check whether a setting_key already exists (optionally excluding an ID).
	 *
	 * @param string   $key
	 * @param int|null $excludeId
	 * @return bool
	 */
	public function keyExists(string $key, ?int $excludeId = null): bool
	{
		$this->db->where('setting_key', $key);
		if ($excludeId !== null) {
			$this->db->where('id !=', $excludeId);
		}

		return $this->db->count_all_results($this->table) > 0;
	}

	/**
	 * Map a setting_key to human-friendly section & label metadata for the admin table.
	 *
	 * @param string $key
	 * @return array{section: string, label: string}
	 */
	public function getMetaForKey(string $key): array
	{
		$map = [
			'hero_eyebrow'                    => ['section' => 'Hero', 'label' => 'Eyebrow Hero'],
			'hero_title'                      => ['section' => 'Hero', 'label' => 'Judul Hero Utama'],
			'hero_description'                => ['section' => 'Hero', 'label' => 'Deskripsi Hero'],
			'hero_image'                      => ['section' => 'Hero', 'label' => 'Gambar Hero'],
			'hero_cities_caption'             => ['section' => 'Hero', 'label' => 'Caption Kota Hero'],
			'opening_hours'                   => ['section' => 'Operasional', 'label' => 'Jam Buka'],
			'opening_hours_note'              => ['section' => 'Operasional', 'label' => 'Catatan Jam Buka'],
			'menu_section_eyebrow'            => ['section' => 'Section Menu', 'label' => 'Eyebrow Section Menu'],
			'menu_section_title'              => ['section' => 'Section Menu', 'label' => 'Judul Section Menu'],
			'menu_section_description'        => ['section' => 'Section Menu', 'label' => 'Deskripsi Section Menu'],
			'menu_book_url'                   => ['section' => 'Section Menu', 'label' => 'URL Buku Menu'],
			'reservation_section_eyebrow'     => ['section' => 'Reservasi', 'label' => 'Eyebrow Section Reservasi'],
			'reservation_section_title'       => ['section' => 'Reservasi', 'label' => 'Judul Section Reservasi'],
			'reservation_section_description' => ['section' => 'Reservasi', 'label' => 'Deskripsi Section Reservasi'],
			'footer_tagline'                  => ['section' => 'Footer & Sosial', 'label' => 'Tagline Footer'],
			'instagram_url'                   => ['section' => 'Footer & Sosial', 'label' => 'URL Instagram'],
			'tiktok_url'                      => ['section' => 'Footer & Sosial', 'label' => 'URL TikTok'],
			'career_label'                    => ['section' => 'Footer & Sosial', 'label' => 'Label Karier'],
			'career_url'                      => ['section' => 'Footer & Sosial', 'label' => 'URL Karier'],
		];

		if (isset($map[$key])) {
			return $map[$key];
		}

		if (strpos($key, 'hero_') === 0) {
			return ['section' => 'Hero', 'label' => ucwords(str_replace('_', ' ', $key))];
		}
		if (strpos($key, 'opening_') === 0) {
			return ['section' => 'Operasional', 'label' => ucwords(str_replace('_', ' ', $key))];
		}
		if (strpos($key, 'menu_') === 0) {
			return ['section' => 'Section Menu', 'label' => ucwords(str_replace('_', ' ', $key))];
		}
		if (strpos($key, 'reservation_') === 0) {
			return ['section' => 'Reservasi', 'label' => ucwords(str_replace('_', ' ', $key))];
		}
		if (strpos($key, 'footer_') === 0 || strpos($key, 'instagram_') === 0 || strpos($key, 'tiktok_') === 0 || strpos($key, 'career_') === 0) {
			return ['section' => 'Footer & Sosial', 'label' => ucwords(str_replace('_', ' ', $key))];
		}

		return ['section' => 'Lainnya', 'label' => ucwords(str_replace('_', ' ', $key))];
	}
}
