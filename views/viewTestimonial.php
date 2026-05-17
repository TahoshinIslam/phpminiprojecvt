<?php
$rows = [];
$res = @$conn->query("SELECT id, author, designation, message, photo FROM testimonials ORDER BY id DESC");
if ($res) {
    while ($r = $res->fetch_assoc()) $rows[] = $r;
}
?>
<div class="d-flex justify-content-between align-items-center mb-3 gap-2 flex-wrap">
    <h3 class="mb-0">All Testimonials</h3>
    <div class="d-flex gap-2 w-100 align-items-center">
        <div class="input-group" style="max-width: 360px;">
            <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
            <input type="text" class="form-control" id="testimonialSearchInput" placeholder="Type to search..." autocomplete="off">
        </div>
        <a href="index.php?page=addTestimonial" class="btn btn-primary ms-auto"><i class="bi bi-plus-lg me-1"></i>New Testimonial</a>
    </div>
</div>

<script>
(function () {
  const input = document.getElementById('testimonialSearchInput');
  if (!input) return;

  let t = null;
  input.addEventListener('input', function () {
    clearTimeout(t);
    const q = input.value.trim();
    t = setTimeout(function () {
      const grid = document.getElementById('testimonialGrid');
      if (!grid) return;
      const url = 'index.php?page=searchTestimonial&ajax=1&q=' + encodeURIComponent(q);
      fetch(url, { credentials: 'same-origin' })
        .then(r => r.text())
        .then(html => { grid.innerHTML = html; })
        .catch(() => {});
    }, 300);
  });
})();
</script>

<div class="row g-3" id="testimonialGrid">
    <?php if (!$rows): ?>
        <div class="col-12 text-center text-muted">No testimonials yet.</div>
    <?php else: foreach ($rows as $t): ?>
        <div class="col-12 col-md-6 col-xl-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start gap-2">
                        <div>
                            <h5 class="card-title mb-0"><?= htmlspecialchars($t['author']) ?></h5>
                            <small class="text-muted"><?= htmlspecialchars($t['designation'] ?? '') ?></small>
                        </div>
                        <div class="d-flex flex-column gap-2">
                            <a href="index.php?page=editTestimonial&id=<?= (int)($t['id'] ?? 0) ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                            <a href="#" data-delete-url="controllers/testimonialController.php?action=delete&id=<?= (int)($t['id'] ?? 0) ?>" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></a>
                        </div>
                    </div>
                    <p class="card-text mt-3">“<?= htmlspecialchars($t['message']) ?>”</p>
                </div>
            </div>
        </div>
    <?php endforeach; endif; ?>
</div>
