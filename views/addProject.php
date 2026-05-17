<h3 class="mb-4">Create Project</h3>
<form method="post" action="controllers/projectController.php" enctype="multipart/form-data" class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Project Name</label>
        <input type="text" name="name" class="form-control" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Client</label>
        <input type="text" name="client" class="form-control">
    </div>
    <div class="col-12">
        <label class="form-label">Description</label>
        <textarea name="description" rows="5" class="form-control"></textarea>
    </div>
    <div class="col-md-6">
        <label class="form-label">Image</label>
        <input type="file" name="image" class="form-control" accept="image/*">
    </div>
    <div class="col-12">
        <button type="submit" name="action" value="create" class="btn btn-primary">Save Project</button>
    </div>

    
</form>
