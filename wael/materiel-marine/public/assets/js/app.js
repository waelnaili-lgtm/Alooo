(() => {
  const toggle = document.querySelector('[data-nav-toggle]');
  const nav = document.querySelector('.nav');
  if (toggle && nav) {
    toggle.addEventListener('click', () => nav.classList.toggle('open'));
  }

  // Basic client-side validation helpers
  document.addEventListener('submit', (e) => {
    const form = e.target;
    if (!(form instanceof HTMLFormElement)) return;
    if (!form.hasAttribute('data-validate')) return;

    const required = [...form.querySelectorAll('[data-required]')];
    let ok = true;
    for (const el of required) {
      if (!(el instanceof HTMLInputElement || el instanceof HTMLTextAreaElement || el instanceof HTMLSelectElement)) continue;
      if (!String(el.value || '').trim()) {
        ok = false;
        el.focus();
        el.style.borderColor = 'rgba(255,77,109,.6)';
        break;
      }
    }

    if (!ok) {
      e.preventDefault();
      alert('Please fill in all required fields.');
    }
  });
})();

