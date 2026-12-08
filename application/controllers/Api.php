<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Api extends Public_Controller
{
	public function __construct()
	{
		parent::__construct();

		$this->output
			->set_header('Access-Control-Allow-Origin: *')
			->set_header('Access-Control-Allow-Methods: GET, OPTIONS')
			->set_header('Access-Control-Allow-Headers: Content-Type, Accept, X-Request-Id');

		if (strtoupper($this->input->method()) === 'OPTIONS') {
			$this->output
				->set_status_header(204)
				->set_content_type('application/json', 'utf-8')
				->set_output('')
				->_display();
			exit;
		}

		$this->load->database();
		$this->db->db_debug = false;
		$this->load->model('Site_setting_model', 'siteSettings');
		$this->load->model('Hero_slide_model', 'heroSlides');
		$this->load->model('Menu_category_model', 'menuCategories');
		$this->load->model('Menu_item_model', 'menuItems');
		$this->load->model('Outlet_model', 'outlets');
	}

	/**
	 * GET /api/landing
	 * All-in-one payload for the Satuan Kopi landing page.
	 */
	public function landing(): void
	{
		if (!$this->requireGetMethod()) {
			return;
		}

		$settings   = $this->siteSettings->getAllAsMap();
		$outlets    = $this->outlets->getOrdered(true);
		$slides     = $this->heroSlides->getOrdered(true);
		$categories = $this->menuCategories->getOrderedWithCount(true);
		$items      = $this->menuItems->getWithCategory(['only_active' => true]);

		$this->success([
			'site'            => $this->buildSitePayload($settings, $outlets),
			'slides'          => $this->buildSlidesPayload($slides),
			'menu_categories' => $this->buildMenuCategoriesWithItems($categories, $items),
			'outlets'         => $this->buildOutletsPayload($outlets),
		], 'Landing data retrieved.');
	}

	/**
	 * GET /api/settings
	 */
	public function settings(): void
	{
		if (!$this->requireGetMethod()) {
			return;
		}

		$settings = $this->siteSettings->getAllAsMap();
		$outlets  = $this->outlets->getOrdered(true);

		$this->success($this->buildSitePayload($settings, $outlets), 'Settings retrieved.');
	}

	/**
	 * GET /api/slides
	 */
	public function slides(): void
	{
		if (!$this->requireGetMethod()) {
			return;
		}

		$slides = $this->heroSlides->getOrdered(true);
		$this->success($this->buildSlidesPayload($slides), 'Slides retrieved.');
	}

	/**
	 * GET /api/menus
	 * Optional filters: ?category=<slug_or_id>&featured=1&favorite=1
	 */
	public function menus(): void
	{
		if (!$this->requireGetMethod()) {
			return;
		}

		$categoryParam = $this->input->get('category', true);
		$featuredParam = $this->input->get('featured', true);
		$favoriteParam = $this->input->get('favorite', true);

		$filters = ['only_active' => true];
		if (is_string($categoryParam) && trim($categoryParam) !== '') {
			$filters['category'] = trim($categoryParam);
		}
		if ($featuredParam !== null && $featuredParam !== '') {
			$filters['featured'] = (int) $featuredParam;
		}
		if ($favoriteParam !== null && $favoriteParam !== '') {
			$filters['favorite'] = (int) $favoriteParam;
		}

		$categories = $this->menuCategories->getOrderedWithCount(true);
		$items      = $this->menuItems->getWithCategory($filters);

		$formattedItems = [];
		foreach ($items as $item) {
			$formattedItems[] = $this->formatMenuItem($item);
		}

		$this->success([
			'categories' => $this->buildMenuCategoriesWithItems($categories, $items),
			'items'      => $formattedItems,
		], 'Menus retrieved.');
	}

	/**
	 * GET /api/menu-categories
	 */
	public function menu_categories(): void
	{
		if (!$this->requireGetMethod()) {
			return;
		}

		$categories = $this->menuCategories->getOrderedWithCount(true);
		$payload    = [];

		foreach ($categories as $category) {
			$payload[] = [
				'id'          => (int) $category->id,
				'name'        => (string) $category->name,
				'slug'        => (string) $category->slug,
				'icon'        => (string) $category->icon,
				'sort_order'  => (int) $category->sort_order,
				'items_count' => (int) ($category->items_count ?? 0),
			];
		}

		$this->success($payload, 'Menu categories retrieved.');
	}

	/**
	 * GET /api/outlets
	 */
	public function outlets(): void
	{
		if (!$this->requireGetMethod()) {
			return;
		}

		$outlets = $this->outlets->getOrdered(true);
		$this->success($this->buildOutletsPayload($outlets), 'Outlets retrieved.');
	}

	protected function requireGetMethod(): bool
	{
		if (strtoupper($this->input->method()) !== 'GET') {
			$this->output->set_header('Allow: GET, OPTIONS');
			$this->error('Method not allowed. Use GET.', 405, [], 'METHOD_NOT_ALLOWED');
			return false;
		}

		return true;
	}

	/**
	 * @param array<string, string> $settings
	 * @param array<int, object>    $outlets
	 * @return array<string, mixed>
	 */
	protected function buildSitePayload(array $settings, array $outlets): array
	{
		$outletCount = count($outlets);

		return [
			'brand' => [
				'name'     => 'Satuan Kopi',
				'subname'  => 'Culture',
				'logo_url' => asset('images/logo-satkop.png'),
			],
			'hero' => [
				'eyebrow'        => $settings['hero_eyebrow'] ?? '',
				'title'          => $settings['hero_title'] ?? '',
				'description'    => $settings['hero_description'] ?? '',
				'image_url'      => $this->resolveMediaUrl($settings['hero_image'] ?? '', asset('images/logo-satkop.png')),
				'cities_caption' => $settings['hero_cities_caption'] ?? '',
				'outlet_count'   => $outletCount,
				'outlet_label'   => $outletCount . ' kota',
			],
			'opening_hours' => [
				'hours' => $settings['opening_hours'] ?? '',
				'note'  => $settings['opening_hours_note'] ?? '',
			],
			'menu_section' => [
				'eyebrow'     => $settings['menu_section_eyebrow'] ?? '',
				'title'       => $settings['menu_section_title'] ?? '',
				'description' => $settings['menu_section_description'] ?? '',
				'book_url'    => $settings['menu_book_url'] ?? '',
			],
			'reservation_section' => [
				'eyebrow'     => $settings['reservation_section_eyebrow'] ?? '',
				'title'       => $settings['reservation_section_title'] ?? '',
				'description' => $settings['reservation_section_description'] ?? '',
			],
			'footer' => [
				'tagline' => $settings['footer_tagline'] ?? '',
			],
			'socials' => [
				'instagram_url' => $settings['instagram_url'] ?? '',
				'tiktok_url'    => $settings['tiktok_url'] ?? '',
			],
			'career' => [
				'label' => $settings['career_label'] ?? '',
				'url'   => $settings['career_url'] ?? '',
			],
		];
	}

	/**
	 * @param array<int, object> $slides
	 * @return array<int, array<string, mixed>>
	 */
	protected function buildSlidesPayload(array $slides): array
	{
		$total   = count($slides);
		$totalPad = str_pad((string) $total, 2, '0', STR_PAD_LEFT);
		$payload = [];

		foreach ($slides as $idx => $slide) {
			$numPad = str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT);
			$payload[] = [
				'id'           => (int) $slide->id,
				'index_label'  => $numPad . '/' . $totalPad,
				'title'        => (string) $slide->title,
				'description'  => (string) ($slide->description ?? ''),
				'location_tag' => (string) ($slide->location_tag ?? ''),
				'media_type'   => (string) ($slide->media_type ?? 'image'),
				'media_url'    => $this->resolveMediaUrl((string) ($slide->media_path ?? '')),
				'sort_order'   => (int) $slide->sort_order,
			];
		}

		return $payload;
	}

	/**
	 * @param array<int, object> $categories
	 * @param array<int, object> $items
	 * @return array<int, array<string, mixed>>
	 */
	protected function buildMenuCategoriesWithItems(array $categories, array $items): array
	{
		$grouped = [];
		foreach ($items as $item) {
			$catId = (int) $item->category_id;
			if (!isset($grouped[$catId])) {
				$grouped[$catId] = [];
			}
			$grouped[$catId][] = $this->formatMenuItem($item);
		}

		$result = [];
		foreach ($categories as $category) {
			$catId = (int) $category->id;
			$catItems = $grouped[$catId] ?? [];
			$result[] = [
				'id'          => $catId,
				'name'        => (string) $category->name,
				'slug'        => (string) $category->slug,
				'icon'        => (string) $category->icon,
				'sort_order'  => (int) $category->sort_order,
				'items_count' => count($catItems),
				'items'       => $catItems,
			];
		}

		return $result;
	}

	/**
	 * @param object $item
	 * @return array<string, mixed>
	 */
	protected function formatMenuItem(object $item): array
	{
		$price = (int) ($item->price ?? 0);

		return [
			'id'              => (int) $item->id,
			'category_id'     => (int) $item->category_id,
			'category_name'   => (string) ($item->category_name ?? ''),
			'category_slug'   => (string) ($item->category_slug ?? ''),
			'name'            => (string) $item->name,
			'description'     => (string) ($item->description ?? ''),
			'price'           => $price,
			'price_formatted' => $this->formatRupiah($price),
			'image_url'       => $this->resolveMediaUrl((string) ($item->image_path ?? '')),
			'is_favorite'     => (bool) ((int) ($item->is_favorite ?? 0)),
			'is_featured'     => (bool) ((int) ($item->is_featured ?? 0)),
			'sort_order'      => (int) ($item->sort_order ?? 1),
		];
	}

	/**
	 * @param array<int, object> $outlets
	 * @return array<int, array<string, mixed>>
	 */
	protected function buildOutletsPayload(array $outlets): array
	{
		$payload = [];
		foreach ($outlets as $outlet) {
			$payload[] = [
				'id'                => (int) $outlet->id,
				'name'              => (string) $outlet->name,
				'city'              => (string) $outlet->city,
				'address'           => (string) $outlet->address,
				'opening_hours'     => (string) $outlet->opening_hours,
				'reservation_type'  => (string) $outlet->reservation_type,
				'reservation_label' => (string) $outlet->reservation_label,
				'reservation_url'   => (string) ($outlet->reservation_url ?? ''),
				'maps_url'          => (string) ($outlet->maps_url ?? ''),
				'sort_order'        => (int) $outlet->sort_order,
			];
		}

		return $payload;
	}

	protected function resolveMediaUrl(?string $path, ?string $fallback = null): ?string
	{
		$path = trim((string) $path);
		if ($path === '') {
			return $fallback;
		}

		if (preg_match('#^https?://#i', $path)) {
			return $path;
		}

		return upload_url($path);
	}

	protected function formatRupiah(int $amount): string
	{
		return 'Rp' . number_format($amount, 0, ',', '.');
	}
}
