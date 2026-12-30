<?php
require_once __DIR__ . '/includes/proteksi.php';
require '../includes/koneksi.php';

function e($teks) {
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

// Hapus produk (hanya lewat POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);
    $hapus = $pdo->prepare('DELETE FROM produk WHERE id = ?');
    $hapus->execute([$id]);

    // PRG
    $hasil = $hapus->rowCount() > 0 ? 'sukses=1' : 'gagal=1';
    header('Location: produk.php?' . $hasil);
    exit;
}

$daftarProduk = $pdo->query('SELECT * FROM produk ORDER BY id')->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelola Produk - Admin Piscok Lumer</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-amber-50 text-gray-800">
  <a href="logout.php" class="inline-block m-4 text-red-600 font-semibold">Logout</a>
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

    <main class="flex-1 p-6 md:p-10 overflow-x-auto">
      <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold">Kelola Produk</h2>
        <a href="tambah-produk.php" class="bg-amber-600 hover:bg-amber-700 text-white font-semibold px-4 py-2 rounded-lg">+ Tambah Produk</a>
      </div>

      <?php if (isset($_GET['sukses'])): ?>
        <p class="bg-green-100 text-green-800 rounded-lg px-4 py-3 mb-4">Produk berhasil dihapus.</p>
      <?php elseif (isset($_GET['gagal'])): ?>
        <p class="bg-red-100 text-red-800 rounded-lg px-4 py-3 mb-4">Produk tidak ditemukan.</p>
      <?php endif; ?>

      <table class="w-full bg-white rounded-2xl shadow overflow-hidden text-left">
        <thead class="bg-amber-100">
          <tr>
            <th class="px-4 py-3">No</th>
            <th class="px-4 py-3">Produk</th>
            <th class="px-4 py-3">Harga</th>
            <th class="px-4 py-3">Stok</th>
            <th class="px-4 py-3">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($daftarProduk as $i => $p): ?>
            <tr class="border-t">
              <td class="px-4 py-3"><?= $i + 1 ?></td>
              <td class="px-4 py-3 font-medium"><?= e($p['nama_produk']) ?></td>
              <td class="px-4 py-3">Rp<?= number_format($p['harga'], 0, ',', '.') ?></td>
              <td class="px-4 py-3">
                <?php if ($p['stok'] > 0): ?>
                  <span class="bg-green-100 text-green-700 text-xs font-semibold px-2 py-1 rounded-full">Tersedia (<?= (int) $p['stok'] ?>)</span>
                <?php else: ?>
                  <span class="bg-gray-200 text-gray-600 text-xs font-semibold px-2 py-1 rounded-full">Habis</span>
                <?php endif; ?>
              </td>
              <td class="px-4 py-3">
                <div class="flex gap-1">
                  <a href="../detail-produk.php?id=<?= (int) $p['id'] ?>" class="bg-blue-100 text-blue-700 text-xs font-semibold px-2 py-1 rounded">Lihat</a>
                  <a href="edit-produk.php?id=<?= (int) $p['id'] ?>" class="bg-amber-100 text-amber-700 text-xs font-semibold px-2 py-1 rounded">Edit</a>
                  <button type="button" data-id="<?= (int) $p['id'] ?>" data-nama="<?= e($p['nama_produk']) ?>" class="btn-hapus bg-red-100 text-red-700 text-xs font-semibold px-2 py-1 rounded">Hapus</button>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      <p class="text-sm text-gray-500 mt-4">Harga per 5 pcs.</p>
    </main>
  </div>

  <div id="modal-hapus" class="hidden fixed inset-0 z-50 items-center justify-center bg-black/60 p-4">
    <div role="dialog" aria-modal="true" aria-labelledby="judul-modal-hapus" class="w-full max-w-sm rounded-xl bg-white p-6 shadow-xl">
      <h2 id="judul-modal-hapus" class="text-lg font-bold text-gray-900">Hapus produk?</h2>
      <p class="mt-2 text-sm text-gray-600"><span id="nama-produk-hapus">Produk ini</span> akan dihapus dari daftar produk.</p>
      <form method="post" action="produk.php" class="mt-6 flex justify-end gap-2">
        <input type="hidden" name="id" id="id-hapus">
        <button id="btn-batal-hapus" type="button" class="rounded-lg bg-gray-100 px-4 py-2 text-sm font-semibold text-gray-700">Batal</button>
        <button type="submit" class="rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white">Ya, Hapus</button>
      </form>
    </div>
  </div>

  <script>
    const modal = document.getElementById('modal-hapus');
    document.querySelectorAll('.btn-hapus').forEach(function (tombol) {
      tombol.addEventListener('click', function () {
        document.getElementById('id-hapus').value = tombol.dataset.id;
        document.getElementById('nama-produk-hapus').textContent = tombol.dataset.nama;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
      });
    });
    document.getElementById('btn-batal-hapus').addEventListener('click', function () {
      modal.classList.add('hidden');
      modal.classList.remove('flex');
    });
  </script>
</body>
</html>