<?php
require_once __DIR__ . '/includes/data-produk.php';

$jumlahRasa = count($semuaProduk);

$cerita = [
    "Piscok Lumer berawal dari kesukaan pada pisang cokelat yang hangat dan lumer. Kami ingin menghadirkan camilan sederhana yang enak, dengan harga yang ramah di kantong.",
    "Setiap porsi dibuat dari pisang pilihan dan cokelat yang meleleh di setiap gigitan, dari rasa klasik sampai varian keju, matcha, strawberry, dan tiramisu.",
];

$nilaiKami = [
    ["judul" => "Bahan pilihan", "isi" => "Pisang matang sempurna dan cokelat premium."],
    ["judul" => "Rasa beragam", "isi" => "$jumlahRasa varian untuk selera yang berbeda."],
    ["judul" => "Harga ramah", "isi" => "Camilan enak yang terjangkau."],
];

$daftarFaq = [
    ["tanya" => "Bagaimana cara memesan?", "jawab" => "Pilih rasa di Katalog, buka detailnya, lalu klik tombol Pesan lewat WhatsApp. Bisa juga lewat halaman Kontak."],
    ["tanya" => "Satu porsi isi berapa?", "jawab" => "Satu porsi isi 5 pcs, harganya mulai Rp10.000 tergantung varian rasa."],
    ["tanya" => "Apakah piscoknya dibuat dadakan?", "jawab" => "Iya, setiap pesanan digoreng saat itu juga supaya kulitnya renyah dan isiannya lumer."],
    ["tanya" => "Varian apa yang paling laris?", "jawab" => "Piscok Coklat Klasik yang paling laris, disusul Piscok Keju."],
];

$judulHalaman = "Tentang Kami";
$halamanAktif = "tentang.php";
include 'includes/header.php';
?>

    <h2 class="text-3xl md:text-4xl font-bold font-serif mb-6">Tentang Kami</h2>

    <section aria-labelledby="judul-cerita" class="mb-10">
      <h3 id="judul-cerita" class="text-xl md:text-2xl font-semibold font-serif mb-4">Cerita Kami</h3>
      <?php foreach ($cerita as $paragraf): ?>
        <p class="mb-3"><?= $paragraf ?></p>
      <?php endforeach; ?>
    </section>

    <section aria-labelledby="judul-nilai" class="mb-10">
      <h3 id="judul-nilai" class="text-xl md:text-2xl font-semibold font-serif mb-4">Yang Kami Pegang</h3>
      <ul class="grid grid-cols-1 sm:grid-cols-3 gap-4 list-none pl-0">
        <?php foreach ($nilaiKami as $nilai): ?>
          <li class="bg-white dark:bg-stone-800 rounded-xl shadow-md p-5"><strong class="block mb-1"><?= $nilai['judul'] ?></strong><?= $nilai['isi'] ?></li>
        <?php endforeach; ?>
      </ul>
    </section>

    <section aria-labelledby="judul-faq" class="mb-10">
      <h3 id="judul-faq" class="text-xl md:text-2xl font-semibold font-serif mb-4">Pertanyaan yang Sering Ditanyakan</h3>
      <div class="space-y-3">
        <?php foreach ($daftarFaq as $faq): ?>
          <div class="bg-white dark:bg-stone-800 rounded-xl shadow-md">
            <button type="button" class="faq-btn flex w-full items-center justify-between px-5 py-4 font-semibold text-left" aria-expanded="false">
              <?= $faq['tanya'] ?>
              <span class="faq-icon">+</span>
            </button>
            <div class="faq-jawaban hidden px-5 pb-4">
              <p><?= $faq['jawab'] ?></p>
            </div>
          </div>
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