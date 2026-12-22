import { escapeHtml } from './api-config.js';

const SPINNER_SVG = '<svg class="mr-2 inline h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle><path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 0 1 8-8v3a5 5 0 0 0-5 5H4Z"></path></svg>';

const ALERT_STYLE_CLASSES = {
    error: 'border-red-300 bg-red-50 text-red-900 dark:border-red-800 dark:bg-red-950/70 dark:text-red-100',
    success: 'border-emerald-300 bg-emerald-50 text-emerald-900 dark:border-emerald-800 dark:bg-emerald-950/70 dark:text-emerald-100',
    info: 'border-blue-300 bg-blue-50 text-blue-900 dark:border-blue-800 dark:bg-blue-950/70 dark:text-blue-100'
};

/**
 * Toggle a submit/action button into or out of a disabled loading state.
 */
export function setButtonLoadingState(buttonElement, isLoading, loadingText = 'Memproses...') {
    if (!buttonElement) return;

    if (isLoading) {
        if (!buttonElement.dataset.originalHtml) {
            buttonElement.dataset.originalHtml = buttonElement.innerHTML;
        }
        buttonElement.disabled = true;
        buttonElement.setAttribute('aria-busy', 'true');
        buttonElement.classList.add('opacity-75', 'cursor-not-allowed');
        buttonElement.innerHTML = `${SPINNER_SVG}<span>${escapeHtml(loadingText)}</span>`;
        return;
    }

    buttonElement.disabled = false;
    buttonElement.setAttribute('aria-busy', 'false');
    buttonElement.classList.remove('opacity-75', 'cursor-not-allowed');
    if (buttonElement.dataset.originalHtml) {
        buttonElement.innerHTML = buttonElement.dataset.originalHtml;
    }
}

/**
 * Render an accessible alert banner with optional bulleted validation details and action HTML.
 */
export function renderAlertBanner(containerElement, { variant = 'error', title, details = [], extraHtml = '' }) {
    if (!containerElement) return;

    const paletteClasses = ALERT_STYLE_CLASSES[variant] || ALERT_STYLE_CLASSES.info;
    const detailItemsHtml = details.length
        ? `<ul class="mt-2 list-disc space-y-1 pl-5 text-xs sm:text-sm">${details.map(item => `<li>${escapeHtml(item)}</li>`).join('')}</ul>`
        : '';

    containerElement.className = `rounded-xl border p-4 text-sm ${paletteClasses}`;
    containerElement.innerHTML = `
        <p class="font-bold">${escapeHtml(title)}</p>
        ${detailItemsHtml}
        ${extraHtml}
    `;
    containerElement.classList.remove('hidden');
}

/**
 * Hide and empty an alert banner container.
 */
export function hideAlertBanner(containerElement) {
    if (!containerElement) return;
    containerElement.classList.add('hidden');
    containerElement.innerHTML = '';
}
