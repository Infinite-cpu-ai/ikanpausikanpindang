import { supabase, isSupabaseConfigured } from './supabase';

const form = document.querySelector('[data-login-form]');
const emailInput = document.querySelector('[data-login-email]');
const passwordInput = document.querySelector('[data-login-password]');
const usernameInput = document.querySelector('[data-login-username]');
const switchButton = document.querySelector('[data-login-switch]');
const switchPrompt = document.querySelector('[data-switch-prompt]');
const registerOnly = document.querySelector('[data-register-only]');
const title = document.querySelector('[data-login-title]');
const submitButton = document.querySelector('[data-login-submit]');
const googleButton = document.querySelector('[data-login-google]');
const message = document.querySelector('[data-login-message]');
const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

const showMessage = (text, tone = 'info') => {
    if (!(message instanceof HTMLElement)) {
        return;
    }

    message.textContent = text;
    message.className = `mt-5 rounded-2xl border p-4 text-sm ${
        tone === 'error'
            ? 'border-red-300/40 bg-red-400/10 text-red-100'
            : 'border-[#63d8f2]/40 bg-[#63d8f2]/10 text-[#d9faff]'
    }`;
    message.classList.remove('hidden');
};

const hashParams = new URLSearchParams(window.location.hash.replace(/^#/, ''));
if (hashParams.get('error_description')) {
    showMessage('Login gagal atau sudah kedaluwarsa. Coba masuk lagi.', 'error');
    history.replaceState(null, '', window.location.pathname);
}

if (!isSupabaseConfigured) {
    showMessage('Login belum dikonfigurasi. Hubungi panitia.', 'error');
    submitButton?.setAttribute('disabled', 'disabled');
    googleButton?.setAttribute('disabled', 'disabled');
} else {
    let exchanging = false;
    let registering = false;

    supabase.auth.onAuthStateChange(async (event, session) => {
        if (!session?.access_token || exchanging || registering) {
            return;
        }

        exchanging = true;
        showMessage('Memverifikasi akunmu…');

        const response = await fetch('/auth/session', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                Accept: 'application/json',
                'X-CSRF-TOKEN': csrfToken ?? '',
            },
            body: JSON.stringify({ access_token: session.access_token }),
        });

        await supabase.auth.signOut({ scope: 'local' });

        if (!response.ok) {
            exchanging = false;
            const body = await response.json().catch(() => ({}));
            showMessage(body.message ?? 'Gagal masuk. Coba lagi.', 'error');

            return;
        }

        const { redirect } = await response.json();
        window.location.assign(redirect);
    });

    googleButton?.addEventListener('click', async () => {
        googleButton.setAttribute('disabled', 'disabled');

        const { error } = await supabase.auth.signInWithOAuth({
            provider: 'google',
            options: { redirectTo: `${window.location.origin}/masuk` },
        });

        if (error) {
            googleButton.removeAttribute('disabled');
            showMessage('Login dengan Google belum bisa dipakai. Coba pakai email.', 'error');
        }
    });

    let mode = 'login';

    const setMode = (next) => {
        mode = next;
        const isRegister = next === 'register';

        registerOnly?.classList.toggle('hidden', !isRegister);
        usernameInput?.toggleAttribute('required', isRegister);
        passwordInput?.setAttribute('autocomplete', isRegister ? 'new-password' : 'current-password');

        if (submitButton) {
            submitButton.textContent = isRegister ? 'Daftar' : 'Masuk';
        }

        if (switchButton) {
            switchButton.textContent = isRegister ? 'Masuk' : 'Daftar';
        }

        if (switchPrompt) {
            switchPrompt.textContent = isRegister ? 'Sudah punya akun?' : 'Belum punya akun?';
        }

        if (title) {
            title.innerHTML = isRegister
                ? 'Buat akun <span class="text-[#63d8f2]">baru.</span>'
                : 'Masuk untuk <span class="text-[#63d8f2]">mendaftar.</span>';
        }

        message?.classList.add('hidden');
    };

    switchButton?.addEventListener('click', () => setMode(mode === 'login' ? 'register' : 'login'));

    form?.addEventListener('submit', async (event) => {
        event.preventDefault();

        const email = emailInput.value.trim();
        const password = passwordInput.value;
        const username = usernameInput?.value.trim() ?? '';

        if (mode === 'register' && username.length < 3) {
            showMessage('Username minimal 3 karakter.', 'error');

            return;
        }

        if (password.length < 8) {
            showMessage('Password minimal 8 karakter.', 'error');

            return;
        }

        submitButton?.setAttribute('disabled', 'disabled');
        registering = mode === 'register';

        const { data, error } =
            mode === 'register'
                ? await supabase.auth.signUp({ email, password, options: { data: { username, name: username } } })
                : await supabase.auth.signInWithPassword({ email, password });

        if (error) {
            registering = false;
            submitButton?.removeAttribute('disabled');

            if (mode === 'register' && error.message.toLowerCase().includes('already')) {
                setMode('login');
                showMessage('Email ini sudah terdaftar. Silakan masuk.', 'error');
                passwordInput.value = '';
                passwordInput.focus();

                return;
            }

            showMessage(mode === 'register' ? 'Pendaftaran gagal. Periksa data lalu coba lagi.' : 'Email atau password salah.', 'error');

            return;
        }

        if (mode === 'register') {
            // Akun sudah dibuat. Sesi dari signUp dibuang supaya tidak otomatis masuk;
            // pengguna login manual lewat form Masuk.
            await supabase.auth.signOut({ scope: 'local' });
            registering = false;
            submitButton?.removeAttribute('disabled');
            setMode('login');
            passwordInput.value = '';
            showMessage('Akun berhasil dibuat. Silakan masuk dengan email dan password-mu.');
            passwordInput.focus();
        }
    });
}
