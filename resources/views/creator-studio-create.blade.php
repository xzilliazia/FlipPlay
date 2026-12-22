<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    @include('partials.head')
    <title>Tambah Konten Baru | Creator Studio FlipPlay</title>
</head>

<body class="min-h-screen bg-white font-sans text-blue-950 antialiased dark:bg-[#171717] dark:text-white">
    @include('partials.creator-header')

    <main class="mx-auto max-w-6xl px-4 py-10 sm:px-8">
        @include('partials.creator-access-states')

        <!-- CREATE CONTENT WORKSPACE (ONLY RENDERED FOR ROLE: CREATOR) -->
        <div id="studio-workspace" class="mx-auto hidden max-w-2xl space-y-6">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="mb-1 text-xs font-bold uppercase tracking-[0.22em] text-blue-600 dark:text-blue-400">Creator Studio</p>
                    <h1 class="text-3xl font-black text-neutral-950 dark:text-white">Tambah Konten Baru</h1>
                    <p class="mt-1 text-sm text-neutral-600 dark:text-slate-300">Unggah metadata dan file cover via <code class="rounded bg-black/5 px-1.5 py-0.5 font-mono text-xs dark:bg-white/10">FormData</code>. Konten baru langsung tampil di halaman utama.</p>
                </div>
                <a href="/creator-studio" class="rounded-xl border border-black/15 px-4 py-2.5 text-xs font-bold text-neutral-800 transition hover:bg-black/5 dark:border-white/15 dark:text-slate-200 dark:hover:bg-white/10 sm:text-sm">Konten Milik Anda</a>
            </div>

            <div id="studio-alert" class="hidden" role="alert" aria-live="polite"></div>

            <section class="rounded-2xl border border-black/10 bg-white p-6 shadow-sm dark:border-white/10 dark:bg-[#242424] sm:p-8" aria-labelledby="create-form-heading">
                <h2 id="create-form-heading" class="sr-only">Formulir Tambah Konten Baru</h2>
                <p class="mb-5 text-xs text-neutral-500 dark:text-slate-400">Format cover yang didukung: JPG, JPEG, PNG, atau WebP (maks. 2 MB).</p>

                <form id="creator-media-form" class="space-y-4" novalidate>
                    <div>
                        <label for="media-title" class="mb-1 block text-sm font-semibold">Judul Konten *</label>
                        <input id="media-title" name="title" type="text" required placeholder="Contoh: Jujutsu Kaisen" class="w-full rounded-xl border border-black/15 bg-white px-3.5 py-2.5 text-sm text-neutral-950 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:border-white/15 dark:bg-[#171717] dark:text-white">
                    </div>

                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <div>
                            <label for="media-type" class="mb-1 block text-sm font-semibold">Tipe *</label>
                            <select id="media-type" name="type" required class="w-full rounded-xl border border-black/15 bg-white px-3.5 py-2.5 text-sm text-neutral-950 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:border-white/15 dark:bg-[#171717] dark:text-white">
                                <option value="Anime">Anime</option>
                                <option value="Manga">Manga</option>
                                <option value="Drama">Drama</option>
                                <option value="Light Novel">Light Novel</option>
                            </select>
                        </div>
                        <div>
                            <label for="media-aura" class="mb-1 block text-sm font-semibold">Aura *</label>
                            <select id="media-aura" name="aura" required class="w-full rounded-xl border border-black/15 bg-white px-3.5 py-2.5 text-sm text-neutral-950 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:border-white/15 dark:bg-[#171717] dark:text-white">
                                <option value="high-energy">High Energy</option>
                                <option value="melancholy">Melancholy</option>
                                <option value="binge-mode">Binge Mode</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <div>
                            <label for="media-year" class="mb-1 block text-sm font-semibold">Tahun Rilis *</label>
                            <input id="media-year" name="year" type="number" min="1900" max="2100" value="2026" required class="w-full rounded-xl border border-black/15 bg-white px-3.5 py-2.5 text-sm text-neutral-950 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:border-white/15 dark:bg-[#171717] dark:text-white">
                        </div>
                        <div>
                            <label for="media-score" class="mb-1 block text-sm font-semibold">Skor (0 - 10) *</label>
                            <input id="media-score" name="score" type="number" min="0" max="10" step="0.1" value="8.8" required class="w-full rounded-xl border border-black/15 bg-white px-3.5 py-2.5 text-sm text-neutral-950 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:border-white/15 dark:bg-[#171717] dark:text-white">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <div>
                            <label for="media-author" class="mb-1 block text-sm font-semibold">Kreator / Studio</label>
                            <input id="media-author" name="author" type="text" placeholder="Opsional" class="w-full rounded-xl border border-black/15 bg-white px-3.5 py-2.5 text-sm text-neutral-950 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:border-white/15 dark:bg-[#171717] dark:text-white">
                        </div>
                        <div>
                            <label for="media-genres" class="mb-1 block text-sm font-semibold">Genre (pisahkan koma)</label>
                            <input id="media-genres" name="genres" type="text" placeholder="Action, Sci-Fi" class="w-full rounded-xl border border-black/15 bg-white px-3.5 py-2.5 text-sm text-neutral-950 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:border-white/15 dark:bg-[#171717] dark:text-white">
                        </div>
                    </div>

                    <div>
                        <label for="media-description" class="mb-1 block text-sm font-semibold">Deskripsi *</label>
                        <textarea id="media-description" name="description" rows="4" required placeholder="Sinopsis singkat konten..." class="w-full rounded-xl border border-black/15 bg-white px-3.5 py-2.5 text-sm text-neutral-950 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:border-white/15 dark:bg-[#171717] dark:text-white"></textarea>
                    </div>

                    <div>
                        <label for="media-cover-file" class="mb-1 block text-sm font-semibold">File Cover / Gambar (FormData)</label>
                        <input id="media-cover-file" name="image" type="file" accept="image/jpeg,image/png,image/webp" class="w-full rounded-xl border border-dashed border-black/20 bg-neutral-50 px-3 py-2 text-xs text-neutral-800 file:mr-3 file:rounded-lg file:border-0 file:bg-blue-600 file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-white hover:file:bg-blue-500 dark:border-white/20 dark:bg-[#171717] dark:text-slate-200">
                    </div>

                    <button id="create-media-submit" type="submit" class="w-full rounded-xl bg-blue-600 py-3 text-sm font-bold text-white shadow transition hover:bg-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500">Simpan &amp; Unggah Konten</button>
                </form>
            </section>
        </div>
    </main>

    <script type="module" src="/js/creator-studio.js"></script>
</body>

</html>
