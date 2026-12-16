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
</style>

<div class="lg:col-span-2 bg-[#151515] border border-white/10 hover:border-white/15 transition-colors duration-200 p-6">
    <h2 class="text-sm font-semibold tracking-[0.18em] uppercase text-white mb-4">
        Edit Profil Anggota
    </h2>

    <form action="{{ route('dashboard.profile.update') }}"
          method="POST"
          enctype="multipart/form-data"
          class="space-y-4">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-[10px] tracking-[0.18em] uppercase text-neutral-400 mb-1.5">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}"
                       class="dash-field-anim w-full bg-[#101010] border border-white/15 px-3.5 py-2 text-sm text-white focus:outline-none focus:border-white/50">
            </div>
            <div>
                <label class="block text-[10px] tracking-[0.18em] uppercase text-neutral-400 mb-1.5">NPM</label>
                <input type="text" name="npm" value="{{ old('npm', $user->npm) }}"
                       class="dash-field-anim w-full bg-[#101010] border border-white/15 px-3.5 py-2 text-sm text-white focus:outline-none focus:border-white/50">
            </div>
        </div>

        <div>
            <label class="block text-[10px] tracking-[0.18em] uppercase text-neutral-400 mb-1.5">Alamat</label>
            <input type="text" name="address" value="{{ old('address', $user->address) }}"
                   class="dash-field-anim w-full bg-[#101010] border border-white/15 px-3.5 py-2 text-sm text-white focus:outline-none focus:border-white/50">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-[10px] tracking-[0.18em] uppercase text-neutral-400 mb-1.5">Telepon</label>
                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                       class="dash-field-anim w-full bg-[#101010] border border-white/15 px-3.5 py-2 text-sm text-white focus:outline-none focus:border-white/50">
            </div>
            <div>
                <label class="block text-[10px] tracking-[0.18em] uppercase text-neutral-400 mb-1.5">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}"
                       class="dash-field-anim w-full bg-[#101010] border border-white/15 px-3.5 py-2 text-sm text-white focus:outline-none focus:border-white/50">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-[10px] tracking-[0.18em] uppercase text-neutral-400 mb-1.5">Password Baru (Opsional)</label>
                <input type="password" name="password"
                       class="dash-field-anim w-full bg-[#101010] border border-white/15 px-3.5 py-2 text-sm text-white focus:outline-none focus:border-white/50">
            </div>
            <div>
                <label class="block text-[10px] tracking-[0.18em] uppercase text-neutral-400 mb-1.5">Konfirmasi Password Baru</label>
                <input type="password" name="password_confirmation"
                       class="dash-field-anim w-full bg-[#101010] border border-white/15 px-3.5 py-2 text-sm text-white focus:outline-none focus:border-white/50">
            </div>
        </div>

        <div>
            <label class="block text-[10px] tracking-[0.18em] uppercase text-neutral-400 mb-1.5">Ganti Foto Profil (Opsional)</label>
            <input type="file" name="photo" accept="image/jpeg,image/png,image/webp"
                   class="dash-file-input w-full bg-[#101010] border border-white/15 px-3.5 py-2 text-xs text-neutral-300 focus:outline-none focus:border-white/50">
        </div>

        <div class="pt-1">
            <button type="submit"
                    class="btn-press-anim border border-white/35 bg-white text-neutral-950 px-5 py-2.5 text-[11px] font-semibold tracking-[0.18em] uppercase hover:bg-neutral-200 cursor-pointer">
                Simpan Profil
            </button>
        </div>
    </form>
</div>