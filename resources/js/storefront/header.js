const header = document.querySelector('#siteHeader');
const progress = document.querySelector('#scrollProgress');
const menuToggle = document.querySelector('#menuToggle');
const mobileNav = document.querySelector('#mobileNav');
const searchPanel = document.querySelector('#searchPanel');
const searchInput = document.querySelector('#searchInput');
const searchOpen = document.querySelector('#searchOpen');
const searchClose = document.querySelector('#searchClose');
let scrollQueued = false;
let previousFocus = null;

function updateScrollChrome() {
    const top = window.scrollY || document.documentElement.scrollTop;
    // Inner-page header is sticky in normal flow; only the home header becomes fixed over the hero.
    const isInnerHeader = header?.classList.contains('av-site-header--inner');
    header?.classList.toggle('av-scrolled', top > 45 && !isInnerHeader);
    if (progress) {
        const max = document.documentElement.scrollHeight - window.innerHeight;
        const ratio = max > 0 ? Math.min(1, Math.max(0, top / max)) : 0;
        progress.style.transform = 'scaleX(' + ratio + ')';
    }
    scrollQueued = false;
}

window.addEventListener('scroll', () => {
    if (scrollQueued) return;
    scrollQueued = true;
    window.requestAnimationFrame(updateScrollChrome);
}, { passive: true });
updateScrollChrome();

function closeMobileNav() {
    mobileNav?.classList.remove('av-open');
    menuToggle?.setAttribute('aria-expanded', 'false');
}
menuToggle?.addEventListener('click', () => {
    const isOpen = mobileNav?.classList.toggle('av-open') ?? false;
    menuToggle.setAttribute('aria-expanded', String(isOpen));
});
mobileNav?.querySelectorAll('a').forEach((link) => link.addEventListener('click', closeMobileNav));
document.addEventListener('click', (event) => {
    if (mobileNav?.classList.contains('av-open') && !event.target.closest('#mobileNav') && !event.target.closest('#menuToggle')) closeMobileNav();
});

function openSearch() {
    if (!searchPanel) return;
    previousFocus = document.activeElement;
    searchPanel.classList.add('av-open');
    searchPanel.setAttribute('aria-hidden', 'false');
    document.body.classList.add('av-dialog-open');
    window.setTimeout(() => searchInput?.focus(), 80);
}
function closeSearch() {
    if (!searchPanel) return;
    searchPanel.classList.remove('av-open');
    searchPanel.setAttribute('aria-hidden', 'true');
    document.body.classList.remove('av-dialog-open');
    previousFocus?.focus?.();
}
searchOpen?.addEventListener('click', openSearch);
searchClose?.addEventListener('click', closeSearch);
searchPanel?.addEventListener('click', (event) => { if (event.target === searchPanel) closeSearch(); });
document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') { closeSearch(); closeMobileNav(); }
});
