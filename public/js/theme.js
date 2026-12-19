(function () {
    var KEY = 'hms-theme';
    var root = document.documentElement;

    function currentTheme() {
        return root.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
    }

    function updateToggle(theme) {
        var icon = document.getElementById('themeIcon');
        var button = document.getElementById('themeToggle');

        if (icon) {
            icon.className = theme === 'dark' ? 'bi bi-sun-fill' : 'bi bi-moon-stars-fill';
        }

        if (button) {
            button.setAttribute('title', theme === 'dark' ? 'Switch to light theme' : 'Switch to dark theme');
            button.setAttribute('aria-pressed', theme === 'dark' ? 'true' : 'false');
        }
    }

    function applyTheme(theme, persist) {
        root.setAttribute('data-theme', theme);
        root.setAttribute('data-bs-theme', theme);
        updateToggle(theme);

        if (persist) {
            try {
                localStorage.setItem(KEY, theme);
            } catch (e) {}
        }

        window.dispatchEvent(new CustomEvent('themechange', { detail: { theme: theme } }));
    }

    applyTheme(currentTheme(), false);

    document.addEventListener('DOMContentLoaded', function () {
        var button = document.getElementById('themeToggle');
        if (!button) {
            return;
        }

        applyTheme(currentTheme(), false);

        button.addEventListener('click', function () {
            applyTheme(currentTheme() === 'dark' ? 'light' : 'dark', true);
        });
    });
})();
