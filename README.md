# Sistem Status Peminjaman Perpustakaan 📚
Proyek ini adalah implementasi sistem perpustakaan sederhana menggunakan **PHP** murni untuk menampilkan status peminjaman anggota perpustakaan. Antarmuka pengguna (UI) dibangun menggunakan **Bootstrap 5** dan **Bootstrap Icons** agar tampil rapi dan responsif.

## Deskripsi Tugas
Script `status_peminjaman.php` ini mengevaluasi data mentah seorang anggota perpustakaan dan menerapkan logika bisnis perpustakaan untuk menentukan apakah anggota tersebut diizinkan meminjam buku lagi, berapa denda yang harus dibayar jika terlambat, serta level keanggotaannya.

## Fitur & Logika Pemrograman (Business Logic)
Materi utama yang diterapkan pada tugas ini meliputi:

1. **Pengkondisian `IF-ELSEIF-ELSE`**:
   - Menghitung total denda keterlambatan (Rp 1.000/hari/buku) dengan batas denda maksimal Rp 50.000.
   - Mengecek validasi hak akses peminjaman berdasarkan syarat:
     - Tidak boleh ada buku yang terlambat dikembalikan.
     - Batas maksimal peminjaman adalah 3 buku.
2. **Pengkondisian `SWITCH`**:
   - Menentukan level keanggotaan berdasarkan riwayat total peminjaman:
     - **Bronze**: 0 - 5 peminjaman
     - **Silver**: 6 - 15 peminjaman
     - **Gold**: > 15 peminjaman

## Cara Menjalankan
1. Pastikan Anda memiliki web server lokal seperti XAMPP, Laragon, atau MAMP.
2. Letakkan file `status_peminjaman.php` di dalam folder root dokumen server (misal: `htdocs` untuk XAMPP).
3. Buka browser dan akses URL: `http://localhost/nama_folder/status_peminjaman.php`
