import { fetchKitsuCategory } from './providers/kitsu-media-data.js';
import { createMediaCardHtml } from './vibe-grid.js';

/**
 * Load one Kitsu category grid with loading status and retryable error handling.
 */
async function loadKitsuSection(sectionElement) {
    const categoryKey = sectionElement.dataset.kitsuCategory;
    const categoryTitle = sectionElement.dataset.kitsuTitle || categoryKey;
    const gridElement = sectionElement.querySelector('[data-kitsu-grid]');
    const statusElement = sectionElement.querySelector('[data-kitsu-status]');
    const errorBox = sectionElement.querySelector('[data-kitsu-error]');
    const errorMessage = sectionElement.querySelector('[data-kitsu-error-message]');
    if (!categoryKey || !gridElement || !statusElement || !errorBox || !errorMessage) return;

    errorBox.classList.add('hidden');
    gridElement.setAttribute('aria-busy', 'true');
    gridElement.innerHTML = '';
    statusElement.textContent = `Loading ${categoryTitle}...`;

    try {
        const items = await fetchKitsuCategory(categoryKey);
        gridElement.innerHTML = items.map(createMediaCardHtml).join('');
        statusElement.textContent = items.length ? '' : `No titles found for ${categoryTitle}.`;
    } catch (error) {
        statusElement.textContent = '';
        errorMessage.textContent = `Could not load ${categoryTitle} from Kitsu. ${error.message}`;
        errorBox.classList.remove('hidden');
    } finally {
        gridElement.setAttribute('aria-busy', 'false');
    }
}

/**
 * Initialize all Kitsu category grids rendered below The Vibe Grid.
 */
export function setupKitsuGrids() {
    document.querySelectorAll('[data-kitsu-section]').forEach(sectionElement => {
        const retryButton = sectionElement.querySelector('[data-kitsu-retry]');
        retryButton?.addEventListener('click', () => loadKitsuSection(sectionElement));
        loadKitsuSection(sectionElement);
    });
}
