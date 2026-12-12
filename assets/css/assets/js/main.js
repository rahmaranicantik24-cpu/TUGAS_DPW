document.addEventListener('DOMContentLoaded', function () {
  var tombol = document.getElementById('toggle-dark');
  if (!tombol) return;

  if (localStorage.getItem('tema') === 'gelap') {
    document.documentElement.classList.add('dark');
    tombol.setAttribute('aria-pressed', 'true');
    tombol.textContent = 'Mode terang';
  }

  tombol.addEventListener('click', function () {
    var gelap = document.documentElement.classList.toggle('dark');
    tombol.setAttribute('aria-pressed', gelap ? 'true' : 'false');
    tombol.textContent = gelap ? 'Mode terang' : 'Mode gelap';
    localStorage.setItem('tema', gelap ? 'gelap' : 'terang');
  });
});