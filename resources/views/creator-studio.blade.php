<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    @include('partials.head')
    <title>Creator Studio | FlipPlay</title>
</head>

<body class="min-h-screen bg-white font-sans text-blue-950 antialiased dark:bg-[#171717] dark:text-white">
    @include('partials.creator-header')

    <main class="mx-auto max-w-6xl px-4 py-10 sm:px-8">
        @include('partials.creator-access-states')

        <!-- CREATOR STUDIO CATALOG GRID (ONLY RENDERED FOR ROLE: CREATOR) -->
        <div id="studio-workspace" class="hidden space-y-6">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="mb-1 text-xs font-bold uppercase tracking-[0.22em] text-blue-600 dark:text-blue-400">Workspace Kreator</p>
                    <h1 class="text-3xl font-black text-neutral-950 dark:text-white">Konten Milik Anda</h1>
                    <p class="mt-1 text-sm text-neutral-600 dark:text-slate-300">Kelola katalog milik akun creator Anda, ganti file cover via <code class="rounded bg-black/5 px-1.5 py-0.5 font-mono text-xs dark:bg-white/10">FormData</code>, atau tambahkan konten baru.</p>
                </div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <button id="refresh-creator-list" type="button" class="rounded-xl border border-black/15 px-4 py-2.5 text-xs font-bold text-neutral-800 transition hover:bg-black/5 dark:border-white/15 dark:text-slate-200 dark:hover:bg-white/10 sm:text-sm">Muat Ulang</button>
                    <a href="/creator-studio/create" class="rounded-xl bg-blue-600 px-4 py-2.5 text-xs font-bold text-white shadow transition hover:bg-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 sm:text-sm">+ Tambah Konten Baru</a>
                </div>
            </div>

            <div id="studio-alert" class="hidden" role="alert" aria-live="polite"></div>

            <section aria-labelledby="owned-media-heading">
                <h2 id="owned-media-heading" class="sr-only">Daftar Katalog Konten Milik Anda</h2>
                <p id="creator-list-status" class="mb-4 hidden text-sm text-blue-700 dark:text-blue-300" role="status" aria-live="polite"></p>
                <div id="creator-media-list" class="grid grid-cols-1 gap-5 lg:grid-cols-2"></div>
            </section>
        </div>
    </main>

    <script type="module" src="/js/creator-studio.js"></script>
</body>

</html>
