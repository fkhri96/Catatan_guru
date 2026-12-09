(function () {
    var STORAGE_KEY = 'cg-theme';
    var SIDEBAR_KEY = 'cg-sidebar-collapsed';

    function getTheme() {
        try {
            var saved = localStorage.getItem(STORAGE_KEY);
            if (saved === 'dark' || saved === 'light') {
                return saved;
            }
        } catch (e) {}
        return 'light';
    }

    function applyTheme(theme) {
        document.documentElement.setAttribute('data-theme', theme);
        document.querySelectorAll('[data-theme-toggle]').forEach(function (btn) {
            var isDark = theme === 'dark';
            btn.setAttribute('aria-pressed', isDark ? 'true' : 'false');
            var label = btn.querySelector('[data-theme-label]');
            if (label) {
                label.textContent = isDark ? 'Tema Terang' : 'Tema Gelap';
            }
            btn.setAttribute('aria-label', isDark ? 'Aktifkan tema terang' : 'Aktifkan tema gelap');
        });
    }

    applyTheme(getTheme());

    document.addEventListener('DOMContentLoaded', function () {
        applyTheme(getTheme());

        document.querySelectorAll('[data-theme-toggle]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var next = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
                try {
                    localStorage.setItem(STORAGE_KEY, next);
                } catch (e) {}
                applyTheme(next);
            });
        });

        // Authenticated shell sidebar behavior
        var app = document.getElementById('cg-app');
        if (!app) return;

        var collapseBtn = document.getElementById('cg-sidebar-collapse');
        var mobileTrigger = document.getElementById('cg-mobile-menu-trigger');
        var backdrop = document.getElementById('cg-sidebar-backdrop');
        var sidebar = document.getElementById('cg-sidebar');

        try {
            if (localStorage.getItem(SIDEBAR_KEY) === 'true') {
                app.classList.add('is-collapsed');
                if (collapseBtn) {
                    collapseBtn.setAttribute('aria-expanded', 'false');
                }
            }
        } catch (e) {}

        if (collapseBtn) {
            collapseBtn.addEventListener('click', function () {
                var collapsed = app.classList.toggle('is-collapsed');
                collapseBtn.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
                try {
                    localStorage.setItem(SIDEBAR_KEY, collapsed ? 'true' : 'false');
                } catch (e) {}
            });
        }

        function closeMobileMenu(restoreFocus) {
            if (!app.classList.contains('is-mobile-open')) return;
            app.classList.remove('is-mobile-open');
            if (mobileTrigger) {
                mobileTrigger.setAttribute('aria-expanded', 'false');
                if (restoreFocus) {
                    mobileTrigger.focus();
                }
            }
        }

        if (mobileTrigger) {
            mobileTrigger.addEventListener('click', function () {
                var open = app.classList.toggle('is-mobile-open');
                mobileTrigger.setAttribute('aria-expanded', open ? 'true' : 'false');
                if (open && sidebar) {
                    var firstLink = sidebar.querySelector('a, button');
                    if (firstLink) firstLink.focus();
                }
            });
        }

        if (backdrop) {
            backdrop.addEventListener('click', function () {
                closeMobileMenu(true);
            });
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                closeMobileMenu(true);
            }
        });
    });
})();
