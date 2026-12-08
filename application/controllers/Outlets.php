<?php

defined('BASEPATH') or exit('No direct script access allowed');

use App\Exceptions\ValidationException;

class Outlets extends Public_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->database();
		$this->db->db_debug = false;
		$this->load->model('Outlet_model', 'outlets');
	}

	public function index(): void
	{
		$outlets = $this->outlets->getOrdered(false);

		$this->renderLayout('outlets/index', [
			'title'       => 'Outlet & Reservasi',
			'active_menu' => 'outlets',
			'outlets'     => $outlets,
		]);
	}

	public function create(): void
	{
		$this->form(null);
	}

	public function edit($id = null): void
	{
		$outlet = $this->findOutlet($id);
		$this->form($outlet);
	}

	public function delete($id = null): void
	{
		if (strtoupper($this->input->method()) !== 'POST') {
			show_error('Metode request tidak diizinkan.', 405);
		}

		$outlet = $this->findOutlet($id);
		$this->outlets->delete((int) $outlet->id);

		$this->session->set_flashdata('success', 'Outlet berhasil dihapus.');
		redirect('outlets', 'location', 303);
	}

	protected function form(?object $outlet): void
	{
		$values = [
			'name'              => $outlet ? (string) $outlet->name : '',
			'city'              => $outlet ? (string) $outlet->city : '',
			'address'           => $outlet ? (string) $outlet->address : '',
			'opening_hours'     => $outlet ? (string) $outlet->opening_hours : '07.00 – 00.00 WIB',
			'reservation_type'  => $outlet ? (string) $outlet->reservation_type : 'whatsapp',
			'reservation_label' => $outlet ? (string) $outlet->reservation_label : 'Reservasi via WhatsApp',
			'reservation_url'   => $outlet ? (string) ($outlet->reservation_url ?? '') : '',
			'maps_url'          => $outlet ? (string) ($outlet->maps_url ?? '') : '',
			'sort_order'        => $outlet ? (string) ($outlet->sort_order ?? '1') : '1',
			'is_active'         => $outlet ? ((int) $outlet->is_active === 1 ? '1' : '0') : '1',
		];
		$errors = [];

		if (strtoupper($this->input->method()) === 'POST') {
			$values['name']              = trim((string) $this->input->post('name'));
			$values['city']              = trim((string) $this->input->post('city'));
			$values['address']           = trim((string) $this->input->post('address'));
			$values['opening_hours']     = trim((string) $this->input->post('opening_hours'));
			$values['reservation_type']  = trim((string) $this->input->post('reservation_type'));
			$values['reservation_label'] = trim((string) $this->input->post('reservation_label'));
			$values['reservation_url']   = trim((string) $this->input->post('reservation_url'));
			$values['maps_url']          = trim((string) $this->input->post('maps_url'));
			$values['sort_order']        = trim((string) $this->input->post('sort_order'));
			$values['is_active']         = $this->input->post('is_active') === '1' ? '1' : '0';

			try {
				$validated = $this->validate([
					'name'              => ['label' => 'Nama Outlet', 'rules' => 'trim|required|max_length[120]'],
					'city'              => ['label' => 'Kota', 'rules' => 'trim|required|max_length[60]'],
					'address'           => ['label' => 'Alamat', 'rules' => 'trim|required|max_length[500]'],
					'opening_hours'     => ['label' => 'Jam Buka', 'rules' => 'trim|required|max_length[60]'],
					'reservation_type'  => ['label' => 'Jalur Reservasi', 'rules' => 'trim|required|in_list[whatsapp,instagram]'],
					'reservation_label' => ['label' => 'Label Tombol Reservasi', 'rules' => 'trim|required|max_length[80]'],
					'reservation_url'   => ['label' => 'URL Reservasi', 'rules' => 'trim|max_length[255]'],
					'maps_url'          => ['label' => 'URL Google Maps', 'rules' => 'trim|max_length[255]'],
					'sort_order'        => ['label' => 'Urutan', 'rules' => 'trim|required|integer'],
				], $values);

				$payload = [
					'name'              => $validated['name'],
					'city'              => $validated['city'],
					'address'           => $validated['address'],
					'opening_hours'     => $validated['opening_hours'],
					'reservation_type'  => $validated['reservation_type'],
					'reservation_label' => $validated['reservation_label'],
					'reservation_url'   => $validated['reservation_url'],
					'maps_url'          => $validated['maps_url'],
					'sort_order'        => (int) $validated['sort_order'],
					'is_active'         => (int) $values['is_active'],
				];

				if ($outlet !== null) {
					$this->outlets->update((int) $outlet->id, $payload);
				} else {
					$this->outlets->create($payload);
				}

				$this->session->set_flashdata('success', 'Data outlet berhasil disimpan.');
				redirect('outlets', 'location', 303);
				return;
			} catch (ValidationException $e) {
				$this->output->set_status_header(422);
				$errors = $e->getErrors();
			}
		}

		$this->renderLayout('outlets/form', [
			'title'       => $outlet ? 'Edit Outlet' : 'Tambah Outlet',
			'active_menu' => 'outlets',
			'action'      => $outlet ? 'outlets/edit/' . $outlet->id : 'outlets/create',
			'outlet'      => $outlet,
			'values'      => $values,
			'errors'      => $errors,
		]);
	}

	protected function findOutlet($id): object
	{
		$id = filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
		if ($id === false) {
			show_404();
		}

		$outlet = $this->outlets->find($id);
		if (!$outlet) {
			show_404();
		}

		return $outlet;
	}
}
