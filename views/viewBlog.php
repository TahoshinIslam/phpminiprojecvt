<?php
$blogs = [];
$res = @$conn->query("SELECT id, title, content, image, created_at FROM blogs ORDER BY id DESC");
if ($res) {
    while ($row = $res->fetch_assoc()) $blogs[] = $row;
}
?>
<div class="d-flex justify-content-between align-items-center mb-3 gap-2 flex-wrap">
    <h3 class="mb-0">All Blogs</h3>
    <div class="d-flex gap-2 w-100 align-items-center">
        <div class="input-group" style="max-width: 360px;">
            <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
            <input type="text" class="form-control" id="blogSearchInput" placeholder="Type to search..." autocomplete="off">
        </div>
        <a href="index.php?page=addBlog" class="btn btn-primary ms-auto"><i class="bi bi-plus-lg me-1"></i>New Blog</a>
    </div>
</div>

<script>
(function () {
  const input = document.getElementById('blogSearchInput');
  if (!input) return;

  let t = null;
  input.addEventListener('input', function () {
    clearTimeout(t);
    const q = input.value.trim();
    t = setTimeout(function () {
      const tableBody = document.getElementById('blogTableBody');
      if (!tableBody) return;
      const url = 'index.php?page=searchBlog&ajax=1&q=' + encodeURIComponent(q);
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
            <col style="width: 25%;">
            <col>
            <col style="width: 160px;">
            <col style="width: 110px;">
        </colgroup>
        <thead>
            <tr><th>#</th><th>Title</th><th>Excerpt</th><th>Created</th><th>Actions</th></tr>
        </thead>
        <tbody id="blogTableBody">
            <?php if (!$blogs): ?>
                <tr><td colspan="5" class="text-center text-muted">No blogs yet.</td></tr>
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
