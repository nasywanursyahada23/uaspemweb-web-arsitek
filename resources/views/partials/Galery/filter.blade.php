<div id="gallery-filter-bar" class="flex flex-wrap items-center gap-2.5">
    <a href="{{ route('galery') }}"
       data-filter-btn
       class="group relative overflow-hidden inline-flex items-center px-4 py-2 text-[11px] tracking-[0.18em] uppercase border hover:-translate-y-0.5 active:translate-y-0 transition-all duration-300 ease-out cursor-pointer {{ empty($selectedCategory) ? 'bg-white text-neutral-950 border-white font-semibold' : 'bg-[#151515] text-neutral-300 border-white/15 hover:border-white/50 hover:text-white' }}">
        @if (!empty($selectedCategory))
            <span class="pointer-events-none absolute inset-0 -translate-x-full bg-gradient-to-r from-transparent via-white/10 to-transparent transition-transform duration-700 ease-out group-hover:translate-x-full"></span>
        @endif
        <span class="relative z-10">Semua</span>
    </a>

    @foreach ($categories as $category)
        @php
            $isActive = $selectedCategory === $category;
        @endphp
        <a href="{{ route('galery', ['category' => $category]) }}"
           data-filter-btn
           class="group relative overflow-hidden inline-flex items-center px-4 py-2 text-[11px] tracking-[0.18em] uppercase border hover:-translate-y-0.5 active:translate-y-0 transition-all duration-300 ease-out cursor-pointer {{ $isActive ? 'bg-white text-neutral-950 border-white font-semibold' : 'bg-[#151515] text-neutral-300 border-white/15 hover:border-white/50 hover:text-white' }}">
            @if (!$isActive)
                <span class="pointer-events-none absolute inset-0 -translate-x-full bg-gradient-to-r from-transparent via-white/10 to-transparent transition-transform duration-700 ease-out group-hover:translate-x-full"></span>
            @endif
            <span class="relative z-10">{{ $category }}</span>
        </a>
    @endforeach
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const filterButtons = document.querySelectorAll('[data-filter-btn]');
    if (!filterButtons.length) return;

    filterButtons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            filterButtons.forEach(function (other) {
                other.classList.remove('bg-white', 'text-neutral-950', 'border-white', 'font-semibold');
                other.classList.add('bg-[#151515]', 'text-neutral-300', 'border-white/15');
            });

            btn.classList.remove('bg-[#151515]', 'text-neutral-300', 'border-white/15');
            btn.classList.add('bg-white', 'text-neutral-950', 'border-white', 'font-semibold');

            const grid = document.querySelector('.grid.grid-cols-1.md\\:grid-cols-2.lg\\:grid-cols-3');
            if (grid) {
                grid.classList.add('opacity-60', 'transition-opacity', 'duration-200');
            }
        });
    });
});
</script>