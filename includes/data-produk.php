<?php
require_once __DIR__ . '/koneksi.php';

$semuaProduk = $pdo->query(
    "SELECT id, label, nama_produk AS nama, kategori, gambar, alt,
            deskripsi, harga, isi, stok
     FROM produk
     ORDER BY id"
)->fetchAll(PDO::FETCH_ASSOC);