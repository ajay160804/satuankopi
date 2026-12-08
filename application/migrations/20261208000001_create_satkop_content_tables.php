<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Create_satkop_content_tables extends CI_Migration
{
	public function up(): void
	{
		$now = date('Y-m-d H:i:s');

		// 1. site_settings
		$this->dbforge->add_field([
			'id'            => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
			'setting_key'   => ['type' => 'VARCHAR', 'constraint' => 100],
			'setting_value' => ['type' => 'TEXT', 'null' => true],
			'created_at'    => ['type' => 'DATETIME'],
			'updated_at'    => ['type' => 'DATETIME'],
		]);
		$this->dbforge->add_key('id', true);
		$this->dbforge->add_key('setting_key', false, true);
		if (!$this->dbforge->create_table('site_settings', true)) {
			throw new RuntimeException('Could not create site_settings table.');
		}

		// 2. hero_slides
		$this->dbforge->add_field([
			'id'           => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
			'title'        => ['type' => 'VARCHAR', 'constraint' => 120],
			'description'  => ['type' => 'VARCHAR', 'constraint' => 300, 'null' => true],
			'location_tag' => ['type' => 'VARCHAR', 'constraint' => 60, 'null' => true],
			'media_type'   => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'image'],
			'media_path'   => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
			'sort_order'   => ['type' => 'INT', 'default' => 1],
			'is_active'    => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
			'created_at'   => ['type' => 'DATETIME'],
			'updated_at'   => ['type' => 'DATETIME'],
		]);
		$this->dbforge->add_key('id', true);
		if (!$this->dbforge->create_table('hero_slides', true)) {
			throw new RuntimeException('Could not create hero_slides table.');
		}

		// 3. menu_categories
		$this->dbforge->add_field([
			'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
			'name'       => ['type' => 'VARCHAR', 'constraint' => 100],
			'slug'       => ['type' => 'VARCHAR', 'constraint' => 120],
			'icon'       => ['type' => 'VARCHAR', 'constraint' => 50, 'default' => 'coffee'],
			'sort_order' => ['type' => 'INT', 'default' => 1],
			'is_active'  => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
			'created_at' => ['type' => 'DATETIME'],
			'updated_at' => ['type' => 'DATETIME'],
		]);
		$this->dbforge->add_key('id', true);
		$this->dbforge->add_key('slug', false, true);
		if (!$this->dbforge->create_table('menu_categories', true)) {
			throw new RuntimeException('Could not create menu_categories table.');
		}

		// 4. menu_items
		$this->dbforge->add_field([
			'id'          => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
			'category_id' => ['type' => 'INT', 'unsigned' => true],
			'name'        => ['type' => 'VARCHAR', 'constraint' => 120],
			'description' => ['type' => 'VARCHAR', 'constraint' => 300, 'null' => true],
			'price'       => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
			'image_path'  => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
			'is_favorite' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
			'is_featured' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
			'is_active'   => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
			'sort_order'  => ['type' => 'INT', 'default' => 1],
			'created_at'  => ['type' => 'DATETIME'],
			'updated_at'  => ['type' => 'DATETIME'],
		]);
		$this->dbforge->add_key('id', true);
		$this->dbforge->add_key('category_id');
		if (!$this->dbforge->create_table('menu_items', true)) {
			throw new RuntimeException('Could not create menu_items table.');
		}

		// 5. outlets
		$this->dbforge->add_field([
			'id'                => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
			'name'              => ['type' => 'VARCHAR', 'constraint' => 120],
			'city'              => ['type' => 'VARCHAR', 'constraint' => 60],
			'address'           => ['type' => 'TEXT'],
			'opening_hours'     => ['type' => 'VARCHAR', 'constraint' => 60, 'default' => '07.00 – 00.00 WIB'],
			'reservation_type'  => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'whatsapp'],
			'reservation_label' => ['type' => 'VARCHAR', 'constraint' => 80, 'default' => 'Reservasi via WhatsApp'],
			'reservation_url'   => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
			'maps_url'          => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
			'sort_order'        => ['type' => 'INT', 'default' => 1],
			'is_active'         => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
			'created_at'        => ['type' => 'DATETIME'],
			'updated_at'        => ['type' => 'DATETIME'],
		]);
		$this->dbforge->add_key('id', true);
		if (!$this->dbforge->create_table('outlets', true)) {
			throw new RuntimeException('Could not create outlets table.');
		}

		// Seed site_settings if empty
		if ($this->db->count_all('site_settings') === 0) {
			$settings = [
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
				'instagram_url'                   => 'https://instagram.com/satuankopi',
				'tiktok_url'                      => 'https://tiktok.com/@satuankopi',
				'career_label'                    => 'Gabung tim via @satuangroup',
				'career_url'                      => 'https://instagram.com/satuangroup',
			];

			$batch = [];
			foreach ($settings as $key => $val) {
				$batch[] = [
					'setting_key'   => $key,
					'setting_value' => $val,
					'created_at'    => $now,
					'updated_at'    => $now,
				];
			}
			$this->db->insert_batch('site_settings', $batch);
		}

		// Seed hero_slides if empty
		if ($this->db->count_all('hero_slides') === 0) {
			$slides = [
				[
					'title'        => 'Racikan Pagi di Bar',
					'description'  => 'Espresso segar dan kopi susu lokal untuk memulai hari dengan tenang.',
					'location_tag' => 'Subang',
					'media_type'   => 'image',
					'media_path'   => '',
					'sort_order'   => 1,
					'is_active'    => 1,
					'created_at'   => $now,
					'updated_at'   => $now,
				],
				[
					'title'        => 'Suasana Hangat Dalam Ruang',
					'description'  => 'Ruang duduk nyaman untuk kerja santai maupun obrolan panjang.',
					'location_tag' => 'Bintaro',
					'media_type'   => 'image',
					'media_path'   => '',
					'sort_order'   => 2,
					'is_active'    => 1,
					'created_at'   => $now,
					'updated_at'   => $now,
				],
				[
					'title'        => 'Sajian Pengganjal Lapar',
					'description'  => 'Makanan hangat dan camilan pendamping kopi sepanjang hari.',
					'location_tag' => 'Purwakarta',
					'media_type'   => 'image',
					'media_path'   => '',
					'sort_order'   => 3,
					'is_active'    => 1,
					'created_at'   => $now,
					'updated_at'   => $now,
				],
				[
					'title'        => 'Ruang Singgah Tanpa Buru-Buru',
					'description'  => 'Ambil napas sejenak dan nikmati sore dengan secangkir kopi.',
					'location_tag' => 'Subang',
					'media_type'   => 'image',
					'media_path'   => '',
					'sort_order'   => 4,
					'is_active'    => 1,
					'created_at'   => $now,
					'updated_at'   => $now,
				],
				[
					'title'        => 'Buka Sampai Tengah Malam',
					'description'  => 'Tetap buka setiap hari dari pukul 07.00 hingga 00.00 WIB.',
					'location_tag' => 'Bintaro',
					'media_type'   => 'image',
					'media_path'   => '',
					'sort_order'   => 5,
					'is_active'    => 1,
					'created_at'   => $now,
					'updated_at'   => $now,
				],
			];
			$this->db->insert_batch('hero_slides', $slides);
		}

		// Seed menu_categories & menu_items if empty
		if ($this->db->count_all('menu_categories') === 0) {
			$categories = [
				[
					'name'       => 'Signature Coffee',
					'slug'       => 'signature-coffee',
					'icon'       => 'coffee',
					'sort_order' => 1,
					'is_active'  => 1,
					'created_at' => $now,
					'updated_at' => $now,
				],
				[
					'name'       => 'Non-Coffee & Refreshers',
					'slug'       => 'non-coffee-refreshers',
					'icon'       => 'cup',
					'sort_order' => 2,
					'is_active'  => 1,
					'created_at' => $now,
					'updated_at' => $now,
				],
				[
					'name'       => 'Heavy Meals & Snacks',
					'slug'       => 'heavy-meals-snacks',
					'icon'       => 'utensils',
					'sort_order' => 3,
					'is_active'  => 1,
					'created_at' => $now,
					'updated_at' => $now,
				],
			];
			$this->db->insert_batch('menu_categories', $categories);

			$sigRow = $this->db->get_where('menu_categories', ['slug' => 'signature-coffee'])->row();
			if ($sigRow && $this->db->count_all('menu_items') === 0) {
				$items = [
					[
						'category_id' => (int) $sigRow->id,
						'name'        => 'Es Kopi Susu Satkop',
						'description' => 'Espresso, susu segar, dan gula aren. Manis pas, tidak bikin enek.',
						'price'       => 18000,
						'image_path'  => '',
						'is_favorite' => 1,
						'is_featured' => 1,
						'is_active'   => 1,
						'sort_order'  => 1,
						'created_at'  => $now,
						'updated_at'  => $now,
					],
					[
						'category_id' => (int) $sigRow->id,
						'name'        => 'Americano',
						'description' => 'Double shot, air dingin. Untuk yang butuh melek sampai malam.',
						'price'       => 15000,
						'image_path'  => '',
						'is_favorite' => 0,
						'is_featured' => 1,
						'is_active'   => 1,
						'sort_order'  => 2,
						'created_at'  => $now,
						'updated_at'  => $now,
					],
					[
						'category_id' => (int) $sigRow->id,
						'name'        => 'Caffe Latte',
						'description' => 'Susu lembut dengan espresso. Panas atau dingin.',
						'price'       => 20000,
						'image_path'  => '',
						'is_favorite' => 0,
						'is_featured' => 1,
						'is_active'   => 1,
						'sort_order'  => 3,
						'created_at'  => $now,
						'updated_at'  => $now,
					],
				];
				$this->db->insert_batch('menu_items', $items);
			}
		}

		// Seed outlets if empty
		if ($this->db->count_all('outlets') === 0) {
			$outlets = [
				[
					'name'              => 'Satuan Kopi Subang',
					'city'              => 'Subang',
					'address'           => 'Jl. Otto Iskandardinata Gg. Merak, Soklat, Kec. Subang, Kabupaten Subang, Jawa Barat 41215',
					'opening_hours'     => '07.00 – 00.00 WIB',
					'reservation_type'  => 'whatsapp',
					'reservation_label' => 'Reservasi via WhatsApp',
					'reservation_url'   => 'https://wa.me/6281200000001',
					'maps_url'          => 'https://maps.google.com/?q=Satuan+Kopi+Subang',
					'sort_order'        => 1,
					'is_active'         => 1,
					'created_at'        => $now,
					'updated_at'        => $now,
				],
				[
					'name'              => 'Satuan Kopi Bintaro',
					'city'              => 'Bintaro',
					'address'           => 'Jl. Baitis Salmah I No.200, Sawah Baru, Kec. Ciputat, Kota Tangerang Selatan, Banten 15413',
					'opening_hours'     => '07.00 – 00.00 WIB',
					'reservation_type'  => 'whatsapp',
					'reservation_label' => 'Reservasi via WhatsApp',
					'reservation_url'   => 'https://wa.me/6281200000002',
					'maps_url'          => 'https://maps.google.com/?q=Satuan+Kopi+Bintaro',
					'sort_order'        => 2,
					'is_active'         => 1,
					'created_at'        => $now,
					'updated_at'        => $now,
				],
				[
					'name'              => 'Satkop+ Purwakarta',
					'city'              => 'Purwakarta',
					'address'           => 'Jl. Jendral Sudirman No.196, Nagri Kaler, Kec. Purwakarta, Kabupaten Purwakarta, Jawa Barat 41115',
					'opening_hours'     => '07.00 – 00.00 WIB',
					'reservation_type'  => 'instagram',
					'reservation_label' => 'Reservasi via Instagram',
					'reservation_url'   => 'https://instagram.com/satkopplus',
					'maps_url'          => 'https://maps.google.com/?q=Satkop+Purwakarta',
					'sort_order'        => 3,
					'is_active'         => 1,
					'created_at'        => $now,
					'updated_at'        => $now,
				],
			];
			$this->db->insert_batch('outlets', $outlets);
		}
	}

	public function down(): void
	{
		$this->dbforge->drop_table('outlets', true);
		$this->dbforge->drop_table('menu_items', true);
		$this->dbforge->drop_table('menu_categories', true);
		$this->dbforge->drop_table('hero_slides', true);
		$this->dbforge->drop_table('site_settings', true);
	}
}
