<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Master User - All in One</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8fafc; color: #1e293b; }
        .card { border: none; border-radius: 12px; }
        .table thead { background-color: #f1f5f9; }
        .rounded-circle-thumb { width: 40px; height: 40px; object-fit: cover; border-radius: 50%; }
        .pagination .page-link { color: #0d6efd; }
        .pagination .active .page-link { background-color: #0d6efd; border-color: #0d6efd; color: white; }
    </style>
</head>
<body>
    <div class="container mt-5 mb-5">
        <div class="row">
            <!-- Form Tambah User -->
            <div class="col-md-4">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-primary text-white py-3">
                        <h5 class="mb-0">Tambah User Baru</h5>
                    </div>
                    <div class="card-body">
                        <?php if($this->session->flashdata('error')): ?>
                            <div class="alert alert-danger small"><?= $this->session->flashdata('error'); ?></div>
                        <?php endif; ?>
                        
                        <form action="<?= site_url('pagination/add'); ?>" method="post" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Username</label>
                                <input type="text" name="username" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Nama Lengkap</label>
                                <input type="text" name="full_name" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Password</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Foto Profil</label>
                                <input type="file" name="foto" class="form-control">
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Simpan User</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Tabel Data User -->
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                        <h4 class="mb-0 text-primary fw-bold">Data Users</h4>
                        <div class="btn-group">
                            <a href="<?= site_url('pagination/export_pdf'); ?>" class="btn btn-danger btn-sm" target="_blank">Export PDF</a>
                            <a href="<?= site_url('user'); ?>" class="btn btn-outline-secondary btn-sm">Original CRUD</a>
                        </div>
                    </div>
                    <div class="card-body">
                        <?php if($this->session->flashdata('success')): ?>
                            <div class="alert alert-success"><?= $this->session->flashdata('success'); ?></div>
                        <?php endif; ?>

                        <form action="<?= site_url('pagination/index'); ?>" method="post" class="mb-3">
                            <div class="input-group">
                                <input type="text" class="form-control" name="keyword" value="<?= $keyword; ?>" placeholder="Cari nama atau username...">
                                <button class="btn btn-primary" type="submit" name="submit" value="Cari">Cari</button>
                                <button class="btn btn-secondary" type="submit" name="reset" value="Reset">Reset</button>
                            </div>
                        </form>

                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th class="text-center">No</th>
                                        <th class="text-center">Foto</th>
                                        <th>User Detail</th>
                                        <th class="text-center">Tgl Dibuat</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(!empty($users)): ?>
                                        <?php $no = $start + 1; foreach($users as $u): ?>
                                        <tr>
                                            <td class="text-center"><?= $no++; ?></td>
                                            <td class="text-center">
                                                <?php if (!empty($u->foto)): ?>
                                                    <img src="<?= base_url('uploads/'.$u->foto); ?>" class="rounded-circle-thumb shadow-sm">
                                                <?php else: ?>
                                                    <img src="https://ui-avatars.com/api/?name=<?= urlencode($u->full_name); ?>&background=random" class="rounded-circle-thumb">
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <div class="fw-bold"><?= $u->full_name; ?></div>
                                                <div class="text-muted small">@<?= $u->username; ?></div>
                                            </td>
                                            <td class="text-center small"><?= tgl_indo($u->created_at); ?></td>
                                            <td class="text-center">
                                                <a href="<?= site_url('pagination/edit/'.$u->id); ?>" class="btn btn-link text-primary p-0 me-2">Edit</a>
                                                <a href="<?= site_url('pagination/delete/'.$u->id); ?>" class="btn btn-link text-danger p-0" onclick="return confirm('Hapus user ini?')">Hapus</a>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr><td colspan="5" class="text-center text-muted">Data tidak ditemukan.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <div class="text-muted small">
                                Total Data: <strong><?= $total_rows; ?></strong>
                            </div>
                            <div>
                                <?= $pagination; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>