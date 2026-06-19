// ADV — app.js

// Sidebar toggle (mobile)
document.addEventListener('DOMContentLoaded', function () {

  const sidebar  = document.getElementById('advSidebar');
  const toggler  = document.getElementById('sidebarToggler');
  const overlay  = document.getElementById('sidebarOverlay');

  if (toggler && sidebar) {
    toggler.addEventListener('click', () => {
      sidebar.classList.toggle('open');
      if (overlay) overlay.classList.toggle('d-none');
    });
  }

  if (overlay) {
    overlay.addEventListener('click', () => {
      sidebar.classList.remove('open');
      overlay.classList.add('d-none');
    });
  }

  // Active nav link
  const links = document.querySelectorAll('.adv-nav-link');
  const path  = window.location.pathname;
  links.forEach(link => {
    if (link.getAttribute('href') && path.startsWith(link.getAttribute('href'))) {
      link.classList.add('active');
    }
  });

  // Tooltips Bootstrap
  const tooltipEls = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
  tooltipEls.map(el => new bootstrap.Tooltip(el, { trigger: 'hover' }));

  // Auto-dismiss alerts
  setTimeout(() => {
    document.querySelectorAll('.alert-auto').forEach(el => {
      const bsAlert = bootstrap.Alert.getOrCreateInstance(el);
      if (bsAlert) bsAlert.close();
    });
  }, 4000);

  // Animate stat numbers
  document.querySelectorAll('.stat-value[data-target]').forEach(el => {
    const target = parseInt(el.dataset.target);
    let current  = 0;
    const step   = Math.ceil(target / 40);
    const timer  = setInterval(() => {
      current += step;
      if (current >= target) { current = target; clearInterval(timer); }
      el.textContent = current.toLocaleString('pt-BR');
    }, 25);
  });
});
