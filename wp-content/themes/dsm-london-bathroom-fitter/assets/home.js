const menu = document.querySelector('.menu');
const navigation = document.querySelector('#navigation');
const servicesMenu = navigation.querySelector('.services-menu');
const desktopMenu = window.matchMedia('(min-width: 1200px)');
servicesMenu.addEventListener('pointerenter', event => {
  if (desktopMenu.matches && event.pointerType === 'mouse') servicesMenu.open = true;
});
servicesMenu.addEventListener('pointerleave', event => {
  if (!desktopMenu.matches || event.pointerType !== 'mouse') return;
  if (servicesMenu.contains(document.activeElement) && document.activeElement.matches(':focus-visible')) return;
  servicesMenu.open = false;
});
function setMenu(open) {
  menu.setAttribute('aria-expanded', String(open));
  navigation.classList.toggle('open', open);
}
menu.addEventListener('click', () => setMenu(menu.getAttribute('aria-expanded') === 'false'));
navigation.addEventListener('click', event => {
  if (event.target.closest('a')) {
    servicesMenu.open = false;
    setMenu(false);
  }
});
document.addEventListener('keydown', event => {
  if (event.key !== 'Escape') return;
  const services = navigation.querySelector('.services-menu');
  if (services.open && services.contains(document.activeElement)) {
    services.open = false;
    services.querySelector('summary').focus();
  } else if (menu.getAttribute('aria-expanded') === 'true') {
    setMenu(false);
    menu.focus();
  }
});
document.querySelectorAll('[data-service]').forEach(link => {
  link.addEventListener('click', () => {
    document.querySelector('#quote-service').value = link.dataset.service;
  });
});
const quoteForm = document.querySelector('#quote');
if (quoteForm instanceof HTMLFormElement && window.dsmQuote) {
  const submit = quoteForm.querySelector('button[type=submit]');
  const status = quoteForm.querySelector('#quote-delivery');
  status.setAttribute('role', 'status');
  status.textContent = '';
  submit.disabled = false;
  quoteForm.addEventListener('submit', async event => {
    event.preventDefault();
    const form = new FormData(event.currentTarget);
    form.set('action', 'dsm_send_quote');
    form.set('nonce', window.dsmQuote.nonce);
    submit.disabled = true;
    status.textContent = 'Sending your request…';
    try {
      const response = await fetch(window.dsmQuote.url, { method: 'POST', body: form });
      const result = await response.json();
      status.textContent = result.data || 'Please refresh the page and try again.';
      if (result.success) quoteForm.reset();
    } catch {
      status.textContent = 'Could not confirm submission. Please check your connection.';
    } finally {
      submit.disabled = false;
    }
  });
}
// On the homepage the section links are fragments; service and blog pages use full URLs.
const homeSectionLink = navigation.querySelector('.nav-home');
if (homeSectionLink && navigation.querySelector('a[href="#areas"]')) {
    const sectionLinks = [homeSectionLink, ...navigation.querySelectorAll(':scope > a[href^="#"]:not(.nav-home)')];
    function updateSectionHighlight() {
        const selected = sectionLinks.find(link => link.hash === location.hash) || homeSectionLink;
        for (const link of sectionLinks) {
            link.classList.toggle('nav-home', link === selected);
            if (link === selected) link.setAttribute('aria-current', 'location');
            else link.removeAttribute('aria-current');
        }
    }
    window.addEventListener('hashchange', updateSectionHighlight);
    window.addEventListener('pageshow', updateSectionHighlight);
    updateSectionHighlight();
}
