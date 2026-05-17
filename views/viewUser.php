<?php
$users = [];
$stmt = $conn->prepare("SELECT id, email, name, dob, pic FROM users ORDER BY id DESC");
if ($stmt) {
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) $users[] = $row;
    $stmt->close();
}
?>
<div class="d-flex justify-content-between align-items-center mb-3 gap-2 flex-wrap">
    <h3 class="mb-0">All Users</h3>
    <div class="d-flex gap-2 w-100 align-items-center">
        <div class="input-group" style="max-width: 360px;">
            <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
            <input type="text" class="form-control" id="userSearchInput" placeholder="Type to search..." autocomplete="off">
        </div>
        <a href="index.php?page=addUser" class="btn btn-primary ms-auto"><i class="bi bi-plus-lg me-1"></i>New User</a>
    </div>
</div>

<script>
(function () {
  const input = document.getElementById('userSearchInput');
  if (!input) return;

  let t = null;
  input.addEventListener('input', function () {
    clearTimeout(t);
    const q = input.value.trim();
    t = setTimeout(function () {
      const tableBody = document.getElementById('userTableBody');
      if (!tableBody) return;
      const url = 'index.php?page=searchUser&ajax=1&q=' + encodeURIComponent(q);
      fetch(url, { credentials: 'same-origin' })
        .then(r => r.text())
        .then(html => { tableBody.innerHTML = html; })
        .catch(() => {});
    }, 300);
  });
})();
</script>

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
        <tbody id="userTableBody">
            <?php if (!$users): ?>
                <tr><td colspan="5" class="text-center text-muted">No users found.</td></tr>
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
                        <a href="index.php?page=editUser&id=<?= (int)($u['id'] ?? 0) ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                        <a href="#" data-delete-url="controllers/userController.php?action=delete&id=<?= (int)($u['id'] ?? 0) ?>" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
            <?php endforeach; endif; ?>
        </tbody>
    </table>
</div>
