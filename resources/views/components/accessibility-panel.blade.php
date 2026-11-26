<!-- Accessibility Floating Action and Control Panel -->
<button type="button"
        id="a11y-trigger"
        class="a11y-trigger"
        aria-label="Buka Pengaturan Aksesibilitas (Pintasan Alt+A)"
        aria-expanded="false"
        aria-controls="a11y-panel"
        title="Pengaturan Aksesibilitas (Alt+A)">
    <i class="fas fa-universal-access" aria-hidden="true"></i>
    <span class="sr-only">Pengaturan Aksesibilitas</span>
</button>

<aside id="a11y-panel"
       class="a11y-panel"
       role="region"
       aria-label="Panel Aksesibilitas"
       aria-hidden="true">
    <div class="a11y-panel-header">
        <h2>
            <i class="fas fa-universal-access" aria-hidden="true"></i>
            Aksesibilitas
        </h2>
        <button type="button"
                id="a11y-close"
                class="a11y-panel-close"
                aria-label="Tutup panel aksesibilitas">
            <i class="fas fa-times" aria-hidden="true"></i>
        </button>
    </div>

    <div class="a11y-panel-body">
        <!-- Ukuran Font -->
        <div class="a11y-control-group">
            <label class="a11y-control-label" id="a11y-font-label">Ukuran Teks</label>
            <div class="a11y-btn-group" role="group" aria-labelledby="a11y-font-label">
                <button type="button" class="a11y-btn-option" data-a11y-font="normal" aria-pressed="true">
                    Standar
                </button>
                <button type="button" class="a11y-btn-option" data-a11y-font="md" aria-pressed="false">
                    Sedang A+
                </button>
                <button type="button" class="a11y-btn-option" data-a11y-font="lg" aria-pressed="false">
                    Besar A++
                </button>
            </div>
        </div>

        <!-- Mode Kontras Tinggi -->
        <div class="a11y-control-group">
            <button type="button" class="a11y-toggle-btn" id="a11y-toggle-contrast" aria-pressed="false">
                <span><i class="fas fa-adjust me-2" aria-hidden="true"></i> Kontras Tinggi</span>
                <i class="far fa-circle toggle-indicator" aria-hidden="true"></i>
            </button>
        </div>

        <!-- Ramah Disleksia -->
        <div class="a11y-control-group">
            <button type="button" class="a11y-toggle-btn" id="a11y-toggle-dyslexic" aria-pressed="false">
                <span><i class="fas fa-font me-2" aria-hidden="true"></i> Font Ramah Disleksia</span>
                <i class="far fa-circle toggle-indicator" aria-hidden="true"></i>
            </button>
        </div>

        <!-- Garis Bawahi Tautan -->
        <div class="a11y-control-group">
            <button type="button" class="a11y-toggle-btn" id="a11y-toggle-underline" aria-pressed="false">
                <span><i class="fas fa-underline me-2" aria-hidden="true"></i> Garis Bawahi Tautan</span>
                <i class="far fa-circle toggle-indicator" aria-hidden="true"></i>
            </button>
        </div>

        <!-- Kurangi Animasi -->
        <div class="a11y-control-group">
            <button type="button" class="a11y-toggle-btn" id="a11y-toggle-motion" aria-pressed="false">
                <span><i class="fas fa-ban me-2" aria-hidden="true"></i> Kurangi Gerakan / Animasi</span>
                <i class="far fa-circle toggle-indicator" aria-hidden="true"></i>
            </button>
        </div>
    </div>

    <div class="a11y-panel-footer">
        <button type="button" class="a11y-reset-btn" id="a11y-reset">
            <i class="fas fa-rotate-left" aria-hidden="true"></i> Reset Setelan
        </button>
        <span class="a11y-shortcut-hint">Pintasan: <kbd>Alt + A</kbd></span>
    </div>
</aside>

<div id="a11y-live-region" class="sr-only" aria-live="polite" aria-atomic="true"></div>
