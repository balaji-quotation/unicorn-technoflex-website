(() => {
  const toggle = document.getElementById('menuToggle');
  const nav = document.getElementById('mainNav');
  if (toggle && nav) {
    toggle.addEventListener('click', () => {
      const open = nav.classList.toggle('open');
      toggle.setAttribute('aria-expanded', String(open));
      toggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
    });
    nav.querySelectorAll('a').forEach(a => a.addEventListener('click', () => {
      nav.classList.remove('open');
      toggle.setAttribute('aria-expanded', 'false');
    }));
  }
  document.querySelectorAll('[data-year]').forEach(el => el.textContent = new Date().getFullYear());
  if ('IntersectionObserver' in window) {
    const observer = new IntersectionObserver(entries => entries.forEach(entry => {
      if (entry.isIntersecting) { entry.target.classList.add('visible'); observer.unobserve(entry.target); }
    }), { threshold: .12 });
    document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
  } else document.querySelectorAll('.reveal').forEach(el => el.classList.add('visible'));
  const searchButton = document.getElementById('searchToggle');
  const searchPanel = document.getElementById('searchPanel');
  const searchInput = document.getElementById('siteSearch');
  const searchResults = document.getElementById('searchResults');
  const pages = Array.from(document.querySelectorAll('#mainNav a'), link => [
    link.textContent.replace('↗', '').trim(), link.href
  ]);
  if (searchButton && searchPanel) searchButton.addEventListener('click', () => {
    searchPanel.hidden = !searchPanel.hidden;
    searchButton.setAttribute('aria-expanded', String(!searchPanel.hidden));
    if (!searchPanel.hidden && searchInput) searchInput.focus();
  });
  if (searchInput && searchResults) searchInput.addEventListener('input', () => {
    const q = searchInput.value.trim().toLowerCase();
    searchResults.innerHTML = q ? pages.filter(p => p[0].toLowerCase().includes(q)).slice(0,8).map(p => `<a href="${p[1]}">${p[0]}</a>`).join('') || '<span>No matching pages</span>' : '';
  });
  const form = document.getElementById('quoteForm');
  if (form) form.addEventListener('submit', event => {
    if (event.submitter?.value === 'email') return;
    event.preventDefault();
    const fields = new FormData(form);
    const labels = {name:'Name', company:'Company', email:'Work email', country:'Country', part:'Part', material:'Material', 'process[]':'Process', sample_qty:'Sample quantity', production_qty:'Production quantity', destination:'Delivery location', target_date:'Target date', nda:'NDA requested', message:'Requirements'};
    const lines = ['Quotation enquiry for Unicorn Technoflex'];
    for (const [key, label] of Object.entries(labels)) {
      const value = fields.getAll(key).join(', ').trim();
      if (value) lines.push(label + ': ' + (key === 'nda' ? 'Yes' : value));
    }
    window.location.assign('https://wa.me/919727201111?text=' + encodeURIComponent(lines.join('\n')));
  });
})();

const groups = Array.from(document.querySelectorAll('.nav-group'));
for (const group of groups) {
  group.addEventListener('toggle', () => {
    if (group.open) groups.filter(other => other !== group).forEach(other => other.open = false);
  });
}
document.addEventListener('click', event => {
  groups.filter(group => !group.contains(event.target)).forEach(group => group.open = false);
});
document.addEventListener('keydown', event => {
  if (event.key !== 'Escape') return;
  const openGroup = groups.find(group => group.open);
  if (openGroup) {
    openGroup.open = false;
    openGroup.querySelector('summary').focus();
    return;
  }
  const panel = document.getElementById('searchPanel');
  if (!panel.hidden) {
    document.getElementById('searchToggle').click();
    document.getElementById('searchToggle').focus();
  } else if (document.getElementById('mainNav').classList.contains('open')) {
    document.getElementById('menuToggle').click();
    document.getElementById('menuToggle').focus();
  }
});

const whatsappWidget = document.querySelector('.whatsapp-widget');
if (whatsappWidget) {
  whatsappWidget.addEventListener('keydown', event => {
    if (event.key === 'Escape') {
      event.stopPropagation();
      whatsappWidget.open = false;
      whatsappWidget.querySelector('summary').focus();
    }
  });
  document.addEventListener('click', event => {
    if (!whatsappWidget.contains(event.target)) whatsappWidget.open = false;
  });
}
