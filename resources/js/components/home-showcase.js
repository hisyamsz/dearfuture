export function homeShowcase(config) {
    const themes = config.themes || [];
    const themeMap = Object.fromEntries(themes.map((item) => [item.id, item]));

    return {
        activeTheme: config.initialTheme || 'classic-ivory',
        mobileMenu: false,
        themes,

        selectTheme(themeId, scrollToSample = false) {
            this.activeTheme = themeId;

            if (!scrollToSample) {
                return;
            }

            const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            document.getElementById('sample-preview')?.scrollIntoView({
                behavior: reducedMotion ? 'auto' : 'smooth',
            });
        },

        activeThemeLabel() {
            return themeMap[this.activeTheme]?.label || 'Classic Ivory';
        },

        activeThemeDescription() {
            return themeMap[this.activeTheme]?.description || '';
        },
    };
}
