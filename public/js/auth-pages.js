import { loginAccount, registerAccount } from './api-client.js';
import { saveAuthSession } from './auth-storage.js';
import { setupThemeToggle } from './theme.js';
import { hideAlertBanner, renderAlertBanner, setButtonLoadingState } from './ui-feedback.js';

/**
 * Show a success banner and prefill the email field when arriving at /login after registration.
 */
function displayPostRegistrationNotice(alertContainer) {
    const queryParams = new URLSearchParams(window.location.search);
    if (queryParams.get('registered') !== '1') return;

    const registeredEmail = queryParams.get('email') || '';
    const emailInput = document.getElementById('login-email');
    if (emailInput && registeredEmail) {
        emailInput.value = registeredEmail;
    }

    renderAlertBanner(alertContainer, {
        variant: 'success',
        title: 'Registrasi berhasil sebagai pengguna baru (role: user). Silakan login untuk menyimpan token JWT.'
    });
}

/**
 * Handle login form submission, save the returned JWT in localStorage, and redirect to Home.
 */
async function handleLoginSubmit(submitEvent, loginForm, alertContainer) {
    submitEvent.preventDefault();
    hideAlertBanner(alertContainer);

    const submitButton = document.getElementById('login-submit');
    const credentialsPayload = {
        email: loginForm.elements.email.value.trim(),
        password: loginForm.elements.password.value
    };

    setButtonLoadingState(submitButton, true, 'Memproses login...');
    try {
        const authResponse = await loginAccount(credentialsPayload);
        saveAuthSession(authResponse.token, authResponse.user);
        renderAlertBanner(alertContainer, {
            variant: 'success',
            title: `Login berhasil sebagai ${authResponse.user.name} (${authResponse.user.role}). Mengalihkan...`
        });
        window.location.assign('/');
    } catch (loginError) {
        renderAlertBanner(alertContainer, {
            variant: 'error',
            title: loginError.message,
            details: loginError.validationErrors || []
        });
    } finally {
        setButtonLoadingState(submitButton, false);
    }
}

/**
 * Handle registration submission and redirect to /login on success.
 */
async function handleRegisterSubmit(submitEvent, registerForm, alertContainer) {
    submitEvent.preventDefault();
    hideAlertBanner(alertContainer);

    const submitButton = document.getElementById('register-submit');
    const registrationPayload = {
        name: registerForm.elements.name.value.trim(),
        email: registerForm.elements.email.value.trim(),
        password: registerForm.elements.password.value,
        password_confirmation: registerForm.elements.password_confirmation.value
    };

    setButtonLoadingState(submitButton, true, 'Mendaftarkan akun...');
    try {
        await registerAccount(registrationPayload);
        const redirectQuery = new URLSearchParams({
            registered: '1',
            email: registrationPayload.email
        });
        window.location.assign(`/login?${redirectQuery.toString()}`);
    } catch (registerError) {
        renderAlertBanner(alertContainer, {
            variant: 'error',
            title: registerError.message,
            details: registerError.validationErrors || []
        });
    } finally {
        setButtonLoadingState(submitButton, false);
    }
}

document.addEventListener('DOMContentLoaded', () => {
    setupThemeToggle();

    const alertContainer = document.getElementById('auth-alert');
    const loginForm = document.getElementById('login-form');
    const registerForm = document.getElementById('register-form');

    if (loginForm) {
        displayPostRegistrationNotice(alertContainer);
        loginForm.addEventListener('submit', event => handleLoginSubmit(event, loginForm, alertContainer));
    }

    if (registerForm) {
        registerForm.addEventListener('submit', event => handleRegisterSubmit(event, registerForm, alertContainer));
    }
});
