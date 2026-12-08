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
		$paging     = $this->paginationParams(10);
		$pagination = $this->outlets->paginate($paging['per_page'], $paging['page'], [], 'sort_order ASC, id ASC');

		$this->renderLayout('outlets/index', [
			'title'       => 'Outlet & Reservasi',
			'active_menu' => 'outlets',
			'pagination'  => $pagination,
		]);
	}

	public function create(): void
	{
		$this->saveOutlet(null);
	}

	public function edit($id = null): void
	{
		$outlet = $this->findOutlet($id);
		$this->saveOutlet($outlet);
	}

	public function delete($id = null): void
	{
		if (strtoupper($this->input->method()) !== 'POST') {
			show_error('Metode request tidak diizinkan.', 405);
		}

		$outlet = $this->findOutlet($id);
		$this->outlets->delete((int) $outlet->id);

		$this->session->set_flashdata('success', 'Outlet "' . $outlet->name . '" berhasil dihapus.');
		redirect('outlets', 'location', 303);
	}

	protected function saveOutlet(?object $outlet): void
	{
		if (strtoupper($this->input->method()) !== 'POST') {
			redirect('outlets', 'location', 303);
			return;
		}

		$values = [
			'name'              => trim((string) $this->input->post('name')),
			'city'              => trim((string) $this->input->post('city')),
			'address'           => trim((string) $this->input->post('address')),
			'opening_hours'     => trim((string) $this->input->post('opening_hours')),
			'reservation_type'  => trim((string) $this->input->post('reservation_type')),
			'reservation_label' => trim((string) $this->input->post('reservation_label')),
			'reservation_url'   => trim((string) $this->input->post('reservation_url')),
			'maps_url'          => trim((string) $this->input->post('maps_url')),
			'sort_order'        => trim((string) $this->input->post('sort_order')),
		];
		$isActive = $this->input->post('is_active') === '1' ? 1 : 0;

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
				'is_active'         => $isActive,
			];

			if ($outlet !== null) {
				$this->outlets->update((int) $outlet->id, $payload);
				$this->session->set_flashdata('success', 'Outlet "' . $validated['name'] . '" berhasil diperbarui.');
			} else {
				$this->outlets->create($payload);
				$this->session->set_flashdata('success', 'Outlet "' . $validated['name'] . '" berhasil ditambahkan.');
			}
		} catch (ValidationException $e) {
			$this->flashValidationErrors($e);
		}

		redirect('outlets', 'location', 303);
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
