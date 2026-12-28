<!--================ Footer =================-->
<footer>
  <div class="wrap">
    <span>© <span id="yr"></span> Ortiv Inga · ortiv.com</span>
    <div class="links">
      <a href="https://github.com/oinga" target="_blank" rel="noopener">GitHub</a>
      <a href="https://www.linkedin.com/in/ortiv-inga/" target="_blank" rel="noopener">LinkedIn</a>
      <a href="mailto:ortiv@programmer.net">Atlanta, GA</a>
    </div>
  </div>
</footer>

<?php require_once(__DIR__ . '/modal/messageMeModal.php'); ?>

<script>
  (function () {
    var y = document.getElementById('yr');
    if (y) y.textContent = new Date().getFullYear();
    var nav = document.getElementById('siteNav');
    var toggle = document.getElementById('navToggle');
    if (nav && toggle) {
      toggle.addEventListener('click', function () {
        var open = nav.classList.toggle('open');
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
      });
      nav.querySelectorAll('.navlinks a').forEach(function (a) {
        a.addEventListener('click', function () { nav.classList.remove('open'); toggle.setAttribute('aria-expanded', 'false'); });
      });
    }
    var modal = document.getElementById('msgMeModal');
    function openModal() { if (modal) modal.classList.add('open'); }
    function closeModal() { if (modal) modal.classList.remove('open'); }
    document.querySelectorAll('[data-open-modal]').forEach(function (b) { b.addEventListener('click', openModal); });
    if (modal) {
      modal.querySelectorAll('[data-close-modal]').forEach(function (b) { b.addEventListener('click', closeModal); });
      var backdrop = modal.querySelector('.modal-backdrop');
      if (backdrop) backdrop.addEventListener('click', closeModal);
    }
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeModal(); });
  })();
</script>
</body>

</html>