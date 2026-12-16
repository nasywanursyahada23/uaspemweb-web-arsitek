@extends('layouts.app')

@section('title', 'ATELIER LUMIÈRE Reset Password')

@section('content')
<style>
    .auth-input,
    .auth-input:-webkit-autofill,
    .auth-input:-webkit-autofill:hover,
    .auth-input:-webkit-autofill:focus,
    .auth-input:-webkit-autofill:active {
        background-color: #101010 !important;
        color: #ffffff !important;
        -webkit-text-fill-color: #ffffff !important;
        -webkit-box-shadow: 0 0 0 1000px #101010 inset !important;
        box-shadow: 0 0 0 1000px #101010 inset !important;
        transition: background-color 9999s ease-in-out 0s, border-color 200ms ease, transform 200ms ease;
    }

    .auth-input:focus {
        transform: translateY(-1px);
    }

    .auth-input::placeholder {
        color: #737373;
        -webkit-text-fill-color: #737373;
        opacity: 1;
    }

    .btn-press-anim {
        transition: transform 150ms cubic-bezier(0.22, 1, 0.36, 1), background-color 200ms ease, border-color 200ms ease, color 200ms ease, opacity 200ms ease;
    }

    .btn-press-anim:hover {
        transform: translateY(-1px);
    }

    .btn-press-anim:active,
    .btn-press-anim.is-clicked {
        transform: scale(0.97) translateY(0);
    }
</style>

<section class="max-w-3xl mx-auto px-6 py-16 scroll-mt-24">
    <div class="auth-reveal opacity-0 translate-y-4 transition-all duration-700 ease-out"
         style="transition-delay: 80ms;">
        <h1 class="text-4xl sm:text-5xl font-semibold tracking-tight uppercase text-white">
            Reset Password
        </h1>
        <p class="mt-3 text-sm text-neutral-300">
            Verifikasi email dan NPM anggota yang terdaftar, lalu tentukan kata sandi baru Anda.
        </p>
    </div>

    <div class="relative mt-8">
        @if (session('status') || session('success') || session('reset_success'))
            <div id="resetSuccessPopup"
                 role="status"
                 class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 z-30 w-[calc(100%-2.5rem)] max-w-sm border border-emerald-400/45 bg-[#101815]/95 backdrop-blur-md text-emerald-200 px-5 py-4 text-xs text-center shadow-2xl shadow-black/80 opacity-0 scale-95 transition-all duration-300 ease-out space-y-1">
                <p class="font-semibold uppercase tracking-[0.14em] text-emerald-200">Berhasil</p>
                <p class="text-emerald-300">{{ rtrim(session('status') ?? session('success') ?? session('reset_success'), '.') }}</p>
            </div>
        @endif

        @if ($errors->any())
            <div id="resetErrorPopup"
                 role="alert"
                 class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 z-30 w-[calc(100%-2.5rem)] max-w-sm border border-rose-400/45 bg-[#161112]/95 backdrop-blur-md text-rose-200 px-5 py-4 text-xs text-center shadow-2xl shadow-black/80 opacity-0 scale-95 transition-all duration-300 ease-out space-y-1">
                <p class="font-semibold uppercase tracking-[0.14em] text-rose-200">Reset gagal</p>
                <div class="space-y-0.5 text-rose-300">
                    @foreach ($errors->all() as $error)
                        <p>{{ rtrim($error, '.') }}</p>
                    @endforeach
                </div>
            </div>
        @endif

        <form id="resetPasswordForm"
              action="{{ route('password.update') }}"
              method="POST"
              class="auth-reveal opacity-0 translate-y-4 transition-all duration-700 ease-out bg-[#151515] border border-white/10 hover:border-white/15 p-6 sm:p-8 space-y-5"
              style="transition-delay: 180ms;">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="email" class="block text-[11px] tracking-[0.18em] uppercase text-neutral-300 mb-2">Email Terdaftar :</label>
                    <input id="email"
                           name="email"
                           type="email"
                           value="{{ old('email') }}"
                           required
                           autofocus
                           placeholder="nama@domain.com"
                           class="auth-input w-full bg-[#101010] border border-white/15 px-4 py-2.5 text-sm text-white focus:outline-none focus:border-white/50">
                </div>

                <div>
                    <label for="npm" class="block text-[11px] tracking-[0.18em] uppercase text-neutral-300 mb-2">NPM Terdaftar :</label>
                    <input id="npm"
                           name="npm"
                           type="text"
                           value="{{ old('npm') }}"
                           required
                           placeholder="Masukkan NPM aktif"
                           class="auth-input w-full bg-[#101010] border border-white/15 px-4 py-2.5 text-sm text-white focus:outline-none focus:border-white/50">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="password" class="block text-[11px] tracking-[0.18em] uppercase text-neutral-300 mb-2">Password Baru :</label>
                    <input id="password"
                           name="password"
                           type="password"
                           required
                           placeholder="Minimal 6 karakter"
                           class="auth-input w-full bg-[#101010] border border-white/15 px-4 py-2.5 text-sm text-white focus:outline-none focus:border-white/50">
                </div>

                <div>
                    <label for="password_confirmation" class="block text-[11px] tracking-[0.18em] uppercase text-neutral-300 mb-2">Konfirmasi Password Baru :</label>
                    <input id="password_confirmation"
                           name="password_confirmation"
                           type="password"
                           required
                           placeholder="Ulangi password baru"
                           class="auth-input w-full bg-[#101010] border border-white/15 px-4 py-2.5 text-sm text-white focus:outline-none focus:border-white/50">
                </div>
            </div>

            <div class="pt-1 flex flex-wrap items-center gap-3">
                <button id="submitResetBtn"
                        type="submit"
                        class="btn-press-anim border border-white/35 bg-white text-neutral-950 px-6 py-3 text-[11px] font-semibold tracking-[0.2em] uppercase hover:bg-neutral-200 cursor-pointer">
                    Simpan
                </button>

                <a href="{{ route('login') }}"
                   class="btn-press-anim border border-white/15 bg-transparent text-neutral-300 px-5 py-3 text-[11px] font-semibold tracking-[0.2em] uppercase hover:border-white/40 hover:text-white">
                    Kembali ke Login
                </a>
            </div>
        </form>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    requestAnimationFrame(() => {
        document.querySelectorAll('.auth-reveal').forEach((el) => {
            el.classList.remove('opacity-0', 'translate-y-4');
            el.classList.add('opacity-100', 'translate-y-0');
        });
    });

    function setupCenterPopup(popupId, durationMs) {
        const popup = document.getElementById(popupId);
        if (!popup) return;

        requestAnimationFrame(() => {
            popup.classList.remove('opacity-0', 'scale-95');
            popup.classList.add('opacity-100', 'scale-100');
        });

        setTimeout(() => {
            if (popup.dataset.dismissed === '1') return;
            popup.dataset.dismissed = '1';
            popup.classList.remove('opacity-100', 'scale-100');
            popup.classList.add('opacity-0', 'scale-95');
            setTimeout(() => popup.remove(), 300);
        }, durationMs);
    }

    setupCenterPopup('resetSuccessPopup', 2500);
    setupCenterPopup('resetErrorPopup', 2500);

    document.querySelectorAll('#resetPasswordForm .auth-input').forEach((field) => {
        if (!field.dataset.defaultPlaceholder) {
            field.dataset.defaultPlaceholder = field.getAttribute('placeholder') || '';
        }

        const syncPlaceholder = () => {
            field.setAttribute('placeholder', field.value.trim() !== '' ? '' : field.dataset.defaultPlaceholder);
        };

        syncPlaceholder();
        field.addEventListener('input', syncPlaceholder);
    });

    const resetForm = document.getElementById('resetPasswordForm');
    const submitBtn = document.getElementById('submitResetBtn');
    if (resetForm && submitBtn) {
        resetForm.addEventListener('submit', function () {
            submitBtn.classList.add('is-clicked');
            submitBtn.textContent = 'Menyimpan...';
            setTimeout(() => submitBtn.classList.remove('is-clicked'), 200);
        });
    }
});
</script>
@endsection