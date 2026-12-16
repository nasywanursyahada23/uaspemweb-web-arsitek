<style>
    .dash-field-anim {
        transition: border-color 200ms ease, transform 200ms ease, background-color 200ms ease;
    }

    .dash-field-anim:focus {
        transform: translateY(-1px);
    }

    .btn-press-anim {
        transition: transform 150ms cubic-bezier(0.22, 1, 0.36, 1), background-color 200ms ease, border-color 200ms ease, color 200ms ease, opacity 200ms ease;
    }

    .btn-press-anim:hover {
        transform: translateY(-1px);
    }

    .btn-press-anim:active,
    .btn-press-anim.is-clicked {
        transform: scale(0.97) translateY(0);
    }

    .dash-panel-anim {
        transition: opacity 220ms ease, transform 220ms cubic-bezier(0.22, 1, 0.36, 1);
    }
</style>

<div class="bg-[#151515] border border-white/10 hover:border-white/15 transition-colors duration-200 p-6 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 border-b border-white/10 pb-4">
        <h2 class="text-sm font-semibold tracking-[0.18em] uppercase text-white">
            Artikel Saya
        </h2>
        <span class="text-xs text-neutral-400">{{ $articles->count() }} artikel</span>
    </div>

    <form action="{{ route('dashboard.articles.store') }}" method="POST"
          class="bg-[#101010] border border-white/10 hover:border-white/15 transition-colors duration-200 p-4 space-y-3">
        @csrf
        <input type="text" name="title" placeholder="Judul artikel" required
               class="dash-field-anim w-full bg-[#151515] border border-white/15 px-3.5 py-2 text-xs text-white focus:outline-none focus:border-white/50">
        <textarea name="content" rows="3" placeholder="Tulis isi artikel di sini..." required
                  class="dash-field-anim w-full bg-[#151515] border border-white/15 px-3.5 py-2 text-xs text-white focus:outline-none focus:border-white/50"></textarea>
        <button type="submit"
                class="btn-press-anim border border-white/35 bg-white text-neutral-950 px-4 py-2 text-[11px] font-semibold tracking-[0.16em] uppercase hover:bg-neutral-200 cursor-pointer">
            + Publikasikan Artikel
        </button>
    </form>

    <div class="space-y-3">
        @forelse ($articles as $article)
            @php $editArticleId = 'edit-article-' . $article->id; @endphp
            <div class="bg-[#101010] border border-white/10 hover:border-white/20 transition-all duration-200 p-4 space-y-3">
                <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
                    <div class="space-y-1">
                        <h3 class="text-sm font-semibold text-white">{{ $article->title }}</h3>
                        <p class="text-xs text-neutral-300 whitespace-pre-line">{{ $article->content }}</p>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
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
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        @empty
            <p class="text-xs text-neutral-400">Belum ada artikel yang ditulis.</p>
        @endforelse
    </div>
</div>