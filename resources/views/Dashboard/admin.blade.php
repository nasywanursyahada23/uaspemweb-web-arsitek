@extends('layouts.app')

@section('title', 'ATELIER LUMIÈRE Admin Dashboard')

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

    .dash-field-anim {
        transition: border-color 200ms ease, transform 200ms ease, background-color 200ms ease;
    }

    .dash-field-anim:focus {
        transform: translateY(-1px);
    }

    .dash-file-input {
        transition: border-color 200ms ease, transform 200ms ease;
    }

    .dash-file-input:focus {
        transform: translateY(-1px);
    }

    .dash-file-input::file-selector-button,
    .dash-file-input::-webkit-file-upload-button {
        background-color: #ffffff;
        color: #0a0a0a;
        border: 0;
        margin-right: 0.75rem;
        padding: 0.3rem 0.65rem;
        font-size: 10px;
        font-weight: 600;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        cursor: pointer;
        transition: transform 150ms cubic-bezier(0.22, 1, 0.36, 1), background-color 160ms ease;
    }

    .dash-file-input:hover::file-selector-button,
    .dash-file-input:hover::-webkit-file-upload-button {
        background-color: #e5e5e5;
        transform: translateY(-1px);
    }

    .dash-file-input:active::file-selector-button,
    .dash-file-input:active::-webkit-file-upload-button {
        transform: scale(0.96);
    }

    .dash-card-anim {
        transition: border-color 220ms ease, transform 220ms cubic-bezier(0.22, 1, 0.36, 1);
    }

    .dash-card-anim:hover {
        border-color: rgba(255, 255, 255, 0.22);
        transform: translateY(-2px);
    }

    .dash-thumb-anim {
        transition: transform 400ms cubic-bezier(0.22, 1, 0.36, 1);
    }

    .dash-card-anim:hover .dash-thumb-anim {
        transform: scale(1.03);
    }

    .dash-panel-anim {
        transition: opacity 220ms ease, transform 220ms cubic-bezier(0.22, 1, 0.36, 1);
    }

    .admin-header-text-anim {
        transition: opacity 320ms cubic-bezier(0.25, 0.8, 0.25, 1), transform 360ms cubic-bezier(0.25, 0.8, 0.25, 1);
    }

    .admin-header-text-anim.is-text-swapping {
        opacity: 0;
        transform: translateY(4px);
    }
</style>

@php
    $forceContactSection = session('active_admin_section') === 'messages'
        || session()->has('replied_message_id')
        || $errors->has('admin_reply');
@endphp

@include('Dashboard.partialsadmin.sidebar')

<section class="max-w-6xl mx-auto px-5 sm:px-8 pt-8 sm:pt-10 pb-12 space-y-10">
    <div class="dash-reveal opacity-0 translate-y-4 transition-all duration-700 ease-out flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 border-b border-white/10 pb-6"
         style="transition-delay: 80ms;">
        <div>
            <p id="adminPageSubtitle"
               class="admin-header-text-anim text-[10px] tracking-[0.22em] uppercase text-neutral-400">
                ATELIER LUMIÈRE &bull; Pengelola
            </p>
            <h1 id="adminPageTitle"
                class="admin-header-text-anim mt-1.5 text-3xl sm:text-4xl font-semibold tracking-tight uppercase text-white">
                {{ $forceContactSection ? 'Contact Us' : 'Dashboard Admin' }}
            </h1>
        </div>

        <form id="adminLogoutForm" action="{{ route('logout') }}" method="POST">
            @csrf
            <button id="adminLogoutBtn"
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
                <p class="text-emerald-300">{{ rtrim(ltrim(trim((string) session('dashboard_success')), '.'), '.') }}</p>
            </div>
        </div>
    @endif

    @php
        $sessionErr = session('dashboard_error') ?? session('error');
        $errorMessages = collect($errors->any() ? $errors->all() : [])
            ->when(!empty($sessionErr), fn ($c) => $c->push($sessionErr))
            ->map(fn ($msg) => rtrim(ltrim(trim((string) $msg), '.'), '.'))
            ->filter();
    @endphp

    @if ($errorMessages->isNotEmpty())
        <div id="dashboardErrorPopup"
             role="alert"
             class="fixed inset-0 z-50 flex items-center justify-center px-6 pointer-events-none opacity-0 scale-95 transition-all duration-300 ease-out">
            <div class="w-full max-w-sm border border-rose-400/45 bg-[#1a1012]/95 backdrop-blur-md text-rose-200 px-5 py-4 text-xs text-center shadow-2xl shadow-black/80 space-y-1.5">
                <p class="font-semibold uppercase tracking-[0.14em] text-rose-200">Gagal</p>
                <div class="space-y-0.5 text-rose-300">
                    @foreach ($errorMessages as $errorText)
                        <p>{{ $errorText }}</p>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    <div class="space-y-10">
        <div data-admin-section="overview" class="dash-panel-anim space-y-10 {{ $forceContactSection ? 'hidden' : '' }}">
            @include('Dashboard.partialsadmin.stats')
            @include('Dashboard.partialsadmin.chart')
        </div>

        <div data-admin-section="users" class="dash-panel-anim {{ $forceContactSection ? 'hidden' : '' }}">
            @include('Dashboard.partialsadmin.usercrud')
        </div>

        <div data-admin-section="gallery" class="dash-panel-anim {{ $forceContactSection ? 'hidden' : '' }}">
            @include('Dashboard.partialsadmin.galerycrud')
        </div>

        <div data-admin-section="articles" class="dash-panel-anim {{ $forceContactSection ? 'hidden' : '' }}">
            @include('Dashboard.partialsadmin.articlescrud')
        </div>

        <div data-admin-section="messages" class="dash-panel-anim {{ !$forceContactSection ? 'hidden' : '' }}">
            @include('Dashboard.partialsadmin.massages')
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const shouldLockMessages = @json($forceContactSection) || window.location.hash === '#adminContactModule';
    if (!shouldLockMessages) return;

    document.querySelectorAll('[data-admin-section]').forEach((section) => {
        const isMessages = section.getAttribute('data-admin-section') === 'messages';
        section.classList.toggle('hidden', !isMessages);
    });

    const titleEl = document.getElementById('adminPageTitle');
    if (titleEl) {
        titleEl.textContent = 'Contact Us';
    }

    const contactModule = document.getElementById('adminContactModule');
    if (contactModule) {
        setTimeout(() => {
            contactModule.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }, 120);
    }
});
</script>

@push('scripts')
    @include('Dashboard.partialsadmin.adminscript')
@endpush
@endsection