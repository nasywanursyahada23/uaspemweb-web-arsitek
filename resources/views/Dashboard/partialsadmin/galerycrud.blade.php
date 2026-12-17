@php
    $galleryItems = collect($projects ?? []);

    $groupedByUploader = $galleryItems->groupBy(function ($project) {
        $uploader = $project->user ?? $project->uploader ?? $project->member ?? null;

        if ($uploader && !empty($uploader->id)) {
            return 'user-' . $uploader->id;
        }

        $fallbackName = trim((string) (
            $uploader->name
            ?? $project->uploader_name
            ?? $project->author_name
            ?? 'Admin Atelier Lumière'
        ));

        return 'label-' . md5(strtolower($fallbackName));
    });
@endphp

<div class="bg-[#151515] border border-white/10 hover:border-white/15 transition-colors duration-200 p-6 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 border-b border-white/10 pb-4">
        <h2 class="text-sm font-semibold tracking-[0.18em] uppercase text-white">
            Kelola Karya Galeri
        </h2>
        <span id="adminGalleryCountLabel" class="text-xs text-neutral-400">{{ $galleryItems->count() }} karya</span>
    </div>

    <form action="{{ route('dashboard.gallery.store') }}"
          method="POST"
          enctype="multipart/form-data"
          class="grid grid-cols-1 md:grid-cols-4 gap-4 bg-[#101010] border border-white/10 hover:border-white/15 transition-colors duration-200 p-4">
        @csrf
        <input type="text" name="title" placeholder="Judul karya" required
               class="dash-field-anim bg-[#151515] border border-white/15 px-3.5 py-2 text-xs text-white focus:outline-none focus:border-white/50">
        <input type="text" name="category" placeholder="Kategori (mis. Studio, Urban)" required
               class="dash-field-anim bg-[#151515] border border-white/15 px-3.5 py-2 text-xs text-white focus:outline-none focus:border-white/50">
        <input type="file" name="image" accept="image/jpeg,image/png,image/webp" required
               class="dash-file-input bg-[#151515] border border-white/15 px-3 py-2 text-xs text-neutral-300 focus:outline-none focus:border-white/50">
        <button type="submit"
                class="btn-press-anim border border-white/35 bg-white text-neutral-950 px-4 py-2 text-[11px] font-semibold tracking-[0.16em] uppercase hover:bg-neutral-200 cursor-pointer">
            + Tambah Karya
        </button>
        <div class="md:col-span-4">
            <textarea name="description" rows="2" placeholder="Deskripsi singkat karya (opsional)"
                      class="dash-field-anim w-full bg-[#151515] border border-white/15 px-3.5 py-2 text-xs text-white focus:outline-none focus:border-white/50"></textarea>
        </div>
    </form>

    {{-- Bar Filter Galeri --}}
    <div class="bg-[#101010] border border-white/10 p-3.5 flex flex-col sm:flex-row gap-3 items-stretch sm:items-center">
        <input id="adminGallerySearchInput"
               type="text"
               placeholder="Cari judul, kategori, member, atau NPM..."
               oninput="applyAdminGalleryFilters()"
               class="dash-field-anim flex-1 bg-[#151515] border border-white/15 px-3 py-1.5 text-xs text-white placeholder:text-neutral-500 focus:outline-none focus:border-white/50">

        <select id="adminGalleryRoleFilter"
                onchange="applyAdminGalleryFilters()"
                class="dash-field-anim sm:w-52 bg-[#151515] border border-white/15 px-3 py-1.5 text-xs text-white focus:outline-none focus:border-white/50">
            <option value="all">Semua Role Pengunggah</option>
            <option value="member">Member</option>
            <option value="admin">Admin</option>
        </select>

        <button type="button"
                onclick="resetAdminGalleryFilters()"
                title="Kembalikan pencarian dan filter role ke awal"
                class="btn-press-anim shrink-0 border border-white/15 text-neutral-300 hover:text-white hover:border-white/35 px-3 py-1.5 text-[10px] tracking-[0.14em] uppercase cursor-pointer">
            Reset
        </button>
    </div>

    <div id="adminGalleryGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse ($galleryItems as $project)
            @php
                $editProjectId = 'admin-edit-project-' . $project->id;
                $uploader = $project->user ?? $project->uploader ?? $project->member ?? null;
                $uploaderName = $uploader->name
                    ?? $project->uploader_name
                    ?? $project->author_name
                    ?? 'Admin Atelier Lumière';
                $uploaderNpm = $uploader->npm ?? $project->uploader_npm ?? null;
                $uploaderRole = strtolower((string) ($uploader->role ?? ($uploader ? 'member' : 'admin')));
                $uploaderRoleNormalized = $uploaderRole === 'admin' ? 'admin' : 'member';
                $uploaderInitial = strtoupper(mb_substr(trim((string) $uploaderName), 0, 1) ?: 'A');

                $uploaderPhotoUrl = null;
                $rawUploaderPhoto = $uploader->photo ?? $uploader->avatar ?? $uploader->profile_photo_path ?? null;
                if (!empty($rawUploaderPhoto)) {
                    $cleanUploader = ltrim(str_replace('\\', '/', (string) $rawUploaderPhoto), '/');
                    if (\Illuminate\Support\Str::startsWith($cleanUploader, ['http://', 'https://'])) {
                        $uploaderPhotoUrl = $cleanUploader;
                    } elseif (file_exists(public_path($cleanUploader))) {
                        $uploaderPhotoUrl = asset($cleanUploader);
                    } elseif (file_exists(public_path('img/' . $cleanUploader))) {
                        $uploaderPhotoUrl = asset('img/' . $cleanUploader);
                    } elseif (file_exists(public_path('image/' . $cleanUploader))) {
                        $uploaderPhotoUrl = asset('image/' . $cleanUploader);
                    } elseif (file_exists(public_path('images/' . $cleanUploader))) {
                        $uploaderPhotoUrl = asset('images/' . $cleanUploader);
                    } elseif (file_exists(public_path('storage/' . $cleanUploader))) {
                        $uploaderPhotoUrl = asset('storage/' . $cleanUploader);
                    }
                }

                $projectImageUrl = null;
                if (!empty($project->image)) {
                    $cleanFile = ltrim(str_replace('\\', '/', (string) $project->image), '/');
                    if (\Illuminate\Support\Str::startsWith($cleanFile, ['http://', 'https://'])) {
                        $projectImageUrl = $cleanFile;
                    } elseif (file_exists(public_path($cleanFile))) {
                        $projectImageUrl = asset($cleanFile);
                    } elseif (file_exists(public_path('img/' . $cleanFile))) {
                        $projectImageUrl = asset('img/' . $cleanFile);
                    } elseif (file_exists(public_path('image/' . $cleanFile))) {
                        $projectImageUrl = asset('image/' . $cleanFile);
                    } elseif (file_exists(public_path('images/' . $cleanFile))) {
                        $projectImageUrl = asset('images/' . $cleanFile);
                    } elseif (file_exists(public_path('storage/' . $cleanFile))) {
                        $projectImageUrl = asset('storage/' . $cleanFile);
                    }
                }

                $searchBlob = strtolower(trim(implode(' ', array_filter([
                    $project->title ?? '',
                    $project->category ?? '',
                    $project->description ?? '',
                    $uploaderName,
                    $uploaderNpm ?? '',
                    $uploaderRoleNormalized,
                ]))));
            @endphp
            <div data-gallery-card="1"
                 data-edit-panel="{{ $editProjectId }}"
                 data-gallery-search="{{ $searchBlob }}"
                 data-gallery-role="{{ $uploaderRoleNormalized }}"
                 class="dash-card-anim bg-[#101010] border border-white/10 p-4 flex flex-col justify-between gap-4">
                <div class="space-y-3">
                    @if (!empty($projectImageUrl))
                        <div class="overflow-hidden border border-white/10 bg-[#151515]">
                            <img src="{{ $projectImageUrl }}"
                                 alt="{{ $project->title }}"
                                 decoding="async"
                                 class="dash-thumb-anim h-40 w-full object-cover">
                        </div>
                    @endif
                    <div>
                        <span class="text-[10px] tracking-[0.16em] uppercase text-neutral-400">{{ $project->category }}</span>
                        <h3 class="text-sm font-semibold text-white mt-0.5">{{ $project->title }}</h3>
                        @if (!empty($project->description))
                            <p class="text-xs text-neutral-400 mt-1 line-clamp-2">{{ $project->description }}</p>
                        @endif
                    </div>

                    {{-- Info Pengunggah / Member --}}
                    <div class="flex items-center justify-between gap-2 border-t border-white/10 pt-2.5 text-[11px]">
                        <div class="flex items-center gap-2 min-w-0">
                            @if (!empty($uploaderPhotoUrl))
                                <img src="{{ $uploaderPhotoUrl }}"
                                     alt="{{ $uploaderName }}"
                                     decoding="async"
                                     class="h-6 w-6 shrink-0 rounded-full object-cover border border-white/15">
                            @else
                                <span class="h-6 w-6 shrink-0 rounded-full bg-[#151515] border border-white/15 flex items-center justify-center text-[10px] font-semibold text-neutral-200">
                                    {{ $uploaderInitial }}
                                </span>
                            @endif
                            <div class="truncate">
                                <span class="text-neutral-500">Upload:</span>
                                <span class="font-medium text-neutral-200">{{ $uploaderName }}</span>
                                @if (!empty($uploaderNpm))
                                    <span class="text-neutral-400">({{ $uploaderNpm }})</span>
                                @endif
                            </div>
                        </div>
                        <span class="shrink-0 px-2 py-0.5 border border-white/15 text-[9px] tracking-[0.14em] uppercase {{ $uploaderRoleNormalized === 'admin' ? 'text-white' : 'text-neutral-300' }}">
                            {{ $uploaderRoleNormalized === 'admin' ? 'Admin' : 'Member' }}
                        </span>
                    </div>

                    <form id="{{ $editProjectId }}"
                          action="{{ route('dashboard.gallery.update', $project) }}"
                          method="POST"
                          enctype="multipart/form-data"
                          class="dash-panel-anim hidden space-y-2.5 border-t border-white/10 pt-3">
                        @csrf
                        @method('PUT')
                        <div>
                            <label class="block text-[10px] tracking-[0.14em] uppercase text-neutral-400 mb-1">Judul Karya</label>
                            <input type="text" name="title" value="{{ $project->title }}" required
                                   class="dash-field-anim w-full bg-[#151515] border border-white/15 px-3 py-1.5 text-xs text-white focus:outline-none focus:border-white/50">
                        </div>
                        <div>
                            <label class="block text-[10px] tracking-[0.14em] uppercase text-neutral-400 mb-1">Kategori</label>
                            <input type="text" name="category" value="{{ $project->category }}" required
                                   class="dash-field-anim w-full bg-[#151515] border border-white/15 px-3 py-1.5 text-xs text-white focus:outline-none focus:border-white/50">
                        </div>
                        <div>
                            <label class="block text-[10px] tracking-[0.14em] uppercase text-neutral-400 mb-1">Deskripsi</label>
                            <textarea name="description" rows="2" placeholder="Deskripsi karya"
                                      class="dash-field-anim w-full bg-[#151515] border border-white/15 px-3 py-1.5 text-xs text-white focus:outline-none focus:border-white/50">{{ $project->description }}</textarea>
                        </div>
                        <div>
                            <label class="block text-[10px] tracking-[0.14em] uppercase text-neutral-400 mb-1">Ganti Gambar (Opsional)</label>
                            <input type="file" name="image" accept="image/jpeg,image/png,image/webp"
                                   class="dash-file-input w-full bg-[#151515] border border-white/15 px-3 py-1.5 text-[11px] text-neutral-300 focus:outline-none focus:border-white/50">
                        </div>
                        <div class="flex items-center justify-end gap-2 pt-1">
                            <button type="button"
                                    onclick="toggleEditPanel('{{ $editProjectId }}', false)"
                                    class="btn-press-anim border border-white/15 text-neutral-300 hover:text-white px-2.5 py-1 text-[10px] tracking-[0.14em] uppercase cursor-pointer">
                                Batal
                            </button>
                            <button type="submit"
                                    class="btn-press-anim bg-white text-neutral-950 hover:bg-neutral-200 px-3 py-1 text-[10px] font-semibold tracking-[0.14em] uppercase cursor-pointer">
                                Simpan
                            </button>
                        </div>
                    </form>
                </div>

                <div class="flex items-center justify-end gap-2 border-t border-white/10 pt-3">
                    <button type="button"
                            onclick="toggleEditPanel('{{ $editProjectId }}')"
                            class="btn-press-anim border border-white/25 text-neutral-200 hover:bg-white hover:text-neutral-950 px-3 py-1.5 text-[10px] tracking-[0.15em] uppercase cursor-pointer">
                        Edit
                    </button>
                    <form action="{{ route('dashboard.gallery.destroy', $project) }}" method="POST"
                          onsubmit="return confirm('Hapus karya ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="btn-press-anim border border-rose-400/40 text-rose-300 hover:bg-rose-950/50 px-3 py-1.5 text-[10px] tracking-[0.15em] uppercase cursor-pointer">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <p class="text-xs text-neutral-400 col-span-full">Belum ada karya galeri yang diunggah</p>
        @endforelse

        <p id="adminGalleryNoMatch" class="hidden text-xs text-neutral-400 col-span-full py-4">
            Tidak ada karya galeri yang sesuai dengan filter
        </p>
    </div>

    {{-- Pengelompokan Karya per Akun / Member --}}
    @if ($galleryItems->isNotEmpty())
        <div class="border-t border-white/10 pt-6 space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <div>
                    <h3 class="text-xs font-semibold tracking-[0.18em] uppercase text-white">
                        Rekap Upload 
                    </h3>
                    <p class="text-[11px] text-neutral-400 mt-0.5">
                        Daftar karya yang diunggah oleh masing-masing akun member maupun admin
                    </p>
                </div>
                <span class="text-xs text-neutral-400">{{ $groupedByUploader->count() }} akun pengunggah</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach ($groupedByUploader as $memberProjects)
                    @php
                        $firstProj = $memberProjects->first();
                        $acc = $firstProj->user ?? $firstProj->uploader ?? $firstProj->member ?? null;
                        $accName = $acc->name
                            ?? $firstProj->uploader_name
                            ?? $firstProj->author_name
                            ?? 'Admin Atelier Lumière';
                        $accNpm = $acc->npm ?? $firstProj->uploader_npm ?? null;
                        $accRole = strtolower((string) ($acc->role ?? ($acc ? 'member' : 'admin')));
                        $accRoleNormalized = $accRole === 'admin' ? 'admin' : 'member';
                        $accInitial = strtoupper(mb_substr(trim((string) $accName), 0, 1) ?: 'A');

                        $accPhotoUrl = null;
                        $rawAccPhoto = $acc->photo ?? $acc->avatar ?? $acc->profile_photo_path ?? null;
                        if (!empty($rawAccPhoto)) {
                            $cleanAcc = ltrim(str_replace('\\', '/', (string) $rawAccPhoto), '/');
                            if (\Illuminate\Support\Str::startsWith($cleanAcc, ['http://', 'https://'])) {
                                $accPhotoUrl = $cleanAcc;
                            } elseif (file_exists(public_path($cleanAcc))) {
                                $accPhotoUrl = asset($cleanAcc);
                            } elseif (file_exists(public_path('img/' . $cleanAcc))) {
                                $accPhotoUrl = asset('img/' . $cleanAcc);
                            } elseif (file_exists(public_path('image/' . $cleanAcc))) {
                                $accPhotoUrl = asset('image/' . $cleanAcc);
                            } elseif (file_exists(public_path('images/' . $cleanAcc))) {
                                $accPhotoUrl = asset('images/' . $cleanAcc);
                            } elseif (file_exists(public_path('storage/' . $cleanAcc))) {
                                $accPhotoUrl = asset('storage/' . $cleanAcc);
                            }
                        }
                    @endphp
                    <div data-uploader-summary-card="1"
                         data-uploader-role="{{ $accRoleNormalized }}"
                         class="dash-card-anim bg-[#101010] border border-white/10 p-4 space-y-3">
                        <div class="flex items-center justify-between gap-2 border-b border-white/10 pb-3">
                            <div class="flex items-center gap-2.5 min-w-0">
                                @if (!empty($accPhotoUrl))
                                    <img src="{{ $accPhotoUrl }}"
                                         alt="{{ $accName }}"
                                         decoding="async"
                                         class="h-8 w-8 shrink-0 rounded-full object-cover border border-white/15">
                                @else
                                    <span class="h-8 w-8 shrink-0 rounded-full bg-[#151515] border border-white/15 flex items-center justify-center text-[10px] font-semibold text-neutral-200">
                                        {{ $accInitial }}
                                    </span>
                                @endif
                                <div class="min-w-0">
                                    <p class="text-xs font-semibold text-white truncate">{{ $accName }}</p>
                                    <p class="text-[10px] text-neutral-400 truncate">
                                        {{ $accNpm ? 'NPM: ' . $accNpm : strtoupper($accRoleNormalized) }}
                                    </p>
                                </div>
                            </div>
                            <span class="shrink-0 px-2 py-0.5 border border-white/15 text-[10px] text-neutral-300">
                                {{ $memberProjects->count() }} karya
                            </span>
                        </div>

                        <ul class="space-y-1.5 text-xs">
                            @foreach ($memberProjects as $item)
                                <li class="flex items-center justify-between gap-2 bg-[#151515] border border-white/10 px-2.5 py-1.5">
                                    <span class="text-neutral-200 truncate">{{ $item->title }}</span>
                                    <span class="shrink-0 text-[9px] tracking-[0.14em] uppercase text-neutral-400">
                                        {{ $item->category }}
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>

<script>
function applyAdminGalleryFilters() {
    const searchEl = document.getElementById('adminGallerySearchInput');
    const roleEl = document.getElementById('adminGalleryRoleFilter');
    const countLabel = document.getElementById('adminGalleryCountLabel');
    const noMatchEl = document.getElementById('adminGalleryNoMatch');

    const q = (searchEl ? searchEl.value : '').trim().toLowerCase();
    const role = roleEl ? roleEl.value : 'all';

    const cards = document.querySelectorAll('#adminGalleryGrid [data-gallery-card="1"]');
    let visibleCards = 0;

    cards.forEach((card) => {
        const searchBlob = (card.getAttribute('data-gallery-search') || '').toLowerCase();
        const cardRole = card.getAttribute('data-gallery-role') || 'member';

        const matchSearch = q === '' || searchBlob.includes(q);
        const matchRole = role === 'all' || cardRole === role;

        const isMatch = matchSearch && matchRole;
        card.classList.toggle('hidden', !isMatch);

        const panelId = card.getAttribute('data-edit-panel');
        const panel = panelId ? document.getElementById(panelId) : null;
        if (panel && !isMatch) {
            panel.classList.add('hidden');
        }

        if (isMatch) visibleCards++;
    });

    const summaryCards = document.querySelectorAll('[data-uploader-summary-card="1"]');
    summaryCards.forEach((sc) => {
        const scRole = sc.getAttribute('data-uploader-role') || 'member';
        const matchRole = role === 'all' || scRole === role;

        let showSummary = matchRole;
        if (showSummary && q !== '') {
            const hasMatchingItem = Array.from(sc.querySelectorAll('li')).some((li) =>
                (li.textContent || '').toLowerCase().includes(q)
            );
            const hasMatchingHeader = (sc.textContent || '').toLowerCase().includes(q);
            showSummary = hasMatchingItem || hasMatchingHeader;
        }

        sc.classList.toggle('hidden', !showSummary);
    });

    if (countLabel) {
        countLabel.textContent = `${visibleCards} karya`;
    }

    if (noMatchEl && cards.length > 0) {
        noMatchEl.classList.toggle('hidden', visibleCards > 0);
    }
}

function resetAdminGalleryFilters() {
    const searchEl = document.getElementById('adminGallerySearchInput');
    const roleEl = document.getElementById('adminGalleryRoleFilter');

    if (searchEl) searchEl.value = '';
    if (roleEl) roleEl.value = 'all';

    applyAdminGalleryFilters();
}
</script>