<?php
require_once 'functions.php';
require_once 'koneksi.php';

$cari = trim($_GET['cari'] ?? '');
$kategori = $_GET['kategori'] ?? 'semua';
$urut = $_GET['urut'] ?? 'default';

// Validasi: hanya terima nilai yang ada di pilihan form
if (!in_array($kategori, ['semua', 'klasik', 'gurih', 'buah', 'premium'], true)) {
    $kategori = 'semua';
}
if (!in_array($urut, ['default', 'termurah', 'termahal'], true)) {
    $urut = 'default';
}

// Ambil semua produk dari database (buat hitungan total & tabel harga)
$stmtSemua = $pdo->query(
    "SELECT id, nama_produk AS nama, kategori, harga, stok, gambar, deskripsi,
            nama_produk AS alt, '1 porsi' AS isi
     FROM produk"
);
$semuaProduk = $stmtSemua->fetchAll(PDO::FETCH_ASSOC);

// Filter kategori lewat PDO dengan prepared statement
if ($kategori === 'semua') {
    $stmt = $pdo->query(
        "SELECT id, nama_produk AS nama, kategori, harga, stok, gambar, deskripsi,
                nama_produk AS alt, '1 porsi' AS isi
         FROM produk"
    );
    $produkTampil = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    $stmt = $pdo->prepare(
        "SELECT id, nama_produk AS nama, kategori, harga, stok, gambar, deskripsi,
                nama_produk AS alt, '1 porsi' AS isi
         FROM produk WHERE kategori = ?"
    );
    $stmt->execute([$kategori]);
    $produkTampil = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Pencarian nama tetap disaring di PHP dari hasil query di atas
if ($cari !== '') {
    $produkTampil = array_filter($produkTampil, function ($produk) use ($cari) {
        return stripos($produk['nama'], $cari) !== false;
    });
}

if ($urut === 'termurah') {
    usort($produkTampil, fn($a, $b) => $a['harga'] <=> $b['harga']);
} elseif ($urut === 'termahal') {
    usort($produkTampil, fn($a, $b) => $b['harga'] <=> $a['harga']);
}

$judulHalaman = "Katalog";
$halamanAktif = "katalog.php";
include 'includes/header.php';
?>

    <h2 class="text-3xl md:text-4xl font-bold font-serif mb-6">Katalog Produk</h2>

    <section aria-labelledby="judul-produk">
      <h3 id="judul-produk" class="text-xl md:text-2xl font-semibold font-serif mb-4">Daftar Produk</h3>

      <form method="get" action="katalog.php" class="flex flex-wrap gap-4 mb-6">
        <div>
          <label for="cari-produk" class="block font-semibold mb-2">Cari produk</label>
          <input id="cari-produk" name="cari" type="search" value="<?= htmlspecialchars($cari) ?>"
                 placeholder="Ketik nama rasa, misalnya keju"
                 class="w-full sm:w-80 rounded-lg border-2 border-amber-700 px-3 py-2 text-stone-900">
        </div>

        <div>
          <label for="filter-kategori" class="block font-semibold mb-2">Kategori</label>
          <select id="filter-kategori" name="kategori" class="rounded-lg border-2 border-amber-700 px-3 py-2 text-stone-900">
            <option value="semua" <?= $kategori === 'semua' ? 'selected' : '' ?>>Semua kategori</option>
            <option value="klasik" <?= $kategori === 'klasik' ? 'selected' : '' ?>>Klasik</option>
            <option value="gurih" <?= $kategori === 'gurih' ? 'selected' : '' ?>>Gurih</option>
            <option value="buah" <?= $kategori === 'buah' ? 'selected' : '' ?>>Buah</option>
            <option value="premium" <?= $kategori === 'premium' ? 'selected' : '' ?>>Premium</option>
          </select>
        </div>

        <div>
          <label for="sort-harga" class="block font-semibold mb-2">Urutkan harga</label>
          <select id="sort-harga" name="urut" class="rounded-lg border-2 border-amber-700 px-3 py-2 text-stone-900">
            <option value="default" <?= $urut === 'default' ? 'selected' : '' ?>>Default</option>
            <option value="termurah" <?= $urut === 'termurah' ? 'selected' : '' ?>>Termurah dulu</option>
            <option value="termahal" <?= $urut === 'termahal' ? 'selected' : '' ?>>Termahal dulu</option>
          </select>
        </div>

        <div class="flex items-end gap-2">
          <button type="submit" style="color:#fff !important;-webkit-text-fill-color:#fff !important" class="rounded-lg bg-amber-900 px-5 py-2.5 font-bold text-white hover:bg-amber-500 hover:text-amber-950 transition duration-200">Terapkan</button>
          <a href="katalog.php" class="rounded-lg border-2 border-amber-900 px-5 py-2 font-bold text-amber-900 no-underline hover:bg-amber-900 hover:text-white transition duration-200 dark:border-amber-200 dark:text-amber-200">Reset</a>
        </div>
      </form>

      <p class="mb-4" aria-live="polite">Menampilkan <?= count($produkTampil) ?> dari <?= count($semuaProduk) ?> produk</p>

      <?php if (empty($produkTampil)): ?>
        <p class="mb-6">Produk tidak ditemukan. Coba kata kunci atau kategori lain.</p>
      <?php else: ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
          <?php foreach ($produkTampil as $produk): ?>
            <article class="bg-white dark:bg-stone-800 rounded-xl shadow-md p-5 hover:-translate-y-1 hover:shadow-xl transition duration-300">
              <img src="<?= htmlspecialchars($produk['gambar']) ?>" alt="<?= htmlspecialchars($produk['alt']) ?>" class="w-full h-48 object-cover rounded-lg mb-3" loading="lazy">
              <h4 class="text-lg font-semibold font-serif mb-2"><?= htmlspecialchars($produk['nama']) ?></h4>
              <p class="mb-2"><?= htmlspecialchars($produk['deskripsi']) ?></p>
              <p class="font-bold mb-3"><?= formatRupiah($produk['harga']) ?></p>
              <p><a href="detail-produk.php?produk=<?= urlencode($produk['id']) ?>" class="font-semibold">Lihat detail</a></p>
            </article>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </section>

    <section aria-labelledby="judul-harga">
      <h3 id="judul-harga" class="text-xl md:text-2xl font-semibold font-serif mb-4">Daftar Harga</h3>
      <div class="overflow-x-auto rounded-xl shadow-md">
        <table class="w-full">
          <caption>Harga produk <?= htmlspecialchars($namaToko) ?></caption>
          <thead>
            <tr>
              <th scope="col">Produk</th>
              <th scope="col">Isi per Porsi</th>
              <th scope="col">Harga</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($semuaProduk as $produk): ?>
              <tr>
                <th scope="row"><?= htmlspecialchars($produk['nama']) ?></th>
                <td><?= htmlspecialchars($produk['isi']) ?></td>
                <td><?= formatRupiah($produk['harga']) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </section>

    <section aria-labelledby="judul-cta" class="rounded-xl bg-amber-200 dark:bg-stone-800 shadow-lg p-6 md:p-8 text-center">
      <h2 id="judul-cta" class="text-2xl md:text-3xl font-bold font-serif mb-4">Sudah ingin mencoba?</h2>
      <p class="mb-5 mx-auto text-center">Pilih rasa favoritmu dan pesan sekarang, dibuat segar untukmu.</p>
      <div class="flex flex-wrap justify-center gap-3">
        <a href="tentang.php" class="btn inline-block rounded-lg bg-amber-900 px-5 py-2.5 font-bold text-white no-underline hover:bg-amber-500 hover:text-amber-950 transition duration-200">Kenali Kami</a>
        <a href="kontak.php" class="btn inline-block rounded-lg border-2 border-amber-900 px-5 py-2 font-bold text-amber-900 no-underline hover:bg-amber-900 hover:text-white transition duration-200 dark:border-amber-200 dark:text-amber-200">Pesan Sekarang</a>
      </div>
    </section>

<?php include 'includes/footer.php'; ?>