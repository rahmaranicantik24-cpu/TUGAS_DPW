// Rakit Box Piscok. Pasang sebelum </body>:
// <script src="assets/js/rakit-box.js"></script>
(function () {
  // Harga sesuai kartu di katalog.html
  const MENU = [
    { nama: 'Cokelat', harga: 10000 },
    { nama: 'Keju', harga: 12000 },
    { nama: 'Matcha', harga: 15000 },
    { nama: 'Strawberry', harga: 14000 },
    { nama: 'Tiramisu', harga: 15000 }
  ];
  const WA = '6285753769175';
  const jumlah = MENU.map(() => 0);
  const rupiah = n => 'Rp' + n.toLocaleString('id-ID');

  function buat(tag, teks, gaya) {
    const el = document.createElement(tag);
    el.textContent = teks || '';
    el.style.cssText = gaya || '';
    return el;
  }
  const tombol = 'border:0;border-radius:8px;padding:8px 14px;cursor:pointer;background:#5a2e14;color:#fff !important;-webkit-text-fill-color:#fff !important;font:bold 16px sans-serif !important;text-indent:0 !important;';

  const buka = buat('button', 'Rakit box', tombol + 'position:fixed;right:16px;bottom:16px;z-index:1000;');
  const panel = buat('div', '', 'display:none;position:fixed;right:16px;bottom:68px;z-index:1000;width:280px;max-width:calc(100vw - 32px);max-height:70vh;overflow:auto;box-sizing:border-box;padding:16px;border-radius:12px;background:#fff8e7;color:#3b1d0c;border:2px solid #5a2e14;');
  buka.type = 'button';
  buka.setAttribute('aria-expanded', 'false');
  panel.appendChild(buat('strong', 'Rakit box piscok'));

  const total = buat('p', '', 'font-weight:bold;');
  const pesan = buat('button', 'Pilih pesananmu', tombol + 'width:100%;');
  pesan.type = 'button';

  function hitung() {
    const pcs = jumlah.reduce((a, b) => a + b, 0);
    const bayar = jumlah.reduce((a, b, i) => a + b * MENU[i].harga, 0);
    total.textContent = pcs + ' box, total ' + rupiah(bayar);
    pesan.disabled = pcs === 0;
    pesan.style.opacity = pcs ? 1 : 0.5;
    return bayar;
  }

  MENU.forEach((item, i) => {
    const baris = buat('div', '', 'display:flex;align-items:center;gap:8px;margin-top:10px;');
    const label = buat('span', item.nama + ' (' + rupiah(item.harga) + ')', 'flex:1;');
    const angka = buat('span', '0', 'min-width:20px;text-align:center;');
    baris.appendChild(label);
    [['−', -1], ['+', 1]].forEach(([simbol, ubah]) => {
      const b = buat('button', simbol, tombol);
      b.type = 'button';
      b.setAttribute('aria-label', (ubah > 0 ? 'Tambah ' : 'Kurangi ') + item.nama);
      b.onclick = () => {
        jumlah[i] = Math.max(0, jumlah[i] + ubah);
        angka.textContent = jumlah[i];
        hitung();
      };
      baris.appendChild(b);
      if (ubah < 0) baris.appendChild(angka);
    });
    panel.appendChild(baris);
  });

  pesan.onclick = () => {
    const daftar = MENU.map((m, i) => jumlah[i] ? '- ' + m.nama + ' x' + jumlah[i] : '')
      .filter(Boolean).join('\n');
    const teks = 'Halo, saya mau pesan Piscok Lumer:\n' + daftar + '\nTotal: ' + rupiah(hitung());
    window.open('https://wa.me/' + WA + '?text=' + encodeURIComponent(teks), '_blank');
  };

  buka.onclick = () => {
    const tampil = panel.style.display === 'none';
    panel.style.display = tampil ? 'block' : 'none';
    buka.textContent = tampil ? 'Tutup' : 'Rakit box';
    buka.setAttribute('aria-expanded', String(tampil));
  };

  panel.append(total, pesan);
  document.body.append(panel, buka);
  hitung();
})();