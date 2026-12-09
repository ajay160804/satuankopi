<?php

defined('BASEPATH') or exit('No direct script access allowed');

use App\Exceptions\ValidationException;

class Auth extends Public_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->database();
		$this->db->db_debug = false;
		$this->load->model('User_model', 'userModel');
	}

	public function login(): void
	{
		if ($this->session->userdata('user_id')) {
			redirect('dashboard', 'location', 303);
			return;
		}

		$emailInput = '';
		$errorMsg   = '';

		if (strtoupper($this->input->method()) === 'POST') {
			$emailInput = trim((string) $this->input->post('email'));
			$password   = (string) $this->input->post('password');

			try {
				$validated = $this->validate([
					'email'    => ['label' => 'Email', 'rules' => 'trim|required|valid_email'],
					'password' => ['label' => 'Password', 'rules' => 'required'],
				], [
					'email'    => $emailInput,
					'password' => $password,
				]);

				$user = $this->userModel->findActiveByEmail($validated['email']);
				if (!$user || !password_verify($password, (string) $user->password)) {
					$this->output->set_status_header(401);
					$errorMsg = 'Email atau password salah.';
				} else {
					$this->session->sess_regenerate(true);
					$this->session->set_userdata([
						'user_id'    => (int) $user->id,
						'user_name'  => (string) $user->name,
						'user_email' => (string) $user->email,
						'user_role'  => (string) ($user->role ?: 'Administrator'),
					]);

					redirect('dashboard', 'location', 303);
					return;
				}
			} catch (ValidationException $e) {
				$this->output->set_status_header(422);
				$errorMsg = implode(' ', array_values($e->getErrors()));
			}
		}

		$this->render('auth/login', [
			'title'      => 'Login Admin',
			'emailInput' => $emailInput,
			'errorMsg'   => $errorMsg,
		]);
	}

	public function logout(): void
	{
		if (strtoupper($this->input->method()) !== 'POST') {
			redirect('dashboard', 'location', 303);
			return;
		}

		$this->session->unset_userdata(['user_id', 'user_name', 'user_email', 'user_role']);
		$this->session->sess_regenerate(true);
		$this->session->set_flashdata('success', 'Anda berhasil logout.');
		redirect('login', 'location', 303);
	}
}
