<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="flipplay-api-base-url" content="{{ config('app.api_base_url') }}">
    <title>FlipPlay | Your Digital Entertainment Hub</title>
    <script>
        (() => {
            try {
                const savedTheme = localStorage.getItem('flipplay-theme');
                document.documentElement.classList.toggle('dark', savedTheme ? savedTheme === 'dark' : true);
            } catch (error) {
                console.error('Could not read the FlipPlay theme preference.', error);
                document.documentElement.classList.toggle('dark', window.matchMedia('(prefers-color-scheme: dark)').matches);
            }
        })();
    </script>
    <link rel="stylesheet" href="css/output.css">
</head>

<body class="min-h-screen bg-white font-sans text-blue-950 antialiased dark:bg-[#171717] dark:text-white">
    
    <!-- LEFT NAVIGATION -->
    <button id="sidebar-backdrop" type="button" class="fixed inset-0 z-40 hidden bg-black/70 lg:hidden" aria-label="Close navigation menu"></button>
    <aside id="site-sidebar" class="fixed inset-y-0 left-0 z-50 flex w-72 -translate-x-full flex-col bg-[#e9edf2] text-black transition-transform duration-300 dark:bg-[#292929] dark:text-white lg:translate-x-0" aria-label="Main navigation">
        <div class="flex items-center justify-between px-5 py-5">
            <a href="#hero" class="flex items-center gap-2 text-2xl font-black tracking-tight" aria-label="FlipPlay home">
                <svg class="h-7 w-7 text-blue-600 dark:text-blue-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="4" stroke-width="2"></rect><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m10 8 6 4-6 4V8Z"></path></svg>
                <span><span class="text-blue-600 dark:text-blue-400">Flip</span><span class="text-neutral-950 dark:text-white">Play</span></span>
            </a>
            <button id="sidebar-close-btn" type="button" class="rounded-lg p-2 text-neutral-700 hover:bg-black/5 hover:text-black focus:outline-none focus:ring-2 focus:ring-neutral-500 dark:text-slate-300 dark:hover:bg-white/10 dark:hover:text-white dark:focus:ring-neutral-400" aria-label="Tutup menu">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-width="2" d="m6 6 12 12M18 6 6 18"></path></svg>
            </button>
        </div>
        <nav class="flex-1 overflow-y-auto px-3 py-5">
            <a href="#hero" class="sidebar-link mb-2 flex items-center gap-3 rounded-lg px-3 py-2.5 font-semibold text-neutral-800 transition hover:bg-black/5 hover:text-black dark:text-slate-200 dark:hover:bg-white/10 dark:hover:text-white" aria-current="page"><span aria-hidden="true">⌂</span> Home</a>

            <div class="mb-1 mt-5 flex items-center gap-2 px-3 py-2 text-sm font-bold">
                <svg class="h-4 w-4 text-blue-600 dark:text-blue-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v16H6.5A2.5 2.5 0 0 0 4 21.5v-16Z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 17a2.5 2.5 0 0 1 2.5-2.5H20"></path></svg>
                <span>Library</span>
            </div>
            <a href="#hero" data-media-type="all" class="sidebar-link sidebar-child mb-1 block rounded-lg py-2 pl-9 pr-3 text-sm font-semibold text-neutral-700 transition hover:bg-black/5 hover:text-black dark:text-slate-300 dark:hover:bg-white/10 dark:hover:text-white">Updates</a>
            <a href="#vibe-grid" data-media-type="all" class="sidebar-link sidebar-child mb-1 block rounded-lg py-2 pl-9 pr-3 text-sm font-semibold text-neutral-700 transition hover:bg-black/5 hover:text-black dark:text-slate-300 dark:hover:bg-white/10 dark:hover:text-white">Library List</a>
            <a href="#vibe-grid" data-media-type="all" class="sidebar-link sidebar-child mb-1 block rounded-lg py-2 pl-9 pr-3 text-sm font-semibold text-neutral-700 transition hover:bg-black/5 hover:text-black dark:text-slate-300 dark:hover:bg-white/10 dark:hover:text-white">History</a>

            <div class="mb-1 mt-5 flex items-center gap-2 px-3 py-2 text-sm font-bold">
                <svg class="h-4 w-4 text-blue-600 dark:text-blue-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3 2.8 8l9.2 5 9.2-5L12 3Z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 9.2 7 3.8 7-3.8M5 13l7 3.8 7-3.8M5 16.8l7 3.8 7-3.8"></path></svg>
                <span>Titles</span>
            </div>
            <a href="#vibe-grid" data-media-type="all" class="sidebar-link sidebar-child mb-1 block rounded-lg py-2 pl-9 pr-3 text-sm font-semibold text-neutral-700 transition hover:bg-black/5 hover:text-black dark:text-slate-300 dark:hover:bg-white/10 dark:hover:text-white">Populer</a>
            <a href="#kitsu-anime-list" class="sidebar-link sidebar-child mb-1 block rounded-lg py-2 pl-9 pr-3 text-sm font-semibold text-neutral-700 transition hover:bg-black/5 hover:text-black dark:text-slate-300 dark:hover:bg-white/10 dark:hover:text-white">Anime list</a>
            <a href="#kitsu-manga-list" class="sidebar-link sidebar-child mb-1 block rounded-lg py-2 pl-9 pr-3 text-sm font-semibold text-neutral-700 transition hover:bg-black/5 hover:text-black dark:text-slate-300 dark:hover:bg-white/10 dark:hover:text-white">Manga list</a>
            <a href="#kitsu-drama-list" class="sidebar-link sidebar-child mb-1 block rounded-lg py-2 pl-9 pr-3 text-sm font-semibold text-neutral-700 transition hover:bg-black/5 hover:text-black dark:text-slate-300 dark:hover:bg-white/10 dark:hover:text-white">Drama list</a>
            <a href="#kitsu-light-novel-list" class="sidebar-link sidebar-child mb-1 block rounded-lg py-2 pl-9 pr-3 text-sm font-semibold text-neutral-700 transition hover:bg-black/5 hover:text-black dark:text-slate-300 dark:hover:bg-white/10 dark:hover:text-white">Light Novel list</a>

            <div class="mb-1 mt-5 flex items-center gap-2 px-3 py-2 text-sm font-bold">
                <svg class="h-4 w-4 text-blue-600 dark:text-blue-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><circle cx="12" cy="12" r="9" stroke-width="2"></circle><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h8M12 8l4 4-4 4"></path></svg>
                <span>FlipPlay</span>
            </div>
            <a href="#features" class="sidebar-link sidebar-child mb-1 block rounded-lg py-2 pl-9 pr-3 text-sm font-semibold text-neutral-700 transition hover:bg-black/5 hover:text-black dark:text-slate-300 dark:hover:bg-white/10 dark:hover:text-white">About us</a>
            <a href="#contact" class="sidebar-link sidebar-child mb-1 block rounded-lg py-2 pl-9 pr-3 text-sm font-semibold text-neutral-700 transition hover:bg-black/5 hover:text-black dark:text-slate-300 dark:hover:bg-white/10 dark:hover:text-white">Contact</a>

            <div data-creator-only class="mt-5 hidden">
                <div class="mb-1 flex items-center gap-2 px-3 py-2 text-sm font-bold text-blue-700 dark:text-blue-300">
                    <svg class="h-4 w-4 text-blue-600 dark:text-blue-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    <span>Creator</span>
                </div>
                <a href="/creator-studio" class="sidebar-link sidebar-child mb-1 block rounded-lg bg-blue-600/10 py-2 pl-9 pr-3 text-sm font-bold text-blue-700 transition hover:bg-blue-600/20 dark:bg-blue-500/15 dark:text-blue-300 dark:hover:bg-blue-500/25">Creator Studio</a>
            </div>
        </nav>
        <div class="p-4">
            <button data-theme-toggle type="button" class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-left font-semibold text-neutral-800 transition hover:bg-black/5 hover:text-black dark:text-slate-200 dark:hover:bg-white/10 dark:hover:text-white" aria-label="Switch theme" aria-pressed="false"><span data-theme-icon aria-hidden="true">☾</span><span>Toggle appearance</span></button>
            <p class="px-3 pt-2 text-xs text-neutral-500 dark:text-slate-500">One place for your next favorite story.</p>
        </div>
    </aside>
            
    <!-- MAIN WRAPPER SEMANTIK -->
    <main class="min-h-screen lg:ml-72">
        <div id="search-bar" class="sticky top-0 z-30 -mb-16 h-16 border-b border-transparent px-2 transition-colors sm:px-4 lg:px-8" data-scrolled="false">
            <div class="relative mx-auto flex h-full max-w-[100rem] items-center gap-1 sm:gap-2">
                <button id="mobile-menu-btn" type="button" class="grid h-10 w-10 shrink-0 place-items-center rounded-lg text-neutral-800 transition hover:bg-black/5 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:text-white dark:hover:bg-white/10 lg:hidden" aria-label="Buka menu" aria-expanded="false" aria-controls="site-sidebar">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>
                <button id="desktop-menu-btn" type="button" class="hidden h-10 w-10 shrink-0 place-items-center rounded-lg text-neutral-800 transition hover:bg-black/5 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:text-white dark:hover:bg-white/10" aria-label="Buka navigasi" aria-expanded="false" aria-controls="site-sidebar">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>
                <a id="header-brand" href="#hero" class="flex shrink-0 items-center gap-1 text-lg font-black tracking-tight sm:gap-2 sm:text-xl md:mr-auto lg:text-2xl" aria-label="FlipPlay home">
                    <svg class="h-5 w-5 text-blue-600 dark:text-blue-400 sm:h-6 sm:w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="4" stroke-width="2"></rect><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m10 8 6 4-6 4V8Z"></path></svg>
                    <span><span class="text-blue-600 dark:text-blue-400">Flip</span><span class="text-neutral-950 dark:text-white">Play</span></span>
                </a>
                <button id="search-toggle" type="button" class="ml-auto grid h-10 w-10 shrink-0 place-items-center rounded-lg text-neutral-800 transition hover:bg-black/5 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:text-white dark:hover:bg-white/10 md:hidden" aria-label="Open search" aria-expanded="false" aria-controls="search-panel">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="11" cy="11" r="7" stroke-width="2"></circle>
                        <path stroke-linecap="round" stroke-width="2" d="m16 16 4 4"></path>
                    </svg>
                </button>
                <div id="search-panel" class="search-panel min-w-0 items-center md:flex md:w-full md:max-w-xs">
                    <label for="media-search" class="sr-only">Search titles</label>
                    <div id="search-shell" class="flex min-w-0 flex-1 items-center gap-3 rounded-xl border px-3 py-2 text-neutral-900 transition-colors focus-within:ring-2 focus-within:ring-blue-500 dark:text-white">
                        <svg class="h-5 w-5 shrink-0 text-neutral-500 dark:text-neutral-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <circle cx="11" cy="11" r="7" stroke-width="2"></circle>
                            <path stroke-linecap="round" stroke-width="2" d="m16 16 4 4"></path>
                        </svg>
                        <input id="media-search" type="search" placeholder="Search titles..." class="w-full min-w-0 bg-transparent text-sm text-neutral-950 placeholder:text-neutral-500 focus:outline-none dark:text-white dark:placeholder:text-neutral-400" autocomplete="off">
                    </div>
                    <button id="search-close" type="button" class="ml-1 grid h-10 w-10 shrink-0 place-items-center rounded-lg text-neutral-800 transition hover:bg-black/5 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:text-white dark:hover:bg-white/10 md:hidden" aria-label="Close search">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-width="2" d="m6 6 12 12M18 6 6 18"></path></svg>
                    </button>
                </div>
                <div data-guest-only data-display="flex" class="ml-1 flex shrink-0 items-center gap-1.5 sm:ml-2 sm:gap-2">
                    <a href="/login" class="rounded-lg border border-black/15 bg-white/80 px-2.5 py-2 text-xs font-bold text-neutral-900 transition hover:bg-neutral-100 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:border-white/15 dark:bg-[#242424] dark:text-white dark:hover:bg-[#303030] sm:px-3 sm:text-sm">Login</a>
                    <a id="join-link" href="/register" class="rounded-lg bg-blue-600 px-3 py-2 text-xs font-bold text-white transition hover:bg-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-[#171717] sm:px-4 sm:text-sm">Register</a>
                </div>
                <div data-auth-only data-display="flex" class="ml-1 hidden shrink-0 items-center gap-1.5 sm:ml-2 sm:gap-2">
                    <a href="/creator-studio" data-creator-only class="hidden rounded-lg bg-blue-600 px-2.5 py-2 text-xs font-bold text-white transition hover:bg-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 sm:px-3.5 sm:text-sm">Creator Studio</a>
                    <span class="hidden items-center gap-1.5 rounded-lg border border-black/10 bg-white/80 px-2.5 py-1.5 text-xs font-semibold text-neutral-900 dark:border-white/10 dark:bg-[#242424] dark:text-slate-200 lg:inline-flex">
                        <span data-user-name></span>
                        <span data-user-role class="rounded bg-blue-600/15 px-1.5 py-0.5 text-[10px] font-bold uppercase text-blue-700 dark:bg-blue-500/20 dark:text-blue-300"></span>
                    </span>
                    <button type="button" data-logout-btn class="rounded-lg border border-black/15 bg-white/80 px-2.5 py-2 text-xs font-bold text-neutral-900 transition hover:bg-red-50 hover:text-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 dark:border-white/15 dark:bg-[#242424] dark:text-white dark:hover:bg-red-950/60 dark:hover:text-red-200 sm:px-3 sm:text-sm">Logout</button>
                </div>
            </div>
        </div>
        
        <!-- FEATURED CAROUSEL -->
        <section id="hero" class="relative scroll-mt-4">
            <h1 class="pointer-events-none absolute inset-x-0 top-20 z-20 mx-auto max-w-[100rem] px-5 text-2xl font-black tracking-tight text-neutral-950 dark:text-white md:top-24 md:px-8 md:text-3xl">Popular Title</h1>
            <div class="relative overflow-hidden bg-white dark:bg-[#171717]">
                <div id="hero-slides" class="relative min-h-[620px] md:min-h-[680px]" aria-live="polite">
                </div>
                <div class="absolute bottom-8 right-5 z-20 flex items-center gap-2 md:bottom-12 md:right-8">
                    <button id="hero-prev" type="button" class="box-border grid h-10 w-10 shrink-0 appearance-none place-items-center rounded-full border border-neutral-400/60 bg-white/70 p-0 text-neutral-900 transition hover:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 dark:border-white/30 dark:bg-black/35 dark:text-white dark:hover:bg-black/60" aria-label="Previous banner">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="m15 18-6-6 6-6"></path></svg>
                    </button>
                    <button id="hero-next" type="button" class="box-border grid h-10 w-10 shrink-0 appearance-none place-items-center rounded-full border border-neutral-400/60 bg-white/70 p-0 text-neutral-900 transition hover:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 dark:border-white/30 dark:bg-black/35 dark:text-white dark:hover:bg-black/60" aria-label="Next banner">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="m9 18 6-6-6-6"></path></svg>
                    </button>
                </div>
            </div>
        </section>

        <section class="px-5 pb-8 md:px-8" aria-label="FlipPlay banner">
            <div class="relative mx-auto h-44 max-w-[100rem] overflow-hidden rounded-xl bg-neutral-200 shadow-sm md:h-56 md:rounded-2xl dark:bg-[#242424]">
                <img src="Assets/images/slogan.png" alt="" class="absolute inset-0 h-full w-full object-cover object-center" aria-hidden="true">
                <div class="absolute inset-0 bg-gradient-to-r from-white/95 via-white/80 to-white/35 dark:from-black/65 dark:via-black/40 dark:to-black/5"></div>
                <div class="relative z-10 flex h-full max-w-2xl flex-col justify-center px-5 py-5 md:px-9 md:py-7">
                    <div class="w-fit max-w-full rounded-xl bg-black/60 px-5 py-4 text-white shadow-xl dark:bg-white/70 dark:text-black">
                        <h2 class="text-2xl font-black leading-tight md:text-4xl">One platform.<br>Endless worlds.</h2>
                        <p class="mt-2 max-w-xl text-xs leading-relaxed text-white dark:text-neutral-900 md:mt-3 md:text-sm">Discover anime, manga, drama, and light novels in one place. Search by title, follow your aura, and find your next favorite.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- THE VIBE GRID -->
        <section id="vibe-grid" class="scroll-mt-20 bg-white px-6 py-12 text-blue-950 transition-colors dark:bg-[#171717] dark:text-white md:py-14">
            <div class="container mx-auto">
                <div class="mb-7 flex flex-col gap-4">
                    <div>
                        <p class="mb-2 text-xs font-bold uppercase tracking-[0.22em] text-blue-600 dark:text-blue-300">Your next obsession</p>
                        <h2 class="text-2xl font-black md:text-3xl">The Vibe Grid</h2>
                        <p class="mt-2 max-w-2xl text-sm font-semibold text-neutral-900 dark:text-slate-200">Find your next anime, manga, drama, or light novel by title or mood.</p>
                    </div>
                </div>

                <div class="mb-8">
                    <p class="mb-3 text-sm font-semibold text-blue-700 dark:text-slate-300">Pick your aura</p>
                    <div id="aura-filters" class="flex flex-wrap gap-3" aria-label="Filter by aura">
                        <button type="button" data-aura="all" aria-pressed="true" class="aura-filter rounded-full border border-blue-600 bg-blue-600 px-4 py-1.5 text-sm font-bold text-white transition hover:bg-blue-500 dark:border-blue-400 dark:bg-blue-500">All vibes</button>
                        <button type="button" data-aura="high-energy" aria-pressed="false" class="aura-filter rounded-full border border-black/10 bg-white px-4 py-1.5 text-sm font-bold text-neutral-800 transition hover:border-neutral-500 hover:bg-neutral-100 dark:border-white/10 dark:bg-[#242424] dark:text-neutral-200 dark:hover:border-neutral-400 dark:hover:text-white">High Energy</button>
                        <button type="button" data-aura="melancholy" aria-pressed="false" class="aura-filter rounded-full border border-black/10 bg-white px-4 py-1.5 text-sm font-bold text-neutral-800 transition hover:border-neutral-500 hover:bg-neutral-100 dark:border-white/10 dark:bg-[#242424] dark:text-neutral-200 dark:hover:border-neutral-400 dark:hover:text-white">Melancholy</button>
                        <button type="button" data-aura="binge-mode" aria-pressed="false" class="aura-filter rounded-full border border-black/10 bg-white px-4 py-1.5 text-sm font-bold text-neutral-800 transition hover:border-neutral-500 hover:bg-neutral-100 dark:border-white/10 dark:bg-[#242424] dark:text-neutral-200 dark:hover:border-neutral-400 dark:hover:text-white">Binge Mode</button>
                    </div>
                </div>

                <p id="media-status" class="mb-5 min-h-6 text-sm text-blue-700 dark:text-slate-400" role="status" aria-live="polite">Loading your grid...</p>
                <div id="media-grid" class="grid grid-cols-2 gap-3 sm:grid-cols-3 md:grid-cols-4 xl:grid-cols-5 2xl:grid-cols-6" aria-busy="true"></div>
                <div id="media-error" class="hidden rounded-2xl border border-red-900 bg-red-950/60 p-6 text-red-200" role="alert">
                    <p id="media-error-message" class="mb-4"></p>
                    <button id="media-retry" type="button" class="rounded-full bg-red-200 px-5 py-2 text-sm font-bold text-red-950 transition hover:bg-white">Try again</button>
                </div>
            </div>
        </section>

        <!-- KITSU CATALOG GRIDS -->
        @php
            $kitsuLists = [
                ['key' => 'anime', 'title' => 'Anime list', 'subtitle' => 'Popular anime from Kitsu API.'],
                ['key' => 'manga', 'title' => 'Manga list', 'subtitle' => 'Popular manga from Kitsu API.'],
                ['key' => 'light-novel', 'title' => 'Light Novel list', 'subtitle' => 'Popular light novels from Kitsu API.'],
                ['key' => 'drama', 'title' => 'Drama list', 'subtitle' => 'Popular drama titles from Kitsu API.'],
            ];
        @endphp
        <section id="kitsu-catalog" class="scroll-mt-20 bg-white px-6 pb-12 text-blue-950 transition-colors dark:bg-[#171717] dark:text-white md:pb-14">
            <div class="container mx-auto space-y-12">
                @foreach ($kitsuLists as $kitsuList)
                    <div id="kitsu-{{ $kitsuList['key'] }}-list" class="scroll-mt-20" data-kitsu-section data-kitsu-category="{{ $kitsuList['key'] }}" data-kitsu-title="{{ $kitsuList['title'] }}">
                        <div class="mb-5">
                            <p class="mb-1 text-xs font-bold uppercase tracking-[0.22em] text-blue-600 dark:text-blue-300">Kitsu API</p>
                            <h2 class="text-2xl font-black md:text-3xl">{{ $kitsuList['title'] }}</h2>
                            <p class="mt-1 max-w-2xl text-sm font-semibold text-neutral-900 dark:text-slate-200">{{ $kitsuList['subtitle'] }}</p>
                        </div>
                        <p data-kitsu-status class="mb-4 min-h-6 text-sm text-blue-700 dark:text-slate-400" role="status" aria-live="polite">Loading {{ $kitsuList['title'] }}...</p>
                        <div data-kitsu-grid class="grid grid-cols-2 gap-3 sm:grid-cols-3 md:grid-cols-4 xl:grid-cols-5 2xl:grid-cols-6" aria-busy="true"></div>
                        <div data-kitsu-error class="hidden rounded-2xl border border-red-900 bg-red-950/60 p-6 text-red-200" role="alert">
                            <p data-kitsu-error-message class="mb-4"></p>
                            <button data-kitsu-retry type="button" class="rounded-full bg-red-200 px-5 py-2 text-sm font-bold text-red-950 transition hover:bg-white">Try again</button>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- FEATURES SECTION -->
        <section id="features" class="scroll-mt-20 bg-white px-5 py-12 transition-colors dark:bg-[#171717] md:px-8 md:py-14">
            <div class="container mx-auto">
                <div class="mb-12 max-w-2xl">
                    <p class="mb-3 text-sm font-bold uppercase tracking-[0.2em] text-neutral-950 dark:text-white">A calmer way to choose</p>
                    <h2 class="text-3xl font-black text-neutral-950 dark:text-white md:text-4xl">Less browsing. More loving what you find.</h2>
                    <p class="mt-4 text-neutral-950 dark:text-white">FlipPlay keeps discovery simple, personal, and focused on what you actually want to enjoy.</p>
                </div>
                
                <div class="grid grid-cols-1 gap-5 md:grid-cols-3">
                    <article class="rounded-2xl border border-black/10 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg dark:border-white/10 dark:bg-[#242424]">
                        <span class="mb-5 flex h-11 w-11 items-center justify-center rounded-xl bg-neutral-200 text-lg font-black text-neutral-950 dark:bg-neutral-700 dark:text-white">01</span>
                        <h3 class="mb-2 text-xl font-bold text-neutral-950 dark:text-white">Discovery that starts with you</h3>
                        <p class="leading-relaxed text-neutral-950 dark:text-white">Search by title or choose an Aura to turn your current mood into a short list of ideas.</p>
                    </article>
                    <article class="rounded-2xl border border-black/10 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg dark:border-white/10 dark:bg-[#242424]">
                        <span class="mb-5 flex h-11 w-11 items-center justify-center rounded-xl bg-neutral-200 text-lg font-black text-neutral-950 dark:bg-neutral-700 dark:text-white">02</span>
                        <h3 class="mb-2 text-xl font-bold text-neutral-950 dark:text-white">One welcoming library</h3>
                        <p class="leading-relaxed text-neutral-950 dark:text-white">Explore anime, manga, and drama together instead of hopping between separate catalogs.</p>
                    </article>
                    <article class="rounded-2xl border border-black/10 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg dark:border-white/10 dark:bg-[#242424]">
                        <span class="mb-5 flex h-11 w-11 items-center justify-center rounded-xl bg-neutral-200 text-lg font-black text-neutral-950 dark:bg-neutral-700 dark:text-white">03</span>
                        <h3 class="mb-2 text-xl font-bold text-neutral-950 dark:text-white">Your pace, your picks</h3>
                        <p class="leading-relaxed text-neutral-950 dark:text-white">No complicated filters, just a clean grid that makes your next story easier to find.</p>
                    </article>
                </div>
            </div>
        </section>

        <!-- HOW IT WORKS -->
        <section id="content" class="scroll-mt-20 bg-white px-5 py-12 transition-colors dark:bg-[#171717] md:px-8 md:py-14">
            <div class="container mx-auto">
                <div class="mb-12 text-center">
                    <p class="mb-3 text-sm font-bold uppercase tracking-[0.2em] text-neutral-950 dark:text-white">Three simple steps</p>
                    <h2 class="text-3xl font-black text-neutral-950 dark:text-white md:text-4xl">From “what should I watch?” to found.</h2>
                </div>
                <ol class="mx-auto grid max-w-5xl grid-cols-1 gap-8 md:grid-cols-3">
                    <li class="border-l-2 border-blue-200 pl-5 dark:border-blue-800">
                        <p class="mb-2 text-sm font-bold text-neutral-950 dark:text-white">STEP 01</p>
                        <h3 class="mb-2 text-lg font-bold text-neutral-950 dark:text-white">Open the Vibe Grid</h3>
                        <p class="text-neutral-950 dark:text-white">Start with the titles and formats already gathered in one place.</p>
                    </li>
                    <li class="border-l-2 border-blue-200 pl-5 dark:border-blue-800">
                        <p class="mb-2 text-sm font-bold text-neutral-950 dark:text-white">STEP 02</p>
                        <h3 class="mb-2 text-lg font-bold text-neutral-950 dark:text-white">Search or pick an Aura</h3>
                        <p class="text-neutral-950 dark:text-white">Type a title, or narrow the grid to match the energy you want.</p>
                    </li>
                    <li class="border-l-2 border-blue-200 pl-5 dark:border-blue-800">
                        <p class="mb-2 text-sm font-bold text-neutral-950 dark:text-white">STEP 03</p>
                        <h3 class="mb-2 text-lg font-bold text-neutral-950 dark:text-white">Find your next favorite</h3>
                        <p class="text-neutral-950 dark:text-white">Browse the matching cards and let the next story find you.</p>
                    </li>
                </ol>
                <div class="mt-10 text-center">
                    <a href="#vibe-grid" class="inline-flex items-center rounded-full bg-blue-600 px-6 py-3 font-bold text-white transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-slate-950">Explore the grid <span class="ml-2" aria-hidden="true">→</span></a>
                </div>
            </div>
        </section>

        <!-- CONTACT FORM (JOIN SECTION) -->
        <section id="join" class="scroll-mt-20 bg-white px-5 py-12 transition-colors dark:bg-[#171717] md:px-8 md:py-14">
            <div class="container mx-auto max-w-5xl">
                <div class="grid overflow-hidden rounded-2xl border border-black/10 bg-white dark:border-white/10 dark:bg-[#242424] md:grid-cols-2">
                    <div class="flex flex-col justify-center p-7 text-neutral-950 dark:text-white md:p-9">
                        <p class="mb-3 text-sm font-bold uppercase tracking-[0.2em] text-neutral-950 dark:text-white">Be part of the story</p>
                        <h2 class="text-3xl font-black md:text-4xl">Your next favorite is just around the corner.</h2>
                        <p class="mt-4 leading-relaxed text-neutral-950 dark:text-white">Join the FlipPlay list for product updates, fresh discoveries, and a first look when we’re ready.</p>
                        <p class="mt-6 text-sm font-semibold">No noise. Just the good stuff.</p>
                    </div>
                    <div class="p-7 md:p-9">
                        <h3 class="text-2xl font-bold text-neutral-950 dark:text-white">Stay in the loop</h3>
                        <p class="mb-7 mt-2 text-neutral-950 dark:text-white">Leave your details and we’ll keep you posted.</p>
                        <form action="#" method="POST" class="space-y-5">
                            <div>
                                <label for="name" class="mb-2 block text-sm font-semibold text-neutral-950 dark:text-white">Full name</label>
                                <input type="text" id="name" name="name" autocomplete="name" required class="w-full rounded-xl border border-blue-200 bg-white px-4 py-3 text-neutral-950 placeholder:text-neutral-500 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:border-slate-700 dark:bg-slate-900 dark:text-white dark:placeholder:text-slate-400">
                            </div>
                            <div>
                                <label for="email" class="mb-2 block text-sm font-semibold text-neutral-950 dark:text-white">Email address</label>
                                <input type="email" id="email" name="email" autocomplete="email" required class="w-full rounded-xl border border-blue-200 bg-white px-4 py-3 text-neutral-950 placeholder:text-neutral-500 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:border-slate-700 dark:bg-slate-900 dark:text-white dark:placeholder:text-slate-400">
                            </div>
                            <button type="submit" class="w-full rounded-xl bg-blue-600 py-3 font-bold text-white shadow-lg transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-slate-950">Join the waitlist <span aria-hidden="true">→</span></button>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- FOOTER SEMANTIK -->
    <footer id="contact" class="scroll-mt-20 border-t border-blue-100 bg-white px-6 py-10 text-neutral-950 transition-colors dark:border-white/10 dark:bg-[#171717] dark:text-white lg:ml-72">
        <div class="container mx-auto mb-8 grid grid-cols-1 gap-8 border-b border-blue-100 pb-8 text-center dark:border-white/10 md:grid-cols-3 md:text-left">
            
            <!-- Kolom 1: Brand Info -->
            <div>
                <h3 class="mb-4 flex items-center justify-center gap-2 text-2xl font-extrabold tracking-wide md:justify-start">
                    <svg class="h-7 w-7 text-blue-600 dark:text-blue-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="4" stroke-width="2"></rect><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m10 8 6 4-6 4V8Z"></path></svg>
                    <span><span class="text-blue-600 dark:text-blue-400">Flip</span><span class="text-neutral-950 dark:text-white">Play</span></span>
                </h3>
                <p class="text-sm text-neutral-950 dark:text-white">Your ultimate destination for anime, manga, and drama.</p>
            </div>
            
            <!-- Kolom 2: Contact Info -->
            <div>
                <h4 class="mb-4 text-lg font-bold text-neutral-950 dark:text-white">Contact Us</h4>
                <!-- not-italic digunakan karena tag address secara default membuat teks menjadi miring di beberapa browser -->
                <address class="space-y-2 text-sm not-italic">
                    <p>Email: <a href="mailto:support@flipplay.demo" class="transition hover:text-blue-950 dark:hover:text-white">support@flipplay.demo</a></p>
                    <p>Phone: <a href="tel:+6289912345678" class="transition hover:text-blue-950 dark:hover:text-white">+62 899-1234-5678</a></p>
                </address>
            </div>
            
            <!-- Kolom 3: Social Links -->
            <div class="flex flex-col items-center md:items-end">
                <h4 class="mb-4 text-lg font-bold text-neutral-950 dark:text-white">Follow Us</h4>
                <div class="flex space-x-6">
                    <a href="#" class="transition hover:text-blue-950 dark:hover:text-white">Twitter</a>
                    <a href="#" class="transition hover:text-blue-950 dark:hover:text-white">Discord</a>
                    <a href="#" class="transition hover:text-blue-950 dark:hover:text-white">Instagram</a>
                </div>
            </div>
            
        </div>
        
        <div class="container mx-auto text-center text-sm">
            <p class="text-neutral-950 dark:text-white">&copy; 2026 FlipPlay. All rights reserved.</p>
        </div>
    </footer>

    <script type="module" src="js/main.js"></script>
</body>
</html>