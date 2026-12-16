<style>
    .sidebar-menu-item {
        position: relative;
        transition: transform 180ms cubic-bezier(0.22, 1, 0.36, 1),
                    background-color 200ms ease,
                    border-color 200ms ease,
                    color 200ms ease;
    }

    .sidebar-menu-item::before {
        content: "";
        position: absolute;
        left: 0;
        top: 50%;
        height: 0;
        width: 2px;
        background-color: #ffffff;
        transform: translateY(-50%);
        transition: height 200ms cubic-bezier(0.22, 1, 0.36, 1), opacity 200ms ease;
        opacity: 0;
    }

    .sidebar-menu-item:hover:not(.is-active-tab) {
        transform: translateX(4px);
    }

    .sidebar-menu-item:hover:not(.is-active-tab)::before {
        height: 60%;
        opacity: 0.7;
    }

    .sidebar-menu-item:active {
        transform: scale(0.98) translateX(2px);
    }

    .sidebar-close-btn i {
        transition: transform 220ms cubic-bezier(0.22, 1, 0.36, 1);
    }

    .sidebar-close-btn:hover i {
        transform: rotate(90deg);
    }
</style>

<div id="adminDrawerBackdrop"
     onclick="closeAdminDrawer()"
     class="fixed inset-0 z-40 bg-black/70 backdrop-blur-xs hidden opacity-0 transition-opacity duration-300"></div>

<aside id="adminSlideSidebar"
       aria-label="Navigasi Admin"
       class="fixed top-0 left-0 z-50 h-full w-72 max-w-[85vw] bg-[#151515] border-r border-white/15 p-5 flex flex-col justify-between -translate-x-full transition-transform duration-300 ease-out">
    <div class="space-y-5">
        <div class="flex items-center justify-between gap-3 border-b border-white/10 pb-4">
            <div class="flex items-center gap-2.5 min-w-0">
                <img src="{{ asset('image/logoweb.png') }}"
                     alt="Logo ATELIER LUMIÈRE"
                     class="h-8 w-8 rounded-full object-contain border border-white/15 bg-[#101010] p-1 shrink-0">
                <div class="min-w-0">
                    <p class="text-[10px] tracking-[0.22em] uppercase text-neutral-400 truncate">ATELIER LUMIÈRE</p>
                    <h2 class="mt-0.5 text-xs font-semibold tracking-[0.16em] uppercase text-white truncate">Navigasi Admin</h2>
                </div>
            </div>
            <button type="button"
                    onclick="closeAdminDrawer()"
                    aria-label="Tutup Sidebar Admin"
                    class="sidebar-close-btn btn-press-anim inline-flex items-center justify-center h-8 w-8 border border-white/20 text-neutral-300 hover:bg-white hover:text-neutral-950 hover:border-white shrink-0 cursor-pointer">
                <i class="bi bi-x-lg text-sm leading-none"></i>
            </button>
        </div>

        <nav id="adminSidebarNav" class="space-y-1.5">
            <button type="button"
                    data-admin-tab="all"
                    onclick="switchAdminSection('all'); closeAdminDrawer();"
                    class="admin-nav-btn sidebar-menu-item is-active-tab w-full flex items-center px-3 py-2 text-left text-[11px] font-semibold tracking-[0.14em] uppercase border border-white/35 bg-white text-neutral-950 cursor-pointer">
                <span>Dashboard</span>
            </button>

            <button type="button"
                    data-admin-tab="users"
                    onclick="switchAdminSection('users'); closeAdminDrawer();"
                    class="admin-nav-btn sidebar-menu-item w-full flex items-center px-3 py-2 text-left text-[11px] tracking-[0.14em] uppercase border border-transparent text-neutral-300 hover:bg-white/[0.04] hover:text-white cursor-pointer">
                <span>Kelola Member</span>
            </button>

            <button type="button"
                    data-admin-tab="gallery"
                    onclick="switchAdminSection('gallery'); closeAdminDrawer();"
                    class="admin-nav-btn sidebar-menu-item w-full flex items-center px-3 py-2 text-left text-[11px] tracking-[0.14em] uppercase border border-transparent text-neutral-300 hover:bg-white/[0.04] hover:text-white cursor-pointer">
                <span>Kelola Galeri</span>
            </button>

            <button type="button"
                    data-admin-tab="articles"
                    onclick="switchAdminSection('articles'); closeAdminDrawer();"
                    class="admin-nav-btn sidebar-menu-item w-full flex items-center px-3 py-2 text-left text-[11px] tracking-[0.14em] uppercase border border-transparent text-neutral-300 hover:bg-white/[0.04] hover:text-white cursor-pointer">
                <span>Kelola Artikel</span>
            </button>

            <button type="button"
                    data-admin-tab="messages"
                    onclick="switchAdminSection('messages'); closeAdminDrawer();"
                    class="admin-nav-btn sidebar-menu-item w-full flex items-center px-3 py-2 text-left text-[11px] tracking-[0.14em] uppercase border border-transparent text-neutral-300 hover:bg-white/[0.04] hover:text-white cursor-pointer">
                <span>Pesan Contact Us</span>
            </button>
        </nav>
    </div>

    <div class="border-t border-white/10 pt-3 text-[10px] tracking-[0.14em] uppercase text-neutral-500">
        Admin
    </div>
</aside>