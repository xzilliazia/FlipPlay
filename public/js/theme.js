export function setupThemeToggle() {
    const themeToggles = document.querySelectorAll('[data-theme-toggle]');
    const themeIcons = document.querySelectorAll('[data-theme-icon]');
    if (!themeToggles.length) return;

    const applyTheme = (isDark, persist = false) => {
        document.documentElement.classList.toggle('dark', isDark);
        themeToggles.forEach(toggle => {
            toggle.setAttribute('aria-pressed', String(isDark));
            toggle.setAttribute('aria-label', `Switch to ${isDark ? 'light' : 'dark'} mode`);
        });
        themeIcons.forEach(icon => {
            icon.textContent = isDark ? '☀' : '☾';
        });

        if (persist) {
            try {
                localStorage.setItem('flipplay-theme', isDark ? 'dark' : 'light');
            } catch (error) {
                console.error('Could not save the FlipPlay theme preference.', error);
            }
        }
    };

    let isDark = document.documentElement.classList.contains('dark');
    themeToggles.forEach(toggle => {
        toggle.addEventListener('click', () => {
            isDark = !isDark;
            applyTheme(isDark, true);
        });
    });
    applyTheme(isDark);
}
