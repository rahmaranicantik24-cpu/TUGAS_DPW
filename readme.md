# Piscok Lumer - Website Multi-Halaman dan Admin

Website UMKM Piscok Lumer untuk tugas Minggu 10: Array of Objects, Fetch API, dan Katalog Dinamis, melanjutkan Minggu 9: JavaScript Lanjutan - Komponen Interaktif dan Integrasi Proyek, Minggu 7: JavaScript Fundamentals, DOM Manipulation, dan Komponen Interaktif, Minggu 6: Halaman Admin dan Perbaikan Breadcrumb Detail Produk, dan Minggu 5: Website Multi-Halaman Lengkap dengan Pola Desain Modern.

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
| :--- | :--- |
| Beranda | `index.html` | ✅ Berfungsi |
| Katalog | `katalog.html` | ✅ Berfungsi |
| Detail Produk | `detail-produk.html` | ✅ Berfungsi |
| Tentang | `tentang.html` | ✅ Berfungsi |
| Kontak | `kontak.html` | ✅ Berfungsi |

### B. Link Produk (Beranda dan Katalog ke Detail Produk)
| Link | Tujuan | Status |
| :--- | :--- |
| Lihat detail - Piscok Coklat Klasik | `detail-produk.html?produk=coklat` | ✅ Berfungsi, data muncul sesuai |
| Lihat detail - Piscok Keju | `detail-produk.html?produk=keju` | ✅ Berfungsi, data muncul sesuai |
| Lihat detail - Piscok Matcha | `detail-produk.html?produk=matcha` | ✅ Berfungsi, data muncul sesuai |
| Lihat detail - Piscok Strawberry | `detail-produk.html?produk=strawbery` | ✅ Berfungsi, data muncul sesuai |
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
| Detail Produk | Pesan lewat WhatsApp | `https://wa.me/6285753769175` | ✅ Berfungsi |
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
5. **Breadcrumb Detail Produk:** Jejak halaman Beranda > Katalog tampil sebagai kotak coklat besar karena ikut terkena aturan `nav` dan `nav a` (`display: block` dengan padding besar) yang seharusnya hanya untuk menu atas. Diperbaiki dengan aturan khusus `.breadcrumb` dan `.breadcrumb a` (`display: inline`, `padding: 0`, background transparan) pada `assets/css/tambahan.css`, tanpa mengubah menu atas.

## 5. Cara Menjalankan

1. Buka folder proyek di VS Code.
2. Klik kanan `index.html`, lalu pilih Open with Live Server. Wajib lewat server lokal karena katalog mengambil data JSON dengan `fetch()`, dibuka langsung lewat `file:///` akan gagal.
3. Perlu koneksi internet karena Tailwind CSS dimuat lewat CDN.
4. Halaman admin dibuka dari `admin/login.html`.

## 6. Commit

Commit Minggu 6:

    git add admin assets/css/tambahan.css readme.md
    git commit -m "Minggu 6: Halaman admin dan perbaikan breadcrumb detail produk"
    git log --oneline -3

Hasil `git log --oneline -3` membuktikan commit Minggu 6 tercatat sebagai commit terbaru (HEAD) dengan hash `37341c0`, di atas commit Minggu 5 `4aab12c`. Bukti gambarnya ada di file `bukti-git-log-minggu6.png`.

Commit Minggu 7:

    git commit -m "Minggu 7: JavaScript fundamentals, DOM manipulation, komponen interaktif"
    git log -1 --oneline

Hasilnya commit Minggu 7 tercatat sebagai commit terbaru (HEAD) dengan hash `3b340e2`. Bukti gambarnya ada di file `bukti-git-log-minggu7.png`.

Catatan: file `minggu ke5.zip`, `minggu6.zip`, dan screenshot lama tidak ikut di-commit.

## 7. Halaman Admin
Folder `admin` berisi 5 halaman:
- `admin/login.html` - Login admin, email dan password dapat diisi apa saja karena masih statis
- `admin/dashboard.html` - Ringkasan Total Produk 5, Produk Aktif 4, Produk Nonaktif 1
- `admin/produk.html` - Tabel kelola produk dengan badge status dan tombol Lihat, Edit, Hapus
- `admin/tambah-produk.html` - Form tambah produk
- `admin/edit-produk.html` - Form edit produk yang sudah terisi data

Catatan admin:
- Piscok Tiramisu berstatus Nonaktif (badge abu-abu) karena stok bahan sementara habis. Empat produk lain berstatus Aktif (badge hijau).
- Form tambah dan edit masih statis (HTML saja, belum terhubung database), sehingga data yang disimpan belum menambah tabel secara permanen.
- Tombol Hapus menampilkan pop-up konfirmasi. Form kosong ditolak oleh validasi required.
- Link audit admin manual: Login ke Dashboard, sidebar Produk dan Tambah Produk, Edit, Batal, Lihat ke detail pembeli, Hapus, Simpan, Lihat Website, Keluar, dan Kembali ke Beranda, semua berfungsi.

## 8. Minggu 7: JavaScript

1. **Menghubungkan `main.js` ke seluruh halaman:** File `assets/js/main.js` terhubung ke 10 halaman, yaitu 5 halaman utama dan 5 halaman admin. Halaman utama memakai path `assets/js/main.js`, sedangkan halaman di folder `admin` memakai path `../assets/js/main.js` karena letaknya satu folder lebih dalam.
2. **Modal konfirmasi hapus:** Pada `admin/produk.html`, tombol Hapus menampilkan modal konfirmasi sebelum produk dihapus, sehingga tidak terhapus karena salah klik.
3. **Accordion FAQ:** Pada `kontak.html` terdapat accordion FAQ berisi 4 pertanyaan yang dapat dibuka dan ditutup dengan klik.
4. **Review menyeluruh:** Seluruh 10 halaman dicek ulang satu per satu di browser, termasuk navigasi, mode gelap, modal, dan accordion. Semua berfungsi.

## 9. Minggu 9: JavaScript Lanjutan - Komponen Interaktif & Integrasi Proyek

1. **Komponen interaktif terintegrasi di 10 halaman:** Modal konfirmasi hapus (`admin/produk.html`), tab info produk (`detail-produk.html`), accordion FAQ eksklusif (`kontak.html`, hanya satu jawaban terbuka dalam satu waktu), menu hamburger untuk tampilan HP, dan mode gelap yang tersimpan di `localStorage`, semuanya berfungsi konsisten di 5 halaman publik dan 5 halaman admin.
2. **Refactor function reusable:** Kode mode gelap yang sebelumnya ditulis berulang untuk memperbarui teks tombol "Mode gelap / Mode terang" di dua tempat kini dijadikan satu function `perbaruiTeksGelap()` di `assets/js/main.js`, lalu dipanggil saat halaman dimuat dan saat tombol diklik. Function reusable lain yang sudah ada: `tutupModalHapus()`, `initTab()`, `initValidasiForm()`, `initPencarianProduk()`, dan `initDetailProduk()`.
3. **Audit Console:** Seluruh 10 halaman dibuka satu per satu dan dicek lewat DevTools Console (F12). Hasilnya semua halaman bebas error.
4. **Commit Minggu 9:**

    git add .
    git commit -m "Minggu 9: JavaScript lanjutan - komponen interaktif dan integrasi proyek"

    Commit tercatat sebagai HEAD dengan hash `3cd6b1b`. Bukti gambarnya ada di file `bukti-git-log-minggu9.jpeg`.

## 10. Minggu 10: Array of Objects, Fetch API, dan Katalog Dinamis

1. **Data produk dipisah ke file JSON:** Data 5 produk yang sebelumnya ditulis sebagai HTML manual di `katalog.html` kini disimpan sebagai array of objects di `assets/data/produk.json`. Setiap produk memiliki `id`, `nama`, `kategori`, `harga`, `gambar`, `alt`, `deskripsi`, dan `label`.
2. **Render list otomatis:** Function `renderProduk(daftar)` di `assets/js/main.js` membangun kartu produk secara otomatis dengan `map()` dan `join()`, sehingga menambah produk cukup dengan menambah data di file JSON tanpa copy-paste HTML.
3. **Search real-time:** Kolom pencarian menyaring produk saat pengguna mengetik, menggunakan `filter()`, `includes()`, dan `toLowerCase()` di kedua sisi perbandingan agar pencarian tidak sensitif huruf besar/kecil.
4. **Filter kategori:** Dropdown kategori (Klasik, Gurih, Premium, Buah) menyaring produk berdasarkan field `kategori`, memakai ulang function `renderProduk` yang sama.
5. **Sort harga:** Produk dapat diurutkan dari termurah atau termahal dengan `sort()`. Array disalin dulu dengan spread operator `[...hasil]` agar urutan data asli tidak ikut berubah (mutasi).
6. **Fetch API dengan async/await:** Data diambil dari file JSON menggunakan `fetch()` di dalam function `async initKatalogDinamis()`, dilengkapi `try...catch` dan pesan error yang jelas apabila data gagal dimuat. Hasil pencarian kosong juga menampilkan pesan "Produk tidak ditemukan, coba kata lain."
7. **Review menyeluruh:** Fitur search, filter, dan sort diuji satu per satu di browser. Search "keju" menampilkan 1 produk, filter Premium menampilkan Piscok Matcha dan Piscok Tiramisu, dan sort termurah menempatkan Piscok Coklat Klasik (Rp10.000) di posisi teratas. Semua berfungsi.
8. **Commit Minggu 10:**

    git add katalog.html assets/js/main.js assets/data/produk.json readme.md
    git commit -m "Minggu 10: Katalog dinamis dari JSON dengan search, filter, dan sort harga"
    git log -1 --oneline

    Commit tercatat sebagai HEAD dengan hash `6c54de8`. Bukti gambarnya ada di file `bukti-git-log-minggu10.png`.
    ## 11. Minggu 11: PHP

Halaman publik diubah ke PHP (`index.php`, `katalog.php`, `detail-produk.php`, `tentang.php`, `kontak.php`) dengan header dan footer terpisah di folder `includes`, serta function di `functions.php`.

## 12. Minggu 12: Database

Database `db_piscok_lumer` dengan tabel `produk` berisi 5 produk, diekspor ke file `.sql`.

## 13. Minggu 13: Koneksi PDO

- Koneksi database di `includes/koneksi.php`, data produk diambil lewat `includes/data-produk.php`.
- Kolom `label`, `alt`, dan `isi` ditambahkan ke tabel `produk`.
- Detail produk dinamis dengan `?id=` memakai prepared statement, dan menampilkan "Produk tidak ditemukan" jika ID tidak ada.
- Filter kategori memakai prepared statement.
- Commit: `bdf051f`.

### Cara Menjalankan (versi PHP)

1. Salin folder proyek ke `C:\laragon\www\TUGAS_DPW`.
2. Nyalakan Apache dan MySQL di Laragon.
3. Impor `db_piscok_lumer.sql`.
4. Buka `localhost/TUGAS_DPW/index.php`.