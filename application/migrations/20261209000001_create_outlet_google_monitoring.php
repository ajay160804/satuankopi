<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Create_outlet_google_monitoring extends CI_Migration
{
	public function up(): void
	{
		// 1. Extend outlets table with Google Maps identifiers
		$fieldsToAdd = [];
		if (!$this->db->field_exists('google_data_id', 'outlets')) {
			$fieldsToAdd['google_data_id'] = ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true, 'after' => 'maps_url'];
		}
		if (!$this->db->field_exists('google_place_id', 'outlets')) {
			$fieldsToAdd['google_place_id'] = ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true, 'after' => 'google_data_id'];
		}
		if (!$this->db->field_exists('google_query', 'outlets')) {
			$fieldsToAdd['google_query'] = ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true, 'after' => 'google_place_id'];
		}
		if (!empty($fieldsToAdd)) {
			$this->dbforge->add_column('outlets', $fieldsToAdd);
		}

		// Populate verified Google Maps IDs for the 3 seeded Satuan Kopi outlets
		$seededIds = [
			'Subang' => [
				'google_data_id'  => '0x2e693d4de5f4ad95:0x6d4924a4a82a3fb4',
				'google_place_id' => 'ChIJla305U09aS4RtD8qqKQkSW0',
				'google_query'    => 'Satuan Kopi Subang',
			],
			'Bintaro' => [
				'google_data_id'  => '0x2e69fb55a53b92cb:0x20c6bea2a137929d',
				'google_place_id' => 'ChIJy5I7pVX7aS4RnZI3oaK-xiA',
				'google_query'    => 'Satuan Kopi Bintaro',
			],
			'Purwakarta' => [
				'google_data_id'  => '0x2e690f00419cb085:0xc7775fe6f2b53cde',
				'google_place_id' => 'ChIJhbCcQQAPaS4R3jy18uZfd8c',
				'google_query'    => 'Satkop Culture Purwakarta',
			],
		];

		foreach ($seededIds as $city => $meta) {
			$this->db
				->where('city', $city)
				->where("(google_data_id IS NULL OR google_data_id = '')", null, false)
				->update('outlets', $meta);
		}

		// 2. outlet_google_snapshots
		$snapshotsExisted = $this->db->table_exists('outlet_google_snapshots');
		if (!$snapshotsExisted) {
			$this->dbforge->add_field([
				'id'             => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
				'outlet_id'      => ['type' => 'INT', 'unsigned' => true],
				'snapshot_date'  => ['type' => 'DATE'],
				'google_title'   => ['type' => 'VARCHAR', 'constraint' => 160, 'null' => true],
				'rating'         => ['type' => 'DECIMAL', 'constraint' => '3,2', 'default' => '0.00'],
				'total_reviews'  => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
				'star_5'         => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
				'star_4'         => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
				'star_3'         => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
				'star_2'         => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
				'star_1'         => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
				'open_state'     => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
				'price_range'    => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true],
				'category_label' => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
				'google_address' => ['type' => 'TEXT', 'null' => true],
				'thumbnail_url'  => ['type' => 'VARCHAR', 'constraint' => 500, 'null' => true],
				'synced_at'      => ['type' => 'DATETIME'],
				'created_at'     => ['type' => 'DATETIME'],
				'updated_at'     => ['type' => 'DATETIME'],
			]);
			$this->dbforge->add_key('id', true);
			$this->dbforge->add_key('outlet_id');
			if (!$this->dbforge->create_table('outlet_google_snapshots', true)) {
				throw new RuntimeException('Could not create outlet_google_snapshots table.');
			}
			$this->db->query('ALTER TABLE `outlet_google_snapshots` ADD UNIQUE KEY `uq_outlet_snapshot_date` (`outlet_id`, `snapshot_date`)');
		}

		// 3. outlet_google_reviews
		if (!$this->db->table_exists('outlet_google_reviews')) {
			$this->dbforge->add_field([
				'id'                => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
				'outlet_id'         => ['type' => 'INT', 'unsigned' => true],
				'review_id'         => ['type' => 'VARCHAR', 'constraint' => 160],
				'author_name'       => ['type' => 'VARCHAR', 'constraint' => 150],
				'author_avatar'     => ['type' => 'VARCHAR', 'constraint' => 500, 'null' => true],
				'rating'            => ['type' => 'TINYINT', 'unsigned' => true, 'default' => 5],
				'snippet'           => ['type' => 'TEXT', 'null' => true],
				'review_date_label' => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true],
				'reviewed_at'       => ['type' => 'DATETIME', 'null' => true],
				'images_json'       => ['type' => 'TEXT', 'null' => true],
				'details_json'      => ['type' => 'TEXT', 'null' => true],
				'review_link'       => ['type' => 'VARCHAR', 'constraint' => 500, 'null' => true],
				'created_at'        => ['type' => 'DATETIME'],
				'updated_at'        => ['type' => 'DATETIME'],
			]);
			$this->dbforge->add_key('id', true);
			$this->dbforge->add_key('outlet_id');
			$this->dbforge->add_key('review_id', false, true);
			if (!$this->dbforge->create_table('outlet_google_reviews', true)) {
				throw new RuntimeException('Could not create outlet_google_reviews table.');
			}
		}
	}

	public function down(): void
	{
		$this->dbforge->drop_table('outlet_google_reviews', true);
		$this->dbforge->drop_table('outlet_google_snapshots', true);

		foreach (['google_query', 'google_place_id', 'google_data_id'] as $col) {
			if ($this->db->field_exists($col, 'outlets')) {
				$this->dbforge->drop_column('outlets', $col);
			}
		}
	}
}
