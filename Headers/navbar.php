<nav class="navbar navbar-expand-lg bg-body-tertiary border-bottom">
    <div class="container-fluid">
        <span class="navbar-brand mb-0 h1">
            <?= htmlspecialchars(ucfirst($_GET['page'] ?? 'dashboard')) ?>
        </span>
        <ul class="navbar-nav ms-auto align-items-center">
            <?php if (!empty($_SESSION['name'])): ?>
                <li class="nav-item me-2 text-muted small"><?= htmlspecialchars($_SESSION['name']) ?></li>
            <?php endif; ?>
            <li class="nav-item">
                <a class="nav-link" href="controllers/logoutController.php"><i class="bi bi-arrow-bar-right me-2"></i>Logout</a>
            </li>
        </ul>
    </div>
</nav>
