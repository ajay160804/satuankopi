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
}
