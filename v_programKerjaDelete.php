<?php
// v_programKerjaDelete.php
require_once "Auth.php";
$currentUser = Auth::getUser();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Hapus Program Kerja</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #d4deedff;
            padding: 40px 20px;
        }
        .delete-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            padding: 40px;
            max-width: 800px;
            margin: 0 auto;
        }
        h2 {
            color: #000000;
            font-size: 28px;
            margin-bottom: 30px;
            border-bottom: 2px solid #45559cff;
            padding-bottom: 15px;
        }
        .confirmation-box {
            border: 2px solid #ffebee;
            padding: 25px;
            background: #d4deedff;
            border-radius: 8px;
            margin-bottom: 25px;
        }
        .confirmation-box h3 {
            color: #45559cff;
            margin-bottom: 15px;
            font-size: 18px;
            font-weight: 600;
        }
        .confirmation-box p {
            color: #000000;
            margin-bottom: 20px;
            line-height: 1.5;
        }
        .data-item {
            margin: 12px 0;
            padding: 12px;
            background: white;
            border-radius: 5px;
            border: 1px solid #e0e0e0;
        }
        .data-item strong {
            color: #333;
            display: inline-block;
            width: 150px;
            font-weight: 600;
        }
        .button-group {
            display: flex;
            gap: 10px;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e0e0e0;
        }
        .btn-delete {
            flex: 1;
            padding: 12px;
            background: #45559cff;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s;
        }
        .btn-delete:hover {
            background: #45559cff;
            transform: translateY(-2px);
        }
        .btn-cancel {
            flex: 1;
            padding: 12px;
            background: white;
            color: #45559cff;
            border: 2px solid #45559cff;
            border-radius: 5px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            transition: all 0.2s;
        }
        .btn-cancel:hover {
            background: #45559cff;
            color: white;
            transform: translateY(-2px);
        }
        .error-message {
            text-align: center;
            padding: 40px;
            color: #999;
        }
        .error-message p {
            margin-bottom: 20px;
            font-size: 16px;
        }
    </style>
</head>
<body>
    <div class="delete-container">
        <h2>Hapus Program Kerja</h2>

        <?php if (isset($deleteData) && !empty($deleteData)): ?>
            <div class="confirmation-box">
                <h3>Konfirmasi Penghapusan</h3>
                <p>
                    Apakah Anda yakin ingin menghapus program kerja berikut? 
                    Tindakan ini tidak dapat dibatalkan.
                </p>
                
                <div class="data-item">
                    <strong>Nomor Program:</strong> 
                    <?= htmlspecialchars($deleteData['nomorProgram']) ?>
                </div>
                <div class="data-item">
                    <strong>Nama Program:</strong> 
                    <?= htmlspecialchars($deleteData['namaProgram']) ?>
                </div>
                <div class="data-item">
                    <strong>Surat Keterangan:</strong> 
                    <?= nl2br(htmlspecialchars($deleteData['suratKeterangan'])) ?>
                </div>
            </div>

            <div class="button-group">
                <form method="post" action="index.php?action=confirm_delete" style="flex: 1;">
                    <input type="hidden" name="nomorProgram" 
                        value="<?= htmlspecialchars($deleteData['nomorProgram']) ?>">
                    <button type="submit" class="btn-delete">Ya, Hapus Data</button>
                </form>
                <a href="index.php" class="btn-cancel">Batal</a>
            </div>
        <?php else: ?>
            <div class="error-message">
                <p>Data program kerja tidak ditemukan.</p>
                <a href="index.php" class="btn-cancel">Kembali ke Daftar</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>