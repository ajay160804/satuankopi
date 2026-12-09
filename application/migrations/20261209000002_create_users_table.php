<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Create_users_table extends CI_Migration
{
	public function up(): void
	{
		if (!$this->db->table_exists('users')) {
			$this->dbforge->add_field([
				'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
				'name'       => ['type' => 'VARCHAR', 'constraint' => 100],
				'email'      => ['type' => 'VARCHAR', 'constraint' => 150],
				'password'   => ['type' => 'VARCHAR', 'constraint' => 255],
				'role'       => ['type' => 'VARCHAR', 'constraint' => 40, 'default' => 'Administrator'],
				'is_active'  => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
				'created_at' => ['type' => 'DATETIME'],
				'updated_at' => ['type' => 'DATETIME'],
			]);
			$this->dbforge->add_key('id', true);
			$this->dbforge->add_key('email', false, true);
			if (!$this->dbforge->create_table('users', true)) {
				throw new RuntimeException('Could not create users table.');
			}
		}

		if ($this->db->count_all('users') === 0) {
			$now = date('Y-m-d H:i:s');
			$this->db->insert('users', [
				'name'       => 'Admin Satkop',
				'email'      => 'admin@satuankopi.com',
				'password'   => password_hash('password123', PASSWORD_DEFAULT),
				'role'       => 'Administrator',
				'is_active'  => 1,
				'created_at' => $now,
				'updated_at' => $now,
			]);
		}
	}

	public function down(): void
	{
		$this->dbforge->drop_table('users', true);
	}
}
