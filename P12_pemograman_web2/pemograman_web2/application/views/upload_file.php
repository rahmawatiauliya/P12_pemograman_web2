<!DOCTYPE html>
<html lang="en">
<head>
<title>Upload & Resize</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
<div class="card shadow mx-auto" style="max-width: 500px;">
<div class="card-header bg-primary text-white">Upload Gambar</div>
<div class="card-body">
<?php if($this->session->flashdata('success')): ?>
<div class="alert alert-success"><?= $this->session ->flashdata('success'); ?></div>
<img src="<?= base_url('uploads/'.$this->session ->flashdata('file_name')); ?>" class="img-fluid mb-3">
<?php endif; ?>
<form action="<?= site_url('upload_file/do_upload'); ?>" 
method="post" enctype="multipart/form-data">
<input type="file" name="image_file" class="form-control 
mb-3" required>
<button type="submit" class="btn btn-primary w-100">Upload & Resize</button>
</form>
</div>
</div>
</div>
</body>
</html>