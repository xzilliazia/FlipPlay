<!-- LOADING STATE -->
<section id="studio-loading" class="rounded-2xl border border-black/10 bg-white p-8 text-center dark:border-white/10 dark:bg-[#242424]" role="status" aria-live="polite">
    <p class="text-sm font-semibold text-blue-700 dark:text-blue-300">Memverifikasi token JWT dan hak akses Creator Studio...</p>
</section>

<!-- ACCESS DENIED PANEL (401 Guest / Post-Logout or 403 Role User) -->
<section id="studio-access-denied" class="mx-auto hidden max-w-2xl rounded-2xl border border-red-300 bg-red-50 p-7 text-red-950 dark:border-red-900 dark:bg-red-950/60 dark:text-red-100" role="alert" aria-live="assertive">
    <p class="text-xs font-bold uppercase tracking-[0.2em] text-red-700 dark:text-red-300">Proteksi Role &amp; JWT</p>
    <h1 id="denied-title" class="mt-2 text-2xl font-black">Akses Creator Studio Ditolak</h1>
    <p id="denied-message" class="mt-2 text-sm leading-relaxed"></p>
    <div class="mt-6 flex flex-wrap items-center gap-3">
        <a href="/login" class="rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-blue-500">Ke Halaman Login</a>
        <a href="/" class="rounded-xl border border-black/15 bg-white px-4 py-2.5 text-sm font-bold text-neutral-900 transition hover:bg-neutral-100 dark:border-white/15 dark:bg-[#242424] dark:text-white dark:hover:bg-[#303030]">Kembali ke Halaman Utama</a>
        <button id="retry-protected-btn" type="button" class="rounded-xl border border-red-400 px-4 py-2.5 text-sm font-bold text-red-900 transition hover:bg-red-100 dark:border-red-700 dark:text-red-200 dark:hover:bg-red-900/50">Uji Ulang Request Protected</button>
    </div>
</section>
