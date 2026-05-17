<h3 class="mb-4">Create User</h3>
<form method="post" action="controllers/userController.php" enctype="multipart/form-data" class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Name</label>
        <input type="text" name="name" class="form-control" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Date of Birth</label>
        <input type="date" name="dob" class="form-control">
    </div>
    <div class="col-md-6">
        <label class="form-label">Picture</label>
        <input type="file" name="pic" class="form-control" accept="image/*">
    </div>
    <div class="col-12">
        <button type="submit" name="action" value="create" class="btn btn-primary">Save User</button>
         
    </div>
</form>