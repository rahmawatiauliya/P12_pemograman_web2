    <!DOCTYPE html>
    <html>
    <head>
    <title>Data Users</title>
    <style>
    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
    th { background-color: #f2f2f2; }
    .btn { padding: 5px 10px; text-decoration: none; background-color: 
    #eee; color: #333; border: 1px solid #ccc; border-radius: 3px; }
    .btn-add { background-color: #4CAF50; color: white; margin-bottom: 
    10px; display: inline-block; }
    .btn-edit { background-color: #2196F3; color: white; }
    .btn-delete { background-color: #f44336; color: white; }
    .alert-success { background-color: #d4edda; color: #155724; 
    padding: 10px; margin-bottom: 15px; border-radius: 4px; border: 1px solid 
    #c3e6cb; }
    .alert-error { background-color: #f8d7da; color: #721c24; padding: 
    10px; margin-bottom: 15px; border-radius: 4px; border: 1px solid #f5c6cb; }
    </style>
    </head>
    <body>
    <h2>Daftar Users</h2>
    <div style="margin-bottom: 15px;">
    Halo, <?php echo $this->session->userdata('full_name'); ?> 
    <a href="<?php echo site_url('auth/logout'); ?>" class="btn" 
    style="background-color: #f44336; color: white;">Logout</a>
    </div>
    <?php if ($this->session->flashdata('success')): ?>
    <div class="alert-success"><?php echo $this->session->flashdata('success'); ?></div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('error')): ?>
    <div class="alert-error"><?php echo $this->session->flashdata('error'); ?></div>
    <?php endif; ?>
    <a href="<?php echo site_url('user/add'); ?>" class="btn btn
    add">Tambah User</a>
    <a href="<?php echo site_url('user/export_excel'); ?>" class="btn btn-add">Export Excel</a> 
    <a href="<?php echo site_url('user/export_pdf'); ?>" class="btn btn-add">Export PDF</a>  
    <a href="<?php echo site_url('user/generate_qrcode'); ?>" class="btn btn-add">Export QR Code</a>  
    <table>
    <thead>
    <tr style="text-align: center;">
    <th>No</th>
    <th>Foto</th>
    <th>Username</th>
    <th>Full Name</th>
    <th>Created At</th>
    <th>Aksi</th>
    </tr>
    </thead>
    <tbody>
    <?php if (!empty($users)): ?>
    <?php $no = 1; foreach ($users as $u): ?>
    <tr style="text-align: center;">
    <td><?php echo $no++; ?></td>
    <td>
        <?php if (!empty($u->foto)): ?>
            <img src="<?php echo base_url('uploads/' . $u->foto); ?>" width="50" height="50" style="border-radius: 50%; object-fit: cover;">
        <?php else: ?>
            <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($u->full_name); ?>&background=random" width="50" height="50" style="border-radius: 50%;">
        <?php endif; ?>
    </td>
    <td style="text-align: left;"><?php echo $u->username; ?></td>
    <td style="text-align: left;"><?php echo $u->full_name; ?></td>
    <td><?php echo tgl_indo($u->created_at); ?></td>
    <td>
    <a href="<?php echo site_url('user/edit/' . $u->id); ?>" class="btn btn-edit">Edit</a>
    <?php if($this->session->userdata('role') === 'administrator'): ?>
    <a href="<?php echo site_url('user/delete/' . $u->id); ?>" class="btn btn-delete" onclick="return confirm('Yakin hapus data ini?');">Hapus</a>
    <?php endif; ?>
    </td>
    </tr>
    <?php endforeach; ?>
    <?php else: ?>
    <tr><td colspan="5" style="text-align: center;">Tidak ada data.</td></tr>
    <?php endif; ?>
    </tbody>
    </table>
    </body>
    </html>