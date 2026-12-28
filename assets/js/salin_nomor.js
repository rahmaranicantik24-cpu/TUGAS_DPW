// Tombol salin nomor WhatsApp. Pasang sebelum </body>:
// <script src="assets/js/salin-nomor.js"></script>
(function () {
  const NOMOR = '+62 857-5376-9175';
  const AWAL = 'Salin nomor WA';
  const tombol = document.createElement('button');
  tombol.type = 'button';
  tombol.textContent = AWAL;
  tombol.style.cssText = 'position:fixed;left:16px;bottom:16px;z-index:1000;border:0;border-radius:8px;padding:10px 16px;cursor:pointer;background:#5a2e14;color:#fff !important;-webkit-text-fill-color:#fff !important;font:bold 16px sans-serif !important;';

  let jeda;
  tombol.onclick = async () => {
    try {
      await navigator.clipboard.writeText(NOMOR);
      tombol.textContent = 'Nomor tersalin ✓';
    } catch (e) {
      tombol.textContent = NOMOR; // tampilkan agar bisa disalin manual
    }
    clearTimeout(jeda);
    jeda = setTimeout(() => { tombol.textContent = AWAL; }, 2000);
  };
  document.body.appendChild(tombol);
})();