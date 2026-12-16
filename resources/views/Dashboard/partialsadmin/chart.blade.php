@php
    $chartRows = [
        ['label' => 'Total Akun', 'count' => $stats['total_users'] ?? 0],
        ['label' => 'Anggota', 'count' => $stats['total_members'] ?? 0],
        ['label' => 'Karya Galeri', 'count' => $stats['total_projects'] ?? 0],
        ['label' => 'Artikel', 'count' => $stats['total_articles'] ?? 0],
        ['label' => 'Pesan Masuk', 'count' => $stats['total_messages'] ?? 0],
    ];
    $maxCount = max(1, collect($chartRows)->max('count'));

    $categoryCounts = collect($projects ?? [])
        ->groupBy(fn ($item) => trim((string) ($item->category ?? 'Umum')) ?: 'Umum')
        ->map(fn ($group) => $group->count())
        ->sortDesc();
    $maxCategoryCount = max(1, $categoryCounts->max() ?? 1);
@endphp

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    {{-- Grafik 1: Rekapitulasi Aktivitas Website --}}
    <div class="dash-card-anim bg-[#151515] border border-white/10 p-6 space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 border-b border-white/10 pb-4">
            <h2 class="text-sm font-semibold tracking-[0.18em] uppercase text-white">
                Grafik Laporan Website
            </h2>
            <span class="text-xs text-neutral-400">Statistik utama</span>
        </div>

        <div class="space-y-3.5">
            @foreach ($chartRows as $row)
                @php $pct = round(($row['count'] / $maxCount) * 100); @endphp
                <div class="space-y-1.5">
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-neutral-300">{{ $row['label'] }}</span>
                        <span class="font-semibold text-white">{{ $row['count'] }}</span>
                    </div>
                    <div class="h-2.5 w-full bg-[#101010] border border-white/10 overflow-hidden">
                        <div class="dash-bar-fill h-full bg-white/85 transition-all duration-700 ease-out"
                             data-target-width="{{ $pct }}%"
                             style="width: 0%"></div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Grafik 2: Distribusi Kategori Karya Galeri --}}
    <div class="dash-card-anim bg-[#151515] border border-white/10 p-6 space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 border-b border-white/10 pb-4">
            <h2 class="text-sm font-semibold tracking-[0.18em] uppercase text-white">
                Grafik Kategori Galeri
            </h2>
            <span class="text-xs text-neutral-400">{{ $categoryCounts->count() }} kategori</span>
        </div>

        @if ($categoryCounts->isNotEmpty())
            <div class="space-y-3.5">
                @foreach ($categoryCounts as $categoryName => $totalCat)
                    @php $catPct = round(($totalCat / $maxCategoryCount) * 100); @endphp
                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-neutral-300 uppercase tracking-[0.1em] text-[11px]">{{ $categoryName }}</span>
                            <span class="font-semibold text-white">{{ $totalCat }} karya</span>
                        </div>
                        <div class="h-2.5 w-full bg-[#101010] border border-white/10 overflow-hidden">
                            <div class="dash-bar-fill h-full bg-white/70 transition-all duration-700 ease-out"
                                 data-target-width="{{ $catPct }}%"
                                 style="width: 0%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-xs text-neutral-400">Belum ada data kategori karya galeri.</p>
        @endif
    </div>
</div>