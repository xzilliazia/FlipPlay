const KITSU_API_URL = 'https://kitsu.app/api/edge';
const MEDIA_LIMIT = 20;
const CATEGORY_MEDIA_LIMIT = 12;

const CATEGORY_REQUEST_CONFIG = {
    anime: { endpoint: 'anime', mediaKind: 'anime', filters: {} },
    manga: { endpoint: 'manga', mediaKind: 'manga', filters: { 'filter[subtype]': 'manga' } },
    'light-novel': { endpoint: 'manga', mediaKind: 'manga', filters: { 'filter[subtype]': 'novel' } },
    drama: { endpoint: 'anime', mediaKind: 'anime', filters: { 'filter[categories]': 'drama' } }
};

const mediaItemsRequests = new Map();

function getGenres(item, included = []) {
    const genreIds = new Set(
        item.relationships?.genres?.data?.map(genre => genre.id) || []
    );

    return included
        .filter(resource => resource.type === 'genres' && genreIds.has(resource.id))
        .map(genre => genre.attributes?.name)
        .filter(name => typeof name === 'string');
}

function getAura(genres) {
    const genreNames = genres.map(genre => genre.toLowerCase());

    if (genreNames.some(genre => ['action', 'adventure', 'sports', 'martial arts'].includes(genre))) {
        return { aura: 'high-energy', auraLabel: 'High Energy' };
    }
    if (genreNames.some(genre => ['drama', 'romance', 'slice of life', 'music'].includes(genre))) {
        return { aura: 'melancholy', auraLabel: 'Melancholy' };
    }
    return { aura: 'binge-mode', auraLabel: 'Binge Mode' };
}

function normalizeMedia(item, mediaKind, included) {
    const attributes = item.attributes || {};
    const genres = getGenres(item, included);
    const averageRating = Number(attributes.averageRating);
    const subtype = typeof attributes.subtype === 'string' ? attributes.subtype.toLowerCase() : '';
    const title = attributes.canonicalTitle ||
        attributes.titles?.en ||
        attributes.titles?.en_jp ||
        'Untitled';
    const poster = attributes.posterImage || {};

    return {
        title,
        type: mediaKind === 'anime' ? 'Anime' : subtype === 'novel' ? 'Light Novel' : 'Manga',
        year: attributes.startDate?.slice(0, 4) || 'Unknown',
        score: Number.isFinite(averageRating) && averageRating > 0
            ? (averageRating / 10).toFixed(1)
            : 'N/A',
        ...getAura(genres),
        image: poster.large || poster.medium || poster.small || '',
        description: attributes.synopsis || attributes.description || 'No synopsis available.',
        genres,
        author: 'Not listed'
    };
}

async function fetchMedia(endpoint, mediaKind, searchText, limit = MEDIA_LIMIT, extraFilters = {}) {
    const params = new URLSearchParams({
        'page[limit]': String(limit),
        include: 'genres',
        ...extraFilters
    });
    if (searchText) params.set('filter[text]', searchText);
    else params.set('sort', '-userCount');

    const response = await fetch(`${KITSU_API_URL}/${endpoint}?${params}`);
    const result = await response.json();

    if (!response.ok) {
        const detail = result.errors?.[0]?.detail || result.errors?.[0]?.title || `HTTP ${response.status}`;
        throw new Error(`Kitsu ${endpoint} request failed: ${detail}.`);
    }
    if (!Array.isArray(result.data)) {
        throw new Error(`Kitsu ${endpoint} response did not contain a media list.`);
    }

    return result.data.map(item => normalizeMedia(item, mediaKind, result.included || []));
}

/**
 * Fetch and cache a single Kitsu category list (anime, manga, light-novel, or drama) with optional search text.
 */
export function fetchKitsuCategory(categoryKey, searchText = '', limit = CATEGORY_MEDIA_LIMIT) {
    const config = CATEGORY_REQUEST_CONFIG[categoryKey];
    if (!config) {
        return Promise.reject(new Error(`Unknown Kitsu category: ${categoryKey}.`));
    }

    const normalizedSearch = searchText.trim();
    const cacheKey = `category:${categoryKey}:${limit}:${normalizedSearch}`;
    if (!mediaItemsRequests.has(cacheKey)) {
        const request = fetchMedia(config.endpoint, config.mediaKind, normalizedSearch, limit, config.filters)
            .catch(error => {
                mediaItemsRequests.delete(cacheKey);
                throw error;
            });
        mediaItemsRequests.set(cacheKey, request);
    }

    return mediaItemsRequests.get(cacheKey);
}

export function fetchMediaItems(searchText = '') {
    const normalizedSearch = searchText.trim();

    if (!mediaItemsRequests.has(normalizedSearch)) {
        const request = Promise.all([
            fetchMedia('anime', 'anime', normalizedSearch),
            fetchMedia('manga', 'manga', normalizedSearch)
        ])
            .then(([animeItems, mangaItems]) => [...animeItems, ...mangaItems])
            .catch(error => {
                mediaItemsRequests.delete(normalizedSearch);
                throw error;
            });
        mediaItemsRequests.set(normalizedSearch, request);
    }

    return mediaItemsRequests.get(normalizedSearch);
}
