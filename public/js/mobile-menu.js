export function setupMobileMenu() {
    const mobileMenuButton = document.getElementById('mobile-menu-btn');
    const desktopMenuButton = document.getElementById('desktop-menu-btn');
    const sidebar = document.getElementById('site-sidebar');
    const backdrop = document.getElementById('sidebar-backdrop');
    const closeButton = document.getElementById('sidebar-close-btn');
    const headerBrand = document.getElementById('header-brand');
    const main = document.querySelector('main');
    const searchBar = document.getElementById('search-bar');

    if (!mobileMenuButton || !sidebar || !backdrop) return;

    const desktopViewport = window.matchMedia('(min-width: 1024px)');
    let mobileMenuOpen = false;
    let desktopMenuOpen = true;

    const syncMenuState = () => {
        const isDesktop = desktopViewport.matches;
        const isOpen = isDesktop ? desktopMenuOpen : mobileMenuOpen;
        sidebar.classList.toggle('-translate-x-full', !isOpen);
        sidebar.setAttribute('data-desktop-collapsed', String(isDesktop && !isOpen));
        backdrop.classList.toggle('hidden', isDesktop || !isOpen);
        sidebar.inert = !isOpen;
        mobileMenuButton.setAttribute('aria-expanded', String(!isDesktop && isOpen));
        desktopMenuButton?.setAttribute('aria-expanded', String(isDesktop && isOpen));
        desktopMenuButton?.setAttribute('aria-label', 'Buka navigasi');
        desktopMenuButton?.classList.toggle('hidden', !isDesktop || isOpen);
        desktopMenuButton?.classList.toggle('grid', isDesktop && !isOpen);
        headerBrand?.classList.toggle('lg:hidden', isDesktop && isOpen);
        searchBar?.setAttribute('data-sidebar-open', String(isDesktop && isOpen));
        document.body.classList.toggle('overflow-hidden', !isDesktop && isOpen);
        main?.setAttribute('data-sidebar-collapsed', String(isDesktop && !isOpen));
    };

    mobileMenuButton.addEventListener('click', () => {
        mobileMenuOpen = true;
        syncMenuState();
    });
    desktopMenuButton?.addEventListener('click', () => {
        desktopMenuOpen = !desktopMenuOpen;
        syncMenuState();
    });
    closeButton?.addEventListener('click', () => {
        if (desktopViewport.matches) desktopMenuOpen = false;
        else mobileMenuOpen = false;
        syncMenuState();
    });
    backdrop.addEventListener('click', () => {
        mobileMenuOpen = false;
        syncMenuState();
    });
    sidebar.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', () => {
            if (!desktopViewport.matches) {
                mobileMenuOpen = false;
                syncMenuState();
            }
        });
    });

    document.addEventListener('keydown', event => {
        if (event.key !== 'Escape') return;
        if (desktopViewport.matches) desktopMenuOpen = false;
        else mobileMenuOpen = false;
        syncMenuState();
    });

    desktopViewport.addEventListener('change', () => {
        mobileMenuOpen = false;
        syncMenuState();
    });
    syncMenuState();
}
