<?php 
session_start();

if(file_exists("save.json")){
    
    // 1. JIKA DIAKSES VIA /save.json-raw (mode=raw)
    if (isset($_GET['mode']) && $_GET['mode'] === 'raw') {
        // Beritahu browser bahwa ini adalah output JSON
        header('Content-Type: application/json; charset=utf-8');
        readfile("save.json"); 
        exit; 
    }

    // 2. VERIFIKASI PASSWORD
    if (!file_exists(".password")) {
        die("<div style='color:red; text-align:center; margin-top:50px;'>Kesalahan Sistem: File sandi pengaman tidak ditemukan!</div>");
    }
    $expectedPassword = trim(file_get_contents(".password"));

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['open_password'])) {
        $enteredPassword = $_POST['open_password'];
        if ($enteredPassword === $expectedPassword) {
            $_SESSION['notebook_verified'] = true;
        } else {
            $error_message = "Password salah! Akses ditolak.";
        }
    }

    // FORM LOGIN (Jika belum login)
    if (!isset($_SESSION['notebook_verified']) || $_SESSION['notebook_verified'] !== true) {
        ?>
        <!DOCTYPE html>
        <html>
        <head>
            <title>Authentication Required</title>
            <meta name="viewport" content="width=device-width, initial-scale=1">
            <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
            <style>
                body { font-family: Arial, sans-serif; background-color: #f1f1f1; }
                .container { max-width: 400px; margin: 100px auto 0; padding: 20px; background-color: #ffffff; border-radius: 5px; box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1); }
                h1 { text-align: center; margin-bottom: 20px; font-size: 22px; color: #333; }
            </style>
        </head>
        <body>
            <div class="container">
                <h1>Akses Terkunci</h1>
                <?php if (isset($error_message)): ?>
                    <div class="alert alert-danger"><?php echo $error_message; ?></div>
                <?php endif; ?>
                <form method="POST" action="open.php">
                    <div class="form-group">
                        <label for="open_password">Password:</label>
                        <input type="password" name="open_password" id="open_password" class="form-control" required autofocus>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Buka JSON</button>
                </form>
                <div class="text-center mt-3"><a href="pokeb.php" class="btn btn-secondary btn-sm">Kembali</a></div>
            </div>
        </body>
        </html>
        <?php
        exit; 
    }

    // 3. TAMPILKAN ISI JIKA PASSWORD SUDAH BENAR
    $json_content = file_get_contents("save.json");
    $data = json_decode($json_content, true);
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <title>Notebook JSON</title>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
        <style>
            body { padding: 20px; background: #f5fffa; }
            .notebook-container { background: #fff; padding: 20px; border-radius: 5px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
            .catatan-item { background: #f0f8ff; padding: 15px; border-radius: 4px; border: 1px solid #ccc; margin-bottom: 15px; }
            .copy-btn { font-size: 12px; padding: 3px 10px; }
        </style>
    </head>
    <body>
        <div class="container notebook-container">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2>Data JSON Tersimpan</h2>
                <a href="pokeb.php" class="btn btn-secondary btn-sm">Kembali ke Form</a>
            </div>
            
            <?php if (!empty($data) && is_array($data)): ?>
                <?php foreach(array_reverse($data) as $index => $item): // Dibalik agar yang terbaru di atas ?>
                    <div class="catatan-item">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <small class="text-muted"><?php echo htmlspecialchars($item['tanggal'] ?? ''); ?></small>
                                <h5 class="mb-0 mt-1"><?php echo htmlspecialchars($item['title'] ?? ''); ?></h5>
                            </div>
                            <button class="btn btn-outline-primary copy-btn" onclick="copyText(this, 'content-<?php echo $index; ?>')">
                                Copy
                            </button>
                        </div>
                        <pre id="content-<?php echo $index; ?>" style="white-space: pre-wrap; word-wrap: break-word; margin: 0; font-family: inherit;"><?php echo htmlspecialchars($item['content'] ?? ''); ?></pre>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="alert alert-info">Belum ada data JSON atau format tidak dikenali.</div>
            <?php endif; ?>
            
            <hr>
            
            <button class="btn btn-dark btn-block mb-3" onclick="toggleJson()">Lihat/Sembunyikan Format JSON Murni</button>
            
            <div id="jsonRawBlock" style="display: none;">
                <pre style="background: #282c34; color: #abb2bf; padding: 15px; border-radius: 5px; font-size: 13px;"><?php echo htmlspecialchars($json_content); ?></pre>
            </div>
        </div>

        <script>
            // Fungsi untuk menampilkan/menyembunyikan blok JSON
            function toggleJson() {
                var jsonBlock = document.getElementById("jsonRawBlock");
                if (jsonBlock.style.display === "none") {
                    jsonBlock.style.display = "block";
                } else {
                    jsonBlock.style.display = "none";
                }
            }

            // Fungsi untuk meng-copy teks ke clipboard
            function copyText(buttonElement, elementId) {
                // Mengambil teks asli dari dalam elemen <pre>
                var textToCopy = document.getElementById(elementId).innerText;
                
                // Menyalin ke clipboard menggunakan API navigator bawaan browser
                navigator.clipboard.writeText(textToCopy).then(function() {
                    // Animasi sukses pada tombol
                    var originalText = buttonElement.innerHTML;
                    buttonElement.innerHTML = "Copied!";
                    buttonElement.classList.replace("btn-outline-primary", "btn-success");
                    
                    // Kembalikan tombol seperti semula setelah 2 detik
                    setTimeout(function() {
                        buttonElement.innerHTML = originalText;
                        buttonElement.classList.replace("btn-success", "btn-outline-primary");
                    }, 2000);
                }).catch(function(err) {
                    alert('Gagal menyalin teks: ', err);
                });
            }
        </script>
    </body>
    </html>
    <?php
    
} else {
    echo "<script>alert('Error: file save.json tidak ditemukan!');document.location='pokeb.php'</script>";
}
?>
