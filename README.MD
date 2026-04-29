# UTS Pemrograman Web: Eksperimen Keamanan Cross-Site Scripting (XSS)

Repositori ini berisi laporan eksperimen dan kode sumber untuk memenuhi tugas UTS mata kuliah Pemrograman Web. Proyek ini mendemonstrasikan identifikasi celah keamanan *Stored XSS* dan implementasi mitigasinya.

---

## 👤 Identitas Mahasiswa
* **Nama**: Muhammad Aziz Tri Ramadhan

* **NIM**: 312410380

* **Kelas**: I1241C

* **Kampus**: Universitas Pelita Bangsa

* **Dosen Pengampu**: Agung Nugroho, S.Kom., M.Kom., S.Kom., M. Kom

* **MATA_KULIAH**: I1241C

---

## 📄 Artikel Ilmiah: Analisis Celah Keamanan Stored XSS

### 1. Pendahuluan
Interaksi pengguna melalui form web sangat krusial, namun jika tidak ditangani dengan benar, dapat membuka celah keamanan serius seperti *Cross-Site Scripting* (XSS). Artikel ini bertujuan menguji kerentanan XSS pada sistem komentar sederhana dan menganalisis metode mitigasi yang efektif.

### 2. Konsep Dasar
*Stored XSS* terjadi ketika skrip berbahaya disimpan secara permanen di database server dan dijalankan setiap kali pengguna lain mengakses halaman tersebut. Hal ini dapat menyebabkan pencurian *session*, *phishing*, hingga manipulasi halaman.

### 3. Metodologi Eksperimen
Eksperimen dilakukan menggunakan PHP dan SQLite dengan skenario sebagai berikut:
* **Eksperimen 1 (Sistem Rentan)**: Menguji input tanpa filter keamanan.
* **Eksperimen 2 (Sistem Aman)**: Menguji input menggunakan fungsi `htmlspecialchars()`.

### 4. Hasil dan Analisis
* **Hasil Rentan**: Payload `<script>alert('...')</script>` tereksekusi oleh browser, membuktikan bahwa input mentah diterima sebagai instruksi program.
* **Hasil Aman**: Karakter khusus diubah menjadi entitas HTML aman, sehingga skrip hanya tampil sebagai teks biasa di layar.

### 5. Kesimpulan
Implementasi *output encoding* melalui `htmlspecialchars()` terbukti efektif menutup celah XSS pada aplikasi web sederhana.

---

## 💻 Panduan Menjalankan Program
1. Simpan file `index.php` di folder `htdocs` (XAMPP).
2. Pastikan ekstensi SQLite aktif di PHP Anda.
3. Akses melalui browser di `http://localhost/[nama_folder]/index.php`.

## 🧪 Cara Pengujian
1. **Uji Rentan**: Set `$fitur_aman = false;` di dalam kode. Kirim payload script. Cek kemunculan alert.
2. **Uji Aman**: Set `$fitur_aman = true;` di dalam kode. Kirim payload script. Cek apakah teks tampil secara aman.

---
© 2026 - Tugas UTS Pemrograman Web - Universitas Pelita Bangsa