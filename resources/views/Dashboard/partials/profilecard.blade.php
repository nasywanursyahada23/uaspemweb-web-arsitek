@php
    $hasPhoto = !empty($user->photo) && file_exists(public_path($user->photo));
    $initials = collect(explode(' ', trim((string) $user->name)))
        ->filter()
        ->take(2)
        ->map(fn ($part) => strtoupper(mb_substr($part, 0, 1)))
        ->implode('');
@endphp

<style>
    .profile-card-anim {
        transition: border-color 220ms ease, transform 220ms cubic-bezier(0.22, 1, 0.36, 1);
    }

    .profile-card-anim:hover {
        border-color: rgba(255, 255, 255, 0.22);
        transform: translateY(-2px);
    }

    .profile-avatar-anim {
        transition: transform 260ms cubic-bezier(0.22, 1, 0.36, 1), border-color 200ms ease, background-color 200ms ease;
    }

    .profile-card-anim:hover .profile-avatar-anim {
        transform: scale(1.04);
        border-color: rgba(255, 255, 255, 0.45);
    }

    .profile-stat-anim {
        transition: border-color 200ms ease, transform 180ms cubic-bezier(0.22, 1, 0.36, 1), background-color 200ms ease;
    }

    .profile-stat-anim:hover {
        border-color: rgba(255, 255, 255, 0.25);
        background-color: #141414;
        transform: translateY(-1px);
    }
</style>

<div class="profile-card-anim bg-[#151515] border border-white/10 p-6 flex flex-col justify-between space-y-6">
    <div class="space-y-4">
        <div class="flex items-center gap-4">
            @if ($hasPhoto)
                <img src="{{ asset($user->photo) }}"
                     alt="Foto {{ $user->name }}"
                     class="profile-avatar-anim h-16 w-16 rounded-full object-cover border border-white/25 shrink-0">
            @else
                <div class="profile-avatar-anim h-16 w-16 rounded-full bg-white/10 border border-white/25 flex items-center justify-center text-base font-semibold text-white shrink-0">
                    {{ $initials ?: 'MB' }}
                </div>
            @endif
            <div class="min-w-0">
                <span class="inline-block text-[10px] tracking-[0.18em] uppercase px-2.5 py-0.5 border border-white/20 text-neutral-300">
                    {{ $user->role ?? 'member' }}
                </span>
                <h2 class="mt-1.5 text-lg font-semibold text-white truncate">
                    {{ $user->name }}
                </h2>
                <p class="text-xs text-neutral-400">NPM: {{ $user->npm ?? '-' }}</p>
            </div>
        </div>

        <div class="border-t border-white/10 pt-4 space-y-2 text-xs text-neutral-300">
            <p><span class="text-neutral-500 uppercase tracking-[0.12em] text-[10px] block">Email</span> {{ $user->email }}</p>
            <p><span class="text-neutral-500 uppercase tracking-[0.12em] text-[10px] block">Telepon</span> {{ $user->phone ?? '-' }}</p>
            <p><span class="text-neutral-500 uppercase tracking-[0.12em] text-[10px] block">Alamat</span> {{ $user->address ?? '-' }}</p>
        </div>
    </div>

    <div class="grid grid-cols-2 gap-3 border-t border-white/10 pt-4 text-center">
        <div class="profile-stat-anim bg-[#101010] border border-white/10 p-3">
            <div class="text-xl font-semibold text-white">{{ $projects->count() }}</div>
            <div class="text-[10px] tracking-[0.16em] uppercase text-neutral-400 mt-0.5">Karya Saya</div>
        </div>
        <div class="profile-stat-anim bg-[#101010] border border-white/10 p-3">
            <div class="text-xl font-semibold text-white">{{ $articles->count() }}</div>
            <div class="text-[10px] tracking-[0.16em] uppercase text-neutral-400 mt-0.5">Artikel Saya</div>
        </div>
    </div>
</div>