<?php
$keyword = trim($_GET['q'] ?? '');
$rows = [];

// AJAX mode: return only <tr>...</tr> HTML for the table body.
$ajaxMode = !empty($_GET['ajax']);

if ($keyword !== '') {
    $stmt = $conn->prepare(
        "SELECT id, name, client, description, image
         FROM projects
         WHERE name LIKE ? OR client LIKE ? OR description LIKE ?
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
    $res = $conn->query("SELECT id, name, client, description, image FROM projects ORDER BY id DESC");
    if ($res) {
        while ($r = $res->fetch_assoc()) $rows[] = $r;
    }
}
?>

<?php if ($ajaxMode): ?>
    <?php if (!$rows): ?>
        <tr><td colspan="5" class="text-center text-muted"><?= $keyword !== '' ? 'No matching projects.' : 'No projects yet.' ?></td></tr>
    <?php else: foreach ($rows as $i => $p): ?>
        <tr>
            <td><?= $i + 1 ?></td>
            <td class="text-break"><?= htmlspecialchars($p['name']) ?></td>
            <td class="text-break"><?= htmlspecialchars($p['client'] ?? '') ?></td>
            <td class="text-break"><?= htmlspecialchars(mb_strimwidth($p['description'] ?? '', 0, 80, '…')) ?></td>
            <td class="text-nowrap">
                <a href="index.php?page=editProject&id=<?= (int)$p['id'] ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                <a href="#" data-delete-url="controllers/projectController.php?action=delete&id=<?= (int)$p['id'] ?>" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></a>
            </td>
        </tr>
    <?php endforeach; endif; ?>
    <?php return; endif; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Search Projects</h3>
    <a href="index.php?page=viewProject" class="btn btn-outline-secondary">Back to Projects</a>
</div>

<form class="row g-2 mb-3" method="get" action="index.php">
    <input type="hidden" name="page" value="searchProject">
    <div class="col-12 col-md-8">
        <input type="text" name="q" class="form-control" placeholder="Search by name, client, description" value="<?= htmlspecialchars($keyword) ?>">
    </div>
    <div class="col-12 col-md-4">
        <button class="btn btn-primary w-100" type="submit">Search</button>
    </div>
</form>

<div class="table-responsive">
    <table class="table table-striped align-middle">
        <thead>
            <tr><th>#</th><th>Name</th><th>Client</th><th>Description</th><th>Actions</th></tr>
        </thead>
        <tbody>

            <?php if ($keyword !== '' && !$rows): ?>
                <tr><td colspan="5" class="text-center text-muted">No matching projects.</td></tr>
            <?php else: foreach ($rows as $i => $p): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= htmlspecialchars($p['name']) ?></td>
                    <td><?= htmlspecialchars($p['client'] ?? '') ?></td>
                    <td><?= htmlspecialchars(mb_strimwidth($p['description'] ?? '', 0, 80, '…')) ?></td>
                    <td>
                        <a href="index.php?page=editProject&id=<?= (int)$p['id'] ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                        <a href="#" data-delete-url="controllers/projectController.php?action=delete&id=<?= (int)$p['id'] ?>" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
            <?php endforeach; endif; ?>
        </tbody>
    </table>
</div>

