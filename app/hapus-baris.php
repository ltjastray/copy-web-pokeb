<!DOCTYPE html>
<html>
<head>
    <title>Hapus Baris JSON</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
    <style>
        body { font-family: Arial, sans-serif; background-color: #f1f1f1; padding-top: 50px; }
        .container { max-width: 450px; margin: 0 auto; padding: 20px; background-color: #ffffff; border-radius: 5px; box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1); }
        h1 { text-align: center; margin-bottom: 20px; font-size: 24px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Hapus Baris Catatan</h1>
        
        <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // 1. Cek keberadaan file password
            if (!file_exists(".password")) {
                die("<div class='alert alert-danger'>Kesalahan: File .password tidak ditemukan!</div>");
            }
            
            $expectedPassword = trim(file_get_contents(".password"));
            $enteredPassword = $_POST['password'] ?? '';
            $targetTitle = trim($_POST['title'] ?? '');

            // 2. Verifikasi Password
            if ($enteredPassword === $expectedPassword) {
                $file = "save.json";
                
                if (file_exists($file)) {
                    // Baca file JSON
                    $json_data = file_get_contents($file);
                    $data = json_decode($json_data, true);

                    if (is_array($data)) {
                        $initial_count = count($data);
                        
                        // 3. Filter data: Hapus blok yang memiliki title sesuai dengan input
                        $data = array_filter($data, function($item) use ($targetTitle) {
                            return isset($item['title']) && $item['title'] !== $targetTitle;
                        });

                        // 4. Reset index array agar saat di-encode tetap menjadi array kotak [], bukan objek {}
                        $data = array_values($data);

                        // Cek apakah ada data yang berhasil dihapus (jumlah array berkurang)
                        if (count($data) < $initial_count) {
                            // Simpan kembali ke save.json
                            file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
                            echo "<div class='alert alert-success'>Baris dengan judul <strong>" . htmlspecialchars($targetTitle) . "</strong> berhasil dihapus!</div>";
                        } else {
                            echo "<div class='alert alert-warning'>Judul <strong>" . htmlspecialchars($targetTitle) . "</strong> tidak ditemukan dalam catatan.</div>";
                        }
                    } else {
                        echo "<div class='alert alert-danger'>Gagal! Format save.json tidak valid atau kosong.</div>";
                    }
                } else {
                    echo "<div class='alert alert-danger'>File save.json belum ada.</div>";
                }
            } else {
                echo "<div class='alert alert-danger'>Password salah! Gagal menghapus.</div>";
            }
            // Auto redirect setelah 3 detik
            echo "<meta http-equiv='refresh' content='3;url=open.php'>";
        } else {
        ?>
        
        <form method="POST" action="hapus-baris.php">
            <div class="form-group">
                <label for="title">Judul (title) yang ingin dihapus:</label>
                <input type="text" name="title" id="title" class="form-control" placeholder="Contoh: eqwd23" required>
            </div>
            <div class="form-group">
                <label for="password">Password (.password):</label>
                <input type="password" name="password" id="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-danger btn-block">Hapus Baris</button>
        </form>
        
        <?php } ?>
        
        <div class="text-center mt-3">
            <a href="open.php" class="btn btn-secondary btn-sm">Kembali ke Daftar JSON</a>
        </div>
    </div>
</body>
</html>
