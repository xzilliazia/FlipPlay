import { escapeHtml, resolveMediaImageUrl } from './api-config.js';
import { fetchMediaItems } from './media-data.js';

let mediaItems = [];
let activeAura = 'all';
let activeMediaType = 'all';
let mediaLoadRequestId = 0;
let searchDebounceTimer;

function setActiveSidebarLink(activeLink) {
    document.querySelectorAll('.sidebar-link').forEach(link => {
        if (link === activeLink) link.setAttribute('aria-current', 'page');
        else link.removeAttribute('aria-current');
    });
}

/**
 * Render one media card using the shared Vibe Grid poster layout.
 */
export function createMediaCardHtml(item) {
    return `
        <article class="group overflow-hidden rounded-xl border border-black/10 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:border-blue-300 hover:shadow-lg dark:border-white/10 dark:bg-[#242424] dark:hover:border-blue-500">
            <div class="relative aspect-[3/4] overflow-hidden bg-neutral-100 dark:bg-[#303030]">
                <img src="${escapeHtml(resolveMediaImageUrl(item.image))}" alt="${escapeHtml(item.title)} poster" class="h-full w-full object-cover transition duration-500 group-hover:scale-105" loading="lazy">
            </div>
            <div class="min-h-14 p-2.5">
                <h3 class="line-clamp-2 text-xs font-normal leading-snug text-neutral-900 group-hover:text-blue-700 dark:text-white dark:group-hover:text-blue-300 sm:text-sm">${escapeHtml(item.title)}</h3>
            </div>
        </article>
    `;
}

function renderMediaGrid() {
    const mediaGrid = document.getElementById('media-grid');
    const mediaStatus = document.getElementById('media-status');
    const searchInput = document.getElementById('media-search');
    if (!mediaGrid || !mediaStatus || !searchInput) return;

    const searchTerm = searchInput.value.trim().toLocaleLowerCase();
    const matchingItems = mediaItems.filter(item => {
        const matchesTitle = item.title.toLocaleLowerCase().includes(searchTerm);
        const matchesAura = activeAura === 'all' || item.aura === activeAura;
        const matchesType = activeMediaType === 'all' ||
            item.type.toLocaleLowerCase() === activeMediaType.toLocaleLowerCase() ||
            (activeMediaType === 'Drama' && item.type === 'Anime' && item.genres.includes('Drama'));
        return matchesTitle && matchesAura && matchesType;
    });

    mediaGrid.innerHTML = matchingItems.map(createMediaCardHtml).join('');

    mediaStatus.textContent = matchingItems.length
        ? ''
        : 'No titles match your search. Try another title or aura.';
}

function setupMediaFilters() {
    const searchInput = document.getElementById('media-search');
    const auraButtons = document.querySelectorAll('.aura-filter');
    if (!searchInput || !auraButtons.length) return;

    searchInput.addEventListener('input', () => {
        window.clearTimeout(searchDebounceTimer);
        searchDebounceTimer = window.setTimeout(() => loadMedia(searchInput.value), 600);
    });
    auraButtons.forEach(button => {
        button.addEventListener('click', () => {
            activeAura = button.dataset.aura || 'all';
            auraButtons.forEach(auraButton => {
                const isActive = auraButton === button;
                auraButton.setAttribute('aria-pressed', String(isActive));
                auraButton.classList.toggle('border-blue-600', isActive);
                auraButton.classList.toggle('bg-blue-600', isActive);
                auraButton.classList.toggle('text-white', isActive);
                auraButton.classList.toggle('dark:border-blue-400', isActive);
                auraButton.classList.toggle('dark:bg-blue-500', isActive);
                auraButton.classList.toggle('hover:bg-blue-500', isActive);
                auraButton.classList.toggle('border-black/10', !isActive);
                auraButton.classList.toggle('bg-white', !isActive);
                auraButton.classList.toggle('text-neutral-800', !isActive);
                auraButton.classList.toggle('hover:border-neutral-500', !isActive);
                auraButton.classList.toggle('hover:bg-neutral-100', !isActive);
                auraButton.classList.toggle('dark:border-white/10', !isActive);
                auraButton.classList.toggle('dark:bg-[#242424]', !isActive);
                auraButton.classList.toggle('dark:text-neutral-200', !isActive);
                auraButton.classList.toggle('dark:hover:border-neutral-400', !isActive);
                auraButton.classList.toggle('dark:hover:text-white', !isActive);
            });
            renderMediaGrid();
        });
    });
}

function setupSidebarTitleFilters() {
    document.querySelectorAll('.sidebar-link').forEach(link => {
        link.addEventListener('click', () => {
            setActiveSidebarLink(link);
            if (link.dataset.mediaType) {
                activeMediaType = link.dataset.mediaType;
                renderMediaGrid();
            }
        });
    });
}

async function loadMedia(searchText = '') {
    const mediaGrid = document.getElementById('media-grid');
    const mediaStatus = document.getElementById('media-status');
    const mediaError = document.getElementById('media-error');
    const mediaErrorMessage = document.getElementById('media-error-message');
    if (!mediaGrid || !mediaStatus || !mediaError || !mediaErrorMessage) return;
    const requestId = ++mediaLoadRequestId;

    mediaError.classList.add('hidden');
    mediaGrid.setAttribute('aria-busy', 'true');
    mediaGrid.innerHTML = '';
    mediaStatus.textContent = searchText.trim() ? 'Searching FlipPlay...' : 'Loading your grid...';

    try {
        const fetchedItems = await fetchMediaItems(searchText);
        if (requestId !== mediaLoadRequestId) return;
        mediaItems = fetchedItems;
        renderMediaGrid();
    } catch (error) {
        if (requestId !== mediaLoadRequestId) return;
        mediaStatus.textContent = '';
        mediaErrorMessage.textContent = `Could not load titles from FlipPlay API. ${error.message} Please try again in a moment.`;
        mediaError.classList.remove('hidden');
    } finally {
        if (requestId === mediaLoadRequestId) mediaGrid.setAttribute('aria-busy', 'false');
    }
}

export function setupVibeGrid() {
    setupMediaFilters();
    setupSidebarTitleFilters();
    document.getElementById('media-retry')?.addEventListener('click', () => {
        loadMedia(document.getElementById('media-search')?.value || '');
    });
    loadMedia(document.getElementById('media-search')?.value || '');
}
