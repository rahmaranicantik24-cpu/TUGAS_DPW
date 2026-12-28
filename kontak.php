<?php
require_once __DIR__ . '/includes/data-produk.php';

$noWA = "6285753769175";
$noWATampil = "085753769175";
$emailToko = "piscoklumer@gmail.com";
$alamat = "Jl. Brigjen Katamso, Graha Semarang 2 Blok E20";
$jamBuka = "Setiap hari, 10.00 - 20.00";

$daftarFaq = [
    ["tanya" => "Bagaimana cara memesan?", "jawab" => "Pesan lewat WhatsApp di $noWATampil, atau isi form Kirim Pesan di atas."],
    ["tanya" => "Jam berapa Piscok Lumer buka?", "jawab" => "Setiap hari, pukul 10.00 sampai 20.00."],
    ["tanya" => "Varian apa saja yang tersedia?", "jawab" => "Coklat Klasik, Keju, Matcha, Strawberry, dan Tiramisu. Harga mulai Rp10.000 per 5 pcs."],
    ["tanya" => "Di mana lokasinya?", "jawab" => $alamat . "."],
];

$nama = $email = $hp = $produk = $pesan = "";
$error = "";
$berhasil = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama   = trim($_POST['nama'] ?? '');
    $email  = trim($_POST['email'] ?? '');
    $hp     = trim($_POST['hp'] ?? '');
    $produk = $_POST['produk'] ?? '';
    $pesan  = trim($_POST['pesan'] ?? '');

    $namaProdukValid = array_column($semuaProduk, 'nama');

    if (strlen($nama) < 3) {
        $error = "Nama minimal 3 huruf.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email tidak valid.";
    } elseif ($hp !== '' && !preg_match('/^[0-9]{10,13}$/', $hp)) {
        $error = "No. HP harus 10 sampai 13 angka.";
    } elseif (!in_array($produk, $namaProdukValid)) {
        $error = "Pilih produk yang diminati dulu.";
    } elseif (strlen($pesan) < 10) {
        $error = "Pesan minimal 10 karakter.";
    } else {
        $berhasil = true;
    }
}

$judulHalaman = "Kontak";
$halamanAktif = "kontak.php";
include 'includes/header.php';
?>

    <h2 class="text-3xl md:text-4xl font-bold font-serif mb-6">Kontak</h2>

    <section aria-labelledby="judul-info" class="mb-10">
      <h3 id="judul-info" class="text-xl md:text-2xl font-semibold font-serif mb-4">Info Pemesanan</h3>
      <ul class="grid grid-cols-1 sm:grid-cols-2 gap-4 list-none pl-0">
        <li class="bg-white dark:bg-stone-800 rounded-xl shadow-md p-5"><strong class="block mb-1">WhatsApp</strong><a href="https://wa.me/<?= $noWA ?>" class="text-amber-900 dark:text-amber-300 underline underline-offset-2 hover:text-amber-600 dark:hover:text-amber-200 relative z-10 pointer-events-auto"><?= $noWATampil ?></a></li>
        <li class="bg-white dark:bg-stone-800 rounded-xl shadow-md p-5"><strong class="block mb-1">Email</strong><a href="mailto:<?= $emailToko ?>" class="text-amber-900 dark:text-amber-300 underline underline-offset-2 hover:text-amber-600 dark:hover:text-amber-200 relative z-10 pointer-events-auto"><?= $emailToko ?></a></li>
        <li class="bg-white dark:bg-stone-800 rounded-xl shadow-md p-5"><strong class="block mb-1">Alamat</strong><?= $alamat ?></li>
        <li class="bg-white dark:bg-stone-800 rounded-xl shadow-md p-5"><strong class="block mb-1">Jam buka</strong><?= $jamBuka ?></li>
      </ul>
    </section>

    <section aria-labelledby="judul-kontak">
      <h3 id="judul-kontak" class="text-xl md:text-2xl font-semibold font-serif mb-4">Kirim Pesan</h3>

      <?php if ($berhasil): ?>
        <p class="w-full max-w-lg rounded-xl bg-green-100 text-green-900 shadow-md p-4 mb-4">
          Terima kasih, <?= htmlspecialchars($nama) ?>. Pesanmu tentang <?= htmlspecialchars($produk) ?> sudah kami terima, nanti kami balas ke <?= htmlspecialchars($email) ?>.
        </p>
      <?php endif; ?>

      <form id="form-kontak-php" action="kontak.php" method="post" class="w-full max-w-lg rounded-xl shadow-md">
        <fieldset class="p-4">
          <legend>Form Kontak</legend>
          <p><label for="nama">Nama</label><br><input type="text" id="nama" name="nama" value="<?= htmlspecialchars($nama) ?>" required minlength="3" title="Minimal 3 huruf" autocomplete="name" class="text-gray-900 focus:ring-4 focus:ring-blue-300"></p>
          <p><label for="email">Email</label><br><input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required autocomplete="email" class="text-gray-900 focus:ring-4 focus:ring-blue-300"></p>
          <p><label for="hp">No. HP</label><br><input type="tel" id="hp" name="hp" value="<?= htmlspecialchars($hp) ?>" pattern="[0-9]{10,13}" title="Isi 10 sampai 13 angka" placeholder="08xxxxxxxxxx" autocomplete="tel" class="text-gray-900 focus:ring-4 focus:ring-blue-300"></p>
          <p><label for="produk">Produk yang diminati</label><br>
            <select id="produk" class="text-gray-900 dark:bg-stone-800 dark:text-amber-50" name="produk" required>
              <option value="">-- Pilih produk --</option>
              <?php foreach ($semuaProduk as $item): ?>
                <option value="<?= $item['nama'] ?>" <?= $produk === $item['nama'] ? 'selected' : '' ?>><?= $item['nama'] ?></option>
              <?php endforeach; ?>
            </select>
          </p>
          <p><label for="pesan-form">Pesan</label><br><textarea id="pesan-form" name="pesan" rows="4" required minlength="10" class="text-gray-900 focus:ring-4 focus:ring-blue-300"><?= htmlspecialchars($pesan) ?></textarea></p>
          <?php if ($error !== ''): ?>
            <p class="text-red-600 font-semibold"><?= $error ?></p>
          <?php endif; ?>
          <button style="color:#fff !important;-webkit-text-fill-color:#fff !important" type="submit" class="rounded-lg bg-amber-900 px-6 py-2 font-bold text-white hover:bg-amber-500 hover:text-amber-950 transition duration-200">Kirim</button>
        </fieldset>
      </form>
    </section>

    <section aria-labelledby="judul-faq" class="mt-10">
      <h3 id="judul-faq" class="text-xl md:text-2xl font-semibold font-serif mb-4">Pertanyaan yang Sering Ditanyakan</h3>
      <div class="space-y-3 max-w-lg">
        <?php foreach ($daftarFaq as $faq): ?>
          <div class="bg-white dark:bg-stone-800 rounded-xl shadow-md">
            <button type="button" class="faq-btn flex w-full items-center justify-between p-4 text-left font-semibold" aria-expanded="false"><span><?= $faq['tanya'] ?></span><span class="faq-icon">+</span></button>
            <div class="faq-jawaban hidden px-4 pb-4"><p><?= $faq['jawab'] ?></p></div>
          </div>
        <?php endforeach; ?>
      </div>
    </section>

<?php include 'includes/footer.php'; ?>