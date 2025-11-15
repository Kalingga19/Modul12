<?php
    require_once "Auth.php";
    $currentUser = Auth::getUser();
    $isKepalaDept = Auth::isKepalaDepartemen();
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Daftar Program Kerja BEM</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #d4deedff;
            padding: 20px;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .header {
            background: #45559cff;
            color: white;
            padding: 25px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .header h2 {
            font-size: 24px;
        }
        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .user-badge {
            background: rgba(255,255,255,0.2);
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 13px;
        }
        .btn {
            padding: 10px 20px;
            text-decoration: none;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s;
            display: inline-block;
        }
        .btn-primary {
            background: #45559cff;
            color: white;
        }
        .btn-primary:hover {
            background: #5568d3;
        }
        .btn-edit {
            background: #4CAF50;
            color: white;
            padding: 6px 12px;
            font-size: 13px;
        }
        .btn-edit:hover {
            background: #45a049;
        }
        .btn-danger {
            background: #f44336;
            color: white;
            padding: 6px 12px;
            font-size: 13px;
        }
        .btn-danger:hover {
            background: #da190b;
        }
        .btn-logout {
            background: rgba(255,255,255,0.2);
            color: white;
            border: 1px solid rgba(255,255,255,0.3);
        }
        .btn-logout:hover {
            background: rgba(255,255,255,0.3);
        }
        .content {
            padding: 30px;
        }
        .toolbar {
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .alert {
            padding: 12px 20px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .alert-danger {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .alert-warning {
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th {
            background: #f8f9fa;
            padding: 12px;
            text-align: left;
            font-weight: 600;
            color: #333;
            border-bottom: 2px solid #dee2e6;
        }
        td {
            padding: 12px;
            border-bottom: 1px solid #e9ecef;
            color: #495057;
        }
        tr:hover {
            background: #f8f9fa;
        }
        .actions {
            display: flex;
            gap: 8px;
        }
        .no-data {
            text-align: center;
            padding: 40px;
            color: #999;
            font-style: italic;
        }
        .role-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
        }
        .role-menteri {
            background: #e3f2fd;
            color: #1976d2;
        }
        .role-kepala {
            background: #f3e5f5;
            color: #7b1fa2;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div>
                <h2>Daftar Program Kerja BEM</h2>
                <p style="font-size: 13px; margin-top: 5px; opacity: 0.9;">
                    Sistem Manajemen Program Kerja
                </p>
            </div>
            <div class="user-info">
                <div class="user-badge">
                    <div style="font-weight: 600;"><?= htmlspecialchars($currentUser['nama']) ?></div>
                    <div style="font-size: 11px; opacity: 0.8;">
                        <?= htmlspecialchars($currentUser['nim']) ?> | 
                        <?= $currentUser['role'] === 'menteri' ? 'Menteri' : 'Kepala Departemen' ?>
                    </div>
                </div>
                <?php if ($isKepalaDept): ?>
                    <a href="admin.php" class="btn btn-logout" style="background: rgba(255,255,255,0.15);">Admin</a>
                <?php endif; ?>
                <a href="logout.php" class="btn btn-logout">Logout</a>
            </div>
        </div>

        <div class="content">
            <?php if ($msg === 'inserted'): ?>
                <div class="alert alert-success">✓ Data berhasil ditambahkan!</div>
            <?php elseif ($msg === 'updated'): ?>
                <div class="alert alert-success">✓ Data berhasil diupdate!</div>
            <?php elseif ($msg === 'deleted'): ?>
                <div class="alert alert-success">✓ Data berhasil dihapus!</div>
            <?php elseif ($msg === 'forbidden'): ?>
                <div class="alert alert-danger">⚠ Akses ditolak! Hanya Kepala Departemen yang dapat melakukan aksi ini.</div>
            <?php endif; ?>

            <div class="toolbar">
                <div>
                    <?php if ($isKepalaDept): ?>
                        <span class="role-badge role-kepala">AKSES PENUH (CRUD)</span>
                    <?php else: ?>
                        <span class="role-badge role-menteri">HANYA LIHAT (READ ONLY)</span>
                    <?php endif; ?>
                </div>
                <?php if ($isKepalaDept): ?>
                    <a class="btn btn-primary" href="index.php?action=add">+ Tambah Program Kerja</a>
                <?php endif; ?>
            </div>

            <table>
                <thead>
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th style="width: 120px;">Nomor Program</th>
                        <th>Nama Program Kerja</th>
                        <th style="width: 250px;">Surat Keterangan</th>
                        <?php if ($isKepalaDept): ?>
                            <th style="width: 150px;">Aksi</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($proker)): ?>
                        <?php $no = 1; foreach ($proker as $row): ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= htmlspecialchars($row['nomorProgram']); ?></td>
                                <td><strong><?= htmlspecialchars($row['namaProgram']); ?></strong></td>
                                <td><?= nl2br(htmlspecialchars($row['suratKeterangan'])); ?></td>
                                <?php if ($isKepalaDept): ?>
                                    <td class="actions">
                                        <a href="index.php?action=edit&nomorProgram=<?= $row['nomorProgram'] ?>" 
                                            class="btn btn-edit">Edit</a>
                                        <a href="index.php?action=delete&nomorProgram=<?= $row['nomorProgram'] ?>" 
                                            class="btn btn-danger">Hapus</a>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="<?= $isKepalaDept ? '5' : '4' ?>" class="no-data">
                                Tidak ada data program kerja
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>