import { buildApiUrl } from './api-config.js';

const mediaItemsRequests = new Map();

/**
 * Fetch public catalog items from the centralized FlipPlay API base URL.
 */
async function requestMediaItems(searchText) {
    const params = new URLSearchParams();
    if (searchText) params.set('search', searchText);
    const query = params.toString();
    const response = await fetch(buildApiUrl(`/media${query ? `?${query}` : ''}`), {
        headers: { Accept: 'application/json' }
    });
    const result = await response.json();
    if (!response.ok) {
        throw new Error(result.message || `HTTP ${response.status}`);
    }
    if (!Array.isArray(result.data)) {
        throw new Error('The FlipPlay API response did not contain a media list.');
    }

    return result.data;
}

/**
 * Return cached or in-flight catalog promise for a given search query.
 */
export function fetchMediaItems(searchText = '') {
    const normalizedSearch = searchText.trim();

    if (!mediaItemsRequests.has(normalizedSearch)) {
        const request = requestMediaItems(normalizedSearch).catch(error => {
            mediaItemsRequests.delete(normalizedSearch);
            throw error;
        });
        mediaItemsRequests.set(normalizedSearch, request);
    }

    return mediaItemsRequests.get(normalizedSearch);
}

/**
 * Clear cached media queries so newly created catalog items appear immediately.
 */
export function clearMediaItemsCache() {
    mediaItemsRequests.clear();
}
