import { HTTP_STATUS_UNAUTHORIZED, ROLE_CREATOR } from './api-config.js';
import { fetchAuthenticatedUser, logoutAccount } from './api-client.js';
import { clearAuthSession, getStoredToken, getStoredUser, saveStoredUser } from './auth-storage.js';
import { setButtonLoadingState } from './ui-feedback.js';

/**
 * Toggle visibility while preserving flex display on horizontal control containers.
 */
function setElementVisibility(element, isVisible) {
    element.classList.toggle('hidden', !isVisible);
    if (element.dataset.display === 'flex') {
        element.classList.toggle('flex', isVisible);
    }
}

/**
 * Toggle visibility of all Creator Studio menu items strictly for authenticated creators.
 */
function toggleCreatorNavigation(isCreator) {
    document.querySelectorAll('[data-creator-only]').forEach(element => {
        setElementVisibility(element, isCreator);
    });
}

/**
 * Render guest vs authenticated controls in header and sidebar slots.
 */
function applyAuthNavigationState(userProfile) {
    const isAuthenticated = Boolean(userProfile && getStoredToken());
    const isCreator = isAuthenticated && userProfile.role === ROLE_CREATOR;

    document.querySelectorAll('[data-guest-only]').forEach(element => {
        setElementVisibility(element, !isAuthenticated);
    });
    document.querySelectorAll('[data-auth-only]').forEach(element => {
        setElementVisibility(element, isAuthenticated);
    });
    document.querySelectorAll('[data-auth-loading]').forEach(element => {
        element.classList.add('hidden');
    });

    toggleCreatorNavigation(isCreator);

    if (!isAuthenticated) return;

    document.querySelectorAll('[data-user-name]').forEach(element => {
        element.textContent = userProfile.name;
    });
    document.querySelectorAll('[data-user-role]').forEach(element => {
        element.textContent = isCreator ? userProfile.role : '';
        element.classList.toggle('hidden', !isCreator);
    });
}

/**
 * Execute API logout, clear stored JWT session, and update navigation UI.
 */
async function handleLogoutClick(logoutButton) {
    setButtonLoadingState(logoutButton, true, 'Logout...');
    try {
        if (getStoredToken()) {
            await logoutAccount();
        }
    } catch (logoutError) {
        console.warn('Logout endpoint returned an error; clearing local token.', logoutError);
    } finally {
        clearAuthSession();
        setButtonLoadingState(logoutButton, false);
        applyAuthNavigationState(null);
        window.dispatchEvent(new CustomEvent('flipplay:auth-changed', { detail: { user: null } }));
    }
}

/**
 * Bind click listeners to all logout buttons on the active page.
 */
function bindLogoutButtons() {
    document.querySelectorAll('[data-logout-btn]').forEach(logoutButton => {
        logoutButton.addEventListener('click', () => handleLogoutClick(logoutButton));
    });
}

/**
 * Verify stored JWT against GET /api/me and synchronize role-based navigation elements.
 */
export async function setupNavigationAuth() {
    bindLogoutButtons();

    const storedToken = getStoredToken();
    if (!storedToken) {
        applyAuthNavigationState(null);
        return null;
    }

    const cachedUser = getStoredUser();
    if (cachedUser) {
        applyAuthNavigationState(cachedUser);
    }

    try {
        const verifiedUser = await fetchAuthenticatedUser();
        saveStoredUser(verifiedUser);
        applyAuthNavigationState(verifiedUser);
        return verifiedUser;
    } catch (verificationError) {
        if (verificationError.statusCode === HTTP_STATUS_UNAUTHORIZED) {
            clearAuthSession();
        }
        applyAuthNavigationState(null);
        return null;
    }
}
