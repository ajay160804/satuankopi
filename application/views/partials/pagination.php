<?php
$pagination = $pagination ?? [
	'data'         => [],
	'total'        => 0,
	'per_page'     => 10,
	'current_page' => 1,
	'last_page'    => 1,
];

$total       = (int) ($pagination['total'] ?? 0);
$perPage     = max(1, (int) ($pagination['per_page'] ?? 10));
$currentPage = max(1, (int) ($pagination['current_page'] ?? 1));
$lastPage    = max(1, (int) ($pagination['last_page'] ?? 1));
$baseUrl     = $baseUrl ?? current_url();
$queryParams = is_array($queryParams ?? null) ? $queryParams : [];

$startItem = $total > 0 ? (($currentPage - 1) * $perPage + 1) : 0;
$endItem   = $total > 0 ? min($total, $currentPage * $perPage) : 0;

$buildPageUrl = static function (int $pageNum, ?int $customPerPage = null) use ($baseUrl, $queryParams, $perPage): string {
	$params = [];
	foreach ($queryParams as $k => $v) {
		if ($v !== null && $v !== '') {
			$params[$k] = $v;
		}
	}
	$params['per_page'] = $customPerPage ?? $perPage;
	$params['page']     = $pageNum;

	return $baseUrl . '?' . http_build_query($params);
};

$windowStart = max(1, $currentPage - 2);
$windowEnd   = min($lastPage, $currentPage + 2);
?>

<div class="z-card-footer">
	<div class="d-flex align-items-center gap-3 flex-wrap">
		<span>
			<?php if ($total > 0): ?>
				Showing <strong><?= e($startItem) ?>–<?= e($endItem) ?></strong> of <strong><?= e($total) ?></strong> Results
			<?php else: ?>
				Showing 0 of 0 Results
			<?php endif; ?>
		</span>

		<div class="d-inline-flex align-items-center gap-1">
			<span class="text-muted" style="font-size: 11.5px;">Per hal:</span>
			<?php foreach ([5, 10, 25] as $opt): ?>
				<a href="<?= e($buildPageUrl(1, $opt)) ?>"
					class="z-page-btn text-decoration-none <?= $perPage === $opt ? 'active' : '' ?>">
					<?= e($opt) ?>
				</a>
			<?php endforeach; ?>
		</div>
	</div>

	<div class="d-flex align-items-center gap-2 flex-wrap">
		<?php if (!empty($rightActionHtml)): ?>
			<?= $rightActionHtml ?>
		<?php endif; ?>

		<nav class="z-pagination" aria-label="Pagination">
			<?php if ($currentPage > 1): ?>
				<a class="z-page-btn text-decoration-none" href="<?= e($buildPageUrl($currentPage - 1)) ?>" aria-label="Previous">
					<i class="ti ti-chevron-left"></i>
				</a>
			<?php else: ?>
				<button type="button" class="z-page-btn" disabled aria-label="Previous"><i class="ti ti-chevron-left"></i></button>
			<?php endif; ?>

			<?php if ($windowStart > 1): ?>
				<a class="z-page-btn text-decoration-none" href="<?= e($buildPageUrl(1)) ?>">1</a>
				<?php if ($windowStart > 2): ?>
					<span class="px-1 text-muted">…</span>
				<?php endif; ?>
			<?php endif; ?>

			<?php for ($p = $windowStart; $p <= $windowEnd; $p++): ?>
				<a class="z-page-btn text-decoration-none <?= $p === $currentPage ? 'active' : '' ?>" href="<?= e($buildPageUrl($p)) ?>">
					<?= e($p) ?>
				</a>
			<?php endfor; ?>

			<?php if ($windowEnd < $lastPage): ?>
				<?php if ($windowEnd < $lastPage - 1): ?>
					<span class="px-1 text-muted">…</span>
				<?php endif; ?>
				<a class="z-page-btn text-decoration-none" href="<?= e($buildPageUrl($lastPage)) ?>"><?= e($lastPage) ?></a>
			<?php endif; ?>

			<?php if ($currentPage < $lastPage): ?>
				<a class="z-page-btn text-decoration-none" href="<?= e($buildPageUrl($currentPage + 1)) ?>" aria-label="Next">
					<i class="ti ti-chevron-right"></i>
				</a>
			<?php else: ?>
				<button type="button" class="z-page-btn" disabled aria-label="Next"><i class="ti ti-chevron-right"></i></button>
			<?php endif; ?>
		</nav>
	</div>
</div>
