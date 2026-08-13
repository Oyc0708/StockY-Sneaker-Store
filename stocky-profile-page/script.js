// script.js - controls sidebar, modals and small UI bindings

document.addEventListener('DOMContentLoaded', () => {
  // sidebar nav
  document.querySelectorAll('.sidebar-nav .nav-item').forEach(item => {
    item.addEventListener('click', (e) => {
      e.preventDefault();
      const target = item.dataset.content;
      if (!target) return;
      document.querySelectorAll('.sidebar-nav .nav-item').forEach(n => n.classList.remove('active'));
      document.querySelectorAll('.content-area').forEach(c => c.classList.remove('active'));
      item.classList.add('active');
      document.getElementById(target).classList.add('active');
    });
  });

  // theme bootstrap
  const saved = localStorage.getItem('theme') || 'dark';
  document.documentElement.setAttribute('data-theme', saved);
  const darkBtn = document.getElementById('dark-toggle');
  if (darkBtn) darkBtn.textContent = (saved === 'dark') ? 'Turn Off' : 'Turn On';
  darkBtn?.addEventListener('click', () => {
    const cur = document.documentElement.getAttribute('data-theme') || 'dark';
    const next = cur === 'dark' ? 'light' : 'dark';
    document.documentElement.setAttribute('data-theme', next);
    localStorage.setItem('theme', next);
    darkBtn.textContent = (next === 'dark') ? 'Turn Off' : 'Turn On';
  });

  // modal helpers
  const backdrop = document.getElementById('modal-backdrop');
  function openModal(modal) {
    if (!modal) return;
    modal.setAttribute('aria-hidden', 'false');
    backdrop.setAttribute('aria-hidden', 'false');
  }
  function closeModal(modal) {
    if (!modal) return;
    modal.setAttribute('aria-hidden', 'true');
    backdrop.setAttribute('aria-hidden', 'true');
  }
  document.querySelectorAll('[data-close]').forEach(btn => {
    btn.addEventListener('click', () => {
      const sel = btn.getAttribute('data-close');
      const modal = document.querySelector(sel);
      closeModal(modal);
    });
  });
  backdrop?.addEventListener('click', () => {
    document.querySelectorAll('.modal[aria-hidden="false"]').forEach(m => m.setAttribute('aria-hidden', 'true'));
    backdrop.setAttribute('aria-hidden', 'true');
  });

  // ----- Address modal open (add)
  document.getElementById('addr-add-btn')?.addEventListener('click', () => {
    document.getElementById('addr-modal-title').textContent = 'Add Address';
    document.getElementById('addr-id').value = -1;
    document.getElementById('addr-form').reset();
    openModal(document.getElementById('addr-modal'));
  });

  // address edit buttons (delegation)
  document.getElementById('address-list')?.addEventListener('click', (e) => {
    if (e.target.classList.contains('addr-edit')) {
      const id = e.target.getAttribute('data-id');
      // fetch existing values from DOM (we rendered them server-side in data attributes)
      const parent = e.target.closest('.address-item');
      if (!parent) return;
      document.getElementById('addr-modal-title').textContent = 'Edit Address';
      document.getElementById('addr-id').value = parent.getAttribute('data-id');
      document.getElementById('addr-fullname').value = parent.querySelector('h4 span')?.innerText || '';
      // to be safe, populate by reading the <p> lines from markup
      const pEls = parent.querySelectorAll('p');
      const line1 = pEls[0]?.innerText || '';
      const cityStatePostal = pEls[1]?.innerText || '';
      const countryPhone = pEls[2]?.innerText || '';
      // simple parsing - best-effort
      document.getElementById('addr-line1').value = line1;
      // city/state/postal parsing (naive)
      const parts = cityStatePostal.split(',');
      document.getElementById('addr-city').value = parts[0]?.trim() || '';
      const rest = (parts[1] || '').trim().split(' ');
      document.getElementById('addr-state').value = rest.slice(0, -1).join(' ') || '';
      document.getElementById('addr-postal').value = rest.slice(-1)[0] || '';
      // country & phone parsing:
      const cp = countryPhone.split('•');
      document.getElementById('addr-country').value = (cp[0]||'').trim();
      document.getElementById('addr-phone').value = (cp[1]||'').trim();
      openModal(document.getElementById('addr-modal'));
    }
  });

  // sizes modal open
  document.getElementById('sizes-edit-btn')?.addEventListener('click', () => {
    openModal(document.getElementById('sizes-modal'));
  });
  document.getElementById('sizes-set-shoe')?.addEventListener('click', (e) => { e.preventDefault(); openModal(document.getElementById('sizes-modal')); });
  document.getElementById('sizes-set-apparel')?.addEventListener('click', (e) => { e.preventDefault(); openModal(document.getElementById('sizes-modal')); });

  // favorites modal
  document.getElementById('fav-create-list-btn')?.addEventListener('click', () => openModal(document.getElementById('favorites-modal')));

  // portfolio modal
  document.getElementById('pf-add-item-btn')?.addEventListener('click', () => openModal(document.getElementById('portfolio-modal')));
});
