<?php
// Inisialisasi Database Lokal
$koneksi = new PDO('sqlite:data_riset.sqlite');
$koneksi->exec("CREATE TABLE IF NOT EXISTS ulasan (id INTEGER PRIMARY KEY, teks_ulasan TEXT)");

// Toggle Keamanan: Ubah ke 'true' untuk mengaktifkan filter
$fitur_aman = true; 

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['pesan'])) {
    $input_user = $_POST['pesan'];
    $query = $koneksi->prepare("INSERT INTO ulasan (teks_ulasan) VALUES (:isi)");
    $query->bindParam(':isi', $input_user);
    $query->execute();
}
$daftar_ulasan = $koneksi->query("SELECT * FROM ulasan ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head><title>Laboratorium XSS</title></head>
<body>
    <h2>Uji Coba Kerentanan Web</h2>
    <form method="POST">
        <textarea name="pesan" placeholder="Masukkan opini atau kode..."></textarea><br>
        <button type="submit">Publikasikan</button>
    </form>
    <hr>
    <?php foreach ($daftar_ulasan as $data): ?>
        <div style="border-bottom: 1px dashed #333; padding: 10px;">
            <?php 
                if ($fitur_aman) {
                    // Teknik Mitigasi: Output Encoding
                    echo htmlspecialchars($data['teks_ulasan'], ENT_QUOTES, 'UTF-8');
                } else {
                    // Kondisi Rentan: Direct Rendering
                    echo $data['teks_ulasan']; 
                }
            ?>
        </div>
    <?php endforeach; ?>
</body>
</html>