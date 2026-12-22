import { AUTH_TOKEN_STORAGE_KEY, AUTH_USER_STORAGE_KEY } from './api-config.js';

/**
 * Retrieve the saved JWT string from localStorage, or null if not logged in.
 */
export function getStoredToken() {
    try {
        return localStorage.getItem(AUTH_TOKEN_STORAGE_KEY);
    } catch {
        return null;
    }
}

/**
 * Retrieve the cached authenticated user profile from localStorage.
 */
export function getStoredUser() {
    try {
        const serializedUser = localStorage.getItem(AUTH_USER_STORAGE_KEY);

        return serializedUser ? JSON.parse(serializedUser) : null;
    } catch {
        return null;
    }
}

/**
 * Persist only the updated user profile object in localStorage.
 */
export function saveStoredUser(userProfile) {
    try {
        if (!userProfile) return;
        localStorage.setItem(AUTH_USER_STORAGE_KEY, JSON.stringify(userProfile));
    } catch (storageError) {
        console.error('Could not cache user profile.', storageError);
    }
}

/**
 * Persist the JWT returned after login alongside the authenticated user profile.
 */
export function saveAuthSession(jwtToken, userProfile) {
    try {
        localStorage.setItem(AUTH_TOKEN_STORAGE_KEY, jwtToken);
        saveStoredUser(userProfile);
    } catch (storageError) {
        console.error('Could not save JWT session.', storageError);
    }
}

/**
 * Remove the stored JWT and cached user profile upon logout or 401 expiry.
 */
export function clearAuthSession() {
    try {
        localStorage.removeItem(AUTH_TOKEN_STORAGE_KEY);
        localStorage.removeItem(AUTH_USER_STORAGE_KEY);
    } catch (storageError) {
        console.error('Could not clear JWT session.', storageError);
    }
}
