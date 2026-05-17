<?php
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$userRow = null;
if ($id > 0) {
    $stmt = $conn->prepare("SELECT id, name, email, dob, pic FROM users WHERE id = ?");
    if ($stmt) {
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $userRow = $stmt->get_result()->fetch_assoc() ?: null;
        $stmt->close();
    }
}
if (!$userRow) {
    echo '<div class="alert alert-warning">User not found.</div>';
    return;
}

$nameValue  = $userRow['name'] ?? '';
$emailValue = $userRow['email'] ?? '';
$dobValue   = $userRow['dob'] ?? '';
?>

<h3 class="mb-4">Edit User</h3>

<form method="post" action="controllers/userController.php" enctype="multipart/form-data" class="row g-3">
    <input type="hidden" name="action" value="update">
    <input type="hidden" name="id" value="<?= htmlspecialchars((string)($id ?? ($userRow['id'] ?? ''))) ?>">

    <div class="col-md-6">
        <label class="form-label">Name</label>
        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars((string)$nameValue) ?>" required>
    </div>

    <div class="col-md-6">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" value="<?= htmlspecialchars((string)$emailValue) ?>" required>
    </div>

    <div class="col-md-6">
        <label class="form-label">Date of Birth</label>
        <input type="date" name="dob" class="form-control" value="<?= htmlspecialchars((string)$dobValue) ?>">
    </div>

    <div class="col-md-6">
        <label class="form-label">New Password (optional)</label>
        <input type="password" name="password" class="form-control">
    </div>

    <div class="col-md-6">
        <label class="form-label">Picture (optional)</label>
        <input type="file" name="pic" class="form-control" accept="image/*">
        <?php if (!empty($userRow['pic'])): ?>
            <div class="mt-2">
                <img src="uploads/<?= htmlspecialchars((string)$userRow['pic']) ?>" width="90" height="90" style="object-fit:cover" class="rounded-circle" />
            </div>
        <?php endif; ?>
    </div>

    <div class="col-12">
        <button type="submit" class="btn btn-primary">Save Changes</button>
        <a href="index.php?page=viewUser" class="btn btn-outline-secondary ms-2">Cancel</a>
    </div>
</form>

