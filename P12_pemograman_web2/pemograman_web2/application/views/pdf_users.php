<!DOCTYPE html>
<html>
<head>
    <title><?= $title; ?></title>
    <style>
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid black; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        h2 { text-align: center; }
    </style>
</head>
<body>
    <h2><?= $title; ?></h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Username</th>
                <th>Full Name</th>
                <th>Role</th>
                <th>Created At</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; foreach($users as $u): ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= $u->username; ?></td>
                <td><?= $u->full_name; ?></td>
                <td><?= $u->role; ?></td>
                <td><?= tgl_indo($u->created_at); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
