<!DOCTYPE html>
<html>
<head>
    <title>Delete File</title>
    <style>
        /* CSS tetap sama seperti milik Anda */
        body { font-family: Arial, sans-serif; background-color: #f1f1f1; }
        .container { max-width: 400px; margin: 0 auto; padding: 20px; background-color: #ffffff; border-radius: 5px; box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1); }
        h1 { text-align: center; margin-bottom: 20px; }
        label { font-weight: bold; }
        input[type="password"] { width: 100%; padding: 10px; margin-bottom: 20px; border: 1px solid #ccc; border-radius: 4px; }
        button[type="submit"] { width: 100%; padding: 10px; background-color: #4CAF50; color: #ffffff; border: none; border-radius: 4px; cursor: pointer; }
        button[type="submit"]:hover { background-color: #45a049; }
    </style>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
</head>
<body>
    <div class="container">
        <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Memastikan file .password ada
            if (!file_exists(".password")) {
                die("<div class='alert alert-danger'>Kesalahan Sistem: File sandi tidak ditemukan!</div>");
            }
            
            // Membaca password dari file (trim untuk membuang spasi tak terlihat)
            $expectedPassword = trim(file_get_contents(".password"));
            $enteredPassword = $_POST['password'];

            if ($enteredPassword === $expectedPassword) {
                $file = "save.json";
                $tujuan = "catatan-lama.json";
                
                if (file_exists($file)) {
                    copy($file, $tujuan);
                    unlink($file);
                    echo "<div class='alert alert-success' role='alert'>Berhasil dihapus! Backup disimpan di catatan-lama.</div>";
                } else {
                    echo "<div class='alert alert-warning' role='alert'>Catatan sudah kosong.</div>";
                }
                echo "<meta http-equiv='refresh' content='2;url=pokeb.php'>";
            } else {
                echo "<div class='alert alert-danger' role='alert'>Password salah!, File belum dihapus</div>";
                echo "<meta http-equiv='refresh' content='2;url=hapus.php'>";
            }
        } else {
        ?>
        <h1>Masukkan Password untuk menghapus file</h1>
        <form method="POST" action="hapus.php">
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" name="password" id="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary">Konfirmasi</button>
        </form>
        <div style="text-align: center; margin-top: 15px;">
            <a href="pokeb.php" class="btn btn-secondary btn-sm">Kembali</a>
        </div>
        <?php } ?>
    </div>
</body>
</html>
