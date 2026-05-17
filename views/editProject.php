<?php
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$projectRow = null;
if ($id > 0) {
    $stmt = $conn->prepare("SELECT id, name, client, description, image FROM projects WHERE id = ?");
    if ($stmt) {
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $projectRow = $stmt->get_result()->fetch_assoc() ?: null;
        $stmt->close();
    }
}
if (!$projectRow) {
    echo '<div class="alert alert-warning">Project not found.</div>';
    return;
}

$nameValue        = $projectRow['name'] ?? '';
$clientValue      = $projectRow['client'] ?? '';
$descriptionValue = $projectRow['description'] ?? '';
?>

<h3 class="mb-4">Edit Project</h3>

<form method="post" action="controllers/projectController.php" enctype="multipart/form-data" class="row g-3">
    <input type="hidden" name="action" value="update">
    <input type="hidden" name="id" value="<?= htmlspecialchars((string)($id ?? ($projectRow['id'] ?? ''))) ?>">

    <div class="col-md-6">
        <label class="form-label">Project Name</label>
        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars((string)$nameValue) ?>" required>
    </div>

    <div class="col-md-6">
        <label class="form-label">Client</label>
        <input type="text" name="client" class="form-control" value="<?= htmlspecialchars((string)$clientValue) ?>">
    </div>

    <div class="col-12">
        <label class="form-label">Description</label>
        <textarea name="description" rows="5" class="form-control"><?= htmlspecialchars((string)$descriptionValue) ?></textarea>
    </div>

    <div class="col-md-6">
        <label class="form-label">Image (optional)</label>
        <input type="file" name="image" class="form-control" accept="image/*">
        <?php if (!empty($projectRow['image'])): ?>
            <div class="mt-2">
                <img src="uploads/<?= htmlspecialchars((string)$projectRow['image']) ?>" width="120" height="80" style="object-fit:cover" class="rounded">
            </div>
        <?php endif; ?>
    </div>

    <div class="col-12">
        <button type="submit" class="btn btn-primary">Save Changes</button>
        <a href="index.php?page=viewProject" class="btn btn-outline-secondary ms-2">Cancel</a>
    </div>
</form>

