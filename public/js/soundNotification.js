(function (window) {
    'use strict';

    const STORAGE_KEY = 'gss_sound_enabled';
    let audioCtx = null;

    function getAudioContext() {
        if (!audioCtx) {
            const Ctx = window.AudioContext || window.webkitAudioContext;
            if (Ctx) {
                audioCtx = new Ctx();
            }
        }
        if (audioCtx && audioCtx.state === 'suspended') {
            audioCtx.resume().catch(() => {});
        }
        return audioCtx;
    }

    function isSoundEnabled() {
        const saved = localStorage.getItem(STORAGE_KEY);
        return saved === null ? true : saved === 'true';
    }

    function setSoundEnabled(enabled) {
        localStorage.setItem(STORAGE_KEY, enabled ? 'true' : 'false');
        updateSoundToggleUI();
    }

    function updateSoundToggleUI() {
        const enabled = isSoundEnabled();
        const desktopBtn = document.getElementById('soundToggleBtn');
        const desktopIcon = document.getElementById('soundToggleIcon');
        const mobileBtn = document.getElementById('soundToggleBtnMobile');
        const mobileIcon = document.getElementById('soundToggleIconMobile');
        const mobileText = document.getElementById('soundToggleTextMobile');

        if (desktopBtn && desktopIcon) {
            desktopIcon.className = enabled ? 'fa fa-volume-up text-success' : 'fa fa-volume-mute text-muted';
            desktopBtn.title = enabled ? 'Suara Notifikasi: Aktif (Klik untuk matikan)' : 'Suara Notifikasi: Nonaktif (Klik untuk aktifkan)';
            desktopBtn.classList.toggle('active', enabled);
        }

        if (mobileBtn && mobileIcon && mobileText) {
            mobileIcon.className = enabled ? 'fa fa-volume-up mr-2 text-success' : 'fa fa-volume-mute mr-2 text-muted';
            mobileText.textContent = enabled ? 'Suara: Aktif' : 'Suara: Nonaktif';
        }
    }

    function playTone(ctx, freq, startOffset, duration, type = 'sine', peakGain = 0.16) {
        const now = ctx.currentTime + startOffset;
        const osc = ctx.createOscillator();
        const gain = ctx.createGain();

        osc.type = type;
        osc.frequency.setValueAtTime(freq, now);

        gain.gain.setValueAtTime(0.0001, now);
        gain.gain.exponentialRampToValueAtTime(peakGain, now + 0.015);
        gain.gain.exponentialRampToValueAtTime(0.0001, now + duration);

        osc.connect(gain);
        gain.connect(ctx.destination);

        osc.start(now);
        osc.stop(now + duration + 0.02);
    }

    // Suara khusus Kasir: seperti mesin kasir / koin duit masuk ("Cha-ching!")
    function playCashRegisterSound() {
        const ctx = getAudioContext();
        if (!ctx) return;

        // Dua nada koin logam tinggi cepat + shimmer harmonik
        playTone(ctx, 987.77, 0.00, 0.09, 'triangle', 0.22); // B5
        playTone(ctx, 1318.51, 0.08, 0.38, 'triangle', 0.24); // E6
        playTone(ctx, 2637.02, 0.09, 0.32, 'sine', 0.10); // E7 overtone shimmer
        playTone(ctx, 1975.53, 0.15, 0.28, 'sine', 0.08); // B6 bell ring
    }

    // Suara POST biasa: chime naik cerah (C5 -> E5 -> G5)
    function playPostSound() {
        const ctx = getAudioContext();
        if (!ctx) return;

        playTone(ctx, 523.25, 0.00, 0.12, 'sine', 0.15); // C5
        playTone(ctx, 659.25, 0.09, 0.14, 'sine', 0.16); // E5
        playTone(ctx, 783.99, 0.18, 0.20, 'sine', 0.14); // G5
    }

    // Suara PUT/PATCH: double-beep nada tengah (D5 -> F#5)
    function playUpdateSound() {
        const ctx = getAudioContext();
        if (!ctx) return;

        playTone(ctx, 587.33, 0.00, 0.11, 'triangle', 0.14); // D5
        playTone(ctx, 739.99, 0.13, 0.16, 'triangle', 0.14); // F#5
    }

    // Suara DELETE: dua nada turun (E4 -> C4)
    function playDeleteSound() {
        const ctx = getAudioContext();
        if (!ctx) return;

        playTone(ctx, 329.63, 0.00, 0.13, 'sawtooth', 0.09); // E4
        playTone(ctx, 261.63, 0.12, 0.22, 'sawtooth', 0.09); // C4
    }

    // Suara beep scan barcode/QR berhasil
    function playScanBeep() {
        if (!isSoundEnabled()) return;
        const ctx = getAudioContext();
        if (!ctx) return;

        playTone(ctx, 1480, 0.00, 0.07, 'sine', 0.12);
    }

    // Suara error / gagal
    function playErrorSound() {
        if (!isSoundEnabled()) return;
        const ctx = getAudioContext();
        if (!ctx) return;

        playTone(ctx, 220, 0.00, 0.14, 'square', 0.07);
        playTone(ctx, 185, 0.14, 0.20, 'square', 0.07);
    }

    function playActionSound(method, url = '') {
        if (!isSoundEnabled()) return;

        const upperMethod = String(method || '').toUpperCase();
        const lowerUrl = String(url || '').toLowerCase();

        if (upperMethod === 'POST') {
            if (lowerUrl.includes('/transaksi-barang/kasir/post') || lowerUrl.includes('/v1/transaksi-kasir')) {
                playCashRegisterSound();
            } else {
                playPostSound();
            }
            return;
        }

        if (upperMethod === 'PUT' || upperMethod === 'PATCH') {
            playUpdateSound();
            return;
        }

        if (upperMethod === 'DELETE') {
            playDeleteSound();
        }
    }

    function toggleSoundNotification() {
        const next = !isSoundEnabled();
        setSoundEnabled(next);
        if (next) {
            const ctx = getAudioContext();
            if (ctx) {
                playTone(ctx, 880, 0.00, 0.08, 'sine', 0.12);
            }
        }
    }

    document.addEventListener('DOMContentLoaded', updateSoundToggleUI);

    window.isSoundEnabled = isSoundEnabled;
    window.toggleSoundNotification = toggleSoundNotification;
    window.playActionSound = playActionSound;
    window.playCashRegisterSound = playCashRegisterSound;
    window.playScanBeep = playScanBeep;
    window.playErrorSound = playErrorSound;
})(window);
