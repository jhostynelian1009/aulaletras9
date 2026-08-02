import 'bootstrap';
import './bootstrap';

/* ------------------------------------------------
   Sidebar toggle
   ------------------------------------------------ */
document.addEventListener('DOMContentLoaded', () => {
  const sidebar   = document.getElementById('alSidebar');
  const overlay   = document.getElementById('alOverlay');
  const hamburger = document.getElementById('alHamburger');

  function openSidebar () {
    sidebar?.classList.add('is-open');
    overlay?.classList.add('is-open');
    document.body.style.overflow = 'hidden';
  }

  function closeSidebar () {
    sidebar?.classList.remove('is-open');
    overlay?.classList.remove('is-open');
    document.body.style.overflow = '';
  }

  hamburger?.addEventListener('click', openSidebar);
  overlay?.addEventListener('click', closeSidebar);

  /* ------------------------------------------------
     Password reveal toggle
     ------------------------------------------------ */
  document.querySelectorAll('[data-password-toggle]').forEach(btn => {
    const target = document.getElementById(btn.dataset.passwordToggle);
    if (!target) return;
    btn.addEventListener('click', () => {
      const isText = target.type === 'text';
      target.type = isText ? 'password' : 'text';
      const icon = btn.querySelector('i');
      if (icon) {
        icon.classList.toggle('bi-eye', isText);
        icon.classList.toggle('bi-eye-slash', !isText);
      }
    });
  });

  /* ------------------------------------------------
     Form submit loading indicator
     ------------------------------------------------ */
  document.querySelectorAll('form[data-loading-btn]').forEach(form => {
    form.addEventListener('submit', () => {
      if (typeof form.checkValidity === 'function' && !form.checkValidity()) {
        return;
      }
      const btn = form.querySelector('[type=submit]');
      if (btn) {
        setTimeout(() => {
          btn.disabled = true;
          const spinner = btn.querySelector('.al-spinner');
          if (spinner) spinner.style.display = 'inline-block';
        }, 0);
      }
    });
  });

  /* ------------------------------------------------
     Confirm destructive actions
     ------------------------------------------------ */
  document.querySelectorAll('[data-confirm]').forEach(el => {
    el.addEventListener('click', e => {
      if (!confirm(el.dataset.confirm || '¿Está seguro de realizar esta acción?')) {
        e.preventDefault();
      }
    });
  });

  document.querySelectorAll('form[data-confirm]').forEach(form => {
    form.addEventListener('submit', e => {
      if (!confirm(form.dataset.confirm || '¿Está seguro de realizar esta acción?')) {
        e.preventDefault();
      }
    });
  });

  /* ------------------------------------------------
     Auto-dismiss alerts after 6 s
     ------------------------------------------------ */
  document.querySelectorAll('.alert.alert-success').forEach(alert => {
    setTimeout(() => {
      const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
      bsAlert?.close();
    }, 6000);
  });
});
