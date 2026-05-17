<h3 class="mb-4">Create Blog</h3>
<form method="post" action="controllers/blogController.php" enctype="multipart/form-data" class="row g-3">
    <div class="col-12">
        <label class="form-label">Title</label>
        <input type="text" name="title" class="form-control" required>
    </div>
    <div class="col-12">
        <label class="form-label">Content</label>
        <textarea name="content" rows="6" class="form-control" required></textarea>
    </div>
    <div class="col-md-6">
        <label class="form-label">Image</label>
        <input type="file" name="image" class="form-control" accept="image/*">
    </div>
    <div class="col-12">
        <button type="submit" name="action" value="create" class="btn btn-primary">Save Blog</button>
    </div>
    
</form>
