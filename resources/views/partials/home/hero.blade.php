@php
    $heroImage = asset('image/display.jpg');
    $heroAlt = 'Tampilan Arsitektur ATELIER LUMIÈRE Studio Himpunan Mahasiswa Arsitektur';
@endphp

<section class="relative min-h-[82vh] flex items-center border-b border-white/10 overflow-hidden bg-[#141414]">
    <img src="{{ $heroImage }}"
         alt="{{ $heroAlt }}"
         decoding="async"
         class="hero-bg-zoom absolute inset-0 w-full h-full object-cover object-[center_78%] opacity-100 scale-105 transition-transform duration-[2500ms] ease-out">
    <!-- Overlay tipis di sebelah kiri saja -->
    <div class="pointer-events-none absolute inset-y-0 left-0 w-full md:w-3/5 bg-gradient-to-r from-[#0d0d0d]/70 via-[#0d0d0d]/25 to-transparent"></div>

    <div class="relative z-10 max-w-6xl mx-auto px-6 py-20 w-full flex items-end justify-between gap-8">
        <div class="max-w-xl">
            <div class="hero-reveal opacity-0 translate-y-3 transition-all duration-700 ease-out flex flex-wrap items-center gap-2 text-[11px] tracking-[0.24em] uppercase text-neutral-200 mb-4 drop-shadow"
                 style="transition-delay: 80ms;">
                <span class="text-white font-semibold">ATELIER LUMIÈRE</span>
                <span class="text-white/40">&bull;</span>
                <span>Studio Himpunan Mahasiswa</span>
            </div>

            <h1 class="hero-reveal opacity-0 translate-y-4 transition-all duration-700 ease-out text-5xl sm:text-7xl font-semibold tracking-tight leading-[0.98] uppercase text-white drop-shadow-md"
                style="transition-delay: 200ms;">
                Kita Usahakan<br>Rumah Itu
            </h1>

            <p class="hero-reveal opacity-0 translate-y-4 transition-all duration-700 ease-out mt-6 text-sm sm:text-base text-neutral-100 max-w-md leading-relaxed text-justify drop-shadow"
               style="transition-delay: 320ms;">
                Studio kreatif dan ruang kurasi karya arsitektur mahasiswa, merancang ruang kokoh menjadi tempat pulang penuh kenyamanan.
            </p>

            <div class="hero-reveal opacity-0 translate-y-4 transition-all duration-700 ease-out mt-8 flex flex-wrap items-center gap-3"
                 style="transition-delay: 440ms;">
                <a href="{{ route('galery') }}"
                   class="group relative overflow-hidden inline-flex items-center gap-2.5 border border-white/50 bg-black/50 px-5 py-3 text-[11px] tracking-[0.2em] uppercase text-white hover:bg-white hover:text-neutral-950 hover:border-white hover:-translate-y-0.5 active:translate-y-0 transition-all duration-300 ease-out">
                    <span class="relative z-10">Jelajahi Galery</span>
                    <i class="bi bi-arrow-right relative z-10 text-xs transition-transform duration-300 ease-out group-hover:translate-x-1.5" aria-hidden="true"></i>
                </a>
                <a href="{{ route('profil') }}"
                   class="group relative overflow-hidden inline-flex items-center gap-2 border border-white/30 bg-black/35 px-5 py-3 text-[11px] tracking-[0.2em] uppercase text-neutral-100 hover:text-white hover:border-white/70 hover:bg-black/60 hover:-translate-y-0.5 active:translate-y-0 transition-all duration-300 ease-out">
                    <span class="pointer-events-none absolute inset-0 -translate-x-full bg-gradient-to-r from-transparent via-white/10 to-transparent transition-transform duration-700 ease-out group-hover:translate-x-full"></span>
                    <span class="relative z-10">Profile Studio</span>
                    <i class="bi bi-arrow-up-right relative z-10 text-[10px] opacity-75 transition-transform duration-300 ease-out group-hover:translate-x-0.5 group-hover:-translate-y-0.5 group-hover:opacity-100" aria-hidden="true"></i>
                </a>
            </div>
        </div>

        <div class="hero-reveal opacity-0 translate-y-3 transition-all duration-700 ease-out hidden sm:flex flex-col items-end gap-3 text-[11px] tracking-[0.2em] text-neutral-200 drop-shadow"
             style="transition-delay: 500ms;">
            <span class="text-white font-semibold">01</span>
            <span class="w-px h-10 bg-white/40"></span>
            <span>{{ str_pad(max($projects->count(), 1), 2, '0', STR_PAD_LEFT) }}</span>
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const bg = document.querySelector('.hero-bg-zoom');
        const items = document.querySelectorAll('.hero-reveal');

        requestAnimationFrame(() => {
            if (bg) {
                bg.classList.remove('scale-105');
                bg.classList.add('scale-100');
            }
            items.forEach((el) => {
                el.classList.remove('opacity-0', 'translate-y-3', 'translate-y-4');
                el.classList.add('opacity-100', 'translate-y-0');
            });
        });
    });
</script>