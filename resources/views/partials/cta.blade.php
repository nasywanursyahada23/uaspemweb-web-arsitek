@php
    $ctaImage = asset('image/cta.jpg');
    $ctaAlt = 'Studio & Galeri Karya Himpunan Mahasiswa Arsitektur ATELIER LUMIÈRE';
@endphp

<section id="cta-start-project" class="relative py-20 overflow-hidden bg-[#121212] border-b border-white/10">
    <img src="{{ $ctaImage }}"
         alt="{{ $ctaAlt }}"
         decoding="async"
         class="cta-bg-zoom absolute inset-0 w-full h-full object-cover object-center opacity-100 scale-105 transition-transform duration-[2500ms] ease-out">
    <!-- Overlay tipis di sebelah kiri saja -->
    <div class="pointer-events-none absolute inset-y-0 left-0 w-full md:w-3/5 bg-gradient-to-r from-[#0d0d0d]/70 via-[#0d0d0d]/25 to-transparent"></div>

    <div class="relative z-10 max-w-6xl mx-auto px-6">
        <p class="cta-reveal opacity-0 translate-y-3 transition-all duration-700 ease-out text-[11px] tracking-[0.22em] uppercase text-neutral-300 mb-3 drop-shadow"
           style="transition-delay: 80ms;">
            ATELIER LUMIÈRE STUDIO
        </p>
        <h2 class="cta-reveal opacity-0 translate-y-4 transition-all duration-700 ease-out text-4xl sm:text-6xl font-semibold tracking-tight leading-[1.02] uppercase text-white max-w-xl drop-shadow-md"
            style="transition-delay: 180ms;">
            Let&rsquo;s Build Something Timeless
        </h2>
        <p class="cta-reveal opacity-0 translate-y-4 transition-all duration-700 ease-out mt-4 text-xs sm:text-sm text-neutral-200 max-w-md leading-relaxed drop-shadow"
           style="transition-delay: 260ms;">
            Daftarkan akun keanggotaan Anda dengan menggunakan NPM aktif untuk memublikasikan portofolio studio di website ini.
        </p>

        <div class="cta-reveal opacity-0 translate-y-4 transition-all duration-700 ease-out mt-7 flex flex-wrap items-center gap-3"
             style="transition-delay: 360ms;">
            <a href="{{ route('register', ['intent' => 'submit-karya']) }}"
               class="group relative overflow-hidden inline-flex items-center gap-2.5 border border-white/50 bg-black/50 px-5 py-3 text-[11px] tracking-[0.2em] uppercase text-white hover:bg-white hover:text-neutral-950 hover:border-white hover:-translate-y-0.5 active:translate-y-0 transition-all duration-300 ease-out">
                <span class="relative z-10">Join with Us</span>
                <i class="bi bi-arrow-right relative z-10 text-xs transition-transform duration-300 ease-out group-hover:translate-x-1.5" aria-hidden="true"></i>
            </a>
            <a href="{{ route('contact') }}"
               class="group relative overflow-hidden inline-flex items-center gap-2 border border-white/25 bg-black/35 px-5 py-3 text-[11px] tracking-[0.2em] uppercase text-neutral-200 hover:text-white hover:border-white/60 hover:-translate-y-0.5 active:translate-y-0 transition-all duration-300 ease-out">
                <span class="pointer-events-none absolute inset-0 -translate-x-full bg-gradient-to-r from-transparent via-white/10 to-transparent transition-transform duration-700 ease-out group-hover:translate-x-full"></span>
                <span class="relative z-10">Contact</span>
            </a>
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const bg = document.querySelector('.cta-bg-zoom');
        const items = document.querySelectorAll('.cta-reveal');

        if (!('IntersectionObserver' in window)) {
            if (bg) bg.classList.replace('scale-105', 'scale-100');
            items.forEach((el) => el.classList.remove('opacity-0', 'translate-y-3', 'translate-y-4'));
            return;
        }

        const observer = new IntersectionObserver((entries, obs) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    if (bg) {
                        bg.classList.remove('scale-105');
                        bg.classList.add('scale-100');
                    }
                    items.forEach((el) => {
                        el.classList.remove('opacity-0', 'translate-y-3', 'translate-y-4');
                        el.classList.add('opacity-100', 'translate-y-0');
                    });
                    obs.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });

        const section = document.getElementById('cta-start-project');
        if (section) observer.observe(section);
    });
</script>