<div class="bg-[#151515] border border-white/10 hover:border-white/15 transition-colors duration-200 p-6 space-y-4">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 border-b border-white/10 pb-4">
        <h2 class="text-sm font-semibold tracking-[0.18em] uppercase text-white">
            Pesan Masuk (Contact Us)
        </h2>
        <span class="text-xs text-neutral-400">{{ $messages->count() }} pesan</span>
    </div>

    <div class="space-y-3">
        @forelse ($messages as $msg)
            <div class="dash-card-anim bg-[#101010] border border-white/10 p-4 space-y-1">
                <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                    <span class="font-semibold text-white">
                        {{ $msg->first_name }} {{ $msg->last_name }} &bull; <span class="text-neutral-400 font-normal">{{ $msg->email }}</span>
                    </span>
                    <span class="text-[10px] tracking-[0.15em] uppercase px-2 py-0.5 border border-white/15 text-neutral-300">
                        {{ $msg->topic }}
                    </span>
                </div>
                <p class="text-xs text-neutral-300 pt-1">{{ $msg->message }}</p>
            </div>
        @empty
            <p class="text-xs text-neutral-400">Belum ada pesan masuk</p>
        @endforelse
    </div>
</div>