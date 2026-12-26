<?php
$namaToko = "Piscok Lumer";
$judulHalaman = $judulHalaman ?? "Beranda";
$halamanAktif = $halamanAktif ?? "";

$menu = [
    "index.php" => "Beranda",
    "katalog.php" => "Katalog",
    "detail-produk.php" => "Detail Produk",
    "tentang.php" => "Tentang Kami",
    "kontak.php" => "Kontak",
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $namaToko ?> - <?= $judulHalaman ?></title>
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/tambahan.css">
  <script src="https://cdn.tailwindcss.com"></script>
  <script>tailwind.config = { darkMode: 'class' }</script>
</head>
<body class="dark:bg-stone-900 dark:text-amber-50 transition-colors duration-300">
  <a href="#konten-utama">Lewati ke konten utama</a>

  <header>
    <h1 class="text-3xl md:text-4xl font-bold"><?= $namaToko ?></h1>
    <button id="tombol-menu" type="button" aria-expanded="false" aria-controls="menu-utama" class="sm:hidden m-3 rounded-lg border-2 border-amber-200 px-3 py-1 text-sm text-amber-200">&#9776; Menu</button>
    <nav id="menu-utama" aria-label="Navigasi utama" class="hidden sm:block">
      <ul class="flex flex-col sm:flex-row">
        <?php foreach ($menu as $file => $label): ?>
          <li><a href="<?= $file ?>" <?= $halamanAktif === $file ? 'aria-current="page"' : '' ?>><?= $label ?></a></li>
        <?php endforeach; ?>
      </ul>
    </nav>
    <button id="toggle-dark" type="button" aria-pressed="false"
            class="m-3 rounded-lg border-2 border-amber-200 px-3 py-1 text-sm text-amber-200 hover:bg-amber-500 hover:text-amber-950 transition">
      Mode gelap
    </button>
  </header>

  <main id="konten-utama">