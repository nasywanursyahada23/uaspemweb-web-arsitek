@php
    $periodsData = $chartPeriods ?? [
        '6m' => [
            ['label' => 'Jul', 'users' => 1, 'members' => 1, 'projects' => 1, 'articles' => 0, 'messages' => 0],
            ['label' => 'Agu', 'users' => 1, 'members' => 1, 'projects' => 0, 'articles' => 1, 'messages' => 0],
            ['label' => 'Sep', 'users' => 2, 'members' => 1, 'projects' => 1, 'articles' => 0, 'messages' => 1],
            ['label' => 'Okt', 'users' => 0, 'members' => 0, 'projects' => 1, 'articles' => 0, 'messages' => 0],
            ['label' => 'Nov', 'users' => 1, 'members' => 1, 'projects' => 1, 'articles' => 0, 'messages' => 1],
            ['label' => 'Des', 'users' => 1, 'members' => 1, 'projects' => 0, 'articles' => 0, 'messages' => 0],
        ],
        '3m' => [],
    ];

    if (empty($periodsData['3m'])) {
        $periodsData['3m'] = array_slice($periodsData['6m'], -3);
    }

    $memberCardStats = $activeMemberStats ?? [
        'total_members'    => (int) ($stats['total_members'] ?? 0),
        'active_members'   => 0,
        'inactive_members' => (int) ($stats['total_members'] ?? 0),
        'active_rate'      => 0,
    ];

    $totalMembersRing = (int) ($memberCardStats['total_members'] ?? 0);
    $activeMembersRing = (int) ($memberCardStats['active_members'] ?? 0);
    $inactiveMembersRing = (int) ($memberCardStats['inactive_members'] ?? max(0, $totalMembersRing - $activeMembersRing));
    $activeRateRing = (int) ($memberCardStats['active_rate'] ?? ($totalMembersRing > 0 ? round(($activeMembersRing / $totalMembersRing) * 100) : 0));

    $radius = 52;
    $circumference = 2 * pi() * $radius;
    $ringOffset = $circumference - ($circumference * ($activeRateRing / 100));
@endphp

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Grafik Laporan Berbasis Periode -->
    <div id="periodReportCard" class="dash-card-anim bg-[#151515] border border-white/10 p-6 space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-white/10 pb-4">
            <h2 class="text-sm font-semibold tracking-[0.18em] uppercase text-white">
                Grafik Laporan Periode
            </h2>

            <div class="flex items-center gap-2">
                <select id="reportMetricSelect"
                        class="bg-[#101010] border border-white/15 px-2.5 py-1 text-[11px] text-neutral-200 focus:outline-none focus:border-white/40 cursor-pointer">
                    <option value="total">Total Aktivitas</option>
                    <option value="projects">Karya Galeri</option>
                    <option value="articles">Artikel</option>
                    <option value="messages">Pesan Masuk</option>
                    <option value="members">Anggota</option>
                </select>

                <div class="inline-flex border border-white/15 bg-[#101010]">
                    <button type="button"
                            data-period-btn="3m"
                            class="period-range-btn px-2.5 py-1 text-[10px] tracking-[0.14em] uppercase text-neutral-400 hover:text-white cursor-pointer">
                        3 Bulan
                    </button>
                    <button type="button"
                            data-period-btn="6m"
                            class="period-range-btn px-2.5 py-1 text-[10px] tracking-[0.14em] uppercase bg-white text-neutral-950 font-semibold cursor-pointer">
                        6 Bulan
                    </button>
                </div>
            </div>
        </div>

        <div id="periodChartBars" class="grid grid-cols-6 gap-2.5 items-end h-44 pt-4 px-1"></div>

        <div class="flex items-center justify-between border-t border-white/10 pt-3 text-[11px] text-neutral-400">
            <span id="periodChartCaption">Periode 6 Bulan Terakhir</span>
            <span id="periodChartTotal" class="font-semibold text-white">0 data</span>
        </div>
    </div>

    <!-- Ring Chart Anggota Aktif -->
    <div class="dash-card-anim bg-[#151515] border border-white/10 p-6 space-y-5">
        <div class="flex items-center justify-between border-b border-white/10 pb-4">
            <h2 class="text-sm font-semibold tracking-[0.18em] uppercase text-white">
                Anggota Aktif
            </h2>
            <span class="text-xs text-neutral-400">{{ $activeRateRing }}% aktif</span>
        </div>

        <div class="flex flex-col sm:flex-row items-center justify-around gap-6 py-2">
            <div class="relative w-36 h-36 flex items-center justify-center">
                <svg class="w-36 h-36 -rotate-90" viewBox="0 0 128 128">
                    <circle cx="64" cy="64" r="{{ $radius }}"
                            fill="none"
                            stroke="rgba(255,255,255,0.12)"
                            stroke-width="10" />
                    <circle cx="64" cy="64" r="{{ $radius }}"
                            fill="none"
                            stroke="#34d399"
                            stroke-width="10"
                            stroke-linecap="round"
                            stroke-dasharray="{{ $circumference }}"
                            stroke-dashoffset="{{ $ringOffset }}" />
                </svg>
                <div class="absolute inset-0 flex flex-col items-center justify-center text-center">
                    <span class="text-2xl font-semibold text-white">{{ $activeMembersRing }}</span>
                    <span class="text-[10px] tracking-[0.14em] uppercase text-neutral-400">Anggota Aktif</span>
                </div>
            </div>

            <div class="w-full sm:w-auto space-y-3 text-xs">
                <div class="flex items-center justify-between gap-6">
                    <span class="flex items-center gap-2 text-neutral-300">
                        <span class="w-2.5 h-2.5 inline-block bg-emerald-400"></span>
                        Aktif
                    </span>
                    <span class="font-semibold text-white">{{ $activeMembersRing }}</span>
                </div>
                <div class="flex items-center justify-between gap-6">
                    <span class="flex items-center gap-2 text-neutral-300">
                        <span class="w-2.5 h-2.5 inline-block bg-amber-300/80"></span>
                        Belum Aktif
                    </span>
                    <span class="font-semibold text-white">{{ $inactiveMembersRing }}</span>
                </div>
                <div class="border-t border-white/10 pt-2.5 flex items-center justify-between gap-6 text-[11px] text-neutral-400">
                    <span>Total Anggota</span>
                    <span class="font-semibold text-white">{{ $totalMembersRing }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const periodDatasets = @json($periodsData);
    const barsContainer = document.getElementById('periodChartBars');
    const metricSelect = document.getElementById('reportMetricSelect');
    const captionEl = document.getElementById('periodChartCaption');
    const totalEl = document.getElementById('periodChartTotal');
    const rangeButtons = document.querySelectorAll('.period-range-btn');

    if (!barsContainer || !metricSelect) return;

    let activeRange = periodDatasets['6m'] && periodDatasets['6m'].length ? '6m' : '3m';
    let activeMetric = 'total';

    function getRowValue(row, metric) {
        if (metric === 'total') {
            return (Number(row.projects) || 0) + (Number(row.articles) || 0) + (Number(row.messages) || 0);
        }
        return Number(row[metric]) || 0;
    }

    function renderPeriodChart() {
        const rows = periodDatasets[activeRange] || [];
        const values = rows.map((r) => getRowValue(r, activeMetric));
        const maxVal = Math.max(1, ...values);
        const sumVal = values.reduce((acc, n) => acc + n, 0);

        barsContainer.className = `grid ${rows.length <= 3 ? 'grid-cols-3' : 'grid-cols-6'} gap-2.5 items-end h-44 pt-4 px-1`;
        barsContainer.innerHTML = rows.map((row, idx) => {
            const val = values[idx];
            const pct = val > 0 ? Math.max(12, Math.round((val / maxVal) * 100)) : 4;
            return `
                <div class="flex flex-col items-center justify-end h-full gap-2">
                    <span class="text-xs font-semibold text-white">${val}</span>
                    <div class="w-full max-w-[44px] bg-[#101010] border border-white/10 h-28 flex items-end overflow-hidden">
                        <div class="w-full ${val > 0 ? 'bg-white/85' : 'bg-white/20'} transition-all duration-300" style="height: ${pct}%;"></div>
                    </div>
                    <span class="text-[10px] tracking-[0.1em] uppercase text-neutral-400 truncate max-w-full">${row.label}</span>
                </div>
            `;
        }).join('');

        if (captionEl) {
            captionEl.textContent = activeRange === '3m' ? 'Periode 3 Bulan Terakhir' : 'Periode 6 Bulan Terakhir';
        }
        if (totalEl) {
            totalEl.textContent = `${sumVal} data`;
        }

        rangeButtons.forEach((btn) => {
            const isSelected = btn.getAttribute('data-period-btn') === activeRange;
            btn.classList.toggle('bg-white', isSelected);
            btn.classList.toggle('text-neutral-950', isSelected);
            btn.classList.toggle('font-semibold', isSelected);
            btn.classList.toggle('text-neutral-400', !isSelected);
        });
    }

    metricSelect.addEventListener('change', function () {
        activeMetric = this.value;
        renderPeriodChart();
    });

    rangeButtons.forEach((btn) => {
        btn.addEventListener('click', function () {
            activeRange = this.getAttribute('data-period-btn');
            renderPeriodChart();
        });
    });

    renderPeriodChart();
});
</script>