<?php

defined('BASEPATH') or exit('No direct script access allowed');

use App\Exceptions\ValidationException;

class Profile extends Auth_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->database();
		$this->db->db_debug = false;
		$this->load->model('User_model', 'userModel');
	}

	public function index(): void
	{
		$user = $this->currentUserRecord();
		if (!$user) {
			redirect('login', 'location', 303);
			return;
		}

		$this->renderLayout('profile/index', [
			'title'       => 'Profile Admin',
			'active_menu' => '',
			'user'        => $user,
		]);
	}

	public function update(): void
	{
		if (strtoupper($this->input->method()) !== 'POST') {
			redirect('profile', 'location', 303);
			return;
		}

		$user = $this->currentUserRecord();
		if (!$user) {
			redirect('login', 'location', 303);
			return;
		}

		$values = [
			'name'  => trim((string) $this->input->post('name')),
			'email' => trim((string) $this->input->post('email')),
		];

		try {
			$validated = $this->validate([
				'name'  => ['label' => 'Nama', 'rules' => 'trim|required|max_length[100]'],
				'email' => ['label' => 'Email', 'rules' => 'trim|required|valid_email|max_length[150]'],
			], $values);

			if ($this->userModel->emailExists($validated['email'], (int) $user->id)) {
				throw new ValidationException(['email' => 'Email sudah digunakan oleh akun lain.']);
			}

			$this->userModel->update((int) $user->id, [
				'name'  => $validated['name'],
				'email' => $validated['email'],
			]);

			$this->session->set_userdata([
				'user_name'  => $validated['name'],
				'user_email' => $validated['email'],
			]);

			$this->session->set_flashdata('success', 'Profil admin berhasil diperbarui.');
		} catch (ValidationException $e) {
			$this->flashValidationErrors($e);
		}

		redirect('profile', 'location', 303);
	}

	public function password(): void
	{
		if (strtoupper($this->input->method()) !== 'POST') {
			redirect('profile', 'location', 303);
			return;
		}

		$user = $this->currentUserRecord();
		if (!$user) {
			redirect('login', 'location', 303);
			return;
		}

		$current = (string) $this->input->post('current_password');
		$new     = (string) $this->input->post('new_password');
		$confirm = (string) $this->input->post('confirm_password');

		try {
			$this->validate([
				'current_password' => ['label' => 'Password Saat Ini', 'rules' => 'required'],
				'new_password'     => ['label' => 'Password Baru', 'rules' => 'required|min_length[6]|max_length[100]'],
				'confirm_password' => ['label' => 'Konfirmasi Password Baru', 'rules' => 'required|matches[new_password]'],
			], [
				'current_password' => $current,
				'new_password'     => $new,
				'confirm_password' => $confirm,
			]);

			if (!password_verify($current, (string) $user->password)) {
				throw new ValidationException(['current_password' => 'Password saat ini tidak cocok.']);
			}

			$this->userModel->update((int) $user->id, [
				'password' => password_hash($new, PASSWORD_DEFAULT),
			]);

			$this->session->set_flashdata('success', 'Password berhasil diperbarui.');
		} catch (ValidationException $e) {
			$this->flashValidationErrors($e);
		}

		redirect('profile', 'location', 303);
	}

	protected function currentUserRecord(): ?object
	{
		$userId = (int) $this->session->userdata('user_id');
		return $userId > 0 ? $this->userModel->find($userId) : null;
	}
}
