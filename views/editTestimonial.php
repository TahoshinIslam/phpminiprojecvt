<?php
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$testimonialRow = null;
if ($id > 0) {
    $stmt = $conn->prepare("SELECT id, author, designation, message, photo FROM testimonials WHERE id = ?");
    if ($stmt) {
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $testimonialRow = $stmt->get_result()->fetch_assoc() ?: null;
        $stmt->close();
    }
}
if (!$testimonialRow) {
    echo '<div class="alert alert-warning">Testimonial not found.</div>';
    return;
}

$authorValue      = $testimonialRow['author'] ?? '';
$designationValue = $testimonialRow['designation'] ?? '';
$messageValue     = $testimonialRow['message'] ?? '';
?>

<h3 class="mb-4">Edit Testimonial</h3>

<form method="post" action="controllers/testimonialController.php" enctype="multipart/form-data" class="row g-3">
    <input type="hidden" name="action" value="update">
    <input type="hidden" name="id" value="<?= htmlspecialchars((string)($id ?? ($testimonialRow['id'] ?? ''))) ?>">

    <div class="col-md-6">
        <label class="form-label">Author Name</label>
        <input type="text" name="author" class="form-control" value="<?= htmlspecialchars((string)$authorValue) ?>" required>
    </div>

    <div class="col-md-6">
        <label class="form-label">Designation</label>
        <input type="text" name="designation" class="form-control" value="<?= htmlspecialchars((string)$designationValue) ?>">
    </div>

    <div class="col-12">
        <label class="form-label">Message</label>
        <textarea name="message" rows="4" class="form-control" required><?= htmlspecialchars((string)$messageValue) ?></textarea>
    </div>

    <div class="col-md-6">
        <label class="form-label">Photo (optional)</label>
        <input type="file" name="photo" class="form-control" accept="image/*">
        <?php if (!empty($testimonialRow['photo'])): ?>
            <div class="mt-2">
                <img src="uploads/<?= htmlspecialchars((string)$testimonialRow['photo']) ?>" width="120" height="80" style="object-fit:cover" class="rounded">
            </div>
        <?php endif; ?>
    </div>

    <div class="col-12">
        <button type="submit" class="btn btn-primary">Save Changes</button>
        <a href="index.php?page=viewTestimonial" class="btn btn-outline-secondary ms-2">Cancel</a>
    </div>
</form>

