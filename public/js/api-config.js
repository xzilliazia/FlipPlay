export const DEFAULT_API_BASE_URL = '/api';
export const AUTH_TOKEN_STORAGE_KEY = 'flipplay_jwt_token';
export const AUTH_USER_STORAGE_KEY = 'flipplay_auth_user';
export const DEFAULT_MEDIA_POSTER_URL = '/Assets/images/slogan.png';
export const ROLE_CREATOR = 'creator';

export const HTTP_STATUS_NO_CONTENT = 204;
export const HTTP_STATUS_UNAUTHORIZED = 401;
export const HTTP_STATUS_FORBIDDEN = 403;
export const HTTP_STATUS_UNPROCESSABLE = 422;

const HTML_ESCAPE_MAP = {
    '&': '&amp;',
    '<': '&lt;',
    '>': '&gt;',
    '"': '&quot;',
    "'": '&#39;'
};

/**
 * Read the centralized API base URL injected from Laravel's FRONTEND_API_BASE_URL env config.
 */
export function getApiBaseUrl() {
    const metaElement = document.querySelector('meta[name="flipplay-api-base-url"]');
    const configuredUrl = metaElement?.getAttribute('content')?.trim() || DEFAULT_API_BASE_URL;

    return configuredUrl.replace(/\/+$/, '');
}

/**
 * Build a full request URL from the centralized API base URL and an endpoint path.
 */
export function buildApiUrl(endpointPath) {
    const normalizedEndpoint = endpointPath.startsWith('/') ? endpointPath : `/${endpointPath}`;

    return `${getApiBaseUrl()}${normalizedEndpoint}`;
}

/**
 * Ensure media cards and slides render a valid image source when cover upload is pending.
 */
export function resolveMediaImageUrl(imageUrl) {
    if (!imageUrl || typeof imageUrl !== 'string' || !imageUrl.trim()) {
        return DEFAULT_MEDIA_POSTER_URL;
    }

    const trimmedUrl = imageUrl.trim();
    if (/^https?:\/\//i.test(trimmedUrl) || trimmedUrl.startsWith('/')) {
        return trimmedUrl;
    }

    return `/${trimmedUrl}`;
}

/**
 * Escape dynamic strings before inserting into HTML templates.
 */
export function escapeHtml(rawValue) {
    return String(rawValue ?? '').replace(/[&<>"']/g, character => HTML_ESCAPE_MAP[character]);
}
