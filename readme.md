# Piscok Lumer - Project Akhir DPW1

Nama: Rani Rahmawati
NIM: 3042026019
Kelas: 1A TI

## Fitur
- Beranda, Katalog, dan Detail Produk dari database
- Tentang dan Kontak (form dengan validasi)
- Login admin (password_verify), session, dan logout
- Tambah, edit, hapus produk (PDO prepared statement)

## Cara Instalasi
1. Salin folder project ke C:\laragon\www\TUGAS_DPW
2. Jalankan Laragon, klik Start All
3. Import database/db_piscok_lumer.sql lewat HeidiSQL
4. Cek pengaturan di includes/koneksi.php
5. Buka http://localhost/TUGAS_DPW/index.php
(Perlu internet karena Tailwind dimuat dari CDN)

## Login Admin
URL: http://localhost/TUGAS_DPW/admin/login.php
Username: admin
Password: (isi password kamu)

## Skema Database: db_piscok_lumer

Tabel admin:
- id (INT, primary key, auto increment)
- username (VARCHAR 50, unik)
- password (VARCHAR 255, hash)

Tabel produk:
- id (primary key)
- nama_produk
- kategori
- harga
- stok
- gambar
- deskripsi
- label
- alt
- isi