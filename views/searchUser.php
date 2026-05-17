<?php
$keyword = trim($_GET['q'] ?? '');
$ajaxMode = !empty($_GET['ajax']);
$users = [];

if ($keyword !== '') {
    $stmt = $conn->prepare(
        "SELECT id, name, email, dob, pic
         FROM users
         WHERE name LIKE ? OR email LIKE ?
         ORDER BY id DESC"
    );
    if ($stmt) {
        $like = '%' . $keyword . '%';
        $stmt->bind_param('ss', $like, $like);
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) $users[] = $row;
        $stmt->close();
    }
} elseif ($ajaxMode) {
    $res = $conn->query("SELECT id, name, email, dob, pic FROM users ORDER BY id DESC");
    if ($res) {
        while ($row = $res->fetch_assoc()) $users[] = $row;
    }
}
?>

<?php if ($ajaxMode): ?>
    <?php if (!$users): ?>
        <tr><td colspan="5" class="text-center text-muted"><?= $keyword !== '' ? 'No matching users.' : 'No users found.' ?></td></tr>
    <?php else: foreach ($users as $u): ?>
        <tr>
            <td>
                <?php if (!empty($u['pic'])): ?>
                    <img src="uploads/<?= htmlspecialchars($u['pic']) ?>" width="40" height="40" class="rounded-circle object-fit-cover">
                <?php else: ?>
                    <i class="bi bi-person-circle fs-3 text-muted"></i>
                <?php endif; ?>
            </td>
            <td class="text-break"><?= htmlspecialchars($u['name']) ?></td>
            <td class="text-break"><?= htmlspecialchars($u['email']) ?></td>
            <td><?= htmlspecialchars($u['dob'] ?? '') ?></td>
            <td class="text-nowrap">
                <a href="index.php?page=editUser&id=<?= (int)$u['id'] ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                <a href="#" data-delete-url="controllers/userController.php?action=delete&id=<?= (int)$u['id'] ?>" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></a>
            </td>
        </tr>
    <?php endforeach; endif; ?>
    <?php return; endif; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Search Users</h3>
    <a href="index.php?page=viewUser" class="btn btn-outline-secondary">Back to Users</a>
</div>

<form class="row g-2 mb-3" method="get" action="index.php">
    <input type="hidden" name="page" value="searchUser">
    <div class="col-12 col-md-8">
        <input type="text" name="q" class="form-control" placeholder="Search by name or email" value="<?= htmlspecialchars($keyword) ?>">
    </div>
    <div class="col-12 col-md-4">
        <button class="btn btn-primary w-100" type="submit">Search</button>
    </div>
</form>

<div class="table-responsive">
    <table class="table table-striped align-middle" style="table-layout: fixed; width: 100%;">
        <colgroup>
            <col style="width: 70px;">
            <col style="width: 22%;">
            <col>
            <col style="width: 140px;">
            <col style="width: 110px;">
        </colgroup>
        <thead>
            <tr><th>Picture</th><th>Name</th><th>Email</th><th>DOB</th><th>Actions</th></tr>
        </thead>
        <tbody>
            <?php if (!$users): ?>
                <tr><td colspan="5" class="text-center text-muted"><?= $keyword !== '' ? 'No matching users.' : 'No users found.' ?></td></tr>
            <?php else: foreach ($users as $u): ?>
                <tr>
                    <td>
                        <?php if (!empty($u['pic'])): ?>
                            <img src="uploads/<?= htmlspecialchars($u['pic']) ?>" width="40" height="40" class="rounded-circle object-fit-cover">
                        <?php else: ?>
                            <i class="bi bi-person-circle fs-3 text-muted"></i>
                        <?php endif; ?>
                    </td>
                    <td class="text-break"><?= htmlspecialchars($u['name']) ?></td>
                    <td class="text-break"><?= htmlspecialchars($u['email']) ?></td>
                    <td><?= htmlspecialchars($u['dob'] ?? '') ?></td>
                    <td class="text-nowrap">
                        <a href="index.php?page=editUser&id=<?= (int)$u['id'] ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                        <a href="#" data-delete-url="controllers/userController.php?action=delete&id=<?= (int)$u['id'] ?>" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
            <?php endforeach; endif; ?>
        </tbody>
    </table>
</div>
