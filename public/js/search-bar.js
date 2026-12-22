export function setupSearchBar() {
    const searchBar = document.getElementById('search-bar');
    const searchToggle = document.getElementById('search-toggle');
    const searchClose = document.getElementById('search-close');
    const searchPanel = document.getElementById('search-panel');
    const searchInput = document.getElementById('media-search');
    if (!searchBar || !searchToggle || !searchClose || !searchPanel || !searchInput) return;

    const mobileViewport = window.matchMedia('(max-width: 767px)');
    const updateScrollState = () => {
        searchBar.dataset.scrolled = String(window.scrollY > 12);
    };

    const setSearchOpen = (isOpen, focus = false) => {
        const mobileSearchOpen = mobileViewport.matches && isOpen;
        searchBar.dataset.searchOpen = String(mobileSearchOpen);
        searchPanel.hidden = mobileViewport.matches && !mobileSearchOpen;
        searchToggle.setAttribute('aria-expanded', String(isOpen));
        searchToggle.setAttribute('aria-label', isOpen ? 'Close search' : 'Open search');
        if (focus && mobileSearchOpen) searchInput.focus();
    };

    searchToggle.addEventListener('click', () => {
        const isOpen = searchToggle.getAttribute('aria-expanded') !== 'true';
        setSearchOpen(isOpen, isOpen);
    });
    searchClose.addEventListener('click', () => {
        setSearchOpen(false);
        searchToggle.focus();
    });

    document.addEventListener('keydown', event => {
        if (event.key !== 'Escape' || !mobileViewport.matches || searchPanel.hidden) return;
        setSearchOpen(false);
        searchToggle.focus();
    });

    mobileViewport.addEventListener('change', () => setSearchOpen(false));
    setSearchOpen(false);
    updateScrollState();
    window.addEventListener('scroll', updateScrollState, { passive: true });
}
