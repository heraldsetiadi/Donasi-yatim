</main>
<footer class="site-footer">
  <?= t('footer_copy') ?>
</footer>
<script src="/assets/js/app.js?v=2"></script>

<script>
(function () {
  const KURS_USD = 16000;
  let currentCurr = 'IDR';

  function formatMoney(idr, curr) {
    if (curr === 'USD') {
      return (idr / KURS_USD).toLocaleString('en-US', {
        style: 'currency',
        currency: 'USD',
        maximumFractionDigits: 2
      });
    }
    return 'Rp ' + idr.toLocaleString('id-ID');
  }

  function updateButtons(curr) {
    document.querySelectorAll('.curr-btn').forEach(btn => {
      const active = btn.dataset.curr === curr;
      btn.classList.toggle('active', active);
      btn.style.background = active ? '#FBBF24' : 'transparent';
      btn.style.color = active ? '#0F172A' : '#FFFFFF';
      btn.style.borderColor = active ? '#FBBF24' : 'rgba(255,255,255,0.35)';
    });
  }

  window.toggleCurrency = function (curr) {
    currentCurr = curr;
    updateButtons(curr);
    document.querySelectorAll('[data-idr]').forEach(el => {
      const idr = Number(el.getAttribute('data-idr') || 0);
      el.textContent = formatMoney(idr, curr);
    });
    window.hitungDampak();
  };

  window.hitungDampak = function () {
    const input = document.getElementById('impactAmount');
    const label = document.getElementById('impactLabel');
    const output = document.getElementById('impactResult');
    if (!input || !output) return;

    const nominal = Math.max(0, Number(input.value || 0));
    if (label) {
      label.setAttribute('data-idr', String(nominal));
      label.textContent = formatMoney(nominal, currentCurr);
    }

    const paketMakan = Math.floor(nominal / 25000);
    const santunan = Math.floor(nominal / 150000);
    const nominalText = formatMoney(nominal, currentCurr);

    output.innerHTML =
      nominal < 25000
        ? 'Masukkan minimal <strong>Rp 25.000</strong> untuk melihat estimasi dampak.'
        : '<?= t('sim_res_1') ?> <strong>' + nominalText + '</strong>, estimasi dampak: <strong>' + paketMakan + '</strong> <?= t('sim_res_3') ?> <strong>' + santunan + '</strong> <?= t('sim_res_4') ?>.';
  };

  document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.stat strong').forEach(el => {
      const raw = el.textContent.trim();
      const isNegative = raw.startsWith('-') || raw.includes('Rp -');
      const digits = raw.replace(/[^\d]/g, '');
      if (digits) {
        el.setAttribute('data-idr', String(isNegative ? -Number(digits) : Number(digits)));
      }
    });
    const slider = document.getElementById('impactAmount');
    if (slider) slider.oninput = window.hitungDampak;
    updateButtons(currentCurr);
    window.hitungDampak();
  });
})();
</script>


<script>
/* auto-close-nav */
document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('header a, nav a, .nav a, .nav-links a, .mobile-menu a').forEach(function (link) {
    link.addEventListener('click', function () {
      document.querySelectorAll('nav, .nav, .nav-links, .mobile-menu, .nav-menu').forEach(function (el) {
        el.classList.remove('open', 'active', 'show');
      });
      var btn = document.querySelector('.menu-toggle, .nav-toggle, .hamburger, button[aria-expanded="true"]');
      if (btn) btn.setAttribute('aria-expanded', 'false');
    });
  });
});
</script>
</body>
</html>
