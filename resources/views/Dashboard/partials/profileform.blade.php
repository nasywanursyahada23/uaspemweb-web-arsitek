<div class="lg:col-span-2 bg-[#151515] border border-white/10 p-6">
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
                       class="w-full bg-[#101010] border border-white/15 px-3.5 py-2 text-sm text-white focus:outline-none focus:border-white/50">
            </div>
            <div>
                <label class="block text-[10px] tracking-[0.18em] uppercase text-neutral-400 mb-1.5">NPM</label>
                <input type="text" name="npm" value="{{ old('npm', $user->npm) }}"
                       class="w-full bg-[#101010] border border-white/15 px-3.5 py-2 text-sm text-white focus:outline-none focus:border-white/50">
            </div>
        </div>

        <div>
            <label class="block text-[10px] tracking-[0.18em] uppercase text-neutral-400 mb-1.5">Alamat</label>
            <input type="text" name="address" value="{{ old('address', $user->address) }}"
                   class="w-full bg-[#101010] border border-white/15 px-3.5 py-2 text-sm text-white focus:outline-none focus:border-white/50">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-[10px] tracking-[0.18em] uppercase text-neutral-400 mb-1.5">Telepon</label>
                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                       class="w-full bg-[#101010] border border-white/15 px-3.5 py-2 text-sm text-white focus:outline-none focus:border-white/50">
            </div>
            <div>
                <label class="block text-[10px] tracking-[0.18em] uppercase text-neutral-400 mb-1.5">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}"
                       class="w-full bg-[#101010] border border-white/15 px-3.5 py-2 text-sm text-white focus:outline-none focus:border-white/50">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-[10px] tracking-[0.18em] uppercase text-neutral-400 mb-1.5">Password Baru (Opsional)</label>
                <input type="password" name="password"
                       class="w-full bg-[#101010] border border-white/15 px-3.5 py-2 text-sm text-white focus:outline-none focus:border-white/50">
            </div>
            <div>
                <label class="block text-[10px] tracking-[0.18em] uppercase text-neutral-400 mb-1.5">Konfirmasi Password Baru</label>
                <input type="password" name="password_confirmation"
                       class="w-full bg-[#101010] border border-white/15 px-3.5 py-2 text-sm text-white focus:outline-none focus:border-white/50">
            </div>
        </div>

        <div>
            <label class="block text-[10px] tracking-[0.18em] uppercase text-neutral-400 mb-1.5">Ganti Foto Profil (Opsional)</label>
            <input type="file" name="photo" accept="image/jpeg,image/png,image/webp"
                   class="w-full bg-[#101010] border border-white/15 px-3.5 py-2 text-xs text-neutral-300">
        </div>

        <div class="pt-1">
            <button type="submit"
                    class="border border-white/35 bg-white text-neutral-950 px-5 py-2.5 text-[11px] font-semibold tracking-[0.18em] uppercase hover:bg-neutral-200 transition cursor-pointer">
                Simpan Profil
            </button>
        </div>
    </form>
</div>