(function () {
  // Mobile menu toggle
  var btn = document.querySelector('.nav-toggle');
  var nav = document.getElementById('primary-nav');
  if (btn && nav) {
    btn.addEventListener('click', function () {
      var open = nav.classList.toggle('is-open');
      btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  }
  // Photo lightbox: click any gallery photo to enlarge it
  if (typeof HTMLDialogElement === 'undefined') { return; }
  var dlg = document.createElement('dialog');
  dlg.className = 'lightbox';
  dlg.innerHTML = '<img alt=""><p></p>';
  document.body.appendChild(dlg);
  dlg.addEventListener('click', function () { dlg.close(); });
  document.querySelectorAll('.strip img, .apex-gallery img').forEach(function (img) {
    img.setAttribute('tabindex', '0');
    function open() {
      dlg.querySelector('img').src = img.src;
      dlg.querySelector('img').alt = img.alt;
      dlg.querySelector('p').textContent = img.alt;
      dlg.showModal();
    }
    img.addEventListener('click', open);
    img.addEventListener('keydown', function (e) { if (e.key === 'Enter') { open(); } });
  });
})();
