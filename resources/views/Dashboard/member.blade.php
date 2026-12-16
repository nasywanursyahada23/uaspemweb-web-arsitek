@extends('layouts.app')

@section('title', 'Member Dashboard — ATELIER LUMIÈRE')

@section('content')
<style>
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

<section class="max-w-6xl mx-auto px-5 sm:px-8 pt-8 sm:pt-10 pb-12 space-y-10">
    <div class="dash-reveal opacity-0 translate-y-4 transition-all duration-700 ease-out flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 border-b border-white/10 pb-6"
         style="transition-delay: 80ms;">
        <div>
            <p class="text-[10px] tracking-[0.22em] uppercase text-neutral-400">
                ATELIER LUMIÈRE &bull; Profile Keanggotaan
            </p>
            <h1 class="mt-1.5 text-3xl sm:text-4xl font-semibold tracking-tight uppercase text-white">
                Member Dashboard
            </h1>
        </div>

        <form id="logoutForm" action="{{ route('logout') }}" method="POST">
            @csrf
            <button id="logoutBtn"
                    type="submit"
                    class="btn-press-anim inline-flex items-center gap-2 rounded-full border border-white/25 px-5 py-2 text-[11px] font-semibold tracking-[0.18em] uppercase text-neutral-200 hover:bg-white hover:text-neutral-950 hover:border-white cursor-pointer">
                <span>Logout</span>
            </button>
        </form>
    </div>

    @if (session('dashboard_success'))
        <div id="dashboardSuccessPopup"
             role="status"
             class="fixed inset-0 z-50 flex items-center justify-center px-6 pointer-events-none opacity-0 scale-95 transition-all duration-300 ease-out">
            <div class="w-full max-w-sm border border-emerald-400/45 bg-[#101815]/95 backdrop-blur-md text-emerald-200 px-5 py-4 text-xs text-center shadow-2xl shadow-black/80 space-y-1">
                <p class="font-semibold uppercase tracking-[0.14em] text-emerald-200">Berhasil</p>
                <p class="text-emerald-300">{{ rtrim(session('dashboard_success'), '.') }}</p>
            </div>
        </div>
    @endif

    @if ($errors->any())
        <div role="alert"
             class="border border-rose-400/40 bg-rose-950/30 text-rose-200 px-4 py-3 text-xs space-y-1">
            <p class="font-semibold uppercase tracking-[0.12em]">Periksa kembali input Anda:</p>
            <ul class="list-disc list-inside space-y-0.5 text-rose-300">
                @foreach ($errors->all() as $error)
                    <li>{{ rtrim($error, '.') }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Profil & Form Edit Profil --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        @include('Dashboard.partials.profilecard')
        @include('Dashboard.partials.profileform')
    </div>

    {{-- CRUD Karya Galeri & Artikel --}}
    @include('Dashboard.partials.galerycrud')
    @include('Dashboard.partials.articlescrud')
</section>

@include('Dashboard.partials.edittogglescript')

<script>
document.addEventListener('DOMContentLoaded', function () {
    requestAnimationFrame(() => {
        document.querySelectorAll('.dash-reveal').forEach((el) => {
            el.classList.remove('opacity-0', 'translate-y-4');
            el.classList.add('opacity-100', 'translate-y-0');
        });
    });

    const successPopup = document.getElementById('dashboardSuccessPopup');
    if (successPopup) {
        requestAnimationFrame(() => {
            successPopup.classList.remove('opacity-0', 'scale-95');
            successPopup.classList.add('opacity-100', 'scale-100');
        });

        setTimeout(() => {
            if (successPopup.dataset.dismissed === '1') return;
            successPopup.dataset.dismissed = '1';
            successPopup.classList.remove('opacity-100', 'scale-100');
            successPopup.classList.add('opacity-0', 'scale-95');
            setTimeout(() => successPopup.remove(), 300);
        }, 2500);
    }

    const logoutForm = document.getElementById('logoutForm');
    const logoutBtn = document.getElementById('logoutBtn');
    if (logoutForm && logoutBtn) {
        logoutForm.addEventListener('submit', function () {
            logoutBtn.classList.add('is-clicked');
            const label = logoutBtn.querySelector('span');
            if (label) label.textContent = 'Keluar...';
            setTimeout(() => logoutBtn.classList.remove('is-clicked'), 200);
        });
    }
});
</script>
@endsection