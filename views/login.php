<div class="row justify-content-center">
    <div class="col-md-6 col-lg-4">
        <div class="card shadow-sm mt-5">
            <div class="card-body">
                <h4 class="card-title mb-3 text-center">Sign in</h4>
                <?php if (!empty($_GET['error'])): ?>
                    <div class="alert alert-danger py-2">Invalid email or password.</div>
                <?php endif; ?>
                <form method="post" action="controllers/loginController.php" class="row g-3">
                    <div class="col-12">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" required autofocus>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="col-12 d-grid">
                        <button class="btn btn-primary rounded-pill">Login</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
