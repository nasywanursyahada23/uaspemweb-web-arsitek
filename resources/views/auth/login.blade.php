@extends('layouts.app')

@section('title', 'ATELIER LUMIÈRE Login')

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

    .auth-link-anim {
        transition: color 180ms ease, transform 180ms ease;
    }

    .auth-link-anim:hover {
        transform: translateX(1px);
    }
</style>

<section class="max-w-3xl mx-auto px-6 py-16 scroll-mt-24">
    <div class="auth-reveal opacity-0 translate-y-4 transition-all duration-700 ease-out"
         style="transition-delay: 80ms;">
        <h1 class="text-4xl sm:text-5xl font-semibold tracking-tight uppercase text-white">
            Login Account
        </h1>
        <p class="mt-3 text-sm text-neutral-300">
            Masuk menggunakan email dan password anggota untuk mengakses dashboard ATELIER LUMIÈRE.
        </p>
    </div>

    <div class="relative mt-8">
        @if (session('register_success'))
            <div id="loginSuccessPopup"
                 role="status"
                 class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 z-30 w-[calc(100%-2.5rem)] max-w-sm border border-emerald-400/45 bg-[#101815]/95 backdrop-blur-md text-emerald-200 px-5 py-4 text-xs text-center shadow-2xl shadow-black/80 opacity-0 scale-95 transition-all duration-300 ease-out space-y-1">
                <p class="font-semibold uppercase tracking-[0.14em] text-emerald-200">Berhasil</p>
                <p class="text-emerald-300">{{ rtrim(session('register_success'), '.') }}</p>
            </div>
        @endif

        @if ($errors->any())
            <div id="loginErrorPopup"
                 role="alert"
                 class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 z-30 w-[calc(100%-2.5rem)] max-w-sm border border-rose-400/45 bg-[#161112]/95 backdrop-blur-md text-rose-200 px-5 py-4 text-xs text-center shadow-2xl shadow-black/80 opacity-0 scale-95 transition-all duration-300 ease-out space-y-1">
                <p class="font-semibold uppercase tracking-[0.14em] text-rose-200">Login gagal</p>
                <div class="space-y-0.5 text-rose-300">
                    @foreach ($errors->all() as $error)
                        <p>{{ rtrim($error, '.') }}</p>
                    @endforeach
                </div>
            </div>
        @endif

        <form id="loginForm"
              action="{{ route('login.submit') }}"
              method="POST"
              class="auth-reveal opacity-0 translate-y-4 transition-all duration-700 ease-out bg-[#151515] border border-white/10 hover:border-white/15 p-6 sm:p-8 space-y-5"
              style="transition-delay: 180ms;">
            @csrf

            <div>
                <label for="email" class="block text-[11px] tracking-[0.18em] uppercase text-neutral-300 mb-2">Email :</label>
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
                <label for="password" class="block text-[11px] tracking-[0.18em] uppercase text-neutral-300 mb-2">Password :</label>
                <input id="password"
                       name="password"
                       type="password"
                       required
                       placeholder="Masukkan password"
                       class="auth-input w-full bg-[#101010] border border-white/15 px-4 py-2.5 text-sm text-white focus:outline-none focus:border-white/50">
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3 text-xs text-neutral-400">
                <label class="inline-flex items-center gap-2 cursor-pointer select-none hover:text-neutral-200 transition-colors">
                    <input type="checkbox"
                           name="remember"
                           value="1"
                           {{ old('remember') ? 'checked' : '' }}
                           class="border-white/25 bg-[#101010] text-white focus:ring-0 transition-transform duration-150 active:scale-90">
                    <span>Ingat saya</span>
                </label>

                <a href="{{ route('password.request') }}"
                   class="auth-link-anim text-[11px] tracking-[0.14em] underline underline-offset-4 text-neutral-300 hover:text-white">
                    Lupa kata sandi?
                </a>
            </div>

            <div class="pt-1 flex flex-wrap items-center gap-3">
                <button id="submitLoginBtn"
                        type="submit"
                        class="btn-press-anim border border-white/35 bg-white text-neutral-950 px-6 py-3 text-[11px] font-semibold tracking-[0.2em] uppercase hover:bg-neutral-200 cursor-pointer">
                    Masuk Sekarang
                </button>

                <a href="{{ route('home') }}"
                   class="btn-press-anim border border-white/15 bg-transparent text-neutral-300 px-5 py-3 text-[11px] font-semibold tracking-[0.2em] uppercase hover:border-white/40 hover:text-white">
                    Kembali
                </a>
            </div>

            <div class="pt-4 border-t border-white/10 text-xs text-neutral-400">
                <span>Belum punya akun?</span>
                <a href="{{ route('register') }}"
                   class="auth-link-anim inline-block ml-1 font-semibold text-white underline underline-offset-4 hover:text-neutral-300">
                    Register di sini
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

    setupCenterPopup('loginSuccessPopup', 2500);
    setupCenterPopup('loginErrorPopup', 2500);

    document.querySelectorAll('#loginForm .auth-input').forEach((field) => {
        if (!field.dataset.defaultPlaceholder) {
            field.dataset.defaultPlaceholder = field.getAttribute('placeholder') || '';
        }

        const syncPlaceholder = () => {
            field.setAttribute('placeholder', field.value.trim() !== '' ? '' : field.dataset.defaultPlaceholder);
        };

        syncPlaceholder();
        field.addEventListener('input', syncPlaceholder);
    });

    const loginForm = document.getElementById('loginForm');
    const submitBtn = document.getElementById('submitLoginBtn');
    if (loginForm && submitBtn) {
        loginForm.addEventListener('submit', function () {
            submitBtn.classList.add('is-clicked');
            submitBtn.textContent = 'Memproses...';
            setTimeout(() => submitBtn.classList.remove('is-clicked'), 200);
        });
    }
});
</script>
@endsection