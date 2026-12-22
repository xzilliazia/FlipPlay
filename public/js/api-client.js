import { buildApiUrl, HTTP_STATUS_NO_CONTENT } from './api-config.js';
import { getStoredToken } from './auth-storage.js';

/**
 * Structured API error carrying HTTP status code and field validation messages.
 */
export class ApiRequestError extends Error {
    constructor(message, statusCode, validationErrors = []) {
        super(message);
        this.name = 'ApiRequestError';
        this.statusCode = statusCode;
        this.validationErrors = validationErrors;
    }
}

/**
 * Flatten Laravel's 422 errors object into a clean list of validation strings.
 */
function extractValidationMessages(errorFields) {
    if (!errorFields || typeof errorFields !== 'object') return [];

    return Object.values(errorFields)
        .flat()
        .filter(message => typeof message === 'string' && message.trim().length > 0);
}

/**
 * Assemble HTTP headers, attaching Bearer JWT for protected routes and JSON content-type when appropriate.
 */
function buildRequestHeaders(requiresAuth, isFormDataPayload) {
    const headers = { Accept: 'application/json' };
    if (!isFormDataPayload) {
        headers['Content-Type'] = 'application/json';
    }
    if (!requiresAuth) return headers;

    const jwtToken = getStoredToken();
    if (jwtToken) {
        headers.Authorization = `Bearer ${jwtToken}`;
    }

    return headers;
}

/**
 * Safely parse JSON response bodies while handling 204 No Content responses.
 */
async function parseJsonPayload(httpResponse) {
    if (httpResponse.status === HTTP_STATUS_NO_CONTENT) return {};

    try {
        return await httpResponse.json();
    } catch {
        return {};
    }
}

/**
 * Execute an HTTP request against the centralized FlipPlay API base URL.
 */
export async function sendApiRequest(endpointPath, { method = 'GET', body = null, requiresAuth = false } = {}) {
    const isFormDataPayload = body instanceof FormData;
    const serializedBody = body && !isFormDataPayload ? JSON.stringify(body) : body;
    const httpResponse = await fetch(buildApiUrl(endpointPath), {
        method,
        headers: buildRequestHeaders(requiresAuth, isFormDataPayload),
        body: serializedBody
    });
    const responsePayload = await parseJsonPayload(httpResponse);

    if (!httpResponse.ok) {
        const validationErrors = extractValidationMessages(responsePayload.errors);
        const errorMessage = responsePayload.message || `Permintaan gagal (HTTP ${httpResponse.status}).`;
        throw new ApiRequestError(errorMessage, httpResponse.status, validationErrors);
    }

    return responsePayload;
}

/**
 * Register a new account via POST /register.
 */
export function registerAccount(registrationPayload) {
    return sendApiRequest('/register', { method: 'POST', body: registrationPayload });
}

/**
 * Authenticate user credentials via POST /login and receive a JWT response.
 */
export function loginAccount(credentialsPayload) {
    return sendApiRequest('/login', { method: 'POST', body: credentialsPayload });
}

/**
 * Fetch the currently authenticated user profile from protected GET /me.
 */
export async function fetchAuthenticatedUser() {
    const responsePayload = await sendApiRequest('/me', { requiresAuth: true });

    return responsePayload.data;
}

/**
 * Revoke the active Bearer token via protected POST /logout.
 */
export function logoutAccount() {
    return sendApiRequest('/logout', { method: 'POST', requiresAuth: true });
}

/**
 * Fetch media items owned by the authenticated creator from protected GET /creator/media.
 */
export async function fetchCreatorMediaList() {
    const responsePayload = await sendApiRequest('/creator/media', { requiresAuth: true });

    return Array.isArray(responsePayload.data) ? responsePayload.data : [];
}

/**
 * Create a new creator-owned media item via protected POST /creator/media.
 */
export async function createCreatorMediaItem(mediaPayload) {
    const responsePayload = await sendApiRequest('/creator/media', {
        method: 'POST',
        body: mediaPayload,
        requiresAuth: true
    });

    return responsePayload.data;
}

/**
 * Upload a media cover file using FormData to protected POST /creator/media/{id}/image.
 */
export async function uploadCreatorMediaCover(mediaId, imageFile) {
    const uploadFormData = new FormData();
    uploadFormData.append('image', imageFile);

    const responsePayload = await sendApiRequest(`/creator/media/${encodeURIComponent(mediaId)}/image`, {
        method: 'POST',
        body: uploadFormData,
        requiresAuth: true
    });

    return responsePayload.data;
}

/**
 * Delete a creator-owned media item via protected DELETE /creator/media/{id}.
 */
export function deleteCreatorMediaItem(mediaId) {
    return sendApiRequest(`/creator/media/${encodeURIComponent(mediaId)}`, {
        method: 'DELETE',
        requiresAuth: true
    });
}
