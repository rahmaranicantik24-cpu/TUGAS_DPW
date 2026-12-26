<?php
require_once 'functions.php';
require_once 'data-produk.php';

$keunggulan = [
    "Pisang pilihan, matang sempurna",
    "Cokelat premium yang lumer",
    "Harga ramah di kantong",
];

// Produk favorit: ambil coklat, keju, tiramisu dari data-produk.php
$idFavorit = ['coklat', 'keju', 'tiramisu'];
$produkFavorit = array_filter($semuaProduk, fn($p) => in_array($p['id'], $idFavorit));

$judulHalaman = "Beranda";
$halamanAktif = "index.php";
include 'includes/header.php';
?>

    <section aria-labelledby="judul-tentang" class="bg-amber-200 dark:bg-stone-800 rounded-xl shadow-lg p-6">
      <h2 id="judul-tentang" class="text-2xl md:text-4xl font-bold font-serif mb-3">Tentang Kami</h2>
      <p class="mb-4"><?= htmlspecialchars($namaToko) ?> adalah UMKM pisang cokelat dengan isian cokelat yang lumer di setiap gigitan.</p>
      <a href="tentang.php" class="btn inline-block rounded-lg bg-amber-900 px-5 py-2.5 font-bold text-white no-underline hover:bg-amber-500 hover:text-amber-950 transition duration-200">Kenali kami</a>
    </section>

    <section aria-labelledby="judul-keunggulan">
      <h2 id="judul-keunggulan" class="text-2xl md:text-3xl font-bold font-serif mb-4">Kenapa <?= htmlspecialchars($namaToko) ?>?</h2>
      <ul class="grid grid-cols-1 sm:grid-cols-3 gap-4 list-none pl-0">
        <?php foreach ($keunggulan as $item): ?>
          <li class="bg-white dark:bg-stone-800 rounded-xl shadow-md p-5 hover:-translate-y-1 hover:shadow-xl transition duration-300"><?= htmlspecialchars($item) ?></li>
        <?php endforeach; ?>
      </ul>
    </section>

    <section aria-labelledby="judul-favorit">
      <h2 id="judul-favorit" class="text-2xl md:text-3xl font-bold font-serif mb-4">Produk Favorit</h2>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach ($produkFavorit as $produk): ?>
          <article id="<?= htmlspecialchars($produk['id']) ?>" class="hover:-translate-y-1 hover:shadow-xl transition duration-300">
            <span class="inline-block rounded-full bg-amber-500 px-3 py-1 text-xs font-bold text-amber-950 mb-2"><?= htmlspecialchars($produk['label']) ?></span>
            <h3 class="text-lg font-semibold font-serif mb-2"><?= htmlspecialchars($produk['nama']) ?></h3>
            <img src="<?= htmlspecialchars($produk['gambar']) ?>" alt="<?= htmlspecialchars($produk['alt']) ?>" class="w-full h-48 object-cover" loading="lazy">
            <p><?= htmlspecialchars($produk['deskripsi']) ?></p>
            <p class="font-bold"><?= formatRupiah($produk['harga']) ?></p>
            <p><a href="detail-produk.php?produk=<?= urlencode($produk['id']) ?>" class="font-semibold">Lihat detail</a></p>
          </article>
        <?php endforeach; ?>
      </div>
    </section>

    <section aria-labelledby="judul-cta" class="rounded-xl bg-amber-200 dark:bg-stone-800 shadow-lg p-6 md:p-8 text-center">
      <h2 id="judul-cta" class="text-2xl md:text-3xl font-bold font-serif mb-4">Sudah ingin mencoba?</h2>
      <p class="mb-5 mx-auto text-center">Pilih rasa favoritmu dan pesan sekarang, dibuat segar untukmu.</p>
      <div class="flex flex-wrap justify-center gap-3">
        <a href="katalog.php" class="btn inline-block rounded-lg bg-amber-900 px-5 py-2.5 font-bold text-white no-underline hover:bg-amber-500 hover:text-amber-950 transition duration-200">Lihat Katalog</a>
        <a href="kontak.php" class="btn inline-block rounded-lg border-2 border-amber-900 px-5 py-2 font-bold text-amber-900 no-underline hover:bg-amber-900 hover:text-white transition duration-200 dark:border-amber-200 dark:text-amber-200">Pesan Sekarang</a>
      </div>
    </section>

<?php include 'includes/footer.php'; ?>