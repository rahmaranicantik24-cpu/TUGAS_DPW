// === Piscok Lumer - main.js ===
// 1. Mode gelap, 2. Modal konfirmasi Hapus, 3. Accordion FAQ

// --- 1. MODE GELAP ---
const tombolGelap = document.getElementById('toggle-dark');
function perbaruiTeksGelap() {
  if (!tombolGelap) return;
  const gelap = document.documentElement.classList.contains('dark');
  tombolGelap.textContent = gelap ? 'Mode terang' : 'Mode gelap';
}
if (localStorage.getItem('tema') === 'gelap') {
  document.documentElement.classList.add('dark');
  perbaruiTeksGelap();
}

if (tombolGelap) {
  tombolGelap.addEventListener('click', function () {
    document.documentElement.classList.toggle('dark');
    const gelap = document.documentElement.classList.contains('dark');
    localStorage.setItem('tema', gelap ? 'gelap' : 'terang');
    perbaruiTeksGelap();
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
document.addEventListener('keydown', function (e) {
  if (e.key === 'Escape') tutupModalHapus();
});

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
// --- 5. TAB INFO PRODUK (detail-produk.html) ---
function initTab() {
  const tombolTab = document.querySelectorAll('.tab-btn');
  if (!tombolTab.length) return;

  tombolTab.forEach(function (tombol) {
    tombol.addEventListener('click', function () {
      tombolTab.forEach(function (t) {
        t.classList.remove('aktif');
        t.setAttribute('aria-selected', 'false');
        document.getElementById(t.dataset.tab).hidden = true;
      });
      tombol.classList.add('aktif');
      tombol.setAttribute('aria-selected', 'true');
      document.getElementById(tombol.dataset.tab).hidden = false;
    });
  });
}

initTab();

// 6. Validasi Form Kontak
function initValidasiForm() {
  const form = document.getElementById('form-kontak');
  if (!form) return;
  form.addEventListener('submit', function (e) {
    e.preventDefault();
    const nama = document.getElementById('nama').value.trim();
    const email = document.getElementById('email').value.trim();
    const hp = document.getElementById('hp').value.trim();
    const pesan = document.getElementById('pesan-form').value.trim();
    const error = document.getElementById('pesan-error');
    if (!nama || !email || !hp || !pesan) {
      error.textContent = 'Semua kolom wajib diisi ya.';
      return;
    }
    if (!email.includes('@')) {
      error.textContent = 'Format email belum benar, harus ada tanda @.';
      return;
    }
    error.textContent = '';
    alert('Pesan berhasil dikirim. Terima kasih, ' + nama + '!');
    form.reset();
  });
}
initValidasiForm();
function initPencarianProduk() {
  const input = document.getElementById('cari-produk');
  if (!input) return;
  const kartu = document.querySelectorAll('#judul-produk ~ div article');
  const info = document.getElementById('hasil-cari');
  input.addEventListener('input', () => {
    const kata = input.value.trim().toLowerCase();
    let tampil = 0;
    kartu.forEach((item) => {
      const cocok = item.textContent.toLowerCase().includes(kata);
      item.style.display = cocok ? '' : 'none';
      if (cocok) tampil++;
    });
    info.textContent = kata === '' ? '' :
      tampil > 0 ? 'Menampilkan ' + tampil + ' produk' : 'Produk tidak ditemukan, coba kata lain.';
  });
}
document.addEventListener('DOMContentLoaded', initPencarianProduk);

// --- 7. DETAIL PRODUK (detail-produk.html?produk=...) ---
const DATA_PRODUK = {
  coklat:    { nama: 'Piscok Coklat Klasik', harga: 'Rp10.000', badge: 'Terlaris', foto: 'images/piscok_coklat.jpg', alt: 'Piscok coklat klasik dengan lapisan cokelat lumer', deskripsi: 'Pisang cokelat klasik dengan lapisan cokelat lumer.' },
  keju:      { nama: 'Piscok Keju', harga: 'Rp12.000', badge: 'Favorit', foto: 'images/piscok_keju.jpg', alt: 'Piscok dengan taburan keju parut', deskripsi: 'Perpaduan cokelat dan keju yang gurih manis.' },
  matcha:    { nama: 'Piscok Matcha', harga: 'Rp15.000', badge: '', foto: 'images/piscok_matcha.jpg', alt: 'Piscok dengan lelehan saus matcha', deskripsi: 'Isian matcha yang lembut dan wangi.' },
  strawbery: { nama: 'Piscok Strawberry', harga: 'Rp14.000', badge: '', foto: 'images/piscok_strawberry.jpg', alt: 'Piscok dengan saus strawberry merah muda', deskripsi: 'Saus strawberry manis dengan garis cokelat di atasnya.' },
  tiramisu:  { nama: 'Piscok Tiramisu', harga: 'Rp15.000', badge: 'Baru', foto: 'images/piscok_tiramisu.jpg', alt: 'Piscok dengan saus tiramisu', deskripsi: 'Rasa tiramisu yang creamy dan manis pas.' }
};

function initDetailProduk() {
  const judul = document.getElementById('judul-produk');
  const crumb = document.getElementById('crumb');
  if (!judul || !crumb) return; // bukan halaman detail

  const kunci = new URLSearchParams(location.search).get('produk');
  const produk = DATA_PRODUK[kunci] || DATA_PRODUK.coklat;
  const kunciAktif = DATA_PRODUK[kunci] ? kunci : 'coklat';

  document.title = 'Piscok Lumer - ' + produk.nama;
  crumb.textContent = produk.nama;
  judul.textContent = produk.nama;
  document.getElementById('deskripsi').textContent = produk.deskripsi;
  document.getElementById('harga').textContent = produk.harga;

  const foto = document.getElementById('foto');
  foto.src = produk.foto;
  foto.alt = produk.alt;

  const badge = document.getElementById('badge');
  badge.textContent = produk.badge;
  badge.style.display = produk.badge ? '' : 'none';

  const pesan = document.getElementById('pesan');
  pesan.href = 'https://wa.me/6285753769175?text=' +
    encodeURIComponent('Halo, saya mau pesan ' + produk.nama + ' (' + produk.harga + ').');

  const lain = document.getElementById('lain');
  Object.keys(DATA_PRODUK).forEach(function (k) {
    if (k === kunciAktif) return;
    const li = document.createElement('li');
    const a = document.createElement('a');
    a.href = 'detail-produk.html?produk=' + k;
    a.textContent = DATA_PRODUK[k].nama;
    li.appendChild(a);
    lain.appendChild(li);
  });
}
initDetailProduk();