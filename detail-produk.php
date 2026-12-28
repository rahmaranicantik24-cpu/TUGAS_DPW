<?php
require_once 'functions.php';
require_once __DIR__ . '/includes/data-produk.php';

if (isset($_GET['id'])) {
    $stmt = $pdo->prepare(
        "SELECT id, label, nama_produk AS nama, kategori, gambar, alt,
                deskripsi, harga, isi, stok
         FROM produk WHERE id = ?"
    );
    $stmt->execute([$_GET['id']]);
    $produk = $stmt->fetch(PDO::FETCH_ASSOC);
} else {
    $produk = $semuaProduk[0] ?? false;
}

$halamanAktif = "detail-produk.php";

if (!$produk) {
    http_response_code(404);
    $judulHalaman = "Produk tidak ditemukan";
    include 'includes/header.php';
    echo '<h2>Produk tidak ditemukan</h2>';
    echo '<p><a href="katalog.php">Kembali ke Katalog</a></p>';
    include 'includes/footer.php';
    exit;
}

$idProduk = $produk['id'];
$pesanWA = urlencode("Halo, saya mau pesan " . $produk['nama']);
$judulHalaman = $produk['nama'];
include 'includes/header.php';
?>

    <nav aria-label="Jejak halaman" class="breadcrumb text-sm mb-4">
      <a href="index.php">Beranda</a> &rsaquo; <a href="katalog.php">Katalog</a> &rsaquo; <span><?= $produk['nama'] ?></span>
    </nav>

    <section aria-labelledby="judul-produk" class="grid grid-cols-1 md:grid-cols-2 gap-8 items-start">
      <img src="<?= $produk['gambar'] ?>" alt="<?= $produk['alt'] ?>" class="w-full rounded-xl shadow-lg object-cover">
      <div>
        <span class="inline-block rounded-full bg-amber-500 px-3 py-1 text-xs font-bold text-amber-950 mb-2"><?= $produk['label'] ?></span>
        <h2 id="judul-produk" class="text-3xl font-bold font-serif mb-3"><?= $produk['nama'] ?></h2>
        <p class="mb-4"><?= $produk['deskripsi'] ?></p>
        <p class="text-2xl font-bold mb-4"><?= formatRupiah($produk['harga']) ?></p>
        <ul class="list-none pl-0 mb-6 space-y-1">
          <li><strong>Isi per porsi:</strong> <?= $produk['isi'] ?></li>
          <li><strong>Ketersediaan:</strong> Dibuat sesuai pesanan</li>
        </ul>
        <div class="flex flex-wrap gap-3">
          <a href="https://wa.me/6285753769175?text=<?= $pesanWA ?>" class="btn inline-block rounded-lg bg-amber-900 px-5 py-2.5 font-bold text-white no-underline hover:bg-amber-500 hover:text-amber-950 transition duration-200">Pesan lewat WhatsApp</a>
          <a href="katalog.php" class="btn inline-block rounded-lg border-2 border-amber-900 px-5 py-2 font-bold text-amber-900 no-underline hover:bg-amber-900 hover:text-white transition duration-200 dark:border-amber-200 dark:text-amber-200">Kembali ke Katalog</a>
        </div>
      </div>
    </section>

    <section aria-labelledby="judul-info-produk" class="mt-12">
      <h3 id="judul-info-produk" class="text-xl md:text-2xl font-semibold font-serif mb-4">Info Produk</h3>
      <div role="tablist" aria-label="Info produk" class="flex flex-wrap gap-2 mb-4">
        <button type="button" role="tab" class="tab-btn aktif" data-tab="panel-deskripsi" aria-selected="true">Deskripsi</button>
        <button type="button" role="tab" class="tab-btn" data-tab="panel-bahan" aria-selected="false">Bahan</button>
        <button type="button" role="tab" class="tab-btn" data-tab="panel-simpan" aria-selected="false">Cara Penyimpanan</button>
      </div>
      <div id="panel-deskripsi" role="tabpanel" class="tab-panel">
        <p>Piscok dibuat segar setiap ada pesanan, digoreng sampai kulitnya renyah dan isiannya lumer.</p>
      </div>
      <div id="panel-bahan" role="tabpanel" class="tab-panel" hidden>
        <p>Pisang pilihan, kulit lumpia, cokelat, dan bahan tambahan sesuai varian rasa.</p>
      </div>
      <div id="panel-simpan" role="tabpanel" class="tab-panel" hidden>
        <p>Paling enak dimakan selagi hangat. Kalau belum habis, simpan di wadah tertutup dan panaskan sebentar sebelum dimakan.</p>
      </div>
    </section>

    <section aria-labelledby="judul-lain" class="mt-12">
      <h3 id="judul-lain" class="text-xl md:text-2xl font-semibold font-serif mb-4">Produk Lainnya</h3>
      <ul class="flex flex-wrap gap-3 list-none pl-0">
        <?php foreach ($semuaProduk as $lain): ?>
          <?php if ($lain['id'] != $idProduk): ?>
            <li>
              <a href="detail-produk.php?id=<?= $lain['id'] ?>" class="inline-block rounded-lg border-2 border-amber-900 px-4 py-2 font-semibold no-underline hover:bg-amber-900 hover:text-white transition duration-200 dark:border-amber-200 dark:text-amber-200"><?= $lain['nama'] ?></a>
            </li>
          <?php endif; ?>
        <?php endforeach; ?>
      </ul>
    </section>

<?php include 'includes/footer.php'; ?>