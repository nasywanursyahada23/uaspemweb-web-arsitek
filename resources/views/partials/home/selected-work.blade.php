<section id="selected-work" class="bg-[#0d0d0d] border-b border-white/10">
    <div class="max-w-6xl mx-auto px-6 py-16">
        <div class="flex items-center justify-between gap-4 mb-8">
            <h2 class="text-[11px] tracking-[0.22em] uppercase text-neutral-300">
                OUR GALERY
            </h2>
            <a href="{{ route('galery') }}" class="group/all inline-flex items-center gap-1.5 text-[11px] tracking-[0.18em] uppercase text-neutral-400 hover:text-white transition duration-300">
                <span>View All Galery</span>
                <i class="bi bi-arrow-right text-xs transition-transform duration-300 group-hover/all:translate-x-1"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-7">
            @forelse ($projects->take(3) as $index => $project)
                @php
                    $imgSrc = null;
                    if (!empty($project->image)) {
                        $cleanFile = ltrim($project->image, '/');
                        if (\Illuminate\Support\Str::startsWith($cleanFile, ['http://', 'https://'])) {
                            $imgSrc = $cleanFile;
                        } elseif (file_exists(public_path('image/' . $cleanFile))) {
                            $imgSrc = asset('image/' . $cleanFile);
                        } elseif (file_exists(public_path('images/' . $cleanFile))) {
                            $imgSrc = asset('images/' . $cleanFile);
                        }
                    }

                    $metaText = ($project->year ?: '2026') . (!empty($project->location) ? ' / ' . $project->location : '');
                @endphp

                <article onclick="openProjectLightbox(this)"
                         data-src="{{ $imgSrc ?? '' }}"
                         data-title="{{ $project->title }}"
                         data-meta="{{ $metaText }}"
                         data-category="{{ $project->category ?: 'Architecture' }}"
                         style="transition-delay: {{ $index * 110 }}ms;"
                         class="selected-work-card opacity-0 translate-y-4 group bg-[#121212] border border-white/10 hover:border-white/30 hover:-translate-y-1 transition-all duration-700 ease-out flex flex-col {{ $imgSrc ? 'cursor-pointer' : '' }}">
                    <div class="aspect-[4/3] bg-neutral-900 overflow-hidden">
                        @if ($imgSrc)
                            <img src="{{ $imgSrc }}"
                                 alt="{{ $project->title }}"
                                 decoding="async"
                                 class="w-full h-full object-cover object-top group-hover:scale-[1.04] transition-transform duration-700 ease-out">
                        @else
                            <div class="w-full h-full flex flex-col items-center justify-center text-neutral-500 text-xs tracking-wider uppercase p-4 text-center">
                                <span>No Image</span>
                                <span class="text-[10px] text-neutral-600 mt-1">Isi kolom image di phpMyAdmin</span>
                            </div>
                        @endif
                    </div>

                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div>
                            <p class="text-[11px] tracking-[0.18em] text-neutral-400">
                                {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                            </p>
                            <h3 class="mt-1.5 text-lg font-medium tracking-wide uppercase text-white group-hover:text-amber-100 transition-colors duration-300">
                                {{ $project->title }}
                            </h3>
                            <p class="mt-1 text-[11px] tracking-[0.14em] uppercase text-neutral-400">
                                {{ $metaText }}
                            </p>
                            @if (!empty($project->description))
                                <p class="mt-3 text-xs text-neutral-400 leading-relaxed line-clamp-2">
                                    {{ $project->description }}
                                </p>
                            @endif
                        </div>

                        <div class="mt-5 pt-3 border-t border-white/10 flex items-center justify-between text-[11px] tracking-[0.18em] uppercase text-neutral-300">
                            <span>{{ $project->category ?: 'Architecture' }}</span>
                            <a href="{{ route('galery') }}"
                               onclick="event.stopPropagation()"
                               class="group/link inline-flex items-center gap-1 hover:text-white transition-colors duration-300">
                                <span>Galery</span>
                                <i class="bi bi-arrow-right text-xs transition-transform duration-300 group-hover/link:translate-x-1"></i>
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-span-full bg-[#121212] border border-dashed border-white/20 p-10 text-center">
                    <p class="text-sm text-neutral-300">Belum ada data proyek di tabel <code class="text-white">projects</code>.</p>
                    <p class="text-xs text-neutral-500 mt-1">Tambahkan baris baru di phpMyAdmin pada database <code class="text-neutral-300">db_arsitek</code> agar muncul di sini.</p>
                </div>
            @endforelse
        </div>
    </div>

    {{-- Modal Foto Full Masing-Masing Card (Tanpa Deskripsi) --}}
    <div id="selected-work-lightbox"
         onclick="if (event.target === this) closeProjectLightbox()"
         class="hidden fixed inset-0 z-50 bg-black/90 items-center justify-center p-4 sm:p-8 opacity-0 transition-opacity duration-300 ease-out"
         role="dialog"
         aria-modal="true">
        <div id="selected-work-lightbox-panel"
             class="relative max-w-5xl w-full flex flex-col items-center scale-95 opacity-0 transition-all duration-300 ease-out">
            <div class="w-full flex items-center justify-between gap-4 mb-3">
                <span id="lightbox-category" class="text-[11px] tracking-[0.2em] uppercase text-neutral-400"></span>
                <button type="button"
                        onclick="closeProjectLightbox()"
                        aria-label="Tutup pratinjau foto"
                        class="border border-white/30 bg-[#141414] px-3.5 py-2 text-sm text-neutral-200 hover:bg-white hover:text-neutral-950 transition duration-200 cursor-pointer">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <img id="lightbox-img"
                 src=""
                 alt=""
                 class="max-h-[78vh] w-auto max-w-full object-contain border border-white/15 bg-[#121212]">

            <div class="mt-4 w-full text-center sm:text-left">
                <p id="lightbox-title" class="text-sm font-medium tracking-wider uppercase text-white"></p>
                <p id="lightbox-meta" class="text-[11px] tracking-[0.16em] uppercase text-neutral-400 mt-0.5"></p>
            </div>
        </div>
    </div>
</section>

<script>
    let lightboxCloseTimer = null;

    function openProjectLightbox(cardEl) {
        const src = cardEl.dataset.src;
        if (!src) return;

        if (lightboxCloseTimer) {
            clearTimeout(lightboxCloseTimer);
            lightboxCloseTimer = null;
        }

        const modal = document.getElementById('selected-work-lightbox');
        const panel = document.getElementById('selected-work-lightbox-panel');
        const img = document.getElementById('lightbox-img');
        const title = document.getElementById('lightbox-title');
        const meta = document.getElementById('lightbox-meta');
        const category = document.getElementById('lightbox-category');

        img.src = src;
        img.alt = cardEl.dataset.title || '';
        title.textContent = cardEl.dataset.title || '';
        meta.textContent = cardEl.dataset.meta || '';
        category.textContent = cardEl.dataset.category || '';

        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden';

        requestAnimationFrame(() => {
            modal.classList.remove('opacity-0');
            modal.classList.add('opacity-100');
            panel.classList.remove('scale-95', 'opacity-0');
            panel.classList.add('scale-100', 'opacity-100');
        });
    }

    function closeProjectLightbox() {
        const modal = document.getElementById('selected-work-lightbox');
        const panel = document.getElementById('selected-work-lightbox-panel');
        const img = document.getElementById('lightbox-img');

        if (modal.classList.contains('hidden')) return;

        modal.classList.remove('opacity-100');
        modal.classList.add('opacity-0');
        panel.classList.remove('scale-100', 'opacity-100');
        panel.classList.add('scale-95', 'opacity-0');
        document.body.style.overflow = '';

        lightboxCloseTimer = setTimeout(() => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            img.src = '';
            lightboxCloseTimer = null;
        }, 280);
    }

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeProjectLightbox();
        }
    });

    document.addEventListener('DOMContentLoaded', function () {
        const cards = document.querySelectorAll('.selected-work-card');
        if (!cards.length) return;

        if (!('IntersectionObserver' in window)) {
            cards.forEach((card) => {
                card.classList.remove('opacity-0', 'translate-y-4');
                card.classList.add('opacity-100', 'translate-y-0');
            });
            return;
        }

        const observer = new IntersectionObserver((entries, obs) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.remove('opacity-0', 'translate-y-4');
                    entry.target.classList.add('opacity-100', 'translate-y-0');
                    obs.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });

        cards.forEach((card) => observer.observe(card));
    });
</script>