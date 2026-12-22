import { escapeHtml, resolveMediaImageUrl } from './api-config.js';
import { fetchMediaItems } from './media-data.js';

const SLIDESHOW_INTERVAL_MILLISECONDS = 5000;
const FEATURED_TYPES = ['Anime', 'Manga', 'Drama', 'Light Novel'];

function createFeaturedSlide(item) {
    const coverUrl = resolveMediaImageUrl(item.image);
    const genres = Array.isArray(item.genres) && item.genres.length ? item.genres : [item.type];
    const genreTags = genres.map(genre => `
        <span class="rounded bg-blue-600/90 px-2 py-1 text-[10px] font-bold uppercase tracking-wide text-white">${escapeHtml(genre)}</span>
    `).join('');
    return `
        <article class="hero-slide absolute inset-0 opacity-0 transition-opacity duration-700" data-slide-kind="featured" data-media-type="${escapeHtml(item.type)}" aria-hidden="true">
            <img src="${escapeHtml(coverUrl)}" alt="" class="absolute inset-0 h-full w-full scale-105 object-cover object-center" aria-hidden="true">
            <div class="hero-backdrop-shade absolute inset-0"></div>
            <div class="relative z-10 mx-auto grid min-h-[620px] max-w-[100rem] grid-cols-[104px_1fr] items-center gap-4 px-5 pb-24 pt-36 md:min-h-[680px] md:grid-cols-[268px_1fr] md:gap-6 md:px-8 md:pb-24 md:pt-36">
                <div class="h-[156px] w-[104px] overflow-hidden rounded-md border border-white/80 bg-neutral-200 shadow-xl ring-1 ring-black/10 md:h-[384px] md:w-[268px] md:rounded-lg">
                    <img src="${escapeHtml(coverUrl)}" alt="${escapeHtml(item.title)} cover" class="h-full w-full object-cover">
                </div>
                <div class="max-w-3xl">
                    <p class="mb-2 text-xs font-bold uppercase tracking-[0.22em] text-blue-700 dark:text-blue-300">${escapeHtml(item.type)} · ${escapeHtml(item.year)}</p>
                    <h2 class="text-xl font-black leading-tight text-neutral-950 dark:text-white md:text-5xl">${escapeHtml(item.title)}</h2>
                    <div class="mt-3 flex flex-wrap gap-2 md:mt-4">${genreTags}</div>
                    <p class="mt-3 line-clamp-3 text-xs leading-relaxed text-neutral-800 dark:text-slate-200 md:mt-4 md:text-base">${escapeHtml(item.description)}</p>
                    <p class="mt-3 text-xs font-semibold text-neutral-800 dark:text-slate-200 md:mt-4 md:text-sm">Author <span class="ml-1 font-normal text-neutral-600 dark:text-slate-300">${escapeHtml(item.author || 'Not listed')}</span></p>
                    <a href="#vibe-grid" class="mt-4 inline-flex items-center rounded-lg bg-blue-600 px-3 py-2 text-xs font-bold text-white transition hover:bg-blue-500 md:mt-5 md:px-4 md:py-2.5 md:text-sm">Discover this title <span class="ml-2" aria-hidden="true">→</span></a>
                </div>
            </div>
        </article>`;
}

function setupCarouselControls() {
    const slidesContainer = document.getElementById('hero-slides');
    const previousButton = document.getElementById('hero-prev');
    const nextButton = document.getElementById('hero-next');
    if (!slidesContainer || !previousButton || !nextButton) return;

    const slides = [...slidesContainer.querySelectorAll('.hero-slide')];
    if (slides.length < 2) return;

    let activeIndex = 0;
    let intervalId;
    const showSlide = index => {
        activeIndex = (index + slides.length) % slides.length;
        slides.forEach((slide, slideIndex) => {
            const isActive = slideIndex === activeIndex;
            slide.classList.toggle('opacity-100', isActive);
            slide.classList.toggle('opacity-0', !isActive);
            slide.setAttribute('aria-hidden', String(!isActive));
            slide.querySelectorAll('a').forEach(link => {
                if (isActive) link.removeAttribute('tabindex');
                else link.setAttribute('tabindex', '-1');
            });
        });
    };

    const restartAutoplay = () => {
        window.clearInterval(intervalId);
        intervalId = window.setInterval(() => showSlide(activeIndex + 1), SLIDESHOW_INTERVAL_MILLISECONDS);
    };

    previousButton.addEventListener('click', () => {
        showSlide(activeIndex - 1);
        restartAutoplay();
    });
    nextButton.addEventListener('click', () => {
        showSlide(activeIndex + 1);
        restartAutoplay();
    });
    slidesContainer.addEventListener('mouseenter', () => window.clearInterval(intervalId));
    slidesContainer.addEventListener('mouseleave', restartAutoplay);
    slidesContainer.addEventListener('focusin', () => window.clearInterval(intervalId));
    slidesContainer.addEventListener('focusout', event => {
        if (!slidesContainer.contains(event.relatedTarget)) restartAutoplay();
    });
    document.addEventListener('visibilitychange', () => {
        if (document.hidden) window.clearInterval(intervalId);
        else restartAutoplay();
    });

    showSlide(0);
    restartAutoplay();
}

async function loadFeaturedSlides() {
    const slidesContainer = document.getElementById('hero-slides');
    if (!slidesContainer) return;

    try {
        const mediaItems = await fetchMediaItems();
        const featuredItems = FEATURED_TYPES.map(type => mediaItems
            .filter(item => type === 'Drama'
                ? item.type === 'Anime' && item.genres.includes('Drama')
                : item.type === type)
            .sort((first, second) => Number(second.score) - Number(first.score))[0]
        ).filter(Boolean);

        if (featuredItems.length < 1) return;
        slidesContainer.insertAdjacentHTML('beforeend', featuredItems.map(createFeaturedSlide).join(''));
        setupCarouselControls();
    } catch (error) {
        console.error('Could not load featured carousel titles.', error);
        const heroSlides = document.getElementById('hero-slides');
        if (heroSlides) {
            const message = document.createElement('p');
            message.className = 'absolute bottom-4 left-5 z-20 text-sm text-neutral-600 dark:text-slate-400';
            message.textContent = 'Featured titles are unavailable';
            heroSlides.append(message);
        }
    }
}

export function setupHeroSlideshow() {
    setupCarouselControls();
    loadFeaturedSlides();
}
