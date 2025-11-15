<?php
    require_once "Auth.php";
    require_once "m_user.php";

    Auth::requireKepalaDepartemen();

    $userModel = new m_user();
    $users = $userModel->getAll();
    $currentUser = Auth::getUser();
    $msg = $_GET['msg'] ?? '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $action = $_POST['action'] ?? '';
        
        if ($action === 'add') {
            $username = trim($_POST['username'] ?? '');
            $password = trim($_POST['password'] ?? '');
            $nama = trim($_POST['nama'] ?? '');
            $nim = trim($_POST['nim'] ?? '');
            $angkatan = trim($_POST['angkatan'] ?? '');
            $role = trim($_POST['role'] ?? '');
            $departemen = trim($_POST['departemen'] ?? '');
            
            if ($userModel->insert($username, $password, $nama, $nim, $angkatan, $role, $departemen)) {
                header("Location: admin.php?msg=added");
                exit;
            }
        } elseif ($action === 'delete') {
            $id = (int)$_POST['id'];
            if ($userModel->delete($id)) {
                header("Location: admin.php?msg=deleted");
                exit;
            }
        }
    }
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="utf-8">
        <title>Administrasi User - BEM</title>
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
            }
            .header {
                background: #45559cff;
                color: white;
                padding: 25px 30px;
                border-radius: 10px;
                margin-bottom: 20px;
                display: flex;
                justify-content: space-between;
                align-items: center;
            }
            .header h2 {
                font-size: 24px;
            }
            .card {
                background: white;
                border-radius: 10px;
                box-shadow: 0 2px 10px rgba(0,0,0,0.1);
                padding: 30px;
                margin-bottom: 20px;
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
            .btn-secondary {
                background: #e0e0e0;
                color: #000000;
            }
            .btn-secondary:hover {
                background: #bdbdbd;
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
            .form-group {
                margin-bottom: 15px;
            }
            .form-group label {
                display: block;
                margin-bottom: 5px;
                font-weight: 600;
                color: #333;
            }
            .form-group input, .form-group select {
                width: 100%;
                padding: 10px;
                border: 2px solid #e0e0e0;
                border-radius: 5px;
                font-size: 14px;
            }
            .form-group input:focus, .form-group select:focus {
                outline: none;
                border-color: #45559cff;
            }
            .modal {
                display: none;
                position: fixed;
                z-index: 1000;
                left: 0;
                top: 0;
                width: 100%;
                height: 100%;
                background: rgba(0,0,0,0.5);
            }
            .modal-content {
                background: white;
                margin: 50px auto;
                padding: 30px;
                border-radius: 10px;
                width: 90%;
                max-width: 500px;
            }
            .modal-header {
                margin-bottom: 20px;
            }
            .modal-header h3 {
                color: #333;
            }
            .close {
                float: right;
                font-size: 28px;
                font-weight: bold;
                cursor: pointer;
                color: #999;
            }
            .close:hover {
                color: #333;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="header">
                <div>
                    <h2>Administrasi User</h2>
                    <p style="font-size: 13px; margin-top: 5px; opacity: 0.9;">
                        Kelola user dan hak akses sistem
                    </p>
                </div>
                <div>
                    <a href="index.php" class="btn btn-secondary">← Kembali</a>
                </div>
            </div>

            <div class="card">
                <?php if ($msg === 'added'): ?>
                    <div class="alert alert-success">✓ User berhasil ditambahkan!</div>
                <?php elseif ($msg === 'deleted'): ?>
                    <div class="alert alert-success">✓ User berhasil dihapus!</div>
                <?php endif; ?>

                <div style="margin-bottom: 20px;">
                    <button onclick="document.getElementById('addModal').style.display='block'" 
                            class="btn btn-primary">+ Tambah User</button>
                </div>

                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Username</th>
                            <th>Nama</th>
                            <th>NIM</th>
                            <th>Angkatan</th>
                            <th>Role</th>
                            <th>Departemen</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($users as $user): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= htmlspecialchars($user['username']) ?></td>
                                <td><?= htmlspecialchars($user['nama']) ?></td>
                                <td><?= htmlspecialchars($user['nim']) ?></td>
                                <td><?= htmlspecialchars($user['angkatan']) ?></td>
                                <td>
                                    <span class="role-badge <?= $user['role'] === 'menteri' ? 'role-menteri' : 'role-kepala' ?>">
                                        <?= $user['role'] === 'menteri' ? 'Menteri' : 'Kepala Dept' ?>
                                    </span>
                                </td>
                                <td><?= htmlspecialchars($user['departemen'] ?? '-') ?></td>
                                <td>
                                    <?php if ($user['id'] !== $currentUser['id']): ?>
                                        <form method="POST" style="display: inline;" 
                                            onsubmit="return confirm('Yakin ingin menghapus user ini?')">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?= $user['id'] ?>">
                                            <button type="submit" class="btn btn-danger">Hapus</button>
                                        </form>
                                    <?php else: ?>
                                        <span style="color: #999; font-size: 12px;">Anda</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div id="addModal" class="modal">
            <div class="modal-content">
                <div class="modal-header">
                    <span class="close" onclick="document.getElementById('addModal').style.display='none'">&times;</span>
                    <h3>Tambah User Baru</h3>
                </div>
                <form method="POST">
                    <input type="hidden" name="action" value="add">
                    
                    <div class="form-group">
                        <label>Username *</label>
                        <input type="text" name="username" required>
                    </div>

                    <div class="form-group">
                        <label>Password *</label>
                        <input type="password" name="password" required>
                    </div>

                    <div class="form-group">
                        <label>Nama Lengkap *</label>
                        <input type="text" name="nama" required>
                    </div>

                    <div class="form-group">
                        <label>NIM *</label>
                        <input type="text" name="nim" required>
                    </div>

                    <div class="form-group">
                        <label>Angkatan *</label>
                        <input type="number" name="angkatan" min="2000" max="2100" required>
                    </div>

                    <div class="form-group">
                        <label>Role *</label>
                        <select name="role" required>
                            <option value="">-- Pilih Role --</option>
                            <option value="menteri">Menteri</option>
                            <option value="kepala_departemen">Kepala Departemen</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Departemen</label>
                        <input type="text" name="departemen">
                    </div>

                    <div style="margin-top: 20px;">
                        <button type="submit" class="btn btn-primary">Simpan</button>
                        <button type="button" class="btn btn-secondary" 
                                onclick="document.getElementById('addModal').style.display='none'">Batal</button>
                    </div>
                </form>
            </div>
        </div>

        <script>
            window.onclick = function(event) {
                const modal = document.getElementById('addModal');
                if (event.target == modal) {
                    modal.style.display = "none";
                }
            }
        </script>
    </body>
    </html>
?>