<?php
require_once __DIR__ . '/includes/proteksi.php';
require '../includes/koneksi.php';

function e($teks) {
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

// Ambil produk yang akan diedit
$id = (int) ($_GET['id'] ?? 0);
$ambil = $pdo->prepare('SELECT * FROM produk WHERE id = ?');
$ambil->execute([$id]);
$produk = $ambil->fetch(PDO::FETCH_ASSOC);

if (!$produk) {
    http_response_code(404);
    exit('Produk tidak ditemukan. Buka dengan alamat seperti edit-produk.php?id=1');
}

$daftarKategori = ['klasik', 'gurih', 'premium', 'buah'];
$error = '';
$nama      = $produk['nama_produk'];
$kategori  = $produk['kategori'];
$harga     = $produk['harga'];
$stok      = $produk['stok'];
$deskripsi = $produk['deskripsi'];
$gambar    = $produk['gambar'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama      = trim($_POST['nama'] ?? '');
    $kategori  = $_POST['kategori'] ?? '';
    $harga     = trim($_POST['harga'] ?? '');
    $stok      = trim($_POST['stok'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');

    // Validasi server-side
    if ($nama === '' || mb_strlen($nama) > 100) {
        $error = 'Nama produk wajib diisi, maksimal 100 karakter.';
    } elseif (!in_array($kategori, $daftarKategori, true)) {
        $error = 'Pilih kategori produk.';
    } elseif (!ctype_digit($harga) || !ctype_digit($stok)) {
        $error = 'Harga dan stok harus angka 0 atau lebih.';
    } else {
        // Mini Challenge: nama tidak boleh kembar, kecuali milik produk ini sendiri
        $cek = $pdo->prepare('SELECT COUNT(*) FROM produk WHERE nama_produk = ? AND id != ?');
        $cek->execute([$nama, $id]);
        if ($cek->fetchColumn() > 0) {
            $error = 'Nama produk sudah dipakai, gunakan nama lain.';
        }
    }

    // Gambar baru (kalau kosong, gambar lama tetap dipakai)
    $kodeUpload = $_FILES['gambar']['error'] ?? UPLOAD_ERR_NO_FILE;
    if ($error === '' && $kodeUpload !== UPLOAD_ERR_NO_FILE) {
        $ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
        if ($kodeUpload !== UPLOAD_ERR_OK
            || !in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)
            || getimagesize($_FILES['gambar']['tmp_name']) === false) {
            $error = 'Gambar harus berupa file JPG, PNG, atau WEBP yang tidak terlalu besar.';
        } else {
            $gambarBaru = 'images/' . uniqid('produk_') . '.' . $ext;
            if (move_uploaded_file($_FILES['gambar']['tmp_name'], '../' . $gambarBaru)) {
                $gambar = $gambarBaru;
            } else {
                $error = 'Gambar gagal disimpan.';
            }
        }
    }

    if ($error === '') {
        $ubah = $pdo->prepare(
            'UPDATE produk SET nama_produk = ?, kategori = ?, harga = ?, stok = ?, gambar = ?, deskripsi = ?
             WHERE id = ?'
        );
        $ubah->execute([$nama, $kategori, (int) $harga, (int) $stok, $gambar, $deskripsi, $id]);

        // PRG
        header('Location: edit-produk.php?id=' . $id . '&sukses=1');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Produk - Admin Piscok Lumer</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-amber-50 text-gray-800">
  <div class="flex min-h-screen">
    <aside class="w-64 bg-amber-800 text-white p-6 hidden md:block">
      <h1 class="text-xl font-bold mb-1">Piscok Lumer</h1>
      <p class="text-amber-200 text-sm mb-8">Panel Admin</p>
      <nav class="space-y-2">
        <a href="produk.php" class="block hover:bg-amber-700 rounded-lg px-3 py-2">Dashboard</a>
        <a href="produk.php" aria-current="page" class="block bg-amber-700 rounded-lg px-3 py-2 font-semibold">Produk</a>
        <a href="tambah-produk.php" class="block hover:bg-amber-700 rounded-lg px-3 py-2">Tambah Produk</a>
        <a href="../index.php" class="block hover:bg-amber-700 rounded-lg px-3 py-2">Lihat Website</a>
        <a href="logout.php" class="block hover:bg-amber-700 rounded-lg px-3 py-2">Keluar</a>
      </nav>
    </aside>

    <main class="flex-1 p-6 md:p-10">
      <h2 class="text-2xl font-bold mb-2">Edit Produk</h2>
      <p class="text-gray-500 mb-6">Mengubah data <?= e($produk['nama_produk']) ?>.</p>

      <?php if (isset($_GET['sukses'])): ?>
        <p class="bg-green-100 text-green-800 rounded-lg px-4 py-3 mb-4 max-w-2xl">Produk berhasil diubah.</p>
      <?php endif; ?>
      <?php if ($error !== ''): ?>
        <p class="bg-red-100 text-red-800 rounded-lg px-4 py-3 mb-4 max-w-2xl"><?= e($error) ?></p>
      <?php endif; ?>

      <form action="edit-produk.php?id=<?= $id ?>" method="post" enctype="multipart/form-data" class="bg-white rounded-2xl shadow p-6 max-w-2xl space-y-4">
        <div>
          <label for="nama" class="block text-sm font-medium mb-1">Nama Produk</label>
          <input id="nama" name="nama" type="text" required maxlength="100" value="<?= e($nama) ?>" class="w-full border rounded-lg px-3 py-2">
        </div>
        <div>
          <label for="kategori" class="block text-sm font-medium mb-1">Kategori</label>
          <select id="kategori" name="kategori" required class="w-full border rounded-lg px-3 py-2">
            <option value="">Pilih kategori</option>
            <?php foreach ($daftarKategori as $k): ?>
              <option value="<?= $k ?>" <?= $kategori === $k ? 'selected' : '' ?>><?= ucfirst($k) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label for="harga" class="block text-sm font-medium mb-1">Harga (per 5 pcs)</label>
            <input id="harga" name="harga" type="number" required min="0" value="<?= e($harga) ?>" class="w-full border rounded-lg px-3 py-2">
          </div>
          <div>
            <label for="stok" class="block text-sm font-medium mb-1">Stok</label>
            <input id="stok" name="stok" type="number" required min="0" value="<?= e($stok) ?>" class="w-full border rounded-lg px-3 py-2">
          </div>
        </div>
        <div>
          <label for="deskripsi" class="block text-sm font-medium mb-1">Deskripsi</label>
          <textarea id="deskripsi" name="deskripsi" rows="3" class="w-full border rounded-lg px-3 py-2"><?= e($deskripsi) ?></textarea>
        </div>
        <div>
          <label for="gambar" class="block text-sm font-medium mb-1">Gambar Produk</label>
          <p class="text-sm text-gray-500 mb-1">Gambar saat ini: <?= $gambar ? e(basename($gambar)) : 'belum ada' ?></p>
          <input id="gambar" name="gambar" type="file" accept=".jpg,.jpeg,.png,.webp" class="w-full border rounded-lg px-3 py-2">
        </div>
        <div class="flex gap-2 pt-2">
          <button type="submit" class="bg-amber-600 hover:bg-amber-700 text-white font-semibold px-5 py-2 rounded-lg">Simpan Perubahan</button>
          <a href="produk.php" class="bg-white border border-gray-300 font-semibold px-5 py-2 rounded-lg">Batal</a>
        </div>
      </form>
    </main>
  </div>
  <script src="../assets/js/main.js"></script>
</body>
</html>