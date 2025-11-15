<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Tambah Program Kerja</title>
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
        .tambah-container {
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
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            color: #000000;
            font-weight: 600;
            margin-bottom: 8px;
            font-size: 14px;
        }
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 5px;
            font-size: 14px;
            transition: border-color 0.3s;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #45559cff;
        }
        .form-group textarea {
            resize: vertical;
            min-height: 120px;
        }
        .button-group {
            display: flex;
            gap: 10px;
            margin-top: 30px;
        }
        .btn-submit {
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
        .btn-submit:hover {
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
    </style>
</head>
<body>
    <div class="tambah-container">
        <h2>Tambah Program Kerja</h2>
        <form method="post" action="index.php?action=insert">
            <div class="form-group">
                <label for="nomorProgram">Nomor Program</label>
                <input type="text" id="nomorProgram" name="nomorProgram" required>
            </div>

            <div class="form-group">
                <label for="namaProgram">Nama Program Kerja</label>
                <input type="text" id="namaProgram" name="namaProgram" required>
            </div>

            <div class="form-group">
                <label for="suratKeterangan">Surat Keterangan</label>
                <textarea id="suratKeterangan" name="suratKeterangan" rows="4"></textarea>
            </div>

            <div class="button-group">
                <button type="submit" class="btn-submit">Simpan</button>
                <a href="index.php?action=list" class="btn-cancel">Batal</a>
            </div>
        </form>
    </div>
</body>
</html>