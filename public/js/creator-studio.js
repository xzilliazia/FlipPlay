import {
    escapeHtml,
    HTTP_STATUS_FORBIDDEN,
    HTTP_STATUS_UNAUTHORIZED,
    resolveMediaImageUrl
} from './api-config.js';
import {
    createCreatorMediaItem,
    deleteCreatorMediaItem,
    fetchCreatorMediaList,
    uploadCreatorMediaCover
} from './api-client.js';
import { clearMediaItemsCache } from './media-data.js';
import { setupNavigationAuth } from './nav-auth.js';
import { setupThemeToggle } from './theme.js';
import { hideAlertBanner, renderAlertBanner, setButtonLoadingState } from './ui-feedback.js';

/**
 * Parse a comma-separated genre input string into a clean non-empty array.
 */
function parseGenresList(rawGenresText) {
    if (!rawGenresText || !rawGenresText.trim()) return [];

    return rawGenresText
        .split(',')
        .map(genre => genre.trim())
        .filter(Boolean);
}

/**
 * Build HTML for a clickable API image URL badge when a media item has an image URL.
 */
function renderImageUrlBadge(imageUrl) {
    if (!imageUrl) {
        return '<p class="mt-2 text-xs text-amber-700 dark:text-amber-300">Belum ada file cover diunggah.</p>';
    }

    const resolvedUrl = resolveMediaImageUrl(imageUrl);
    return `
        <p class="mt-2 break-all text-xs text-neutral-600 dark:text-slate-300">
            URL File API:
            <a href="${escapeHtml(resolvedUrl)}" target="_blank" rel="noopener noreferrer" class="font-semibold text-blue-600 underline hover:text-blue-500 dark:text-blue-400">${escapeHtml(resolvedUrl)} ↗</a>
        </p>
    `;
}

/**
 * Render the list of media items owned by the authenticated creator.
 */
function renderCreatorMediaCards(mediaItems) {
    const listContainer = document.getElementById('creator-media-list');
    if (!listContainer) return;

    if (!mediaItems.length) {
        listContainer.innerHTML = '<div class="col-span-full rounded-2xl border border-dashed border-black/15 p-8 text-center text-sm text-neutral-600 dark:border-white/15 dark:text-slate-400">Belum ada konten milik akun creator ini. Klik "+ Tambah Konten Baru" untuk menambahkan konten pertama.</div>';
        return;
    }

    listContainer.innerHTML = mediaItems.map(mediaItem => `
        <article class="flex flex-col gap-4 rounded-2xl border border-black/10 bg-white p-4 shadow-sm dark:border-white/10 dark:bg-[#242424] sm:flex-row" data-media-id="${escapeHtml(mediaItem.id)}">
            <a href="${escapeHtml(resolveMediaImageUrl(mediaItem.image))}" target="_blank" rel="noopener noreferrer" class="block h-36 w-28 shrink-0 overflow-hidden rounded-xl bg-neutral-100 dark:bg-[#303030]">
                <img src="${escapeHtml(resolveMediaImageUrl(mediaItem.image))}" alt="${escapeHtml(mediaItem.title)} cover" class="h-full w-full object-cover">
            </a>
            <div class="min-w-0 flex-1">
                <div class="flex flex-wrap items-start justify-between gap-2">
                    <div>
                        <span class="rounded bg-blue-600/15 px-2 py-0.5 text-[11px] font-bold text-blue-700 dark:bg-blue-500/20 dark:text-blue-300">${escapeHtml(mediaItem.type)} · ${escapeHtml(mediaItem.year)} · ★ ${escapeHtml(mediaItem.score)}</span>
                        <h3 class="mt-1 text-base font-bold text-neutral-950 dark:text-white">${escapeHtml(mediaItem.title)}</h3>
                    </div>
                    <button type="button" data-delete-media="${escapeHtml(mediaItem.id)}" class="rounded-lg border border-red-300 px-2.5 py-1 text-xs font-bold text-red-700 transition hover:bg-red-50 dark:border-red-800 dark:text-red-300 dark:hover:bg-red-950/60">Hapus</button>
                </div>
                ${renderImageUrlBadge(mediaItem.image)}
                <form data-upload-cover-form="${escapeHtml(mediaItem.id)}" class="mt-3 flex flex-wrap items-center gap-2">
                    <input name="image" type="file" accept="image/jpeg,image/png,image/webp" required class="max-w-full flex-1 rounded-lg border border-black/15 bg-neutral-50 px-2.5 py-1.5 text-xs dark:border-white/15 dark:bg-[#171717]">
                    <button type="submit" class="rounded-lg bg-blue-600 px-3 py-1.5 text-xs font-bold text-white transition hover:bg-blue-500">Upload Cover</button>
                </form>
            </div>
        </article>
    `).join('');
}

/**
 * Display the access-denied screen when the API rejects GET /api/creator/media (401 or 403).
 */
function displayAccessDeniedPanel(apiError) {
    document.getElementById('studio-loading')?.classList.add('hidden');
    document.getElementById('studio-workspace')?.classList.add('hidden');

    const deniedSection = document.getElementById('studio-access-denied');
    const deniedTitle = document.getElementById('denied-title');
    const deniedMessage = document.getElementById('denied-message');
    if (!deniedSection || !deniedTitle || !deniedMessage) return;

    if (apiError.statusCode === HTTP_STATUS_FORBIDDEN) {
        deniedTitle.textContent = 'Akses Ditolak (HTTP 403 Forbidden)';
        deniedMessage.textContent = `Server menolak akses: "${apiError.message}". Akun dengan role "user" tidak diizinkan mengakses Creator Studio.`;
    } else if (apiError.statusCode === HTTP_STATUS_UNAUTHORIZED) {
        deniedTitle.textContent = 'Akses Ditolak (HTTP 401 Unauthorized)';
        deniedMessage.textContent = `Server menolak request protected: "${apiError.message}". Anda belum login atau token JWT telah dihapus/dicabut saat logout.`;
    } else {
        deniedTitle.textContent = 'Gagal Memuat Creator Studio';
        deniedMessage.textContent = apiError.message;
    }

    deniedSection.classList.remove('hidden');
}

/**
 * Verify creator access via GET /api/creator/media and populate the studio list.
 */
async function verifyAndLoadCreatorStudio(triggerButton = null) {
    const loadingSection = document.getElementById('studio-loading');
    const deniedSection = document.getElementById('studio-access-denied');
    const workspaceSection = document.getElementById('studio-workspace');
    const listStatus = document.getElementById('creator-list-status');

    setButtonLoadingState(triggerButton, true, 'Memuat...');
    if (listStatus && !workspaceSection?.classList.contains('hidden')) {
        listStatus.textContent = 'Memuat daftar konten creator...';
        listStatus.classList.remove('hidden');
    }

    try {
        const ownedMediaItems = await fetchCreatorMediaList();
        loadingSection?.classList.add('hidden');
        deniedSection?.classList.add('hidden');
        workspaceSection?.classList.remove('hidden');
        renderCreatorMediaCards(ownedMediaItems);
    } catch (accessError) {
        displayAccessDeniedPanel(accessError);
    } finally {
        listStatus?.classList.add('hidden');
        setButtonLoadingState(triggerButton, false);
    }
}

/**
 * Build success alert HTML highlighting the live uploaded file URL returned by the API.
 */
function renderPublishedSuccessAlert(alertContainer, savedMedia, uploadedNewCover) {
    const resolvedUrl = savedMedia.image ? resolveMediaImageUrl(savedMedia.image) : '';
    const extraLinksHtml = resolvedUrl
        ? `<div class="mt-2 flex flex-wrap items-center gap-3 text-xs font-bold">
            <a href="${escapeHtml(resolvedUrl)}" target="_blank" rel="noopener noreferrer" class="underline">Lihat File Gambar dari URL API ↗</a>
            <a href="/creator-studio" class="underline">Lihat di Konten Milik Anda →</a>
            <a href="/#vibe-grid" class="underline">Lihat di Halaman Utama →</a>
           </div>`
        : `<div class="mt-2 flex flex-wrap items-center gap-3 text-xs font-bold">
            <a href="/creator-studio" class="underline">Lihat di Konten Milik Anda →</a>
            <a href="/#vibe-grid" class="underline">Lihat di Halaman Utama →</a>
           </div>`;

    const actionSummary = uploadedNewCover
        ? `Konten "${savedMedia.title}" dan file cover berhasil diunggah!`
        : `Konten "${savedMedia.title}" berhasil ditambahkan!`;

    renderAlertBanner(alertContainer, {
        variant: 'success',
        title: actionSummary,
        extraHtml: extraLinksHtml
    });
}

/**
 * Handle unified create-content + optional FormData cover upload submission.
 */
async function handleCreateMediaSubmit(submitEvent, formElement, alertContainer) {
    submitEvent.preventDefault();
    hideAlertBanner(alertContainer);

    const submitButton = document.getElementById('create-media-submit');
    const selectedCoverFile = formElement.elements.image.files?.[0] || null;
    const mediaPayload = {
        title: formElement.elements.title.value.trim(),
        type: formElement.elements.type.value,
        aura: formElement.elements.aura.value,
        year: Number(formElement.elements.year.value),
        score: Number(formElement.elements.score.value),
        author: formElement.elements.author.value.trim() || null,
        genres: parseGenresList(formElement.elements.genres.value),
        description: formElement.elements.description.value.trim()
    };

    let createdMedia = null;
    setButtonLoadingState(submitButton, true, 'Menyimpan metadata...');
    try {
        createdMedia = await createCreatorMediaItem(mediaPayload);
        let finalMedia = createdMedia;

        if (selectedCoverFile) {
            setButtonLoadingState(submitButton, true, 'Mengunggah cover (FormData)...');
            finalMedia = await uploadCreatorMediaCover(createdMedia.id, selectedCoverFile);
        }

        clearMediaItemsCache();
        formElement.reset();
        renderPublishedSuccessAlert(alertContainer, finalMedia, Boolean(selectedCoverFile));
        await verifyAndLoadCreatorStudio();
    } catch (submitError) {
        if (submitError.statusCode === HTTP_STATUS_UNAUTHORIZED || submitError.statusCode === HTTP_STATUS_FORBIDDEN) {
            displayAccessDeniedPanel(submitError);
            return;
        }
        const titlePrefix = createdMedia
            ? `Metadata "${createdMedia.title}" tersimpan, namun upload cover ditolak: ${submitError.message}`
            : submitError.message;
        renderAlertBanner(alertContainer, {
            variant: 'error',
            title: titlePrefix,
            details: submitError.validationErrors || []
        });
        if (createdMedia) {
            await verifyAndLoadCreatorStudio();
        }
    } finally {
        setButtonLoadingState(submitButton, false);
    }
}

/**
 * Handle standalone FormData cover upload on an existing creator-owned media card.
 */
async function handleCardCoverUpload(submitEvent, uploadForm, alertContainer) {
    submitEvent.preventDefault();
    hideAlertBanner(alertContainer);

    const mediaId = uploadForm.dataset.uploadCoverForm;
    const imageFile = uploadForm.elements.image.files?.[0];
    const submitButton = uploadForm.querySelector('button[type="submit"]');
    if (!mediaId || !imageFile) {
        renderAlertBanner(alertContainer, { variant: 'error', title: 'Pilih file gambar terlebih dahulu.' });
        return;
    }

    setButtonLoadingState(submitButton, true, 'Uploading...');
    try {
        const updatedMedia = await uploadCreatorMediaCover(mediaId, imageFile);
        clearMediaItemsCache();
        renderPublishedSuccessAlert(alertContainer, updatedMedia, true);
        await verifyAndLoadCreatorStudio();
    } catch (uploadError) {
        if (uploadError.statusCode === HTTP_STATUS_UNAUTHORIZED || uploadError.statusCode === HTTP_STATUS_FORBIDDEN) {
            displayAccessDeniedPanel(uploadError);
            return;
        }
        renderAlertBanner(alertContainer, {
            variant: 'error',
            title: uploadError.message,
            details: uploadError.validationErrors || []
        });
    } finally {
        setButtonLoadingState(submitButton, false);
    }
}

/**
 * Handle deletion of a creator-owned media item.
 */
async function handleDeleteMediaClick(deleteButton, alertContainer) {
    const mediaId = deleteButton.dataset.deleteMedia;
    if (!mediaId) return;

    hideAlertBanner(alertContainer);
    setButtonLoadingState(deleteButton, true, 'Menghapus...');
    try {
        await deleteCreatorMediaItem(mediaId);
        clearMediaItemsCache();
        renderAlertBanner(alertContainer, { variant: 'success', title: 'Konten berhasil dihapus.' });
        await verifyAndLoadCreatorStudio();
    } catch (deleteError) {
        if (deleteError.statusCode === HTTP_STATUS_UNAUTHORIZED || deleteError.statusCode === HTTP_STATUS_FORBIDDEN) {
            displayAccessDeniedPanel(deleteError);
            return;
        }
        renderAlertBanner(alertContainer, { variant: 'error', title: deleteError.message });
    } finally {
        setButtonLoadingState(deleteButton, false);
    }
}

document.addEventListener('DOMContentLoaded', async () => {
    setupThemeToggle();
    await setupNavigationAuth();

    const alertContainer = document.getElementById('studio-alert');
    const createForm = document.getElementById('creator-media-form');
    const listContainer = document.getElementById('creator-media-list');
    const refreshButton = document.getElementById('refresh-creator-list');
    const retryProtectedButton = document.getElementById('retry-protected-btn');

    createForm?.addEventListener('submit', event => handleCreateMediaSubmit(event, createForm, alertContainer));
    refreshButton?.addEventListener('click', () => verifyAndLoadCreatorStudio(refreshButton));
    retryProtectedButton?.addEventListener('click', () => verifyAndLoadCreatorStudio(retryProtectedButton));

    listContainer?.addEventListener('submit', event => {
        const uploadForm = event.target.closest('[data-upload-cover-form]');
        if (uploadForm) handleCardCoverUpload(event, uploadForm, alertContainer);
    });
    listContainer?.addEventListener('click', event => {
        const deleteButton = event.target.closest('[data-delete-media]');
        if (deleteButton) handleDeleteMediaClick(deleteButton, alertContainer);
    });

    window.addEventListener('flipplay:auth-changed', () => verifyAndLoadCreatorStudio());

    await verifyAndLoadCreatorStudio();
});
