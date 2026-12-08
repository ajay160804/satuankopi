<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard extends Public_Controller
{
	/**
	 * Display the main Satuan Kopi Culture dashboard (empty placeholder state).
	 */
	public function index(): void
	{
		$this->renderLayout('dashboard/index', [
			'title' => 'Dashboard',
			'active_menu' => 'dashboard',
			'stats' => [
				'total_visitors' => [
					'label' => 'TOTAL VISITORS',
					'value' => '0',
					'delta' => '0%',
					'caption' => 'Since last month',
					'icon' => 'globe',
				],
				'unique_visitors' => [
					'label' => 'UNIQUE VISITORS',
					'value' => '0',
					'delta' => '0%',
					'caption' => 'Compared to last week',
					'icon' => 'eye',
				],
				'page_views' => [
					'label' => 'PAGE VIEWS',
					'value' => '0',
					'delta' => '0%',
					'caption' => 'Compared to last month',
					'icon' => 'bars',
				],
				'bounce_rate' => [
					'label' => 'BOUNCE RATE',
					'value' => '0%',
					'delta' => '0%',
					'caption' => 'Compared to last month',
					'icon' => 'return',
				],
			],
			'brands' => [],
			'signups' => [],
		]);
	}
}
