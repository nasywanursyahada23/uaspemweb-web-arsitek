@php
    $sortedUsers = collect($users ?? [])->sortBy(function ($u) {
        return ($u->role === 'admin' ? 0 : 1);
    })->values();
@endphp

<div class="bg-[#151515] border border-white/10 hover:border-white/15 transition-colors duration-200 p-6 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 border-b border-white/10 pb-4">
        <h2 class="text-sm font-semibold tracking-[0.18em] uppercase text-white">
            Daftar Anggota
        </h2>
        <div class="flex flex-wrap items-center gap-3">
            <input id="adminUserSearchInput"
                   type="text"
                   placeholder="Cari NPM..."
                   oninput="filterAdminUsersByNpm(this.value)"
                   class="dash-field-anim bg-[#101010] border border-white/15 px-3 py-1.5 text-xs text-white placeholder:text-neutral-500 focus:outline-none focus:border-white/50 w-48 sm:w-56">
            <span class="text-xs text-neutral-400">{{ $sortedUsers->count() }} akun</span>
        </div>
    </div>

    {{-- Form Tambah Akun --}}
    <form action="{{ route('admin.users.store') }}" method="POST"
          class="bg-[#101010] border border-white/10 hover:border-white/15 transition-colors duration-200 p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
        @csrf
        <input type="text" name="name" placeholder="Nama lengkap" required
               class="dash-field-anim bg-[#151515] border border-white/15 px-3 py-2 text-xs text-white focus:outline-none focus:border-white/50">
        <input type="text" name="npm" placeholder="NPM" required
               class="dash-field-anim bg-[#151515] border border-white/15 px-3 py-2 text-xs text-white focus:outline-none focus:border-white/50">
        <input type="email" name="email" placeholder="Email (xxx@xxx.xxx)" required
               class="dash-field-anim bg-[#151515] border border-white/15 px-3 py-2 text-xs text-white focus:outline-none focus:border-white/50">
        <input type="text" name="phone" placeholder="Nomor telepon" required
               class="dash-field-anim bg-[#151515] border border-white/15 px-3 py-2 text-xs text-white focus:outline-none focus:border-white/50">
        <input type="text" name="address" placeholder="Alamat" required
               class="dash-field-anim bg-[#151515] border border-white/15 px-3 py-2 text-xs text-white focus:outline-none focus:border-white/50">
        <div class="grid grid-cols-2 gap-2">
            <input type="password" name="password" placeholder="Password (min 6)" required
                   class="dash-field-anim bg-[#151515] border border-white/15 px-3 py-2 text-xs text-white focus:outline-none focus:border-white/50">
            <select name="role"
                    class="dash-field-anim bg-[#151515] border border-white/15 px-3 py-2 text-xs text-white focus:outline-none focus:border-white/50">
                <option value="member">Member</option>
                <option value="admin">Admin</option>
            </select>
        </div>
        <div class="sm:col-span-2 lg:col-span-3 pt-1">
            <button type="submit"
                    class="btn-press-anim w-full border border-white/35 bg-white text-neutral-950 px-4 py-2 text-[11px] font-semibold tracking-[0.16em] uppercase hover:bg-neutral-200 cursor-pointer">
                 Tambah Akun
            </button>
        </div>
    </form>

    {{-- Tabel Akun --}}
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="border-b border-white/10 text-[10px] tracking-[0.16em] uppercase text-neutral-400">
                    <th class="py-2.5 pr-3 w-12">No</th>
                    <th class="py-2.5 pr-4">Foto</th>
                    <th class="py-2.5 pr-4">Nama</th>
                    <th class="py-2.5 pr-4">NPM</th>
                    <th class="py-2.5 pr-4">Email</th>
                    <th class="py-2.5 pr-4">Telepon</th>
                    <th class="py-2.5 pr-4">Role</th>
                    <th class="py-2.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody id="adminUsersTableBody" class="divide-y divide-white/10 text-neutral-200">
                @forelse ($sortedUsers as $itemUser)
                    @php
                        $editUserId = 'edit-user-' . $itemUser->id;
                        $initial = strtoupper(mb_substr(trim((string) $itemUser->name), 0, 1) ?: 'U');
                    @endphp
                    <tr data-user-row="1"
                        data-edit-panel="{{ $editUserId }}"
                        data-user-npm="{{ strtolower((string) ($itemUser->npm ?? '')) }}"
                        class="hover:bg-white/[0.02] transition-colors">
                        <td class="py-2.5 pr-3 text-neutral-400 font-medium">{{ $loop->iteration }}</td>
                        <td class="py-2.5 pr-4">
                            @if (!empty($itemUser->photo))
                                <img src="{{ asset($itemUser->photo) }}"
                                     alt="{{ $itemUser->name }}"
                                     class="h-8 w-8 rounded-full object-cover border border-white/15">
                            @else
                                <div class="h-8 w-8 rounded-full bg-[#101010] border border-white/15 flex items-center justify-center text-[10px] font-semibold text-neutral-300">
                                    {{ $initial }}
                                </div>
                            @endif
                        </td>
                        <td class="py-2.5 pr-4 font-medium text-white">{{ $itemUser->name }}</td>
                        <td class="py-2.5 pr-4">{{ $itemUser->npm ?? '-' }}</td>
                        <td class="py-2.5 pr-4">{{ $itemUser->email }}</td>
                        <td class="py-2.5 pr-4">{{ $itemUser->phone ?? '-' }}</td>
                        <td class="py-2.5 pr-4 uppercase text-[10px] tracking-[0.15em]">
                            <span class="px-2 py-0.5 border border-white/20 {{ $itemUser->role === 'admin' ? 'text-white' : 'text-neutral-300' }}">
                                {{ $itemUser->role }}
                            </span>
                        </td>
                        <td class="py-2.5 text-right">
                            <div class="inline-flex items-center gap-2">
                                <button type="button"
                                        onclick="toggleEditPanel('{{ $editUserId }}')"
                                        class="btn-press-anim border border-white/25 text-neutral-200 hover:bg-white hover:text-neutral-950 px-2.5 py-1 text-[10px] tracking-[0.14em] uppercase cursor-pointer">
                                    Edit
                                </button>
                                @if ((int) $itemUser->id !== (int) (auth()->id() ?? 0))
                                    <form action="{{ route('admin.users.destroy', $itemUser) }}" method="POST"
                                          onsubmit="return confirm('Hapus akun {{ $itemUser->name }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="btn-press-anim border border-rose-400/40 text-rose-300 hover:bg-rose-950/50 px-2.5 py-1 text-[10px] tracking-[0.14em] uppercase cursor-pointer">
                                            Hapus
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    <tr id="{{ $editUserId }}" class="dash-panel-anim hidden bg-[#101010]">
                        <td colspan="8" class="p-4">
                            <form action="{{ route('admin.users.update', $itemUser) }}" method="POST"
                                  class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                                @csrf
                                @method('PUT')
                                <input type="text" name="name" value="{{ $itemUser->name }}" required
                                       class="dash-field-anim bg-[#151515] border border-white/15 px-3 py-1.5 text-xs text-white focus:outline-none focus:border-white/50">
                                <input type="text" name="npm" value="{{ $itemUser->npm }}" required
                                       class="dash-field-anim bg-[#151515] border border-white/15 px-3 py-1.5 text-xs text-white focus:outline-none focus:border-white/50">
                                <input type="email" name="email" value="{{ $itemUser->email }}" required
                                       class="dash-field-anim bg-[#151515] border border-white/15 px-3 py-1.5 text-xs text-white focus:outline-none focus:border-white/50">
                                <select name="role"
                                        class="dash-field-anim bg-[#151515] border border-white/15 px-3 py-1.5 text-xs text-white focus:outline-none focus:border-white/50">
                                    <option value="member" @selected($itemUser->role === 'member')>member</option>
                                    <option value="admin" @selected($itemUser->role === 'admin')>admin</option>
                                </select>
                                <input type="text" name="phone" value="{{ $itemUser->phone }}" required
                                       class="dash-field-anim bg-[#151515] border border-white/15 px-3 py-1.5 text-xs text-white focus:outline-none focus:border-white/50">
                                <input type="text" name="address" value="{{ $itemUser->address }}" required
                                       class="dash-field-anim bg-[#151515] border border-white/15 px-3 py-1.5 text-xs text-white focus:outline-none focus:border-white/50">
                                <input type="password" name="password" placeholder="Password baru (opsional)"
                                       class="dash-field-anim bg-[#151515] border border-white/15 px-3 py-1.5 text-xs text-white focus:outline-none focus:border-white/50">
                                <div class="flex items-center justify-end gap-2">
                                    <button type="button"
                                            onclick="toggleEditPanel('{{ $editUserId }}', false)"
                                            class="btn-press-anim border border-white/15 text-neutral-300 hover:text-white px-2.5 py-1 text-[10px] tracking-[0.14em] uppercase cursor-pointer">
                                        Batal
                                    </button>
                                    <button type="submit"
                                            class="btn-press-anim bg-white text-neutral-950 hover:bg-neutral-200 px-3 py-1 text-[10px] font-semibold tracking-[0.14em] uppercase cursor-pointer">
                                        Simpan
                                    </button>
                                </div>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="py-4 text-neutral-400">Belum ada data akun</td>
                    </tr>
                @endforelse
                <tr id="adminUserNoMatchRow" class="hidden">
                    <td colspan="8" class="py-4 text-neutral-400">Tidak ada NPM akun yang cocok</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<script>
function filterAdminUsersByNpm(keyword) {
    const q = (keyword || '').trim().toLowerCase();
    const tbody = document.getElementById('adminUsersTableBody');
    if (!tbody) return;

    const rows = tbody.querySelectorAll('tr[data-user-row="1"]');
    let visibleCount = 0;

    rows.forEach((row) => {
        const npm = (row.getAttribute('data-user-npm') || '').toLowerCase();
        const isMatch = q === '' || npm.includes(q);
        row.classList.toggle('hidden', !isMatch);

        const panelId = row.getAttribute('data-edit-panel');
        const panel = panelId ? document.getElementById(panelId) : null;
        if (panel && !isMatch) {
            panel.classList.add('hidden');
        }

        if (isMatch) visibleCount++;
    });

    const noMatchRow = document.getElementById('adminUserNoMatchRow');
    if (noMatchRow && rows.length > 0) {
        noMatchRow.classList.toggle('hidden', visibleCount > 0);
    }
}
</script>