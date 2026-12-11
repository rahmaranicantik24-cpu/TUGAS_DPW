document.addEventListener('DOMContentLoaded', function() {
  const tombol = document.getElementById('toggle-dark');
  const html = document.documentElement;
  if (!tombol) return;

  if (localStorage.getItem('tema') === 'gelap') {
    html.classList.add('dark');
    tombol.textContent = 'Mode terang';
    tombol.setAttribute('aria-pressed', 'true');
  }

  tombol.addEventListener('click', function() {
    const isGelap = html.classList.toggle('dark');
    tombol.textContent = isGelap ? 'Mode terang' : 'Mode gelap';
    tombol.setAttribute('aria-pressed', isGelap);
    localStorage.setItem('tema', isGelap ? 'gelap' : 'terang');
  });
});