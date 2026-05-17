<?php
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$blogRow = null;
if ($id > 0) {
    $stmt = $conn->prepare("SELECT id, title, content, image FROM blogs WHERE id = ?");
    if ($stmt) {
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $blogRow = $stmt->get_result()->fetch_assoc() ?: null;
        $stmt->close();
    }
}
if (!$blogRow) {
    echo '<div class="alert alert-warning text-light ">Blog not found.</div>';
    return;
}

$titleValue   = $blogRow['title'] ?? '';
$contentValue = $blogRow['content'] ?? '';
?>

<h3 class="mb-4">Edit Blog</h3>

<form method="post" action="controllers/blogController.php" enctype="multipart/form-data" class="row g-3">
    <input type="hidden" name="action" value="update">
    <input type="hidden" name="id" value="<?= htmlspecialchars((string)($id ?? ($blogRow['id'] ?? ''))) ?>">

    <div class="col-12">
        <label class="form-label">Title</label>
        <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($titleValue) ?>" required>
    </div>

    <div class="col-12">
        <label class="form-label">Content</label>
        <textarea name="content" rows="6" class="form-control" required><?= htmlspecialchars($contentValue) ?></textarea>
    </div>

    <div class="col-md-6">
        <label class="form-label">Image (optional)</label>
        <input type="file" name="image" class="form-control" accept="image/*">
        <?php if (!empty($blogRow['image'])): ?>
            <div class="mt-2">
                <img src="uploads/<?= htmlspecialchars($blogRow['image']) ?>" width="80" height="60" style="object-fit:cover" class="rounded">
            </div>
        <?php endif; ?>
    </div>

    <div class="col-12">
        <button type="submit" class="btn btn-primary">Save Changes</button>
        <a href="index.php?page=viewBlog" class="btn btn-outline-secondary ms-2">Cancel</a>
    </div>
</form>

