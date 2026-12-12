(function () {
    const menu = document.querySelector('.menu');
    const navigation = document.querySelector('#navigation');
    if (!menu || !navigation) return;
    const servicesMenu = navigation.querySelector('.services-menu');
    const desktopMenu = window.matchMedia('(min-width: 1200px)');
    if (servicesMenu) {
        servicesMenu.addEventListener('pointerenter', event => { if (desktopMenu.matches && event.pointerType === 'mouse') servicesMenu.open = true; });
        servicesMenu.addEventListener('pointerleave', event => { if (!desktopMenu.matches || event.pointerType !== 'mouse') return; if (servicesMenu.contains(document.activeElement) && document.activeElement.matches(':focus-visible')) return; servicesMenu.open = false; });
    }
    function setMenu(open) { menu.setAttribute('aria-expanded', String(open)); navigation.classList.toggle('open', open); }
    menu.addEventListener('click', () => setMenu(menu.getAttribute('aria-expanded') === 'false'));
    navigation.addEventListener('click', event => { if (event.target.closest('a')) { if (servicesMenu) servicesMenu.open = false; setMenu(false); } });
    document.addEventListener('keydown', event => { if (event.key !== 'Escape') return; if (servicesMenu && servicesMenu.open && servicesMenu.contains(document.activeElement)) { servicesMenu.open = false; servicesMenu.querySelector('summary').focus(); } else if (menu.getAttribute('aria-expanded') === 'true') { setMenu(false); menu.focus(); } });
}());
