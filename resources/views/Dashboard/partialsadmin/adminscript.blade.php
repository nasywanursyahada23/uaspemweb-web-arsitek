<script>
const ADMIN_SECTION_HEADERS = {
    all: {
        subtitle: 'ATELIER LUMIÈRE • Pengelola',
        title: 'Dashboard Admin',
        pageTitle: 'ATELIER LUMIÈRE Admin Dashboard',
    },
    users: {
        subtitle: 'Dashboard Admin • Anggota',
        title: 'Kelola Member',
        pageTitle: 'Kelola Member — ATELIER LUMIÈRE',
    },
    gallery: {
        subtitle: 'Dashboard Admin • Portofolio',
        title: 'Kelola Galeri',
        pageTitle: 'Kelola Galeri — ATELIER LUMIÈRE',
    },
    articles: {
        subtitle: 'Dashboard Admin • Publikasi',
        title: 'Kelola Artikel',
        pageTitle: 'Kelola Artikel — ATELIER LUMIÈRE',
    },
    messages: {
        subtitle: 'Dashboard Admin • Kontak',
        title: 'Pesan Masuk Contact Us',
        pageTitle: 'Pesan Masuk Contact Us — ATELIER LUMIÈRE',
    },
};

function updateAdminPageHeader(sectionKey = 'all', instant = false) {
    const titleEl = document.getElementById('adminPageTitle');
    const subtitleEl = document.getElementById('adminPageSubtitle');
    const meta = ADMIN_SECTION_HEADERS[sectionKey] || ADMIN_SECTION_HEADERS.all;

    document.title = meta.pageTitle;

    if (instant) {
        if (subtitleEl) subtitleEl.textContent = meta.subtitle;
        if (titleEl) titleEl.textContent = meta.title;
        return;
    }

    [titleEl, subtitleEl].forEach((el) => {
        if (el) el.classList.add('opacity-0');
    });

    setTimeout(() => {
        if (subtitleEl) subtitleEl.textContent = meta.subtitle;
        if (titleEl) titleEl.textContent = meta.title;

        [titleEl, subtitleEl].forEach((el) => {
            if (el) el.classList.remove('opacity-0');
        });
    }, 90);
}

function toggleEditPanel(id, forceState = null) {
    const panel = document.getElementById(id);
    if (!panel) return;
    const shouldShow = forceState !== null ? forceState : panel.classList.contains('hidden');
    panel.classList.toggle('hidden', !shouldShow);
}

function isAdminDrawerOpen() {
    const drawer = document.getElementById('adminSlideSidebar');
    return drawer ? !drawer.classList.contains('-translate-x-full') : false;
}

function openAdminDrawer() {
    const drawer = document.getElementById('adminSlideSidebar');
    const backdrop = document.getElementById('adminDrawerBackdrop');
    if (!drawer || !backdrop) return;

    if (typeof syncNavbarBurgerState === 'function') {
        syncNavbarBurgerState(true);
    }

    backdrop.classList.remove('hidden');
    requestAnimationFrame(() => {
        backdrop.classList.remove('opacity-0');
        backdrop.classList.add('opacity-100');
        drawer.classList.remove('-translate-x-full');
        drawer.classList.add('translate-x-0');
    });
}

function closeAdminDrawer() {
    const drawer = document.getElementById('adminSlideSidebar');
    const backdrop = document.getElementById('adminDrawerBackdrop');
    if (!drawer || !backdrop) return;

    if (typeof syncNavbarBurgerState === 'function') {
        syncNavbarBurgerState(false);
    }

    drawer.classList.remove('translate-x-0');
    drawer.classList.add('-translate-x-full');
    backdrop.classList.remove('opacity-100');
    backdrop.classList.add('opacity-0');

    setTimeout(() => {
        if (!isAdminDrawerOpen()) {
            backdrop.classList.add('hidden');
        }
    }, 300);
}

function toggleAdminDrawer() {
    if (isAdminDrawerOpen()) {
        closeAdminDrawer();
    } else {
        openAdminDrawer();
    }
}

function animateDashboardBars() {
    requestAnimationFrame(() => {
        document.querySelectorAll('.dash-bar-fill').forEach((bar) => {
            const target = bar.getAttribute('data-target-width') || '0%';
            requestAnimationFrame(() => {
                bar.style.width = target;
            });
        });
    });
}

function switchAdminSection(sectionKey = 'all', instantHeader = false) {
    const sections = document.querySelectorAll('[data-admin-section]');
    const buttons = document.querySelectorAll('.admin-nav-btn');

    sections.forEach((sec) => {
        const key = sec.getAttribute('data-admin-section');
        const shouldShow = sectionKey === 'all' || key === sectionKey;
        sec.classList.toggle('hidden', !shouldShow);
    });

    buttons.forEach((btn) => {
        const isActive = btn.getAttribute('data-admin-tab') === sectionKey;
        btn.classList.toggle('is-active-tab', isActive);
        btn.classList.toggle('border-white/35', isActive);
        btn.classList.toggle('bg-white', isActive);
        btn.classList.toggle('text-neutral-950', isActive);
        btn.classList.toggle('font-semibold', isActive);

        btn.classList.toggle('border-transparent', !isActive);
        btn.classList.toggle('text-neutral-300', !isActive);
        btn.classList.toggle('hover:bg-white/[0.04]', !isActive);
        btn.classList.toggle('hover:text-white', !isActive);
    });

    updateAdminPageHeader(sectionKey, instantHeader);

    if (sectionKey === 'all') {
        animateDashboardBars();
    }
}

document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && isAdminDrawerOpen()) {
        closeAdminDrawer();
    }
});

document.addEventListener('DOMContentLoaded', function () {
    switchAdminSection('all', true);

    requestAnimationFrame(() => {
        document.querySelectorAll('.dash-reveal').forEach((el) => {
            el.classList.remove('opacity-0', 'translate-y-4');
            el.classList.add('opacity-100', 'translate-y-0');
        });

        animateDashboardBars();
    });

    ['dashboardSuccessPopup', 'dashboardErrorPopup'].forEach((popupId) => {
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
        }, 2500);
    });

    const logoutForm = document.getElementById('adminLogoutForm');
    const logoutBtn = document.getElementById('adminLogoutBtn');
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