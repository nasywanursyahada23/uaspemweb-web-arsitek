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
        transition: background-color 9999s ease-in-out 0s, border-color 200ms ease, transform 200ms ease;
    }

    .register-input:focus {
        transform: translateY(-1px);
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
        transition: background-color 9999s ease-in-out 0s, border-color 200ms ease, transform 200ms ease;
    }

    .register-captcha-input:focus {
        transform: translateY(-1px);
    }

    .register-file-input {
        background-color: #101010;
        color: #d4d4d4;
        transition: border-color 200ms ease, transform 200ms ease;
    }

    .register-file-input:focus {
        transform: translateY(-1px);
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
        transition: transform 150ms cubic-bezier(0.22, 1, 0.36, 1), background-color 160ms ease, box-shadow 160ms ease;
    }

    .register-file-input:hover::file-selector-button,
    .register-file-input:hover::-webkit-file-upload-button {
        background-color: #e5e5e5;
        transform: translateY(-1px);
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

@php
    $translateErrorToId = function (string $msg): string {
        $clean = trim($msg);

        $map = [
            'The nama field is required.' => 'Nama wajib diisi',
            'The npm field is required.' => 'NPM wajib diisi',
            'The address field is required.' => 'Alamat wajib diisi',
            'The telp field is required.' => 'Nomor telepon wajib diisi',
            'The email field is required.' => 'Email wajib diisi',
            'The password field is required.' => 'Password wajib diisi',
            'The password confirmation field is required.' => 'Konfirmasi password wajib diisi',
            'The photo field is required.' => 'Foto wajib diunggah',
            'The captcha field is required.' => 'Kode captcha wajib diisi',
            'The email field must be a valid email address.' => 'Format email tidak valid',
            'The email has already been taken.' => 'Email ini sudah digunakan oleh akun lain',
            'The npm has already been taken.' => 'NPM ini sudah terdaftar sebagai anggota',
            'The password field confirmation does not match.' => 'Konfirmasi password harus sama dengan password',
            'The photo field must be an image.' => 'File yang diunggah harus berupa gambar',
            'The photo field must be a file of type: jpg, jpeg, png, webp.' => 'Format foto harus JPG, JPEG, PNG, atau WEBP',
        ];

        if (isset($map[$clean])) {
            return rtrim($map[$clean], '.');
        }

        if (preg_match('/^The (.+?) field is required\.?$/i', $clean, $m)) {
            return 'Kolom ' . $m[1] . ' wajib diisi';
        }
        if (preg_match('/^The (.+?) field must be at least (\d+) characters\.?$/i', $clean, $m)) {
            return 'Kolom ' . $m[1] . ' minimal ' . $m[2] . ' karakter';
        }
        if (preg_match('/^The (.+?) field must not be greater than (\d+) characters\.?$/i', $clean, $m)) {
            return 'Kolom ' . $m[1] . ' maksimal ' . $m[2] . ' karakter';
        }
        if (preg_match('/^The (.+?) field must not be greater than (\d+) kilobytes\.?$/i', $clean, $m)) {
            return 'Ukuran ' . $m[1] . ' maksimal ' . round((int) $m[2] / 1024) . ' MB';
        }
        if (preg_match('/^The (.+?) field must be a valid email address\.?$/i', $clean, $m)) {
            return 'Format ' . $m[1] . ' tidak valid';
        }
        if (preg_match('/^The (.+?) field confirmation does not match\.?$/i', $clean, $m)) {
            return 'Konfirmasi ' . $m[1] . ' tidak sesuai';
        }

        return rtrim($clean, '.');
    };

    $sessionError = session('register_error') ?? session('error');
    $hasPopupError = $errors->any() || !empty($sessionError);
@endphp

<section class="max-w-3xl mx-auto px-6 py-16 scroll-mt-24">
    <div class="auth-reveal opacity-0 translate-y-4 transition-all duration-700 ease-out"
         style="transition-delay: 80ms;">
        <h1 class="text-4xl sm:text-5xl font-semibold tracking-tight uppercase text-white">
            Register Account
        </h1>
        <p class="mt-3 text-sm text-neutral-300">
            Lengkapi seluruh data di bawah ini dengan format yang sesuai sebelum mendaftar.
        </p>
    </div>

    <div class="relative mt-8">
        @if (session('register_success'))
            <div id="registerSuccessPopup"
                 role="status"
                 class="fixed inset-0 z-50 flex items-center justify-center px-6 pointer-events-none opacity-0 scale-95 transition-all duration-300 ease-out">
                <div class="w-full max-w-sm border border-emerald-400/45 bg-[#101815]/95 backdrop-blur-md text-emerald-200 px-5 py-4 text-xs text-center shadow-2xl shadow-black/80 space-y-1">
                    <p class="font-semibold uppercase tracking-[0.14em] text-emerald-200">Berhasil</p>
                    <p class="text-emerald-300">{{ rtrim(session('register_success'), '.') }}</p>
                    @if (session('registered_data'))
                        <p class="text-emerald-300/90">
                            Nama: {{ session('registered_data.nama') }};
                            NPM: {{ session('registered_data.npm') }};
                            Email: {{ session('registered_data.email') }}
                        </p>
                    @endif
                </div>
            </div>
        @endif

        @if ($hasPopupError)
            <div id="registerErrorPopup"
                 role="alert"
                 class="fixed inset-0 z-50 flex items-center justify-center px-6 pointer-events-none opacity-0 scale-95 transition-all duration-300 ease-out">
                <div class="w-full max-w-sm border border-rose-400/45 bg-[#161112]/95 backdrop-blur-md text-rose-200 px-5 py-4 text-xs text-center shadow-2xl shadow-black/80 space-y-1">
                    <p class="font-semibold uppercase tracking-[0.14em] text-rose-200">Registrasi gagal</p>
                    <div class="space-y-0.5 text-rose-300">
                        @if (!empty($sessionError))
                            <p>{{ $translateErrorToId((string) $sessionError) }}</p>
                        @endif
                        @foreach ($errors->all() as $error)
                            <p>{{ $translateErrorToId((string) $error) }}</p>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

        <form id="registerForm"
              action="{{ route('register.submit') }}"
              method="POST"
              enctype="multipart/form-data"
              class="auth-reveal opacity-0 translate-y-4 transition-all duration-700 ease-out bg-[#151515] border border-white/10 hover:border-white/15 p-6 sm:p-8 space-y-5"
              style="transition-delay: 180ms;">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="nama" class="block text-[11px] tracking-[0.18em] uppercase text-neutral-300 mb-2">Nama :</label>
                    <input id="nama" name="nama" type="text" value="{{ old('nama') }}"
                           placeholder="Masukkan nama lengkap"
                           class="register-input w-full bg-[#101010] border border-white/15 px-4 py-2.5 text-sm text-white focus:outline-none focus:border-white/50">
                    @error('nama')
                        <p class="mt-1 text-xs text-rose-400">{{ $translateErrorToId((string) $message) }}</p>
                    @enderror
                </div>

                <div>
                    <label for="npm" class="block text-[11px] tracking-[0.18em] uppercase text-neutral-300 mb-2">NPM :</label>
                    <input id="npm" name="npm" type="text" value="{{ old('npm') }}"
                           placeholder="Masukkan NPM aktif"
                           class="register-input w-full bg-[#101010] border border-white/15 px-4 py-2.5 text-sm text-white focus:outline-none focus:border-white/50">
                    @error('npm')
                        <p class="mt-1 text-xs text-rose-400">{{ $translateErrorToId((string) $message) }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="address" class="block text-[11px] tracking-[0.18em] uppercase text-neutral-300 mb-2">Address :</label>
                <textarea id="address" name="address" rows="2"
                          placeholder="Masukkan alamat domisili"
                          class="register-input w-full bg-[#101010] border border-white/15 px-4 py-2.5 text-sm text-white focus:outline-none focus:border-white/50">{{ old('address') }}</textarea>
                @error('address')
                    <p class="mt-1 text-xs text-rose-400">{{ $translateErrorToId((string) $message) }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="telp" class="block text-[11px] tracking-[0.18em] uppercase text-neutral-300 mb-2">Telp :</label>
                    <input id="telp" name="telp" type="text" value="{{ old('telp') }}" placeholder="081234567890"
                           class="register-input w-full bg-[#101010] border border-white/15 px-4 py-2.5 text-sm text-white focus:outline-none focus:border-white/50">
                    @error('telp')
                        <p class="mt-1 text-xs text-rose-400">{{ $translateErrorToId((string) $message) }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="block text-[11px] tracking-[0.18em] uppercase text-neutral-300 mb-2">Email :</label>
                    <input id="email" name="email" type="text" value="{{ old('email') }}" placeholder="nama@domain.com"
                           class="register-input w-full bg-[#101010] border border-white/15 px-4 py-2.5 text-sm text-white focus:outline-none focus:border-white/50">
                    @error('email')
                        <p class="mt-1 text-xs text-rose-400">{{ $translateErrorToId((string) $message) }}</p>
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
                        <p class="mt-1 text-xs text-rose-400">{{ $translateErrorToId((string) $message) }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-[11px] tracking-[0.18em] uppercase text-neutral-300 mb-2">Konfirmasi Password :</label>
                    <input id="password_confirmation" name="password_confirmation" type="password"
                           placeholder="Ulangi password"
                           class="register-input w-full bg-[#101010] border border-white/15 px-4 py-2.5 text-sm text-white focus:outline-none focus:border-white/50">
                    @error('password_confirmation')
                        <p class="mt-1 text-xs text-rose-400">{{ $translateErrorToId((string) $message) }}</p>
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
                    <p class="mt-1 text-xs text-rose-400">{{ $translateErrorToId((string) $message) }}</p>
                @enderror
            </div>

            <div class="bg-[#101010] border border-white/15 p-4 space-y-3">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <label for="captcha" class="block text-[11px] tracking-[0.18em] uppercase text-neutral-300">
                        Captcha
                    </label>
                    <a href="{{ route('register') }}"
                       class="btn-press-anim auth-link-anim inline-block text-[11px] tracking-[0.16em] uppercase text-neutral-400 hover:text-white underline underline-offset-4">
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
                    <p class="mt-1 text-xs text-rose-400">{{ $translateErrorToId((string) $message) }}</p>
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
                   class="auth-link-anim inline-block ml-1 font-semibold text-white underline underline-offset-4 hover:text-neutral-300">
                    Login di sini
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

    setupCenterPopup('registerSuccessPopup', 2500);
    setupCenterPopup('registerErrorPopup', 2500);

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