<style>
    .dash-field-anim {
        transition: border-color 200ms ease, transform 200ms ease, background-color 200ms ease;
    }

    .dash-field-anim:focus {
        transform: translateY(-1px);
    }

    .dash-file-input {
        transition: border-color 200ms ease, transform 200ms ease;
    }

    .dash-file-input:focus {
        transform: translateY(-1px);
    }

    .dash-file-input::file-selector-button,
    .dash-file-input::-webkit-file-upload-button {
        background-color: #ffffff;
        color: #0a0a0a;
        border: 0;
        margin-right: 0.75rem;
        padding: 0.3rem 0.65rem;
        font-size: 10px;
        font-weight: 600;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        cursor: pointer;
        transition: transform 150ms cubic-bezier(0.22, 1, 0.36, 1), background-color 160ms ease;
    }

    .dash-file-input:hover::file-selector-button,
    .dash-file-input:hover::-webkit-file-upload-button {
        background-color: #e5e5e5;
        transform: translateY(-1px);
    }

    .dash-file-input:active::file-selector-button,
    .dash-file-input:active::-webkit-file-upload-button {
        transform: scale(0.96);
    }

    .dash-card-anim {
        transition: border-color 220ms ease, transform 220ms cubic-bezier(0.22, 1, 0.36, 1);
    }

    .dash-card-anim:hover {
        border-color: rgba(255, 255, 255, 0.22);
        transform: translateY(-2px);
    }

    .dash-thumb-anim {
        transition: transform 400ms cubic-bezier(0.22, 1, 0.36, 1);
    }

    .dash-card-anim:hover .dash-thumb-anim {
        transform: scale(1.03);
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
            Karya Galeri Saya
        </h2>
        <span class="text-xs text-neutral-400">{{ $projects->count() }} karya</span>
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

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse ($projects as $project)
            @php $editProjectId = 'edit-project-' . $project->id; @endphp
            <div class="dash-card-anim bg-[#101010] border border-white/10 p-4 flex flex-col justify-between gap-4">
                <div class="space-y-3">
                    @if (!empty($project->image))
                        <div class="overflow-hidden border border-white/10">
                            <img src="{{ asset($project->image) }}"
                                 alt="{{ $project->title }}"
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
            <p class="text-xs text-neutral-400 col-span-full">Belum ada karya galeri yang diunggah.</p>
        @endforelse
    </div>
</div>