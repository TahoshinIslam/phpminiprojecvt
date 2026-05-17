<?php $current = $_GET['page'] ?? 'dashboard'; ?>
<div class="col-12 col-sm-3 col-xl-2 bg-dark p-0" data-bs-theme="dark">
    <nav class="navbar bg-dark border-bottom border-secondary">
        <div class="container-fluid">
            <a class="navbar-brand text-white" href="index.php">Admin Panel</a>
        </div>
    </nav>

    <nav class="nav flex-column p-2">
        <a class="nav-link text-white <?= $current === 'dashboard' ? 'active' : '' ?>" href="index.php?page=dashboard"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
        <a class="nav-link text-white <?= $current === 'addProject' ? 'active' : '' ?>" href="index.php?page=addProject"><i class="bi bi-plus-square me-2"></i>Create Project</a>
        <a class="nav-link text-white <?= $current === 'addBlog' ? 'active' : '' ?>" href="index.php?page=addBlog"><i class="bi bi-plus-square me-2"></i>Create Blog</a>
        <a class="nav-link text-white <?= $current === 'addTestimonial' ? 'active' : '' ?>" href="index.php?page=addTestimonial"><i class="bi bi-plus-square me-2"></i>Create Testimonial</a>
        <a class="nav-link text-white <?= $current === 'addUser' ? 'active' : '' ?>" href="index.php?page=addUser"><i class="bi bi-person-plus me-2"></i>Create User</a>
        <hr class="text-white">
        <a class="nav-link text-white <?= $current === 'viewProject' ? 'active' : '' ?>" href="index.php?page=viewProject"><i class="bi bi-list-ul me-2"></i>View Projects</a>
        <a class="nav-link text-white <?= $current === 'viewBlog' ? 'active' : '' ?>" href="index.php?page=viewBlog"><i class="bi bi-list-ul me-2"></i>View Blogs</a>
        <a class="nav-link text-white <?= $current === 'viewTestimonial' ? 'active' : '' ?>" href="index.php?page=viewTestimonial"><i class="bi bi-list-ul me-2"></i>View Testimonials</a>
        <a class="nav-link text-white <?= $current === 'viewUser' ? 'active' : '' ?>" href="index.php?page=viewUser"><i class="bi bi-people me-2"></i>View Users</a>
    </nav>
</div>
