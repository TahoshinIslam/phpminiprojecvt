<h3 class="mb-4">Create Testimonial</h3>
<form method="post" action="controllers/testimonialController.php" enctype="multipart/form-data" class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Author Name</label>
        <input type="text" name="author" class="form-control" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Designation</label>
        <input type="text" name="designation" class="form-control">
    </div>
    <div class="col-12">
        <label class="form-label">Message</label>
        <textarea name="message" rows="4" class="form-control" required></textarea>
    </div>
    <div class="col-md-6">
        <label class="form-label">Photo</label>
        <input type="file" name="photo" class="form-control" accept="image/*">
    </div>
    <div class="col-12">
        <button type="submit" name="action" value="create" class="btn btn-primary">Save Testimonial</button>
    </div>
</form>
