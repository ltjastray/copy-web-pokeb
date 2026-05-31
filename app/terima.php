<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'] ?? 'No Title';
    $content = $_POST['content'] ?? '';

    if (!empty(trim($content))) {
        $file = 'save.json';
        $current_data = [];

        // Baca data JSON lama jika file sudah ada
        if (file_exists($file)) {
            $json_data = file_get_contents($file);
            $decoded = json_decode($json_data, true);
            if (is_array($decoded)) {
                $current_data = $decoded;
            }
        }
        
        // Tambahkan data baru ke dalam array
        $current_data[] = [
            'tanggal' => date('Y-m-d H:i:s'),
            'title'   => $title,
            'content' => $content
        ];
        
        // Simpan kembali dalam format JSON yang rapi (Pretty Print)
        // JSON_UNESCAPED_SLASHES memastikan link seperti https://... tidak rusak menjadi https:\/\/...
        file_put_contents($file, json_encode($current_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
    }
}
header("Location: pokeb.php");
exit;
?>