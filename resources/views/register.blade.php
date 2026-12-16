@extends('layouts.app')

@section('title', 'ATELIER LUMIÈRE Register')

@section('content')
<style>
    .register-input,
    .register-input:-webkit-autofill,
    .register-input:-webkit-autofill:hover,
    .register-input:-webkit-autofill:focus,
    .register-input:-webkit-autofill:active {
        background-color: #101010 !important;
        color: #ffffff !important;
        -webkit-text-fill-color: #ffffff !important;
        -webkit-box-shadow: 0 0 0 1000px #101010 inset !important;
        box-shadow: 0 0 0 1000px #101010 inset !important;
        transition: background-color 9999s ease-in-out 0s;
    }

    .register-input::placeholder,
    .register-captcha-input::placeholder {
        color: #737373;
        -webkit-text-fill-color: #737373;
        opacity: 1;
    }

    .register-captcha-input,
    .register-captcha-input:-webkit-autofill,
    .register-captcha-input:-webkit-autofill:hover,
    .register-captcha-input:-webkit-autofill:focus,
    .register-captcha-input:-webkit-autofill:active {
        background-color: #161616 !important;
        color: #ffffff !important;
        -webkit-text-fill-color: #ffffff !important;
        -webkit-box-shadow: 0 0 0 1000px #161616 inset !important;
        box-shadow: 0 0 0 1000px #161616 inset !important;
        transition: background-color 9999s ease-in-out 0s;
    }

    .register-file-input {
        background-color: #101010;
        color: #d4d4d4;
    }

    .register-file-input::file-selector-button,
    .register-file-input::-webkit-file-upload-button {
        background-color: #ffffff;
        color: #0a0a0a;
        -webkit-text-fill-color: #0a0a0a;
        border: 0;
        margin-right: 1rem;
        padding: 0.375rem 0.75rem;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        cursor: pointer;
        transition: transform 140ms ease, background-color 160ms ease, box-shadow 160ms ease;
    }

    .register-file-input:hover::file-selector-button,
    .register-file-input:hover::-webkit-file-upload-button {
        background-color: #e5e5e5;
    }

    .register-file-input.is-picking::file-selector-button,
    .register-file-input.is-picking::-webkit-file-upload-button,
    .register-file-input:active::file-selector-button,
    .register-file-input:active::-webkit-file-upload-button {
        transform: scale(0.96);
        background-color: #d4d4d4;
        box-shadow: 0 0 0 2px rgba(255, 255, 255, 0.35);
    }

    .btn-press-anim {
        transition: transform 140ms ease, background-color 180ms ease, border-color 180ms ease, opacity 180ms ease;
    }

    .btn-press-anim:active,
    .btn-press-anim.is-clicked {
        transform: scale(0.97);
    }
</style>

<section class="max-w-3xl mx-auto px-6 py-16 scroll-mt-24">
    <h1 class="text-4xl sm:text-5xl font-semibold tracking-tight uppercase text-white">
        Register Account
    </h1>
    <p class="mt-3 text-sm text-neutral-300">
        Lengkapi seluruh data di bawah ini dengan format yang sesuai sebelum mendaftar.
    </p>

    @if (session('register_success'))
        <div id="registerSuccessAlert"
             role="status"
             class="mt-6 border border-emerald-400/40 bg-emerald-950/30 text-emerald-200 px-4 py-3.5 text-xs flex items-start justify-between gap-4 transition-all duration-500 ease-out">
            <div class="space-y-1">
                <p class="font-semibold">{{ session('register_success') }}</p>
                @if (session('registered_data'))
                    <p class="text-emerald-300/90">
                        Nama: {{ session('registered_data.nama') }};
                        NPM: {{ session('registered_data.npm') }};
                        Email: {{ session('registered_data.email') }}
                    </p>
                @endif
            </div>
            <button type="button"
                    id="closeRegisterSuccessAlert"
                    aria-label="Tutup notifikasi"
                    class="text-emerald-200/70 hover:text-white text-sm leading-none px-1 transition">
                &times;
            </button>
        </div>
    @endif

    <form id="registerForm"
          action="{{ route('register.submit') }}"
          method="POST"
          enctype="multipart/form-data"
          class="mt-8 bg-[#151515] border border-white/10 p-6 sm:p-8 space-y-5">
        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label for="nama" class="block text-[11px] tracking-[0.18em] uppercase text-neutral-300 mb-2">Nama :</label>
                <input id="nama" name="nama" type="text" value="{{ old('nama') }}"
                       placeholder="Masukkan nama lengkap"
                       class="register-input w-full bg-[#101010] border border-white/15 px-4 py-2.5 text-sm text-white focus:outline-none focus:border-white/50">
                @error('nama')
                    <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="npm" class="block text-[11px] tracking-[0.18em] uppercase text-neutral-300 mb-2">NPM :</label>
                <input id="npm" name="npm" type="text" value="{{ old('npm') }}"
                       placeholder="Masukkan NPM aktif"
                       class="register-input w-full bg-[#101010] border border-white/15 px-4 py-2.5 text-sm text-white focus:outline-none focus:border-white/50">
                @error('npm')
                    <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div>
            <label for="address" class="block text-[11px] tracking-[0.18em] uppercase text-neutral-300 mb-2">Address :</label>
            <textarea id="address" name="address" rows="2"
                      placeholder="Masukkan alamat domisili"
                      class="register-input w-full bg-[#101010] border border-white/15 px-4 py-2.5 text-sm text-white focus:outline-none focus:border-white/50">{{ old('address') }}</textarea>
            @error('address')
                <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label for="telp" class="block text-[11px] tracking-[0.18em] uppercase text-neutral-300 mb-2">Telp :</label>
                <input id="telp" name="telp" type="text" value="{{ old('telp') }}" placeholder="081234567890"
                       class="register-input w-full bg-[#101010] border border-white/15 px-4 py-2.5 text-sm text-white focus:outline-none focus:border-white/50">
                @error('telp')
                    <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="block text-[11px] tracking-[0.18em] uppercase text-neutral-300 mb-2">Email :</label>
                <input id="email" name="email" type="text" value="{{ old('email') }}" placeholder="nama@domain.com"
                       class="register-input w-full bg-[#101010] border border-white/15 px-4 py-2.5 text-sm text-white focus:outline-none focus:border-white/50">
                @error('email')
                    <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label for="password" class="block text-[11px] tracking-[0.18em] uppercase text-neutral-300 mb-2">Password :</label>
                <input id="password" name="password" type="password"
                       placeholder="Minimal 6 karakter"
                       class="register-input w-full bg-[#101010] border border-white/15 px-4 py-2.5 text-sm text-white focus:outline-none focus:border-white/50">
                @error('password')
                    <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-[11px] tracking-[0.18em] uppercase text-neutral-300 mb-2">Konfirmasi Password :</label>
                <input id="password_confirmation" name="password_confirmation" type="password"
                       placeholder="Ulangi password"
                       class="register-input w-full bg-[#101010] border border-white/15 px-4 py-2.5 text-sm text-white focus:outline-none focus:border-white/50">
                @error('password_confirmation')
                    <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div>
            <label for="photo" class="block text-[11px] tracking-[0.18em] uppercase text-neutral-300 mb-2">
                Upload Photo (JPG/JPEG/PNG/WEBP, Maks 20 MB) :
            </label>
            <input id="photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp"
                   class="register-file-input w-full border border-white/15 px-4 py-2 text-xs focus:outline-none focus:border-white/50">

            @if (session('register_temp_photo'))
                <p id="savedPhotoFilename" class="mt-1.5 text-xs text-neutral-400">
                    File terpilih: <span class="text-neutral-200">{{ session('register_temp_photo_name') ?? basename(session('register_temp_photo')) }}</span>
                </p>
            @else
                <p id="savedPhotoFilename" class="mt-1.5 text-xs text-neutral-400 hidden"></p>
            @endif

            @error('photo')
                <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
            @enderror
        </div>

        <div class="bg-[#101010] border border-white/15 p-4 space-y-3">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <label for="captcha" class="block text-[11px] tracking-[0.18em] uppercase text-neutral-300">
                    Captcha
                </label>
                <a href="{{ route('register') }}"
                   class="btn-press-anim text-[11px] tracking-[0.16em] uppercase text-neutral-400 hover:text-white underline underline-offset-4">
                    Ganti Kode
                </a>
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center gap-4">
                @if (!empty($captchaImage))
                    <img src="{{ $captchaImage }}"
                         alt="Kode Captcha"
                         class="h-12 w-40 object-contain border border-white/15 bg-[#181818] select-none">
                @elseif (!empty($captchaCode))
                    <canvas id="captchaCanvas"
                            width="160"
                            height="48"
                            data-code="{{ $captchaCode }}"
                            aria-label="Kode Captcha"
                            class="h-12 w-40 border border-white/15 bg-[#181818] select-none"></canvas>
                @else
                    <div class="h-12 px-4 flex items-center border border-white/15 bg-[#181818] text-sm font-mono tracking-[0.3em] text-white select-none">
                        {{ $captchaFallbackText ?? '' }}
                    </div>
                @endif

                <input id="captcha"
                       name="captcha"
                       type="text"
                       autocomplete="off"
                       placeholder="Ketik kode di samping"
                       class="register-captcha-input w-full sm:w-56 bg-[#161616] border border-white/15 px-4 py-2.5 text-sm uppercase tracking-[0.2em] text-white focus:outline-none focus:border-white/50">
            </div>

            @error('captcha')
                <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
            @enderror
        </div>

        <div class="pt-1 flex flex-wrap items-center gap-3">
            <button id="submitRegisterBtn"
                    type="submit"
                    class="btn-press-anim border border-white/35 bg-white text-neutral-950 px-6 py-3 text-[11px] font-semibold tracking-[0.2em] uppercase hover:bg-neutral-200 cursor-pointer">
                Daftar Sekarang
            </button>

            <a href="{{ route('home') }}"
               class="btn-press-anim border border-white/15 bg-transparent text-neutral-300 px-5 py-3 text-[11px] font-semibold tracking-[0.2em] uppercase hover:border-white/40 hover:text-white">
                Kembali
            </a>
        </div>

        <div class="pt-4 border-t border-white/10 text-xs text-neutral-400">
            <span>Sudah punya akun?</span>
            <a href="{{ route('login') }}"
               class="ml-1 font-semibold text-white underline underline-offset-4 hover:text-neutral-300">
                Login di sini
            </a>
        </div>
    </form>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const alertBox = document.getElementById('registerSuccessAlert');
    const closeBtn = document.getElementById('closeRegisterSuccessAlert');

    function hideAlert() {
        if (!alertBox || alertBox.dataset.dismissed === '1') return;
        alertBox.dataset.dismissed = '1';
        alertBox.classList.add('opacity-0', '-translate-y-1');
        setTimeout(() => {
            alertBox.remove();
        }, 500);
    }

    if (alertBox) {
        if (closeBtn) {
            closeBtn.addEventListener('click', hideAlert);
        }
        setTimeout(hideAlert, 3500);
    }

    document.querySelectorAll('#registerForm .register-input, #registerForm .register-captcha-input').forEach((field) => {
        if (!field.dataset.defaultPlaceholder) {
            field.dataset.defaultPlaceholder = field.getAttribute('placeholder') || '';
        }

        const syncPlaceholder = () => {
            if (field.value.trim() !== '') {
                field.setAttribute('placeholder', '');
            } else {
                field.setAttribute('placeholder', field.dataset.defaultPlaceholder);
            }
        };

        syncPlaceholder();
        field.addEventListener('input', syncPlaceholder);
    });

    const photoInput = document.getElementById('photo');
    const savedPhotoLabel = document.getElementById('savedPhotoFilename');

    function updatePhotoName() {
        if (!photoInput || !savedPhotoLabel) return;
        if (photoInput.files && photoInput.files.length > 0) {
            savedPhotoLabel.innerHTML = 'File terpilih: <span class="text-neutral-200">' + photoInput.files[0].name + '</span>';
            savedPhotoLabel.classList.remove('hidden');
        }
    }

    if (photoInput) {
        updatePhotoName();

        photoInput.addEventListener('pointerdown', function () {
            photoInput.classList.add('is-picking');
            setTimeout(() => {
                photoInput.classList.remove('is-picking');
            }, 220);
        });

        photoInput.addEventListener('change', function () {
            updatePhotoName();
            photoInput.classList.add('is-picking');
            setTimeout(() => {
                photoInput.classList.remove('is-picking');
            }, 240);
        });
    }

    const registerForm = document.getElementById('registerForm');
    const submitBtn = document.getElementById('submitRegisterBtn');
    if (registerForm && submitBtn) {
        registerForm.addEventListener('submit', function () {
            submitBtn.classList.add('is-clicked');
            submitBtn.textContent = 'Memproses...';
            setTimeout(() => {
                submitBtn.classList.remove('is-clicked');
            }, 200);
        });
    }

    const canvas = document.getElementById('captchaCanvas');
    if (!canvas) return;

    const code = (canvas.dataset.code || '').trim();
    const ctx = canvas.getContext('2d');
    const w = canvas.width;
    const h = canvas.height;

    ctx.clearRect(0, 0, w, h);
    ctx.fillStyle = '#181818';
    ctx.fillRect(0, 0, w, h);

    for (let i = 0; i < 4; i++) {
        ctx.strokeStyle = 'rgba(255, 255, 255, 0.16)';
        ctx.lineWidth = 1;
        ctx.beginPath();
        ctx.moveTo(Math.random() * w, Math.random() * h);
        ctx.lineTo(Math.random() * w, Math.random() * h);
        ctx.stroke();
    }

    ctx.fillStyle = 'rgba(255, 255, 255, 0.25)';
    for (let i = 0; i < 55; i++) {
        ctx.fillRect(Math.random() * w, Math.random() * h, 1.5, 1.5);
    }

    const startX = 22;
    const stepX = 25;
    for (let i = 0; i < code.length; i++) {
        const x = startX + i * stepX;
        const y = 31 + (Math.random() * 6 - 3);
        const angle = (Math.random() * 0.28 - 0.14);

        ctx.save();
        ctx.translate(x, y);
        ctx.rotate(angle);
        ctx.fillStyle = '#ffffff';
        ctx.font = '600 18px "Instrument Sans", monospace';
        ctx.fillText(code[i], 0, 0);
        ctx.restore();
    }
});
</script>
@endsection