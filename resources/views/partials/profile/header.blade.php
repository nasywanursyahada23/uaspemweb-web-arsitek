@php
    $profileHeaderImage = asset('image/display.jpg');
    $profileHeaderAlt = 'Tampilan Arsitektur ATELIER LUMIÈRE Studio Himpunan Mahasiswa Arsitektur';
@endphp

<section class="relative min-h-[82vh] flex items-center border-b border-white/10 overflow-hidden bg-[#141414]">
    <img src="{{ $profileHeaderImage }}"
         alt="{{ $profileHeaderAlt }}"
         decoding="async"
         class="absolute inset-0 w-full h-full object-cover object-[center_78%] opacity-100">

    <div class="pointer-events-none absolute inset-0 bg-gradient-to-r from-[#0d0d0d]/85 via-[#0d0d0d]/55 to-[#0d0d0d]/35"></div>
    <div class="pointer-events-none absolute inset-0 bg-black/20"></div>

    <div class="relative z-10 max-w-6xl mx-auto px-6 py-20 w-full">
        <div class="profile-reveal opacity-0 translate-y-3 transition-all duration-700 ease-out flex flex-wrap items-center gap-2 text-[11px] tracking-[0.24em] uppercase text-neutral-200 mb-4 drop-shadow"
             style="transition-delay: 80ms;">
            <span class="text-white font-semibold">ATELIER LUMIÈRE</span>
            <span class="text-white/40">&bull;</span>
            <span>Profile Studio Himpunan Mahasiswa </span>
        </div>

        <h1 class="profile-reveal opacity-0 translate-y-4 transition-all duration-700 ease-out text-4xl sm:text-6xl font-semibold tracking-tight leading-[1.02] uppercase text-white max-w-4xl drop-shadow-md"
            style="transition-delay: 180ms;">
            Ruang Studio &amp; Arsip Karya Mahasiswa Arsitektur
        </h1>

        <p class="profile-reveal opacity-0 translate-y-4 transition-all duration-700 ease-out mt-6 text-sm sm:text-base text-neutral-100 max-w-2xl leading-relaxed text-justify drop-shadow"
           style="transition-delay: 280ms;">
            ATELIER LUMIÈRE merupakan wadah resmi dokumentasi, kurasi, dan apresiasi karya arsitektur di lingkungan Himpunan Mahasiswa Arsitektur, menghubungkan proses studio, eksplorasi ruang, dan gagasan lintas angkatan dalam satu arsip digital yang terawat
        </p>

        <div class="profile-reveal opacity-0 translate-y-4 transition-all duration-700 ease-out mt-8 flex flex-wrap items-center gap-6 pt-6 border-t-2 border-white/30 text-[11px] tracking-[0.2em] uppercase text-neutral-200 drop-shadow"
             style="transition-delay: 360ms;">
            <div>
                <span class="block text-neutral-300 text-[10px] mb-1">Status Ruang</span>
                <span class="text-white">Studio &amp; Kurasi HIMA</span>
            </div>
            <span class="hidden sm:inline-block w-px h-7 bg-white/35"></span>
            <div>
                <span class="block text-neutral-300 text-[10px] mb-1">Cakupan Arsip</span>
                <span class="text-white">Studio &amp; Sayembara</span>
            </div>
            <span class="hidden sm:inline-block w-px h-7 bg-white/35"></span>
            <div>
                <span class="block text-neutral-300 text-[10px] mb-1">Akses Publikasi</span>
                <span class="text-white">Anggota Dengan NPM </span>
            </div>
        </div>
    </div>
</section>