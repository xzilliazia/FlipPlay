<header class="sticky top-0 z-30 border-b border-black/10 bg-white/95 px-4 py-3.5 backdrop-blur dark:border-white/10 dark:bg-[#171717]/95 sm:px-8">
    <div class="mx-auto flex max-w-6xl items-center justify-between gap-3">
        <div class="flex items-center gap-4">
            <a href="/" class="flex items-center gap-2 text-xl font-black tracking-tight sm:text-2xl" aria-label="FlipPlay home">
                <svg class="h-6 w-6 text-blue-600 dark:text-blue-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="4" stroke-width="2"></rect><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m10 8 6 4-6 4V8Z"></path></svg>
                <span><span class="text-blue-600 dark:text-blue-400">Flip</span><span class="text-neutral-950 dark:text-white">Play</span></span>
            </a>
            <span data-creator-only class="hidden rounded-full bg-blue-600/15 px-3 py-1 text-xs font-bold text-blue-700 dark:bg-blue-500/20 dark:text-blue-300">Creator Studio</span>
        </div>

        <div class="flex items-center gap-2">
            <a href="/" class="rounded-lg border border-black/10 px-3 py-2 text-xs font-bold text-neutral-800 transition hover:bg-black/5 dark:border-white/15 dark:text-slate-200 dark:hover:bg-white/10 sm:text-sm">Halaman Utama</a>
            <button data-theme-toggle type="button" class="rounded-lg border border-black/10 px-3 py-2 text-xs font-semibold text-neutral-800 transition hover:bg-black/5 dark:border-white/15 dark:text-slate-200 dark:hover:bg-white/10" aria-label="Switch theme" aria-pressed="false">
                <span data-theme-icon aria-hidden="true">☾</span>
            </button>
            <div data-guest-only data-display="flex" class="flex items-center gap-2">
                <a href="/login" class="rounded-lg bg-blue-600 px-3 py-2 text-xs font-bold text-white transition hover:bg-blue-500 sm:text-sm">Login</a>
            </div>
            <div data-auth-only data-display="flex" class="hidden items-center gap-2">
                <span class="hidden items-center gap-1.5 rounded-lg border border-black/10 bg-neutral-50 px-2.5 py-1.5 text-xs font-semibold text-neutral-900 dark:border-white/10 dark:bg-[#242424] dark:text-slate-200 sm:inline-flex">
                    <span data-user-name></span>
                    <span data-user-role class="rounded bg-blue-600/15 px-1.5 py-0.5 text-[10px] font-bold uppercase text-blue-700 dark:bg-blue-500/20 dark:text-blue-300"></span>
                </span>
                <button type="button" data-logout-btn class="rounded-lg border border-black/15 bg-white px-3 py-2 text-xs font-bold text-neutral-900 transition hover:bg-red-50 hover:text-red-700 dark:border-white/15 dark:bg-[#242424] dark:text-white dark:hover:bg-red-950/60 dark:hover:text-red-200 sm:text-sm">Logout</button>
            </div>
        </div>
    </div>
</header>
