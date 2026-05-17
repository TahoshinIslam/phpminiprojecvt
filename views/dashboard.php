<?php
$counts = ['blogs' => 0, 'projects' => 0, 'testimonials' => 0, 'users' => 0];
foreach (['blogs', 'projects', 'testimonials', 'users'] as $t) {
    $res = @$conn->query("SELECT COUNT(*) AS c FROM {$t}");
    if ($res) {
        $counts[$t] = (int) $res->fetch_assoc()['c'];
    }
}
$cards = [
    ['Blogs', 'blogs', 'bi-journal-text', 'primary'],
    ['Projects', 'projects', 'bi-kanban', 'success'],
    ['Testimonials', 'testimonials', 'bi-chat-quote', 'warning'],
    ['Users', 'users', 'bi-people', 'danger'],
];
?>
<h3 class="mb-4">Dashboard</h3>
<div class="row g-3">
    <?php foreach ($cards as [$label, $key, $icon, $color]): ?>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card text-white bg-<?= $color ?> shadow-sm">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-uppercase small"><?= $label ?></div>
                        <div class="fs-3 fw-bold"><?= $counts[$key] ?></div>
                    </div>
                    <i class="bi <?= $icon ?> fs-1 opacity-75"></i>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
