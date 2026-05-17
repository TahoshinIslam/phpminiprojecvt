<?php
$keyword = trim($_GET['q'] ?? '');
$ajaxMode = !empty($_GET['ajax']);
$blogs = [];

if ($keyword !== '') {
    $stmt = $conn->prepare(
        "SELECT id, title, content, image, created_at
         FROM blogs
         WHERE title LIKE ? OR content LIKE ?
         ORDER BY id DESC"
    );
    if ($stmt) {
        $like = '%' . $keyword . '%';
        $stmt->bind_param('ss', $like, $like);
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) $blogs[] = $row;
        $stmt->close();
    }
} elseif ($ajaxMode) {
    $res = $conn->query("SELECT id, title, content, image, created_at FROM blogs ORDER BY id DESC");
    if ($res) {
        while ($row = $res->fetch_assoc()) $blogs[] = $row;
    }
}
?>

<?php if ($ajaxMode): ?>
    <?php if (!$blogs): ?>
        <tr><td colspan="5" class="text-center text-muted"><?= $keyword !== '' ? 'No matching blogs.' : 'No blogs yet.' ?></td></tr>
    <?php else: foreach ($blogs as $i => $b): ?>
        <tr>
            <td><?= $i + 1 ?></td>
            <td class="text-break"><?= htmlspecialchars($b['title']) ?></td>
            <td class="text-break"><?= htmlspecialchars(mb_strimwidth($b['content'] ?? '', 0, 80, '…')) ?></td>
            <td><?= htmlspecialchars($b['created_at'] ?? '') ?></td>
            <td class="text-nowrap">
                <a href="index.php?page=editBlog&id=<?= (int)$b['id'] ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                <a href="#" data-delete-url="controllers/blogController.php?action=delete&id=<?= (int)$b['id'] ?>" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></a>
            </td>
        </tr>
    <?php endforeach; endif; ?>
    <?php return; endif; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Search Blogs</h3>
    <a href="index.php?page=viewBlog" class="btn btn-outline-secondary">Back to Blogs</a>
</div>

<form class="row g-2 mb-3" method="get" action="index.php">
    <input type="hidden" name="page" value="searchBlog">
    <div class="col-12 col-md-8">
        <input type="text" name="q" class="form-control" placeholder="Search by title or content" value="<?= htmlspecialchars($keyword) ?>">
    </div>
    <div class="col-12 col-md-4">
        <button class="btn btn-primary w-100" type="submit">Search</button>
    </div>
</form>

<div class="table-responsive">
    <table class="table table-striped align-middle" style="table-layout: fixed; width: 100%;">
        <colgroup>
            <col style="width: 50px;">
            <col style="width: 25%;">
            <col>
            <col style="width: 160px;">
            <col style="width: 110px;">
        </colgroup>
        <thead>
            <tr><th>#</th><th>Title</th><th>Excerpt</th><th>Created</th><th>Actions</th></tr>
        </thead>
        <tbody>
            <?php if (!$blogs): ?>
                <tr><td colspan="5" class="text-center text-muted"><?= $keyword !== '' ? 'No matching blogs.' : 'No blogs yet.' ?></td></tr>
            <?php else: foreach ($blogs as $i => $b): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td class="text-break"><?= htmlspecialchars($b['title']) ?></td>
                    <td class="text-break"><?= htmlspecialchars(mb_strimwidth($b['content'] ?? '', 0, 80, '…')) ?></td>
                    <td><?= htmlspecialchars($b['created_at'] ?? '') ?></td>
                    <td class="text-nowrap">
                        <a href="index.php?page=editBlog&id=<?= (int)$b['id'] ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                        <a href="#" data-delete-url="controllers/blogController.php?action=delete&id=<?= (int)$b['id'] ?>" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
            <?php endforeach; endif; ?>
        </tbody>
    </table>
</div>
