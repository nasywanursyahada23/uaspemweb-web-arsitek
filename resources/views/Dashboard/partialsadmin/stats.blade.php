@php
    $statItems = [
        ['label' => 'Total Account', 'value' => $stats['total_users'] ?? 0],
        ['label' => 'Anggota', 'value' => $stats['total_members'] ?? 0],
        ['label' => 'Karya Galeri', 'value' => $stats['total_projects'] ?? 0],
        ['label' => 'Artikel', 'value' => $stats['total_articles'] ?? 0],
        ['label' => 'Pesan Masuk', 'value' => $stats['total_messages'] ?? 0],
    ];
@endphp

<div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
    @foreach ($statItems as $item)
        <div class="dash-card-anim bg-[#151515] border border-white/10 p-4">
            <div class="text-2xl font-semibold text-white">{{ $item['value'] }}</div>
            <div class="text-[10px] tracking-[0.16em] uppercase text-neutral-400 mt-1">{{ $item['label'] }}</div>
        </div>
    @endforeach
</div>