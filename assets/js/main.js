// === Piscok Lumer - main.js ===
// 1. Mode gelap, 2. Modal konfirmasi Hapus, 3. Accordion FAQ

// --- 1. MODE GELAP ---
const tombolGelap = document.getElementById('toggle-dark');

if (localStorage.getItem('tema') === 'gelap') {
  document.documentElement.classList.add('dark');
  if (tombolGelap) tombolGelap.textContent = 'Mode terang';
}

if (tombolGelap) {
  tombolGelap.addEventListener('click', function () {
    document.documentElement.classList.toggle('dark');
    const gelap = document.documentElement.classList.contains('dark');
    localStorage.setItem('tema', gelap ? 'gelap' : 'terang');
    tombolGelap.textContent = gelap ? 'Mode terang' : 'Mode gelap';
  });
}

// --- 2. MODAL KONFIRMASI HAPUS (admin/produk.html) ---
const modalHapus = document.getElementById('modal-hapus');
const namaProdukHapus = document.getElementById('nama-produk-hapus');
const btnBatalHapus = document.getElementById('btn-batal-hapus');
const btnYaHapus = document.getElementById('btn-ya-hapus');
let barisYangDihapus = null;

function tutupModalHapus() {
  if (!modalHapus) return;
  modalHapus.classList.add('hidden');
  modalHapus.classList.remove('flex');
  barisYangDihapus = null;
}

document.querySelectorAll('.btn-hapus').forEach(function (btn) {
  btn.addEventListener('click', function () {
    barisYangDihapus = btn.closest('tr');
    if (namaProdukHapus) namaProdukHapus.textContent = btn.dataset.nama || 'produk ini';
    if (modalHapus) {
      modalHapus.classList.remove('hidden');
      modalHapus.classList.add('flex');
    }
  });
});

if (btnBatalHapus) btnBatalHapus.addEventListener('click', tutupModalHapus);

if (modalHapus) {
  modalHapus.addEventListener('click', function (e) {
    if (e.target === modalHapus) tutupModalHapus();
  });
}

if (btnYaHapus) {
  btnYaHapus.addEventListener('click', function () {
    if (barisYangDihapus) barisYangDihapus.remove();
    tutupModalHapus();
  });
}

// --- 3. ACCORDION FAQ ---
document.querySelectorAll('.faq-btn').forEach(function (btn) {
  btn.addEventListener('click', function () {
    const jawaban = btn.nextElementSibling;
    const ikon = btn.querySelector('.faq-icon');
    const sedangTerbuka = !jawaban.classList.contains('hidden');

    document.querySelectorAll('.faq-jawaban').forEach(function (j) {
      j.classList.add('hidden');
    });
    document.querySelectorAll('.faq-icon').forEach(function (i) {
      i.textContent = '+';
    });

    if (!sedangTerbuka) {
      jawaban.classList.remove('hidden');
      if (ikon) ikon.textContent = '-';
    }
  });
});
// --- 4. MENU HAMBURGER (HP) ---
const tombolMenu = document.getElementById('tombol-menu');
const menuUtama = document.getElementById('menu-utama');

if (tombolMenu && menuUtama) {
  tombolMenu.addEventListener('click', function () {
    const terbuka = menuUtama.classList.toggle('hidden') === false;
    tombolMenu.setAttribute('aria-expanded', terbuka);
  });
}
