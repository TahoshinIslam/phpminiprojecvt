<?php
$rows = [];
$res = @$conn->query("SELECT id, name, client, description, image FROM projects ORDER BY id DESC");
if ($res) {
    while ($r = $res->fetch_assoc()) $rows[] = $r;
}
?>
<div class="d-flex justify-content-between align-items-center mb-3 gap-2 flex-wrap">
    <h3 class="mb-0">All Projects</h3>
    <div class="d-flex gap-2 w-100 align-items-center">
        <div class="input-group" style="max-width: 360px;">
            <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
            <input type="text" class="form-control" id="projectSearchInput" placeholder="Type to search..." autocomplete="off">
        </div>
        <a href="index.php?page=addProject" class="btn btn-primary ms-auto"><i class="bi bi-plus-lg me-1"></i>New Project</a>
    </div>
</div>

<script>
(function () {
  const input = document.getElementById('projectSearchInput');
  if (!input) return;

  let t = null;
  input.addEventListener('input', function () {
    clearTimeout(t);
    const q = input.value.trim();
    t = setTimeout(function () {
      // Dynamically filter on the current page (no navigation).
      // Fetch filtered HTML from the server and replace the table body.
      const tableBody = document.getElementById('projectTableBody');
      if (!tableBody) return;

      const url = 'index.php?page=searchProject&ajax=1&q=' + encodeURIComponent(q);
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
            <col style="width: 50px;">
            <col style="width: 18%;">
            <col style="width: 18%;">
            <col>
            <col style="width: 110px;">
        </colgroup>
        <thead>
            <tr><th>#</th><th>Name</th><th>Client</th><th>Description</th><th>Actions</th></tr>
        </thead>
        <tbody id="projectTableBody">

            <?php if (!$rows): ?>
                <tr><td colspan="5" class="text-center text-muted">No projects yet.</td></tr>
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
        </tbody>
    </table>
</div>
