const menuToggle = document.querySelector('[data-menu-toggle]');
const siteMenu = document.querySelector('[data-site-menu]');

if (menuToggle && siteMenu) {
    const setMenu = (open) => {
        siteMenu.classList.toggle('is-open', open);
        menuToggle.setAttribute('aria-expanded', String(open));
    };
    siteMenu.classList.add('is-ready');
    menuToggle.hidden = false;
    menuToggle.addEventListener('click', () => setMenu(menuToggle.getAttribute('aria-expanded') !== 'true'));
    siteMenu.addEventListener('click', (event) => {
        if (event.target.closest('a')) setMenu(false);
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && menuToggle.getAttribute('aria-expanded') === 'true') {
            setMenu(false);
            menuToggle.focus();
        }
    });
}

const gallery = document.querySelector('[data-gallery]');

if (gallery) {
    const filterBar = gallery.querySelector('[data-filters]');
    const filterButtons = [...filterBar.querySelectorAll('[data-category]')];
    const figures = [...gallery.querySelectorAll('[data-photo-category]')];
    const count = gallery.querySelector('[data-gallery-count]');
    const empty = gallery.querySelector('[data-gallery-empty]');
    const lightbox = gallery.querySelector('[data-lightbox]');
    const large = lightbox.querySelector('[data-large]');
    const title = lightbox.querySelector('[data-title]');
    const credit = lightbox.querySelector('[data-credit]');
    const position = lightbox.querySelector('[data-position]');
    const close = lightbox.querySelector('[data-close]');
    const previous = lightbox.querySelector('[data-prev]');
    const next = lightbox.querySelector('[data-next]');
    let activePhotos = [];
    let current = 0;
    let opener = null;

    function filterPhotos(category) {
        for (const button of filterButtons) {
            button.setAttribute('aria-pressed', String(button.dataset.category === category));
        }
        for (const figure of figures) {
            figure.hidden = category !== 'all' && figure.dataset.photoCategory !== category;
        }
        const visible = figures.filter((figure) => !figure.hidden);
        activePhotos = visible.map((figure) => figure.querySelector('[data-photo]')).filter(Boolean);
        const total = visible.length;
        count.textContent = total + (total === 1 ? ' photographie' : ' photographies');
        empty.hidden = total !== 0;
    }

    function showPhoto(index) {
        const total = activePhotos.length;
        if (!total) return;
        current = (index + total) % total;
        const item = activePhotos[current];
        large.src = item.href;
        large.alt = item.dataset.alt;
        title.textContent = item.dataset.title;
        credit.href = item.dataset.source;
        credit.textContent = item.dataset.author + ' · Pexels';
        position.textContent = (current + 1) + ' / ' + total;
        previous.disabled = total === 1;
        next.disabled = total === 1;
    }

    filterBar.hidden = false;
    filterPhotos('all');
    for (const button of filterButtons) {
        button.addEventListener('click', () => filterPhotos(button.dataset.category));
    }
    gallery.addEventListener('click', (event) => {
        const item = event.target.closest('[data-photo]');
        const index = activePhotos.indexOf(item);
        if (index === -1 || typeof lightbox.showModal !== 'function'
            || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
        event.preventDefault();
        opener = item;
        showPhoto(index);
        lightbox.showModal();
        close.focus();
    });
    close.addEventListener('click', () => lightbox.close());
    previous.addEventListener('click', () => showPhoto(current - 1));
    next.addEventListener('click', () => showPhoto(current + 1));
    lightbox.addEventListener('click', (event) => {
        if (event.target === lightbox) lightbox.close();
    });
    lightbox.addEventListener('keydown', (event) => {
        if (event.key === 'ArrowLeft' || event.key === 'ArrowRight') {
            event.preventDefault();
            showPhoto(current + (event.key === 'ArrowLeft' ? -1 : 1));
        }
    });
    lightbox.addEventListener('close', () => {
        large.removeAttribute('src');
        opener?.focus({ preventScroll: true });
    });
}

document.addEventListener('submit', (event) => {
    const message = event.target.dataset.confirm;
    if (message && !window.confirm(message)) event.preventDefault();
});

const bookingForm = document.querySelector('[data-booking-form]');
const bookingPreview = document.querySelector('[data-booking-preview]');

if (bookingForm && bookingPreview) {
    const service = bookingForm.querySelector('[data-booking-service]');
    const pack = bookingForm.querySelector('[data-booking-pack]');
    const date = bookingForm.querySelector('[data-booking-date]');
    const formatDate = new Intl.DateTimeFormat('fr-MA', { dateStyle: 'long', timeZone: 'UTC' });
    const updateBookingPreview = () => {
        const option = pack.selectedOptions[0];
        bookingPreview.querySelector('[data-preview-service]').textContent = service.value ? service.selectedOptions[0].textContent : 'À choisir';
        bookingPreview.querySelector('[data-preview-pack]').textContent = option?.dataset.packName || 'À choisir';
        bookingPreview.querySelector('[data-preview-price]').textContent = option?.dataset.packPrice || 'À déterminer';
        const selectedDate = date.value ? new Date(date.value + 'T12:00:00Z') : null;
        bookingPreview.querySelector('[data-preview-date]').textContent = selectedDate && !Number.isNaN(selectedDate.getTime())
            ? formatDate.format(selectedDate)
            : 'À choisir';
    };
    bookingForm.addEventListener('input', updateBookingPreview);
    bookingForm.addEventListener('change', updateBookingPreview);
    updateBookingPreview();
}
