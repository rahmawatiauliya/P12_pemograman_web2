<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User - Master Pagination</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8fafc; color: #1e293b; }
        .card { border: none; border-radius: 12px; }
        .rounded-circle-edit { width: 100px; height: 100px; object-fit: cover; border-radius: 50%; }
    </style>
</head>
<body>
    <div class="container mt-5 mb-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white py-3 d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Edit Data User</h5>
                        <a href="<?= site_url('pagination'); ?>" class="btn btn-sm btn-light">Kembali</a>
                    </div>
                    <div class="card-body">
                        <form action="<?= site_url('pagination/update'); ?>" method="post" enctype="multipart/form-data">
                            <input type="hidden" name="id" value="<?= $user->id; ?>">
                            
                            <div class="text-center mb-4">
                                <?php if (!empty($user->foto)): ?>
                                    <img src="<?= base_url('uploads/'.$user->foto); ?>" class="rounded-circle-edit shadow-sm mb-2">
                                <?php else: ?>
                                    <img src="https://ui-avatars.com/api/?name=<?= urlencode($user->full_name); ?>&size=100&background=random" class="rounded-circle-edit shadow-sm mb-2">
                                <?php endif; ?>
                                <div class="text-muted small">Foto Saat Ini</div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-bold">Username</label>
                                <input type="text" name="username" class="form-control" value="<?= $user->username; ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Nama Lengkap</label>
                                <input type="text" name="full_name" class="form-control" value="<?= $user->full_name; ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Password (Kosongkan jika tidak diganti)</label>
                                <input type="password" name="password" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Ganti Foto Profil</label>
                                <input type="file" name="foto" class="form-control">
                            </div>
                            
                            <hr>
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary w-100">Simpan Perubahan</button>
                                <a href="<?= site_url('pagination'); ?>" class="btn btn-outline-secondary w-100">Batal</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
