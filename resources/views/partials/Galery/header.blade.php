<header class="gallery-header-reveal opacity-0 translate-y-4 transition-all duration-700 ease-out border-b border-white/10 pb-6 pt-1 scroll-mt-24 space-y-2.5"
        style="transition-delay: 80ms;">
    <p class="text-[10px] tracking-[0.22em] uppercase text-neutral-400">
        ATELIER LUMIÈRE &bull; Katalog Karya
    </p>

    <h1 class="text-3xl sm:text-5xl font-semibold tracking-tight uppercase text-white leading-none">
        Galery
    </h1>

    <div class="pt-0.5 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <p class="max-w-2xl text-sm text-neutral-300 leading-relaxed">
            Arsip karya desain, studi ruang, dan eksplorasi arsitektur anggota Himpunan Mahasiswa Arsitektur.
        </p>

        <p class="text-[11px] tracking-[0.16em] uppercase text-neutral-400 shrink-0">
            Menampilkan <span class="text-white font-semibold">{{ $projects->count() }}</span> Karya
        </p>
    </div>
</header>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const headerEl = document.querySelector('.gallery-header-reveal');
        if (!headerEl) return;

        requestAnimationFrame(() => {
            headerEl.classList.remove('opacity-0', 'translate-y-4');
            headerEl.classList.add('opacity-100', 'translate-y-0');
        });
    });
</script>