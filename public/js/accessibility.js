/**
 * Bangun Impian - Accessibility Toolkit Controller
 * Handles persistent preferences, live announcements, and keyboard shortcuts
 */
(function() {
    'use strict';

    const STORAGE_KEY = 'bangun_impian_a11y_prefs';

    const defaultPrefs = {
        fontSize: 'normal', // 'normal', 'md', 'lg'
        contrast: false,
        dyslexic: false,
        underline: false,
        reduceMotion: false
    };

    function loadPrefs() {
        try {
            const raw = localStorage.getItem(STORAGE_KEY);
            return raw ? Object.assign({}, defaultPrefs, JSON.parse(raw)) : Object.assign({}, defaultPrefs);
        } catch (e) {
            return Object.assign({}, defaultPrefs);
        }
    }

    function savePrefs(prefs) {
        try {
            localStorage.setItem(STORAGE_KEY, JSON.stringify(prefs));
        } catch (e) {}
    }

    let prefs = loadPrefs();

    function announce(message) {
        let liveRegion = document.getElementById('a11y-live-region');
        if (!liveRegion) {
            liveRegion = document.createElement('div');
            liveRegion.id = 'a11y-live-region';
            liveRegion.className = 'sr-only';
            liveRegion.setAttribute('aria-live', 'polite');
            liveRegion.setAttribute('aria-atomic', 'true');
            document.body.appendChild(liveRegion);
        }
        liveRegion.textContent = '';
        setTimeout(() => {
            liveRegion.textContent = message;
        }, 50);
    }

    function applyPrefs() {
        const root = document.documentElement;

        // Font size
        root.classList.remove('a11y-font-md', 'a11y-font-lg');
        if (prefs.fontSize === 'md') root.classList.add('a11y-font-md');
        if (prefs.fontSize === 'lg') root.classList.add('a11y-font-lg');

        // Contrast
        root.classList.toggle('a11y-contrast', prefs.contrast);

        // Dyslexia
        root.classList.toggle('a11y-dyslexic', prefs.dyslexic);

        // Underline
        root.classList.toggle('a11y-underline', prefs.underline);

        // Reduce Motion
        root.classList.toggle('a11y-reduce-motion', prefs.reduceMotion);

        // Sync button states in panel if present
        syncPanelUI();
    }

    function syncPanelUI() {
        // Font buttons
        document.querySelectorAll('[data-a11y-font]').forEach(btn => {
            const val = btn.getAttribute('data-a11y-font');
            btn.classList.toggle('is-active', prefs.fontSize === val);
            btn.setAttribute('aria-pressed', prefs.fontSize === val ? 'true' : 'false');
        });

        // Toggles
        const toggles = [
            { key: 'contrast', id: 'a11y-toggle-contrast' },
            { key: 'dyslexic', id: 'a11y-toggle-dyslexic' },
            { key: 'underline', id: 'a11y-toggle-underline' },
            { key: 'reduceMotion', id: 'a11y-toggle-motion' }
        ];

        toggles.forEach(t => {
            const btn = document.getElementById(t.id);
            if (btn) {
                const active = Boolean(prefs[t.key]);
                btn.classList.toggle('is-active', active);
                btn.setAttribute('aria-pressed', active ? 'true' : 'false');
                const indicator = btn.querySelector('.toggle-indicator');
                if (indicator) {
                    indicator.className = active ? 'fas fa-check-circle toggle-indicator' : 'far fa-circle toggle-indicator';
                }
            }
        });
    }

    function initUI() {
        // If trigger exists
        const trigger = document.getElementById('a11y-trigger');
        const panel = document.getElementById('a11y-panel');
        const closeBtn = document.getElementById('a11y-close');
        const resetBtn = document.getElementById('a11y-reset');

        if (!trigger || !panel) return;

        function openPanel() {
            panel.classList.add('is-open');
            trigger.setAttribute('aria-expanded', 'true');
            if (closeBtn) closeBtn.focus();
            announce('Panel aksesibilitas dibuka. Tekan tombol opsi untuk menyesuaikan tampilan.');
        }

        function closePanel() {
            panel.classList.remove('is-open');
            trigger.setAttribute('aria-expanded', 'false');
            trigger.focus();
            announce('Panel aksesibilitas ditutup.');
        }

        trigger.addEventListener('click', () => {
            if (panel.classList.contains('is-open')) {
                closePanel();
            } else {
                openPanel();
            }
        });

        if (closeBtn) {
            closeBtn.addEventListener('click', closePanel);
        }

        // Font buttons
        document.querySelectorAll('[data-a11y-font]').forEach(btn => {
            btn.addEventListener('click', () => {
                prefs.fontSize = btn.getAttribute('data-a11y-font');
                savePrefs(prefs);
                applyPrefs();
                announce('Ukuran teks diubah menjadi ' + (prefs.fontSize === 'normal' ? 'standar' : (prefs.fontSize === 'md' ? 'sedang' : 'besar')));
            });
        });

        // Contrast toggle
        const contrastBtn = document.getElementById('a11y-toggle-contrast');
        if (contrastBtn) {
            contrastBtn.addEventListener('click', () => {
                prefs.contrast = !prefs.contrast;
                savePrefs(prefs);
                applyPrefs();
                announce(prefs.contrast ? 'Mode kontras tinggi diaktifkan' : 'Mode kontras tinggi dinonaktifkan');
            });
        }

        // Dyslexic toggle
        const dyslexicBtn = document.getElementById('a11y-toggle-dyslexic');
        if (dyslexicBtn) {
            dyslexicBtn.addEventListener('click', () => {
                prefs.dyslexic = !prefs.dyslexic;
                savePrefs(prefs);
                applyPrefs();
                announce(prefs.dyslexic ? 'Font ramah disleksia diaktifkan' : 'Font ramah disleksia dinonaktifkan');
            });
        }

        // Underline toggle
        const underlineBtn = document.getElementById('a11y-toggle-underline');
        if (underlineBtn) {
            underlineBtn.addEventListener('click', () => {
                prefs.underline = !prefs.underline;
                savePrefs(prefs);
                applyPrefs();
                announce(prefs.underline ? 'Garis bawah tautan diaktifkan' : 'Garis bawah tautan dinonaktifkan');
            });
        }

        // Motion toggle
        const motionBtn = document.getElementById('a11y-toggle-motion');
        if (motionBtn) {
            motionBtn.addEventListener('click', () => {
                prefs.reduceMotion = !prefs.reduceMotion;
                savePrefs(prefs);
                applyPrefs();
                announce(prefs.reduceMotion ? 'Pengurangan animasi diaktifkan' : 'Pengurangan animasi dinonaktifkan');
            });
        }

        // Reset
        if (resetBtn) {
            resetBtn.addEventListener('click', () => {
                prefs = Object.assign({}, defaultPrefs);
                savePrefs(prefs);
                applyPrefs();
                announce('Seluruh pengaturan aksesibilitas telah direset ke setelan awal.');
            });
        }

        // Keyboard Shortcuts (Alt + A) and Escape to close
        document.addEventListener('keydown', (e) => {
            if (e.altKey && (e.key === 'a' || e.key === 'A')) {
                e.preventDefault();
                if (panel.classList.contains('is-open')) {
                    closePanel();
                } else {
                    openPanel();
                }
            } else if (e.key === 'Escape' && panel.classList.contains('is-open')) {
                closePanel();
            }
        });
    }

    // Apply immediately to avoid flicker
    applyPrefs();

    // Init UI when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initUI);
    } else {
        initUI();
    }
})();
