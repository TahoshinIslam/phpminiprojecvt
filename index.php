<?php
session_start();
require_once __DIR__ . '/db/db.php';
require_once __DIR__ . '/controllers/flash.php';

$publicPages = ['login'];
$pages = [
    'login'            => 'views/login.php',
    'dashboard'        => 'views/dashboard.php',
    'addProject'       => 'views/addProject.php',
    'addBlog'          => 'views/addBlog.php',
    'addTestimonial'   => 'views/addTestimonial.php',
    'addUser'          => 'views/addUser.php',
    'viewProject'      => 'views/viewProject.php',
    'viewBlog'         => 'views/viewBlog.php',
    'viewTestimonial'  => 'views/viewTestimonial.php',
    'viewUser'         => 'views/viewUser.php',

    'searchProject'     => 'views/searchProject.php',
    'searchBlog'        => 'views/searchBlog.php',
    'searchTestimonial' => 'views/searchTestimonial.php',
    'searchUser'        => 'views/searchUser.php',

    'editProject'      => 'views/editProject.php',
    'editTestimonial'  => 'views/editTestimonial.php',
    'editUser'         => 'views/editUser.php',
    'editBlog'         => 'views/editBlog.php',
];

$page = $_GET['page'] ?? 'dashboard';
if (!array_key_exists($page, $pages)) {
    $page = 'dashboard';
}

$loggedIn = !empty($_SESSION['user_id']);
if (!$loggedIn && !in_array($page, $publicPages, true)) {
    header('Location: index.php?page=login');
    exit;
}
if ($loggedIn && $page === 'login') {
    header('Location: index.php?page=dashboard');
    exit;
}

$viewFile = __DIR__ . '/' . $pages[$page];
$isAjax = !empty($_GET['ajax']);
if ($isAjax) {
    include $viewFile;
    exit;
}
$showChrome = $loggedIn && $page !== 'login';
$flash = flash_get();
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>

<body>
    <?php if ($showChrome): ?>
        <div class="container-fluid">
            <div class="row" style="min-height: 100vh;">
                <?php include __DIR__ . '/Headers/sidebar.php'; ?>
                <div class="col-12 col-sm-9 col-xl-10 d-flex flex-column p-0">
                    <?php include __DIR__ . '/Headers/navbar.php'; ?>
                    <main class="flex-grow-1 p-4">
                        <?php include $viewFile; ?>
                    </main>
                    <?php include __DIR__ . '/Headers/footer.php'; ?>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="container py-4">
            <?php include $viewFile; ?>
        </div>
    <?php endif; ?>

    <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1080;" id="appToastContainer"></div>

    <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title"><i class="bi bi-exclamation-triangle-fill text-warning me-2"></i>Confirm Delete</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            Are you sure you want to delete this item? This action cannot be undone.
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <a href="#" id="confirmDeleteBtn" class="btn btn-danger">Delete</a>
          </div>
        </div>
      </div>
    </div>

     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
       <script>
    (function () {
      function showToast(type, message) {
        const container = document.getElementById('appToastContainer');
        if (!container) return;
        const bg = ({success:'text-bg-success', danger:'text-bg-danger', warning:'text-bg-warning', info:'text-bg-info', primary:'text-bg-primary'})[type] || 'text-bg-primary';
        const closeClass = (type === 'warning') ? 'btn-close' : 'btn-close btn-close-white';
        const el = document.createElement('div');
        el.className = 'toast align-items-center ' + bg + ' border-0';
        el.setAttribute('role', 'alert');
        el.innerHTML = '<div class="d-flex"><div class="toast-body"></div>' +
          '<button type="button" class="' + closeClass + ' me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button></div>';
        el.querySelector('.toast-body').textContent = message;
        container.appendChild(el);
        const t = new bootstrap.Toast(el, { delay: 3500 });
        t.show();
        el.addEventListener('hidden.bs.toast', () => el.remove());
      }
      window.showToast = showToast;

      <?php if ($flash): ?>
      showToast(<?= json_encode($flash['type']) ?>, <?= json_encode($flash['message']) ?>);
      <?php endif; ?>

      const modalEl = document.getElementById('confirmDeleteModal');
      const confirmBtn = document.getElementById('confirmDeleteBtn');
      if (modalEl && confirmBtn) {
        const modal = new bootstrap.Modal(modalEl);
        document.addEventListener('click', function (e) {
          const trigger = e.target.closest('[data-delete-url]');
          if (!trigger) return;
          e.preventDefault();
          confirmBtn.setAttribute('href', trigger.getAttribute('data-delete-url'));
          modal.show();
        });
      }
    })();
    </script>

</body>

</html>
