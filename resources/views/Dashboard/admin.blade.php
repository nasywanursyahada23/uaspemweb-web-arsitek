@extends('layouts.app')

@section('title', 'Admin Dashboard — ATELIER LUMIÈRE')

@section('content')
<section class="max-w-6xl mx-auto px-5 sm:px-8 py-12 space-y-10">
    {{-- Header Admin --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-white/10 pb-6">
        <div>
            <p class="text-[10px] tracking-[0.22em] uppercase text-neutral-400">
                ATELIER LUMIÈRE &bull; Panel Pengelola
            </p>
            <h1 class="mt-1 text-3xl sm:text-4xl font-semibold tracking-tight uppercase text-white">
                Admin Dashboard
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

    {{-- Statistik --}}
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
        <div class="bg-[#151515] border border-white/10 p-4">
            <div class="text-2xl font-semibold text-white">{{ $stats['total_users'] ?? 0 }}</div>
            <div class="text-[10px] tracking-[0.16em] uppercase text-neutral-400 mt-1">Total Akun</div>
        </div>
        <div class="bg-[#151515] border border-white/10 p-4">
            <div class="text-2xl font-semibold text-white">{{ $stats['total_members'] ?? 0 }}</div>
            <div class="text-[10px] tracking-[0.16em] uppercase text-neutral-400 mt-1">Anggota</div>
        </div>
        <div class="bg-[#151515] border border-white/10 p-4">
            <div class="text-2xl font-semibold text-white">{{ $stats['total_projects'] ?? 0 }}</div>
            <div class="text-[10px] tracking-[0.16em] uppercase text-neutral-400 mt-1">Karya Galeri</div>
        </div>
        <div class="bg-[#151515] border border-white/10 p-4">
            <div class="text-2xl font-semibold text-white">{{ $stats['total_articles'] ?? 0 }}</div>
            <div class="text-[10px] tracking-[0.16em] uppercase text-neutral-400 mt-1">Artikel</div>
        </div>
        <div class="bg-[#151515] border border-white/10 p-4">
            <div class="text-2xl font-semibold text-white">{{ $stats['total_messages'] ?? 0 }}</div>
            <div class="text-[10px] tracking-[0.16em] uppercase text-neutral-400 mt-1">Pesan Masuk</div>
        </div>
    </div>

    {{-- Daftar Anggota Terdaftar --}}
    <div class="bg-[#151515] border border-white/10 p-6 space-y-4">
        <h2 class="text-sm font-semibold tracking-[0.18em] uppercase text-white">
            Daftar Anggota & Akun
        </h2>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-white/10 text-[10px] tracking-[0.16em] uppercase text-neutral-400">
                        <th class="py-2.5 pr-4">Nama</th>
                        <th class="py-2.5 pr-4">NPM</th>
                        <th class="py-2.5 pr-4">Email</th>
                        <th class="py-2.5 pr-4">Telepon</th>
                        <th class="py-2.5">Role</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/10 text-neutral-200">
                    @forelse ($users as $itemUser)
                        <tr>
                            <td class="py-2.5 pr-4 font-medium text-white">{{ $itemUser->name }}</td>
                            <td class="py-2.5 pr-4">{{ $itemUser->npm ?? '-' }}</td>
                            <td class="py-2.5 pr-4">{{ $itemUser->email }}</td>
                            <td class="py-2.5 pr-4">{{ $itemUser->phone ?? '-' }}</td>
                            <td class="py-2.5 uppercase text-[10px] tracking-[0.15em]">{{ $itemUser->role }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-4 text-neutral-400">Belum ada data akun.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Pesan Contact Us --}}
    <div class="bg-[#151515] border border-white/10 p-6 space-y-4">
        <h2 class="text-sm font-semibold tracking-[0.18em] uppercase text-white">
            Pesan Masuk (Contact Us)
        </h2>
        <div class="space-y-3">
            @forelse ($messages as $msg)
                <div class="bg-[#101010] border border-white/10 p-4 space-y-1">
                    <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                        <span class="font-semibold text-white">
                            {{ $msg->first_name }} {{ $msg->last_name }} &bull; <span class="text-neutral-400 font-normal">{{ $msg->email }}</span>
                        </span>
                        <span class="text-[10px] tracking-[0.15em] uppercase px-2 py-0.5 border border-white/15 text-neutral-300">
                            {{ $msg->topic }}
                        </span>
                    </div>
                    <p class="text-xs text-neutral-300 pt-1">{{ $msg->message }}</p>
                </div>
            @empty
                <p class="text-xs text-neutral-400">Belum ada pesan masuk.</p>
            @endforelse
        </div>
    </div>
</section>
@endsection