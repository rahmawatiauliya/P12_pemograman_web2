<table>
<thead>
<tr>
<th>No</th>
<th>Username</th>
<th>Full Name</th>
<th>Created At</th>
<th>Aksi</th>
</tr>
</thead>
<tbody>
<?php if (!empty($users)): ?>
<?php $no = 1; foreach ($users as $u): ?>
<tr>
<td><?php echo $no++; ?></td>
<td><?php echo $u->username; ?></td>
<td><?php echo $u->full_name; ?></td>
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