@extends('layouts.app')

@section('title', 'Login Anggota — ATELIER LUMIÈRE')

@section('content')
<section class="max-w-xl mx-auto px-5 sm:px-8 pt-12 sm:pt-16 pb-16">
    <div class="bg-[#151515] border border-white/10 p-6 sm:p-10 space-y-6">
        <div class="border-b border-white/10 pb-5">
            <p class="text-[10px] tracking-[0.22em] uppercase text-neutral-400">
                ATELIER LUMIÈRE &bull; Akses Keanggotaan
            </p>
            <h1 class="mt-2 text-2xl sm:text-3xl font-semibold tracking-tight uppercase text-white">
                Login Anggota
            </h1>
            <p class="mt-1.5 text-xs text-neutral-400">
                Masuk menggunakan email dan password yang sudah terdaftar untuk mengelola profil, galeri, dan artikel.
            </p>
        </div>

        @if (session('register_success'))
            <div role="status"
                 class="border border-emerald-400/40 bg-emerald-950/30 text-emerald-200 px-4 py-3 text-xs">
                {{ session('register_success') }}
            </div>
        @endif

        @if ($errors->any())
            <div role="alert"
                 class="border border-rose-400/40 bg-rose-950/30 text-rose-200 px-4 py-3 text-xs space-y-1">
                <p class="font-semibold uppercase tracking-[0.12em]">Login gagal:</p>
                <ul class="list-disc list-inside space-y-0.5 text-rose-300">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('login.submit') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label for="email" class="block text-[11px] font-semibold tracking-[0.16em] uppercase text-neutral-300 mb-2">
                    Email
                </label>
                <input type="email"
                       id="email"
                       name="email"
                       value="{{ old('email') }}"
                       required
                       autofocus
                       placeholder="nama@gmail.com"
                       class="w-full bg-[#111111] border border-white/15 px-4 py-2.5 text-sm text-white placeholder-neutral-500 focus:outline-none focus:border-white/50">
            </div>

            <div>
                <label for="password" class="block text-[11px] font-semibold tracking-[0.16em] uppercase text-neutral-300 mb-2">
                    Password
                </label>
                <input type="password"
                       id="password"
                       name="password"
                       required
                       placeholder="Masukkan password"
                       class="w-full bg-[#111111] border border-white/15 px-4 py-2.5 text-sm text-white placeholder-neutral-500 focus:outline-none focus:border-white/50">
            </div>

            <div class="flex items-center justify-between text-xs text-neutral-400">
                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input type="checkbox"
                           name="remember"
                           value="1"
                           {{ old('remember') ? 'checked' : '' }}
                           class="border-white/25 bg-[#111111] text-white focus:ring-0">
                    <span>Ingat saya</span>
                </label>
            </div>

            <button type="submit"
                    class="w-full bg-white text-neutral-950 font-semibold text-xs tracking-[0.18em] uppercase py-3 hover:bg-neutral-200 transition cursor-pointer">
                Masuk ke Dashboard
            </button>
        </form>

        <div class="pt-4 border-t border-white/10 text-center text-xs text-neutral-400">
            <span>Belum punya akun?</span>
            <a href="{{ route('register') }}"
               class="ml-1 font-semibold text-white underline underline-offset-4 hover:text-neutral-300">
                Register di sini
            </a>
        </div>
    </div>
</section>
@endsection