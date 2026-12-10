import './bootstrap';
import { initThemeToggle } from './theme';
import { initImageFallbacks } from './image-fallback';

initThemeToggle();
initImageFallbacks();

const authBackgroundKey = 'campus-find:auth-background';
const authScrollKey = 'campus-find:auth-scroll';
const authPaths = new Set(['/login', '/register', '/admin/login']);
const currentPath = window.location.pathname.replace(/\/+$/, '') || '/';

if (document.body.hasAttribute('data-auth-page')) {
    let backgroundPath = sessionStorage.getItem(authBackgroundKey) || '/';
    const backgroundUrl = new URL(backgroundPath, window.location.origin);

    if (
        backgroundUrl.origin !== window.location.origin
        || authPaths.has(backgroundUrl.pathname.replace(/\/+$/, '') || '/')
    ) {
        backgroundUrl.href = new URL('/', window.location.origin).href;
    }

    const frame = document.createElement('iframe');
    frame.className = 'auth-background-frame';
    frame.title = 'Latar halaman sebelumnya';
    frame.setAttribute('aria-hidden', 'true');
    frame.setAttribute('scrolling', 'no');
    frame.tabIndex = -1;
    frame.src = backgroundUrl.href;
    frame.addEventListener('load', () => {
        if (frame.contentWindow) {
            const scrollPosition = Number(sessionStorage.getItem(authScrollKey)) || 0;
            frame.contentWindow.scrollTo(0, scrollPosition);
        }
    }, { once: true });

    const overlay = document.createElement('div');
    overlay.className = 'auth-background-overlay';
    overlay.setAttribute('aria-hidden', 'true');

    document.body.prepend(frame, overlay);
} else {
    document.addEventListener('click', (event) => {
        if (!(event.target instanceof Element)) return;

        const link = event.target.closest('a[href]');
        if (!link) return;

        const destination = new URL(link.href, window.location.href);
        const destinationPath = destination.pathname.replace(/\/+$/, '') || '/';

        if (destination.origin !== window.location.origin || !authPaths.has(destinationPath)) {
            return;
        }

        sessionStorage.setItem(
            authBackgroundKey,
            `${window.location.pathname}${window.location.search}${window.location.hash}`,
        );
        sessionStorage.setItem(authScrollKey, String(window.scrollY));
    });
}

/* ==========================================================
   Menu ☰ di navbar (layar kecil)
   ========================================================== */
const menuToggle = document.querySelector('[data-mobile-menu-toggle]');
const mobileMenu = document.getElementById('mobile-menu');

function setMobileMenu(open) {
    mobileMenu.hidden = !open;
    menuToggle.setAttribute('aria-expanded', String(open));
    menuToggle.setAttribute('aria-label', open ? 'Tutup menu' : 'Buka menu');
    menuToggle.querySelector('[data-icon-open]').classList.toggle('hidden', open);
    menuToggle.querySelector('[data-icon-close]').classList.toggle('hidden', !open);
}

if (menuToggle && mobileMenu) {
    menuToggle.addEventListener('click', () => setMobileMenu(mobileMenu.hidden));

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !mobileMenu.hidden) {
            setMobileMenu(false);
            menuToggle.focus();
        }
    });

    // Tutup otomatis kalau layar dilebarkan sampai menu desktop muncul
    window.matchMedia('(min-width: 1024px)').addEventListener('change', (event) => {
        if (event.matches) setMobileMenu(false);
    });
}
