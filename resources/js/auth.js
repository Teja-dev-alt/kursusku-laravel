import '../css/auth.css';

document.addEventListener('DOMContentLoaded', () => {

    /* ---------- 1. PEMILIH TEMA (5 warna) ---------- */
    const themes = ['blue', 'green', 'purple', 'orange', 'dark'];

    const paintDots = (theme) => {
        document.querySelectorAll('[data-theme-choice]').forEach((btn) => {
            const on = btn.dataset.themeChoice === theme;
            btn.classList.toggle('active', on);
            btn.setAttribute('aria-pressed', on ? 'true' : 'false');
        });
    };

    const setTheme = (theme) => {
        if (!themes.includes(theme)) theme = 'blue';
        document.documentElement.setAttribute('data-theme', theme);
        try { localStorage.setItem('kursusku-theme', theme); } catch (e) {}
        paintDots(theme);
        const select = document.getElementById('themeSwitcher');
        if (select) select.value = theme;
    };

    let saved = 'blue';
    try { saved = localStorage.getItem('kursusku-theme') || 'blue'; } catch (e) {}
    paintDots(saved);

    document.querySelectorAll('[data-theme-choice]').forEach((btn) => {
        btn.addEventListener('click', () => setTheme(btn.dataset.themeChoice));
    });

    /* ---------- 2. HIDING PASSWORD (tombol mata) ---------- */
    document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const input = document.querySelector(btn.dataset.togglePassword);
            if (!input) return;

            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';

            btn.querySelector('.eye-on').hidden = show;
            btn.querySelector('.eye-off').hidden = !show;
            btn.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
        });
    });

    /* ---------- 3. PERINGATAN CAPS LOCK ---------- */
    document.querySelectorAll('[data-capslock]').forEach((input) => {
        const hint = document.getElementById(input.dataset.capslock);
        if (!hint) return;
        const check = (e) => {
            hint.hidden = !(e.getModifierState && e.getModifierState('CapsLock'));
        };
        input.addEventListener('keydown', check);
        input.addEventListener('keyup', check);
        input.addEventListener('blur', () => { hint.hidden = true; });
    });

    /* ---------- 4. ISI OTOMATIS AKUN DEMO ---------- */
    document.querySelectorAll('[data-fill-login]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const login = document.getElementById('login');
            const pass = document.getElementById('password');
            if (login) login.value = btn.dataset.fillLogin;
            if (pass) { pass.value = btn.dataset.fillPassword; pass.focus(); }
        });
    });

    /* ---------- 5. METER KEKUATAN PASSWORD ---------- */
    const strengthInput = document.querySelector('[data-strength]');
    if (strengthInput) {
        const meter = document.getElementById('strengthMeter');
        const text = document.getElementById('strengthText');
        const labels = ['Masukkan password', 'Lemah', 'Cukup', 'Kuat', 'Sangat kuat'];

        strengthInput.addEventListener('input', () => {
            const v = strengthInput.value;
            let score = 0;
            if (v.length >= 8) score++;
            if (/[a-z]/.test(v) && /[A-Z]/.test(v)) score++;
            if (/\d/.test(v)) score++;
            if (/[^A-Za-z0-9]/.test(v)) score++;
            if (!v) score = 0;

            meter.dataset.level = score;
            text.textContent = labels[score];
        });
    }

    /* ---------- 6. TOMBOL LOADING SAAT SUBMIT ---------- */
    document.querySelectorAll('form[data-auth-form]').forEach((form) => {
        form.addEventListener('submit', () => {
            const btn = form.querySelector('[type="submit"]');
            if (!btn) return;
            btn.dataset.label = btn.textContent;
            btn.textContent = btn.dataset.loading || 'Memproses...';
            btn.classList.add('is-loading');
            btn.disabled = true;
        });
    });

    window.addEventListener('pageshow', (e) => {
        if (!e.persisted) return;
        document.querySelectorAll('.is-loading').forEach((btn) => {
            btn.disabled = false;
            btn.classList.remove('is-loading');
            if (btn.dataset.label) btn.textContent = btn.dataset.label;
        });
    });
});
