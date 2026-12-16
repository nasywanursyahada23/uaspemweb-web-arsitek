@php
    $isAdminDashboardPage = request()->routeIs('admin.dashboard') || request()->is('dashboard');
@endphp

<style>
    #adminNavbarDrawerBtn {
        position: relative;
        overflow: visible;
        transition: transform 160ms cubic-bezier(0.22, 1, 0.36, 1),
                    background-color 200ms ease,
                    border-color 200ms ease,
                    color 200ms ease;
    }

    #adminNavbarDrawerBtn::after {
        content: "";
        position: absolute;
        inset: -3px;
        border-radius: 9999px;
        border: 1px solid rgba(255, 255, 255, 0.55);
        opacity: 0;
        transform: scale(0.92);
        pointer-events: none;
    }

    #adminNavbarDrawerBtn.is-clicked {
        transform: scale(0.9);
    }

    #adminNavbarDrawerBtn.is-clicked::after {
        animation: navBurgerPulse 360ms cubic-bezier(0.22, 1, 0.36, 1) forwards;
    }

    #adminNavbarDrawerBtn i {
        display: inline-block;
        transition: transform 240ms cubic-bezier(0.22, 1, 0.36, 1);
    }

    #adminNavbarDrawerBtn.is-drawer-open i {
        transform: rotate(90deg) scale(1.05);
    }

    @keyframes navBurgerPulse {
        0% {
            opacity: 0.75;
            transform: scale(0.95);
        }
        100% {
            opacity: 0;
            transform: scale(1.32);
        }
    }
</style>

<header id="site-header"
        class="sticky top-0 z-30 bg-[#0d0d0d]/90 backdrop-blur border-b border-white/10 -translate-y-2 opacity-0 transition-all duration-700 ease-out">
    <div class="w-full max-w-none px-5 sm:px-8 lg:px-10 py-4 flex items-center justify-between gap-4">
        <div class="flex items-center gap-3 shrink-0">
            @if ($isAdminDashboardPage)
                <button type="button"
                        id="adminNavbarDrawerBtn"
                        onclick="handleAdminNavbarDrawerClick()"
                        aria-label="Buka Sidebar Admin"
                        aria-expanded="false"
                        class="inline-flex items-center justify-center h-9 w-9 rounded-full border border-white/25 bg-[#151515]/80 text-neutral-200 hover:bg-white hover:text-neutral-950 hover:border-white transition-all duration-200 cursor-pointer">
                    <i id="adminNavbarDrawerIcon" class="bi bi-list text-lg leading-none"></i>
                </button>
            @endif

            <a href="{{ route('home') }}" class="flex items-center gap-2.5 group shrink-0">
                <img src="{{ asset('image/logoweb.png') }}"
                     alt="Logo ATELIER LUMIÈRE"
                     class="h-10 sm:h-11 w-auto object-contain transition-transform duration-300 ease-out group-hover:scale-105">
                <div class="flex flex-col leading-tight">
                    <span class="text-xs sm:text-sm font-semibold tracking-[0.22em] uppercase transition-all duration-300 ease-out group-hover:tracking-[0.25em] group-hover:text-white">
                        ATELIER LUMIÈRE
                    </span>
                    <span class="text-[9px] tracking-[0.18em] uppercase text-neutral-400 mt-0.5 transition-colors duration-300 group-hover:text-neutral-200">
                        Himpunan Mahasiswa Arsitektur
                    </span>
                </div>
            </a>
        </div>

        <nav class="hidden md:flex items-center gap-6 text-[11px] tracking-[0.18em] uppercase text-neutral-300">
            <a href="{{ route('home') }}"
               class="group/nav relative py-1 {{ request()->routeIs('home') ? 'text-white font-semibold' : 'hover:text-white' }} transition-colors duration-300">
                <span>Home</span>
                <span class="pointer-events-none absolute left-0 bottom-0 h-px w-full bg-white origin-left transition-transform duration-300 ease-out {{ request()->routeIs('home') ? 'scale-x-100' : 'scale-x-0 group-hover/nav:scale-x-100' }}"></span>
            </a>
            <a href="{{ route('profil') }}"
               class="group/nav relative py-1 {{ request()->routeIs('profil') ? 'text-white font-semibold' : 'hover:text-white' }} transition-colors duration-300">
                <span>Profile</span>
                <span class="pointer-events-none absolute left-0 bottom-0 h-px w-full bg-white origin-left transition-transform duration-300 ease-out {{ request()->routeIs('profil') ? 'scale-x-100' : 'scale-x-0 group-hover/nav:scale-x-100' }}"></span>
            </a>
            <a href="{{ route('galery') }}"
               class="group/nav relative py-1 {{ request()->routeIs('galery') ? 'text-white font-semibold' : 'hover:text-white' }} transition-colors duration-300">
                <span>Galery</span>
                <span class="pointer-events-none absolute left-0 bottom-0 h-px w-full bg-white origin-left transition-transform duration-300 ease-out {{ request()->routeIs('galery') ? 'scale-x-100' : 'scale-x-0 group-hover/nav:scale-x-100' }}"></span>
            </a>
            <a href="{{ route('contact') }}"
               class="group/nav relative py-1 {{ request()->routeIs('contact') ? 'text-white font-semibold' : 'hover:text-white' }} transition-colors duration-300">
                <span>Contact Us</span>
                <span class="pointer-events-none absolute left-0 bottom-0 h-px w-full bg-white origin-left transition-transform duration-300 ease-out {{ request()->routeIs('contact') ? 'scale-x-100' : 'scale-x-0 group-hover/nav:scale-x-100' }}"></span>
            </a>
        </nav>

        <div class="flex items-center gap-2 shrink-0">
            @auth
                @php
                    $currentUser = auth()->user();
                    $hasPhoto = !empty($currentUser->photo) && file_exists(public_path($currentUser->photo));
                    $initials = collect(explode(' ', trim((string) $currentUser->name)))
                        ->filter()
                        ->take(2)
                        ->map(fn ($part) => strtoupper(mb_substr($part, 0, 1)))
                        ->implode('');
                @endphp

                <a href="{{ Route::has('dashboard') ? route('dashboard') : '#' }}"
                   title="Dashboard {{ $currentUser->name }}"
                   class="group/user inline-flex items-center gap-2.5 rounded-full border {{ request()->routeIs('dashboard*') ? 'border-white bg-white/10' : 'border-white/20 bg-[#151515]/80 hover:border-white/55 hover:bg-white/10' }} p-1 sm:pr-3.5 transition-all duration-300">
                    @if ($hasPhoto)
                        <img src="{{ asset($currentUser->photo) }}"
                             alt="Foto {{ $currentUser->name }}"
                             class="h-8 w-8 rounded-full object-cover border border-white/25 shrink-0 transition-transform duration-300 group-hover/user:scale-105">
                    @else
                        <span class="h-8 w-8 rounded-full bg-white/10 border border-white/25 flex items-center justify-center text-[11px] font-semibold tracking-wider text-white shrink-0">
                            {{ $initials ?: 'MB' }}
                        </span>
                    @endif

                    <div class="hidden sm:flex flex-col text-left leading-tight">
                        <span class="text-[11px] font-medium tracking-[0.12em] uppercase text-white max-w-[120px] truncate">
                            {{ $currentUser->name }}
                        </span>
                        <span class="text-[9px] tracking-[0.16em] uppercase text-neutral-400 group-hover/user:text-neutral-200">
                            Dashboard
                        </span>
                    </div>
                </a>
            @else
                <a href="{{ route('login') }}"
                   class="inline-flex items-center rounded-full text-[11px] tracking-[0.18em] uppercase border border-white/20 px-4 py-1.5 text-neutral-200 hover:border-white/50 hover:text-white hover:-translate-y-0.5 active:translate-y-0 transition-all duration-300 ease-out">
                    Login
                </a>

                <a href="{{ route('register') }}"
                   class="group/reg relative overflow-hidden inline-flex items-center gap-1.5 rounded-full text-[11px] tracking-[0.18em] uppercase border border-white/25 px-4 py-1.5 hover:bg-white hover:text-neutral-950 hover:border-white hover:-translate-y-0.5 active:translate-y-0 transition-all duration-300 ease-out">
                    <span class="pointer-events-none absolute inset-0 -translate-x-full bg-gradient-to-r from-transparent via-white/15 to-transparent transition-transform duration-700 ease-out group-hover/reg:translate-x-full"></span>
                    <span class="relative z-10">Register</span>
                </a>
            @endauth
        </div>
    </div>
</header>

<script>
    function triggerNavbarBurgerAnimation() {
        const btn = document.getElementById('adminNavbarDrawerBtn');
        if (!btn) return;
        btn.classList.remove('is-clicked');
        void btn.offsetWidth;
        btn.classList.add('is-clicked');
        setTimeout(() => btn.classList.remove('is-clicked'), 380);
    }

    function syncNavbarBurgerState(isOpen) {
        const btn = document.getElementById('adminNavbarDrawerBtn');
        const icon = document.getElementById('adminNavbarDrawerIcon');
        if (!btn) return;

        btn.classList.toggle('is-drawer-open', isOpen);
        btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');

        if (icon) {
            icon.classList.toggle('bi-list', !isOpen);
            icon.classList.toggle('bi-x-lg', isOpen);
        }
    }

    function handleAdminNavbarDrawerClick() {
        triggerNavbarBurgerAnimation();
        if (typeof toggleAdminDrawer === 'function') {
            toggleAdminDrawer();
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        const header = document.getElementById('site-header');
        if (!header) return;

        requestAnimationFrame(() => {
            header.classList.remove('-translate-y-2', 'opacity-0');
            header.classList.add('translate-y-0', 'opacity-100');
        });
    });
</script>