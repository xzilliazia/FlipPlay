import { fetchKitsuCategory } from './providers/kitsu-media-data.js';
import { createMediaCardHtml } from './vibe-grid.js';

const SEARCH_DEBOUNCE_MS = 600;
const sectionRequestIds = new WeakMap();
let kitsuSearchDebounceTimer;

/**
 * Load one Kitsu category grid with race-safe request tracking, loading status, and retryable error handling.
 */
async function loadKitsuSection(sectionElement, searchText = '') {
    const categoryKey = sectionElement.dataset.kitsuCategory;
    const categoryTitle = sectionElement.dataset.kitsuTitle || categoryKey;
    const gridElement = sectionElement.querySelector('[data-kitsu-grid]');
    const statusElement = sectionElement.querySelector('[data-kitsu-status]');
    const errorBox = sectionElement.querySelector('[data-kitsu-error]');
    const errorMessage = sectionElement.querySelector('[data-kitsu-error-message]');
    if (!categoryKey || !gridElement || !statusElement || !errorBox || !errorMessage) return;

    const requestId = (sectionRequestIds.get(sectionElement) || 0) + 1;
    sectionRequestIds.set(sectionElement, requestId);

    errorBox.classList.add('hidden');
    gridElement.setAttribute('aria-busy', 'true');
    gridElement.innerHTML = '';
    statusElement.textContent = searchText.trim()
        ? `Searching ${categoryTitle}...`
        : `Loading ${categoryTitle}...`;

    try {
        const items = await fetchKitsuCategory(categoryKey, searchText);
        if (sectionRequestIds.get(sectionElement) !== requestId) return;
        gridElement.innerHTML = items.map(createMediaCardHtml).join('');
        statusElement.textContent = items.length ? '' : `No ${categoryTitle} titles match your search.`;
    } catch (error) {
        if (sectionRequestIds.get(sectionElement) !== requestId) return;
        statusElement.textContent = '';
        errorMessage.textContent = `Could not load ${categoryTitle} from Kitsu. ${error.message}`;
        errorBox.classList.remove('hidden');
    } finally {
        if (sectionRequestIds.get(sectionElement) === requestId) {
            gridElement.setAttribute('aria-busy', 'false');
        }
    }
}

/**
 * Reload all Kitsu category grids using the current search input value.
 */
function loadAllKitsuSections(sections, searchText = '') {
    sections.forEach(sectionElement => loadKitsuSection(sectionElement, searchText));
}

/**
 * Initialize all Kitsu category grids and bind the shared header search input.
 */
export function setupKitsuGrids() {
    const sections = [...document.querySelectorAll('[data-kitsu-section]')];
    if (!sections.length) return;

    const searchInput = document.getElementById('media-search');
    const getSearchValue = () => searchInput?.value || '';

    sections.forEach(sectionElement => {
        const retryButton = sectionElement.querySelector('[data-kitsu-retry]');
        retryButton?.addEventListener('click', () => loadKitsuSection(sectionElement, getSearchValue()));
    });

    searchInput?.addEventListener('input', () => {
        window.clearTimeout(kitsuSearchDebounceTimer);
        kitsuSearchDebounceTimer = window.setTimeout(
            () => loadAllKitsuSections(sections, getSearchValue()),
            SEARCH_DEBOUNCE_MS
        );
    });

    loadAllKitsuSections(sections, getSearchValue());
}
