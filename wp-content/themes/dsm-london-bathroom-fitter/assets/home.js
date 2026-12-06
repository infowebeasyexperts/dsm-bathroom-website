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
if (quoteForm) {
  quoteForm.querySelector('button[type=submit]').disabled = false;
  quoteForm.addEventListener('submit', event => {
    event.preventDefault();
    const form = new FormData(event.currentTarget);
    const body = [
      'Hello DSM,', '',
      'I would like to request a bathroom quote.', '',
      'Name: ' + form.get('name'),
      'Email: ' + form.get('email'),
      'Postcode: ' + form.get('postcode'),
      'Service: ' + (form.get('service') || 'To be discussed'), '',
      form.get('details')
    ].join('\r\n');
    window.location.href = 'mailto:dsmcity7sale@gmail.com?subject=' +
      encodeURIComponent('Bathroom quote request') + '&body=' + encodeURIComponent(body);
  });
}
