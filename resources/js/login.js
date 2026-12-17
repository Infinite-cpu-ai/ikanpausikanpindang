import { supabase, isSupabaseConfigured } from './supabase';

const form = document.querySelector('[data-login-form]');
const emailInput = document.querySelector('[data-login-email]');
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
    showMessage('Link masuk sudah kedaluwarsa atau sudah dipakai. Minta link baru di bawah.', 'error');
    history.replaceState(null, '', window.location.pathname);
}

if (!isSupabaseConfigured) {
    showMessage('Login belum dikonfigurasi. Hubungi panitia.', 'error');
    submitButton?.setAttribute('disabled', 'disabled');
    googleButton?.setAttribute('disabled', 'disabled');
} else {
    let exchanging = false;

    supabase.auth.onAuthStateChange(async (event, session) => {
        if (!session?.access_token || exchanging) {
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

    form?.addEventListener('submit', async (event) => {
        event.preventDefault();
        submitButton?.setAttribute('disabled', 'disabled');

        const { error } = await supabase.auth.signInWithOtp({
            email: emailInput.value.trim(),
            options: { emailRedirectTo: `${window.location.origin}/masuk` },
        });

        if (error) {
            submitButton?.removeAttribute('disabled');
            showMessage('Link masuk gagal dikirim. Periksa emailmu lalu coba lagi.', 'error');

            return;
        }

        showMessage(`Link masuk sudah dikirim ke ${emailInput.value.trim()}. Buka emailmu dan klik link-nya.`);
        setTimeout(() => submitButton?.removeAttribute('disabled'), 30000);
    });
}
