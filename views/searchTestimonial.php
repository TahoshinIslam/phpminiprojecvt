<?php
$keyword = trim($_GET['q'] ?? '');
$ajaxMode = !empty($_GET['ajax']);
$rows = [];

if ($keyword !== '') {
    $stmt = $conn->prepare(
        "SELECT id, author, designation, message, photo
         FROM testimonials
         WHERE author LIKE ? OR designation LIKE ? OR message LIKE ?
         ORDER BY id DESC"
    );
    if ($stmt) {
        $like = '%' . $keyword . '%';
        $stmt->bind_param('sss', $like, $like, $like);
        $stmt->execute();
        $result = $stmt->get_result();
        while ($r = $result->fetch_assoc()) $rows[] = $r;
        $stmt->close();
    }
} elseif ($ajaxMode) {
    $res = $conn->query("SELECT id, author, designation, message, photo FROM testimonials ORDER BY id DESC");
    if ($res) {
        while ($r = $res->fetch_assoc()) $rows[] = $r;
    }
}

$renderCards = function ($rows, $emptyMessage) {
    if (!$rows) {
        echo '<div class="col-12 text-center text-muted">' . htmlspecialchars($emptyMessage) . '</div>';
        return;
    }
    foreach ($rows as $t) { ?>
        <div class="col-12 col-md-6 col-xl-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start gap-2">
                        <div>
                            <h5 class="card-title mb-0"><?= htmlspecialchars($t['author']) ?></h5>
                            <small class="text-muted"><?= htmlspecialchars($t['designation'] ?? '') ?></small>
                        </div>
                        <div class="d-flex flex-column gap-2">
                            <a href="index.php?page=editTestimonial&id=<?= (int)$t['id'] ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                            <a href="#" data-delete-url="controllers/testimonialController.php?action=delete&id=<?= (int)$t['id'] ?>" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></a>
                        </div>
                    </div>
                    <p class="card-text mt-3">“<?= htmlspecialchars($t['message']) ?>”</p>
                </div>
            </div>
        </div>
    <?php }
};
?>

<?php if ($ajaxMode): ?>
    <?php $renderCards($rows, $keyword !== '' ? 'No matching testimonials.' : 'No testimonials yet.'); ?>
    <?php return; endif; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Search Testimonials</h3>
    <a href="index.php?page=viewTestimonial" class="btn btn-outline-secondary">Back to Testimonials</a>
</div>

<form class="row g-2 mb-3" method="get" action="index.php">
    <input type="hidden" name="page" value="searchTestimonial">
    <div class="col-12 col-md-8">
        <input type="text" name="q" class="form-control" placeholder="Search by author, designation, or message" value="<?= htmlspecialchars($keyword) ?>">
    </div>
    <div class="col-12 col-md-4">
        <button class="btn btn-primary w-100" type="submit">Search</button>
    </div>
</form>

<div class="row g-3">
    <?php $renderCards($rows, $keyword !== '' ? 'No matching testimonials.' : 'No testimonials yet.'); ?>
</div>
