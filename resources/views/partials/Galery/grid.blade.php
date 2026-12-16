@if ($projects->isEmpty())
    <div class="bg-[#151515] border border-white/10 p-10 text-center space-y-3">
        <p class="text-sm text-neutral-300">
            Belum ada karya yang tersedia pada kategori ini.
        </p>
        @if (!empty($selectedCategory))
            <a href="{{ route('galery') }}"
               class="inline-block border border-white/25 px-4 py-2 text-[11px] tracking-[0.18em] uppercase text-white hover:bg-white hover:text-neutral-950 transition">
                Reset Filter
            </a>
        @endif
    </div>
@else
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($projects as $index => $project)
            @php
                $imgSrc = null;
                if (!empty($project->image)) {
                    $cleanFile = ltrim((string) $project->image, '/');
                    if (\Illuminate\Support\Str::startsWith($cleanFile, ['http://', 'https://'])) {
                        $imgSrc = $cleanFile;
                    } elseif (file_exists(public_path($cleanFile))) {
                        $imgSrc = asset($cleanFile);
                    } elseif (file_exists(public_path('image/' . $cleanFile))) {
                        $imgSrc = asset('image/' . $cleanFile);
                    } elseif (file_exists(public_path('images/' . $cleanFile))) {
                        $imgSrc = asset('images/' . $cleanFile);
                    } elseif (file_exists(public_path('image/projects/' . $cleanFile))) {
                        $imgSrc = asset('image/projects/' . $cleanFile);
                    }
                }

                $metaParts = collect([$project->location, $project->year])->filter()->implode(' ');
            @endphp

            <article data-open-project-modal
                     data-title="{{ $project->title }}"
                     data-category="{{ $project->category ?: 'Architecture' }}"
                     data-meta="{{ $metaParts }}"
                     data-author="{{ $project->user->name ?? 'Anggota Studio' }}"
                     data-description="{{ $project->description }}"
                     data-image="{{ $imgSrc ?? '' }}"
                     style="transition-delay: {{ ($index % 6) * 110 }}ms;"
                     class="gallery-work-card opacity-0 translate-y-4 group bg-[#151515] border border-white/10 hover:border-white/30 hover:-translate-y-1 transition-all duration-700 ease-out flex flex-col justify-between overflow-hidden cursor-pointer">
                <div>
                    <div class="aspect-[4/3] w-full bg-[#101010] overflow-hidden border-b border-white/10">
                        @if ($imgSrc)
                            <img src="{{ $imgSrc }}"
                                 alt="{{ $project->title }}"
                                 decoding="async"
                                 class="w-full h-full object-cover object-top group-hover:scale-[1.04] transition-transform duration-700 ease-out">
                        @else
                            <div class="w-full h-full flex flex-col items-center justify-center text-[11px] tracking-[0.18em] uppercase text-neutral-500 p-4 text-center">
                                <span>Tanpa Gambar</span>
                                <span class="text-[10px] text-neutral-600 mt-1">Isi kolom image di phpMyAdmin</span>
                            </div>
                        @endif
                    </div>

                    <div class="p-5 space-y-2.5">
                        <div class="flex items-center justify-between gap-2 text-[10px] tracking-[0.18em] uppercase text-neutral-400">
                            <span>{{ $project->category ?: 'Architecture' }}</span>
                            @if ($metaParts !== '')
                                <span>{{ $metaParts }}</span>
                            @endif
                        </div>

                        <h2 class="text-lg font-semibold tracking-tight text-white uppercase group-hover:text-amber-100 transition-colors duration-300">
                            {{ $project->title }}
                        </h2>

                        <p class="text-xs text-neutral-300 line-clamp-2 leading-relaxed">
                            {{ $project->description }}
                        </p>
                    </div>
                </div>

                <div class="px-5 py-3.5 border-t border-white/10 flex items-center justify-between gap-3 text-[11px]">
                    <span class="text-neutral-400 truncate">
                        Oleh: <span class="text-neutral-200">{{ $project->user->name ?? 'Anggota Studio' }}</span>
                    </span>

                    <span class="tracking-[0.16em] uppercase text-white group-hover:text-neutral-300 underline underline-offset-4 shrink-0 transition-colors duration-300">
                        Detail
                    </span>
                </div>
            </article>
        @endforeach
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const cards = document.querySelectorAll('.gallery-work-card');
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
@endif