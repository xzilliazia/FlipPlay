<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    @include('partials.head')
    <title>Register | FlipPlay</title>
</head>

<body class="min-h-screen bg-white font-sans text-blue-950 antialiased dark:bg-[#171717] dark:text-white">
    <header class="border-b border-black/10 bg-white/90 px-4 py-4 dark:border-white/10 dark:bg-[#171717]/90 sm:px-8">
        <div class="mx-auto flex max-w-5xl items-center justify-between">
            <a href="/" class="flex items-center gap-2 text-xl font-black tracking-tight sm:text-2xl" aria-label="FlipPlay home">
                <svg class="h-6 w-6 text-blue-600 dark:text-blue-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="4" stroke-width="2"></rect><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m10 8 6 4-6 4V8Z"></path></svg>
                <span><span class="text-blue-600 dark:text-blue-400">Flip</span><span class="text-neutral-950 dark:text-white">Play</span></span>
            </a>
            <div class="flex items-center gap-3">
                <button data-theme-toggle type="button" class="rounded-lg border border-black/10 px-3 py-1.5 text-xs font-semibold text-neutral-800 transition hover:bg-black/5 dark:border-white/10 dark:text-slate-200 dark:hover:bg-white/10" aria-label="Switch theme" aria-pressed="false">
                    <span data-theme-icon aria-hidden="true">☾</span>
                </button>
                <a href="/" class="rounded-lg bg-blue-600 px-3 py-2 text-xs font-bold text-white transition hover:bg-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-[#171717] sm:px-4 sm:text-sm">Home</a>
            </div>
        </div>
    </header>

    <main class="mx-auto flex min-h-[calc(100vh-73px)] max-w-md flex-col justify-center px-4 py-12">
        <div class="rounded-2xl border border-black/10 bg-white p-7 shadow-sm dark:border-white/10 dark:bg-[#242424] sm:p-8">
            <p class="mb-2 text-xs font-bold uppercase tracking-[0.2em] text-blue-600 dark:text-blue-400">Akun Baru</p>
            <h1 class="text-2xl font-black text-neutral-950 dark:text-white sm:text-3xl">Registrasi Pengguna</h1>

            <div id="auth-alert" class="mt-5 hidden" role="alert" aria-live="polite"></div>

            <form id="register-form" class="mt-6 space-y-4" novalidate>
                <div>
                    <label for="register-name" class="mb-1.5 block text-sm font-semibold text-neutral-950 dark:text-white">Nama Lengkap</label>
                    <input id="register-name" name="name" type="text" autocomplete="name" required placeholder="Nama Anda" class="w-full rounded-xl border border-black/15 bg-white px-4 py-2.5 text-sm text-neutral-950 placeholder:text-neutral-400 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:border-white/15 dark:bg-[#171717] dark:text-white dark:placeholder:text-slate-500">
                </div>
                <div>
                    <label for="register-email" class="mb-1.5 block text-sm font-semibold text-neutral-950 dark:text-white">Email</label>
                    <input id="register-email" name="email" type="email" autocomplete="email" required placeholder="pengguna@contoh.test" class="w-full rounded-xl border border-black/15 bg-white px-4 py-2.5 text-sm text-neutral-950 placeholder:text-neutral-400 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:border-white/15 dark:bg-[#171717] dark:text-white dark:placeholder:text-slate-500">
                </div>
                <div>
                    <label for="register-password" class="mb-1.5 block text-sm font-semibold text-neutral-950 dark:text-white">Password</label>
                    <input id="register-password" name="password" type="password" autocomplete="new-password" required placeholder="Minimal 8 karakter" class="w-full rounded-xl border border-black/15 bg-white px-4 py-2.5 text-sm text-neutral-950 placeholder:text-neutral-400 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:border-white/15 dark:bg-[#171717] dark:text-white dark:placeholder:text-slate-500">
                </div>
                <div>
                    <label for="register-password-confirmation" class="mb-1.5 block text-sm font-semibold text-neutral-950 dark:text-white">Konfirmasi Password</label>
                    <input id="register-password-confirmation" name="password_confirmation" type="password" autocomplete="new-password" required placeholder="Ulangi password" class="w-full rounded-xl border border-black/15 bg-white px-4 py-2.5 text-sm text-neutral-950 placeholder:text-neutral-400 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:border-white/15 dark:bg-[#171717] dark:text-white dark:placeholder:text-slate-500">
                </div>
                <button id="register-submit" type="submit" class="w-full rounded-xl bg-blue-600 py-3 text-sm font-bold text-white shadow transition hover:bg-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500">Daftar Akun</button>
            </form>

            <p class="mt-6 text-center text-sm text-neutral-600 dark:text-slate-300">
                Sudah punya akun?
                <a href="/login" class="font-bold text-blue-600 hover:underline dark:text-blue-400">Masuk di sini</a>
            </p>
        </div>
    </main>

    <script type="module" src="/js/auth-pages.js"></script>
</body>

</html>
