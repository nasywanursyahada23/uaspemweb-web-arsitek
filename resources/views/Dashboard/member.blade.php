@extends('layouts.app')

@section('title', 'Member Dashboard — ATELIER LUMIÈRE')

@section('content')
<section class="max-w-6xl mx-auto px-5 sm:px-8 pt-8 sm:pt-10 pb-12 space-y-10">
    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 border-b border-white/10 pb-6">
        <div>
            <p class="text-[10px] tracking-[0.22em] uppercase text-neutral-400">
                ATELIER LUMIÈRE &bull; Profile Keanggotaan
            </p>
            <h1 class="mt-1.5 text-3xl sm:text-4xl font-semibold tracking-tight uppercase text-white">
                Member Dashboard
            </h1>
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit"
                    class="inline-flex items-center gap-2 rounded-full border border-white/25 px-5 py-2 text-[11px] font-semibold tracking-[0.18em] uppercase text-neutral-200 hover:bg-white hover:text-neutral-950 hover:border-white transition cursor-pointer">
                <span>Logout</span>
            </button>
        </form>
    </div>

    @if (session('dashboard_success'))
        <div role="status"
             class="border border-emerald-400/40 bg-emerald-950/30 text-emerald-200 px-4 py-3 text-xs">
            {{ session('dashboard_success') }}
        </div>
    @endif

    @if ($errors->any())
        <div role="alert"
             class="border border-rose-400/40 bg-rose-950/30 text-rose-200 px-4 py-3 text-xs space-y-1">
            <p class="font-semibold uppercase tracking-[0.12em]">Periksa kembali input Anda:</p>
            <ul class="list-disc list-inside space-y-0.5 text-rose-300">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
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
@endsection