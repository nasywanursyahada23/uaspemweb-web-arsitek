@php
    $articleItems = collect($articles ?? []);
    $allUsers = collect($users ?? []);
    $usersById = $allUsers->keyBy('id');

    $resolveArticleAuthor = function ($article) use ($usersById) {
        $author = $article->user ?? $article->author ?? $article->uploader ?? $article->member ?? null;

        if (!$author && !empty($article->user_id) && $usersById->has($article->user_id)) {
            $author = $usersById->get($article->user_id);
        }

        return $author;
    };

    $resolvePhotoUrl = function ($rawPhoto) {
        if (empty($rawPhoto)) {
            return null;
        }
        $clean = ltrim(str_replace('\\', '/', (string) $rawPhoto), '/');
        if (\Illuminate\Support\Str::startsWith($clean, ['http://', 'https://'])) {
            return $clean;
        }
        foreach ([$clean, 'img/' . $clean, 'image/' . $clean, 'images/' . $clean, 'storage/' . $clean] as $candidate) {
            if (file_exists(public_path($candidate))) {
                return asset($candidate);
            }
        }
        return null;
    };

    $groupedArticleAuthors = $articleItems->groupBy(function ($article) use ($resolveArticleAuthor) {
        $author = $resolveArticleAuthor($article);

        if ($author && !empty($author->id)) {
            return 'user-' . $author->id;
        }

        if (!empty($article->user_id)) {
            return 'user-id-' . $article->user_id;
        }

        $fallbackName = trim((string) (
            $author->name
            ?? $article->author_name
            ?? $article->uploader_name
            ?? 'Admin Atelier Lumière'
        ));

        return 'label-' . md5(strtolower($fallbackName));
    });
@endphp

<style>
    @keyframes articleStaggerUp {
        0% {
            opacity: 0;
            transform: translateY(18px);
        }
        100% {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .article-stagger-item {
        opacity: 0;
        transform: translateY(18px);
    }

    .article-stagger-item.is-article-visible {
        animation: articleStaggerUp 350ms cubic-bezier(0.25, 0.8, 0.25, 1) forwards;
    }
</style>

<div id="adminArticlesModule" class="bg-[#151515] border border-white/10 hover:border-white/15 transition-colors duration-200 p-6 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 border-b border-white/10 pb-4">
        <h2 class="text-sm font-semibold tracking-[0.18em] uppercase text-white">
            Kelola Artikel
        </h2>
        <span id="adminArticleCountLabel" class="text-xs text-neutral-400">{{ $articleItems->count() }} artikel</span>
    </div>

    {{-- Form Tambah Artikel --}}
    <form action="{{ route('dashboard.articles.store') }}" method="POST"
          class="bg-[#101010] border border-white/10 hover:border-white/15 transition-colors duration-200 p-4 space-y-3">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
            <input type="text" name="title" placeholder="Judul artikel" required
                   class="dash-field-anim md:col-span-2 bg-[#151515] border border-white/15 px-3.5 py-2 text-xs text-white focus:outline-none focus:border-white/50">

            <select id="adminArticleMainUserSelect"
                    name="user_id"
                    class="dash-field-anim bg-[#151515] border border-white/15 px-3.5 py-2 text-xs text-white focus:outline-none focus:border-white/50">
                <option value="">Akun Pengunggah (Default: Akun Login)</option>
                @foreach ($allUsers as $u)
                    <option value="{{ $u->id }}">
                        {{ $u->name }}{{ !empty($u->npm) ? ' (' . $u->npm . ')' : '' }} — {{ strtoupper($u->role ?? 'member') }}
                    </option>
                @endforeach
            </select>
        </div>

        <textarea name="content" rows="3" placeholder="Tulis isi artikel di sini..." required
                  class="dash-field-anim w-full bg-[#151515] border border-white/15 px-3.5 py-2 text-xs text-white focus:outline-none focus:border-white/50"></textarea>

        <button type="submit"
                class="btn-press-anim w-full border border-white/35 bg-white text-neutral-950 px-4 py-2.5 text-[11px] font-semibold tracking-[0.16em] uppercase hover:bg-neutral-200 cursor-pointer">
            + Tambah Artikel
        </button>
    </form>

    {{-- Bar Filter Artikel --}}
    <div class="bg-[#101010] border border-white/10 p-3.5 flex flex-col sm:flex-row gap-3 items-stretch sm:items-center">
        <input id="adminArticleSearchInput"
               type="text"
               placeholder="Cari judul, isi artikel, upload by, atau NPM..."
               oninput="applyAdminArticleFilters()"
               class="dash-field-anim flex-1 bg-[#151515] border border-white/15 px-3 py-1.5 text-xs text-white placeholder:text-neutral-500 focus:outline-none focus:border-white/50">

        <select id="adminArticleRoleFilter"
                onchange="applyAdminArticleFilters()"
                class="dash-field-anim sm:w-52 bg-[#151515] border border-white/15 px-3 py-1.5 text-xs text-white focus:outline-none focus:border-white/50">
            <option value="all">Semua Role Pengunggah</option>
            <option value="member">Member</option>
            <option value="admin">Admin</option>
        </select>

        <button type="button"
                onclick="resetAdminArticleFilters()"
                title="Kembalikan pencarian dan filter role ke awal"
                class="btn-press-anim shrink-0 border border-white/15 text-neutral-300 hover:text-white hover:border-white/35 px-3 py-1.5 text-[10px] tracking-[0.14em] uppercase cursor-pointer">
            Reset
        </button>
    </div>

    <div id="adminArticleGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse ($articleItems as $article)
            @php
                $editArticleId = 'admin-edit-article-' . $article->id;
                $author = $resolveArticleAuthor($article);
                $authorName = $author->name
                    ?? $article->author_name
                    ?? $article->uploader_name
                    ?? (!empty($article->user_id) ? 'User #' . $article->user_id : 'Admin Atelier Lumière');
                $authorNpm = $author->npm ?? $article->author_npm ?? null;
                $authorRole = strtolower((string) ($author->role ?? ($author || !empty($article->user_id) ? 'member' : 'admin')));
                $authorRoleNormalized = $authorRole === 'admin' ? 'admin' : 'member';
                $authorInitial = strtoupper(mb_substr(trim((string) $authorName), 0, 1) ?: 'A');
                $authorPhotoUrl = $resolvePhotoUrl($author->photo ?? $author->avatar ?? $author->profile_photo_path ?? null);

                $articleCategory = $article->category ?? 'Artikel';
                $searchBlob = strtolower(trim(implode(' ', array_filter([
                    $article->title ?? '',
                    $article->content ?? '',
                    $articleCategory,
                    $authorName,
                    $authorNpm ?? '',
                    $authorRoleNormalized,
                ]))));
                $cardDelayMs = min($loop->index * 75, 450);
            @endphp
            <div data-article-card="1"
                 data-edit-panel="{{ $editArticleId }}"
                 data-article-search="{{ $searchBlob }}"
                 data-article-role="{{ $authorRoleNormalized }}"
                 style="animation-delay: {{ $cardDelayMs }}ms;"
                 class="article-stagger-item dash-card-anim bg-[#101010] border border-white/10 p-4 flex flex-col justify-between gap-4">
                <div class="space-y-3">
                    <div>
                        <span class="text-[10px] tracking-[0.16em] uppercase text-neutral-400">{{ $articleCategory }}</span>
                        <h3 class="text-sm font-semibold text-white mt-0.5">{{ $article->title }}</h3>
                        <p class="text-xs text-neutral-400 mt-1.5 whitespace-pre-line line-clamp-4">{{ $article->content }}</p>
                    </div>

                    {{-- Upload by --}}
                    <div class="flex items-center justify-between gap-2 border-t border-white/10 pt-2.5 text-[11px]">
                        <div class="flex items-center gap-2 min-w-0">
                            @if (!empty($authorPhotoUrl))
                                <img src="{{ $authorPhotoUrl }}"
                                     alt="{{ $authorName }}"
                                     decoding="async"
                                     class="h-6 w-6 shrink-0 rounded-full object-cover border border-white/15">
                            @else
                                <span class="h-6 w-6 shrink-0 rounded-full bg-[#151515] border border-white/15 flex items-center justify-center text-[10px] font-semibold text-neutral-200">
                                    {{ $authorInitial }}
                                </span>
                            @endif
                            <div class="truncate">
                                <span class="text-neutral-500">Upload by:</span>
                                <span class="font-medium text-neutral-200">{{ $authorName }}</span>
                                @if (!empty($authorNpm))
                                    <span class="text-neutral-400">({{ $authorNpm }})</span>
                                @endif
                            </div>
                        </div>
                        <span class="shrink-0 px-2 py-0.5 border border-white/15 text-[9px] tracking-[0.14em] uppercase {{ $authorRoleNormalized === 'admin' ? 'text-white' : 'text-neutral-300' }}">
                            {{ $authorRoleNormalized === 'admin' ? 'Admin' : 'Member' }}
                        </span>
                    </div>

                    <form id="{{ $editArticleId }}"
                          action="{{ route('dashboard.articles.update', $article) }}"
                          method="POST"
                          class="dash-panel-anim hidden space-y-2.5 border-t border-white/10 pt-3">
                        @csrf
                        @method('PUT')
                        <div>
                            <label class="block text-[10px] tracking-[0.14em] uppercase text-neutral-400 mb-1">Judul Artikel</label>
                            <input type="text" name="title" value="{{ $article->title }}" required
                                   class="dash-field-anim w-full bg-[#151515] border border-white/15 px-3 py-1.5 text-xs text-white focus:outline-none focus:border-white/50">
                        </div>
                        <div>
                            <label class="block text-[10px] tracking-[0.14em] uppercase text-neutral-400 mb-1">Isi Artikel</label>
                            <textarea name="content" rows="3" required
                                      class="dash-field-anim w-full bg-[#151515] border border-white/15 px-3 py-1.5 text-xs text-white focus:outline-none focus:border-white/50">{{ $article->content }}</textarea>
                        </div>
                        <div class="flex items-center justify-end gap-2 pt-1">
                            <button type="button"
                                    onclick="toggleEditPanel('{{ $editArticleId }}', false)"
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
                            onclick="toggleEditPanel('{{ $editArticleId }}')"
                            class="btn-press-anim border border-white/25 text-neutral-200 hover:bg-white hover:text-neutral-950 px-3 py-1.5 text-[10px] tracking-[0.15em] uppercase cursor-pointer">
                        Edit
                    </button>
                    <form action="{{ route('dashboard.articles.destroy', $article) }}" method="POST"
                          onsubmit="return confirm('Hapus artikel ini?');">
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
            <p class="text-xs text-neutral-400 col-span-full">Belum ada artikel yang ditulis</p>
        @endforelse

        <p id="adminArticleNoMatch" class="hidden text-xs text-neutral-400 col-span-full py-4">
            Tidak ada artikel yang sesuai dengan filter
        </p>
    </div>

    {{-- Pengelompokan Artikel per Akun + Tambah Artikel ke Akun --}}
    @if ($articleItems->isNotEmpty() || $allUsers->isNotEmpty())
        <div class="border-t border-white/10 pt-6 space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <div>
                    <h3 class="text-xs font-semibold tracking-[0.18em] uppercase text-white">
                        Rekap Artikel per Akun
                    </h3>
                    <p class="text-[11px] text-neutral-400 mt-0.5">
                        Daftar artikel yang diunggah oleh masing-masing akun dan tambah artikel langsung ke akun terkait
                    </p>
                </div>
                <span class="text-xs text-neutral-400">{{ $groupedArticleAuthors->count() }} akun pengunggah</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach ($groupedArticleAuthors as $groupKey => $authorArticles)
                    @php
                        $firstArt = $authorArticles->first();
                        $acc = $resolveArticleAuthor($firstArt);
                        $accId = $acc->id ?? ($firstArt->user_id ?? null);
                        $accName = $acc->name
                            ?? $firstArt->author_name
                            ?? $firstArt->uploader_name
                            ?? (!empty($firstArt->user_id) ? 'User #' . $firstArt->user_id : 'Admin Atelier Lumière');
                        $accNpm = $acc->npm ?? $firstArt->author_npm ?? null;
                        $accRole = strtolower((string) ($acc->role ?? ($acc || !empty($firstArt->user_id) ? 'member' : 'admin')));
                        $accRoleNormalized = $accRole === 'admin' ? 'admin' : 'member';
                        $accInitial = strtoupper(mb_substr(trim((string) $accName), 0, 1) ?: 'A');
                        $accPhotoUrl = $resolvePhotoUrl($acc->photo ?? $acc->avatar ?? $acc->profile_photo_path ?? null);
                        $quickFormId = 'quick-add-article-' . md5($groupKey);
                        $summaryDelayMs = min($loop->index * 75, 450);
                    @endphp
                    <div data-article-summary-card="1"
                         data-article-summary-role="{{ $accRoleNormalized }}"
                         style="animation-delay: {{ $summaryDelayMs }}ms;"
                         class="article-stagger-item dash-card-anim bg-[#101010] border border-white/10 p-4 flex flex-col justify-between gap-3">
                        <div class="space-y-3">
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
                                    {{ $authorArticles->count() }} artikel
                                </span>
                            </div>

                            <ul class="space-y-1.5 text-xs">
                                @foreach ($authorArticles as $item)
                                    <li class="flex items-center justify-between gap-2 bg-[#151515] border border-white/10 px-2.5 py-1.5">
                                        <span class="text-neutral-200 truncate">{{ $item->title }}</span>
                                        <span class="shrink-0 text-[9px] tracking-[0.14em] uppercase text-neutral-400">
                                            {{ $item->category ?? 'Artikel' }}
                                        </span>
                                    </li>
                                @endforeach
                            </ul>

                            @if (!empty($accId))
                                <form id="{{ $quickFormId }}"
                                      action="{{ route('dashboard.articles.store') }}"
                                      method="POST"
                                      class="dash-panel-anim hidden space-y-2 border-t border-white/10 pt-3">
                                    @csrf
                                    <input type="hidden" name="user_id" value="{{ $accId }}">
                                    <p class="text-[10px] tracking-[0.14em] uppercase text-neutral-400">
                                        Tambah Artikel untuk {{ $accName }}
                                    </p>
                                    <input type="text" name="title" placeholder="Judul artikel" required
                                           class="dash-field-anim w-full bg-[#151515] border border-white/15 px-2.5 py-1.5 text-xs text-white focus:outline-none focus:border-white/50">
                                    <textarea name="content" rows="2" placeholder="Isi artikel..." required
                                              class="dash-field-anim w-full bg-[#151515] border border-white/15 px-2.5 py-1.5 text-xs text-white focus:outline-none focus:border-white/50"></textarea>
                                    <div class="flex items-center justify-end gap-2">
                                        <button type="button"
                                                onclick="toggleEditPanel('{{ $quickFormId }}', false)"
                                                class="btn-press-anim border border-white/15 text-neutral-300 hover:text-white px-2.5 py-1 text-[10px] tracking-[0.14em] uppercase cursor-pointer">
                                            Batal
                                        </button>
                                        <button type="submit"
                                                class="btn-press-anim bg-white text-neutral-950 hover:bg-neutral-200 px-3 py-1 text-[10px] font-semibold tracking-[0.14em] uppercase cursor-pointer">
                                            + Tambah Artikel
                                        </button>
                                    </div>
                                </form>
                            @endif
                        </div>

                        @if (!empty($accId))
                            <div class="border-t border-white/10 pt-2.5">
                                <button type="button"
                                        onclick="toggleEditPanel('{{ $quickFormId }}')"
                                        class="btn-press-anim w-full border border-white/20 text-neutral-200 hover:bg-white hover:text-neutral-950 px-3 py-1.5 text-[10px] tracking-[0.14em] uppercase cursor-pointer">
                                    + Tambah Artikel ke Akun Ini
                                </button>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>

<script>
function replayArticleStaggerAnimation() {
    const moduleEl = document.getElementById('adminArticlesModule');
    if (!moduleEl) return;

    const sectionEl = moduleEl.closest('[data-admin-section]');
    if (sectionEl && sectionEl.classList.contains('hidden')) return;

    const items = moduleEl.querySelectorAll('.article-stagger-item');
    items.forEach((el) => {
        el.classList.remove('is-article-visible');
    });

    void moduleEl.offsetWidth;

    items.forEach((el) => {
        if (!el.classList.contains('hidden')) {
            el.classList.add('is-article-visible');
        }
    });
}

document.addEventListener('DOMContentLoaded', function () {
    const moduleEl = document.getElementById('adminArticlesModule');
    const sectionEl = moduleEl ? moduleEl.closest('[data-admin-section]') : null;

    if (!sectionEl || !sectionEl.classList.contains('hidden')) {
        replayArticleStaggerAnimation();
    }

    if (sectionEl && 'MutationObserver' in window) {
        const observer = new MutationObserver(() => {
            if (!sectionEl.classList.contains('hidden')) {
                replayArticleStaggerAnimation();
            }
        });
        observer.observe(sectionEl, { attributes: true, attributeFilter: ['class'] });
    }
});

function applyAdminArticleFilters() {
    const searchEl = document.getElementById('adminArticleSearchInput');
    const roleEl = document.getElementById('adminArticleRoleFilter');
    const countLabel = document.getElementById('adminArticleCountLabel');
    const noMatchEl = document.getElementById('adminArticleNoMatch');

    const q = (searchEl ? searchEl.value : '').trim().toLowerCase();
    const role = roleEl ? roleEl.value : 'all';

    const cards = document.querySelectorAll('#adminArticleGrid [data-article-card="1"]');
    let visibleCards = 0;

    cards.forEach((card) => {
        const searchBlob = (card.getAttribute('data-article-search') || '').toLowerCase();
        const cardRole = card.getAttribute('data-article-role') || 'member';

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

    const summaryCards = document.querySelectorAll('[data-article-summary-card="1"]');
    summaryCards.forEach((sc) => {
        const scRole = sc.getAttribute('data-article-summary-role') || 'member';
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
        countLabel.textContent = `${visibleCards} artikel`;
    }

    if (noMatchEl && cards.length > 0) {
        noMatchEl.classList.toggle('hidden', visibleCards > 0);
    }
}

function resetAdminArticleFilters() {
    const searchEl = document.getElementById('adminArticleSearchInput');
    const roleEl = document.getElementById('adminArticleRoleFilter');

    if (searchEl) searchEl.value = '';
    if (roleEl) roleEl.value = 'all';

    applyAdminArticleFilters();
}
</script>