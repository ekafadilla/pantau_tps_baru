(function () {
    const root = document.documentElement;
    const storageKey = 'sipantau-theme';

    function getTheme() {
        return root.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
    }

    function applyTheme(theme) {
        const selected = theme === 'dark' ? 'dark' : 'light';
        const isDark = selected === 'dark';

        root.setAttribute('data-theme', selected);

        try {
            localStorage.setItem(storageKey, selected);
        } catch (error) {}

        document.querySelectorAll('[data-theme-toggle]').forEach(function (button) {
            button.setAttribute('aria-label', isDark ? 'Aktifkan mode terang' : 'Aktifkan mode gelap');
            button.setAttribute('title', isDark ? 'Aktifkan mode terang' : 'Aktifkan mode gelap');
            button.innerHTML = isDark
                ? '<i class="bi bi-sun"></i><span class="theme-label">Mode terang</span>'
                : '<i class="bi bi-moon-stars"></i><span class="theme-label">Mode gelap</span>';
        });
    }

    function restoreTheme() {
        let savedTheme = 'light';

        try {
            savedTheme = localStorage.getItem(storageKey) || 'light';
        } catch (error) {}

        applyTheme(root.getAttribute('data-theme') || savedTheme);
    }

    document.addEventListener('click', function (event) {
        const button = event.target.closest ? event.target.closest('[data-theme-toggle]') : null;

        if (!button) return;

        event.preventDefault();
        applyTheme(getTheme() === 'dark' ? 'light' : 'dark');
    });

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', restoreTheme);
    } else {
        restoreTheme();
    }

    document.addEventListener('inertia:navigate', function () {
        applyTheme(getTheme());
    });
})();