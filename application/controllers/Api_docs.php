<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Api_docs extends Public_Controller
{
	public function index(): void
	{
		$endpoints = [
			[
				'method'      => 'GET',
				'path'        => 'api/landing',
				'title'       => 'All-in-One Landing Page Payload',
				'description' => 'Mengembalikan seluruh data landing page (site/hero/footer, slides, menu_categories + items, dan outlets) dalam satu request.',
				'params'      => '-',
			],
			[
				'method'      => 'GET',
				'path'        => 'api/settings',
				'title'       => 'Site, Hero, Opening Hours & Footer Settings',
				'description' => 'Mengembalikan pengaturan teks Hero, jam buka, judul section menu/reservasi, tagline footer, sosial media, dan tautan karier.',
				'params'      => '-',
			],
			[
				'method'      => 'GET',
				'path'        => 'api/slides',
				'title'       => 'Showcase Carousel Slides',
				'description' => 'Mengembalikan daftar slide showcase aktif berurutan lengkap dengan label indeks (01/05) dan tag lokasi.',
				'params'      => '-',
			],
			[
				'method'      => 'GET',
				'path'        => 'api/menu-categories',
				'title'       => 'Menu Categories',
				'description' => 'Mengembalikan daftar kategori menu aktif beserta jumlah item pada tiap kategori.',
				'params'      => '-',
			],
			[
				'method'      => 'GET',
				'path'        => 'api/menus',
				'title'       => 'Menus & Categories',
				'description' => 'Mengembalikan daftar menu aktif (dikelompokkan per kategori maupun flat list) beserta harga terformat Rupiah dan badge Favorit.',
				'params'      => '?category=<slug|id>&featured=1&favorite=1',
			],
			[
				'method'      => 'GET',
				'path'        => 'api/outlets',
				'title'       => 'Outlets & Reservation Channels',
				'description' => 'Mengembalikan daftar outlet aktif beserta alamat, jam buka, URL reservasi (WhatsApp/Instagram), dan URL Google Maps.',
				'params'      => '-',
			],
			[
				'method'      => 'GET',
				'path'        => 'api/health',
				'title'       => 'API Health Check',
				'description' => 'Memeriksa status runtime server dan konfigurasi dasar aplikasi.',
				'params'      => '-',
			],
		];

		$this->renderLayout('api_docs/index', [
			'title'       => 'Dokumentasi API',
			'active_menu' => 'api_docs',
			'endpoints'   => $endpoints,
		]);
	}
}
