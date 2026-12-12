# Piscok Lumer - Website Multi-Halaman

Website UMKM Piscok Lumer untuk tugas Minggu 5: Website Multi-Halaman Lengkap dengan Pola Desain Modern.

## 1. Daftar Halaman (5 Halaman Lengkap)

| No | Halaman | File |
| :--- | :--- | :--- |
| 1 | Beranda | `index.html` |
| 2 | Katalog | `katalog.html` |
| 3 | Detail Produk | `detail-produk.html` |
| 4 | Tentang Kami | `tentang.html` |
| 5 | Kontak | `kontak.html` |

Navigasi (nav) dan footer sama di semua halaman.

## 2. Pola Desain Modern yang Diterapkan

1. **Badge:** Label "Terlaris", "Favorit", dan "Baru" pada kartu produk di Beranda, Katalog, dan Detail Produk.
2. **Tabel Harga (pricing):** Daftar Harga di `katalog.html` (Rp10.000 - Rp15.000 per 5 pcs).
3. **CTA (Call To Action):** Section "Sudah ingin mencoba?" dengan tombol "Lihat Katalog" / "Kenali Kami" dan "Pesan Sekarang" di Beranda, Katalog, dan Tentang.
4. **Mode Gelap:** Tombol "Mode gelap / Mode terang" di semua halaman. Pilihan tema tersimpan dengan `localStorage` sehingga tidak kembali ke terang saat pindah halaman.

## 3. Hasil Link Audit Manual

Audit dilakukan dengan mengklik satu per satu semua link di browser.

### A. Link Navigasi dan Footer (di semua halaman)
| Link | Tujuan | Status |
| :--- | :--- | :--- |
| Beranda | `index.html` | ✅ Berfungsi |
| Katalog | `katalog.html` | ✅ Berfungsi |
| Detail Produk | `detail-produk.html` | ✅ Berfungsi |
| Tentang | `tentang.html` | ✅ Berfungsi |
| Kontak | `kontak.html` | ✅ Berfungsi |

### B. Link Produk (Beranda dan Katalog ke Detail Produk)
| Link | Tujuan | Status |
| :--- | :--- | :--- |
| Lihat detail - Piscok Coklat Klasik | `detail-produk.html?produk=coklat` | ✅ Berfungsi, data muncul sesuai |
| Lihat detail - Piscok Keju | `detail-produk.html?produk=keju` | ✅ Berfungsi, data muncul sesuai |
| Lihat detail - Piscok Matcha | `detail-produk.html?produk=matcha` | ✅ Berfungsi, data muncul sesuai |
| Lihat detail - Piscok Strawbery | `detail-produk.html?produk=strawbery` | ✅ Berfungsi, data muncul sesuai |
| Lihat detail - Piscok Tiramisu | `detail-produk.html?produk=tiramisu` | ✅ Berfungsi, data muncul sesuai |
| Produk Lainnya (di Detail Produk) | `detail-produk.html?produk=...` | ✅ Berfungsi |

### C. Link CTA, Jejak Halaman, dan Eksternal
| Lokasi | Link | Tujuan | Status |
| :--- | :--- | :--- | :--- |
| Beranda | Kenali kami | `tentang.html` | ✅ Berfungsi |
| Beranda dan Tentang | Lihat Katalog | `katalog.html` | ✅ Berfungsi |
| Katalog | Kenali Kami | `tentang.html` | ✅ Berfungsi |
| Beranda, Katalog, Tentang | Pesan Sekarang | `kontak.html` | ✅ Berfungsi |
| Detail Produk | Beranda dan Katalog (jejak halaman) | `index.html`, `katalog.html` | ✅ Berfungsi |
| Detail Produk | Kembali ke Katalog | `katalog.html` | ✅ Berfungsi |
| Detail Produk | Pesan lewat WhatsApp | `https://wa.me/+62 857-5376-9175` | ✅ Berfungsi |
| Kontak | WhatsApp dan Email | `wa.me/` dan `mailto:` | ✅ Berfungsi |

### D. Gambar
| Gambar | Status |
| :--- | :--- |
| `images/piscok_coklat.jpg` | ✅ Muncul |
| `images/piscok_keju.jpg` | ✅ Muncul |
| `images/piscok_matcha.jpg` | ✅ Muncul |
| `images/piscok_strawberry.jpg` | ✅ Muncul |
| `images/piscok_tiramisu.jpg` | ✅ Muncul |

## 4. Masalah yang Ditemukan dan Diperbaiki

1. **Letak file:** Tiga halaman baru (`detail-produk.html`, `tentang.html`, `kontak.html`) sempat tersimpan di folder yang salah sehingga tidak muncul di proyek. Filenya dipindahkan ke folder `TUGAS_DPW`.
2. **Tombol "Pesan Sekarang":** Tulisannya tidak terbaca karena warnanya bentrok dengan class `.btn` pada `style.css`. Diperbaiki dengan penyesuaian CSS pada `assets/css/tambahan.css`.
3. **Paragraf CTA:** Posisinya miring ke kiri, diperbaiki dengan `mx-auto` agar rata di tengah.
4. **Mode Gelap:** Tombol sempat tidak bisa diklik. Diperbaiki dengan memastikan `assets/js/main.js` terpasang dengan benar, sehingga class `dark` menempel pada `<html>` sesuai konfigurasi Tailwind `darkMode: 'class'`.

## 5. Catatan

- Form Kontak di `kontak.html` masih berupa form tampilan (belum terhubung ke server atau WhatsApp).
- Nomor WhatsApp, email, dan alamat adalah contoh dan perlu diganti dengan data usaha yang sebenarnya.

## 6. Cara Menjalankan

1. Buka folder proyek di VS Code.
2. Klik kanan `index.html`, lalu pilih Open with Live Server, atau buka filenya langsung di browser.
3. Perlu koneksi internet karena Tailwind CSS dimuat lewat CDN.

## 7. Commit

```bash
git add .
git commit -m "Minggu 5: Website multi-halaman lengkap dengan pola desain modern"
```

Hasil `git log --oneline`:

```
cdd3cbc (HEAD -> master) Ubah nama file jadi huruf kecil
0a4cdaa Kembalikan nama file jadi Index.html dan Katalog.html
54e1e2d Minggu 5: Website multi-halaman lengkap dengan pola desain modern
b0f5fc8 Minggu 4: Responsive layout + styling lengkap dengan Tailwind CSS
6cfa6e2 Minggu 2: HTML5 semantic markup, forms, dan accessibility - Beranda & Katalog lengkap
```