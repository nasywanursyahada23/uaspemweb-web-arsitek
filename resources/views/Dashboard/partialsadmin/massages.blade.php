@php
    $repliedCount = collect($messages ?? [])->filter(fn ($m) => !empty(trim((string) ($m->admin_reply ?? ''))))->count();
    $successMessage = session('dashboard_success');
    $repliedMessageId = session('replied_message_id');
@endphp

@if (!empty($successMessage))
    <div id="contactReplySuccessPopup"
         role="status"
         class="fixed bottom-5 right-5 z-50 max-w-sm bg-[#151515] border border-emerald-400/50 text-white px-4 py-3 shadow-2xl flex items-start justify-between gap-3">
        <div class="space-y-0.5">
            <p class="text-[10px] font-semibold tracking-[0.16em] uppercase text-emerald-300">
                Berhasil
            </p>
            <p class="text-xs text-neutral-200">
                {{ $successMessage }}
            </p>
        </div>
        <button type="button"
                onclick="document.getElementById('contactReplySuccessPopup')?.remove()"
                aria-label="Tutup notifikasi"
                class="text-xs text-neutral-400 hover:text-white cursor-pointer leading-none">
            &times;
        </button>
    </div>
@endif

<div id="adminContactModule" class="bg-[#151515] border border-white/10 hover:border-white/15 transition-colors duration-200 p-6 space-y-4">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 border-b border-white/10 pb-4">
        <h2 class="text-sm font-semibold tracking-[0.18em] uppercase text-white">
            Contact Us
        </h2>
        <div class="flex items-center gap-3 text-xs text-neutral-400">
            <span>{{ $repliedCount }} terbalas</span>
            <span>&bull;</span>
            <span>{{ $messages->count() }} pesan</span>
        </div>
    </div>

    <div class="space-y-3">
        @forelse ($messages as $msg)
            @php
                $replyPanelId = 'admin-reply-msg-' . ($msg->id ?? $loop->index);
                $senderName = trim(($msg->first_name ?? '') . ' ' . ($msg->last_name ?? '')) ?: 'Pengirim';
                $hasReply = !empty(trim((string) ($msg->admin_reply ?? '')));
                $isJustReplied = !empty($repliedMessageId) && (int) $repliedMessageId === (int) ($msg->id ?? 0);
            @endphp
            <div id="contact-msg-card-{{ $msg->id ?? $loop->index }}"
                 class="dash-card-anim bg-[#101010] border {{ $isJustReplied ? 'border-emerald-400/40' : 'border-white/10' }} p-4 space-y-3">
                <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                    <span class="font-semibold text-white">
                        {{ $senderName }} &bull; <span class="text-neutral-400 font-normal">{{ $msg->email }}</span>
                    </span>
                    <div class="flex items-center gap-2">
                        @if ($hasReply)
                            <span class="text-[10px] tracking-[0.15em] uppercase px-2 py-0.5 border border-emerald-400/35 bg-emerald-500/10 text-emerald-300">
                                Terbalas
                            </span>
                        @else
                            <span class="text-[10px] tracking-[0.15em] uppercase px-2 py-0.5 border border-amber-400/30 text-amber-300/90">
                                Menunggu Balasan
                            </span>
                        @endif
                        <span class="text-[10px] tracking-[0.15em] uppercase px-2 py-0.5 border border-white/15 text-neutral-300">
                            {{ $msg->topic }}
                        </span>
                    </div>
                </div>

                <div class="space-y-1">
                    <span class="block text-[10px] tracking-[0.14em] uppercase text-neutral-500">
                        Pesan Masuk
                    </span>
                    <p class="text-xs text-neutral-300 whitespace-pre-line">{{ $msg->message }}</p>
                </div>

                @if ($hasReply)
                    <div class="bg-[#151515] border border-white/15 border-l-2 border-l-emerald-400/70 p-3.5 space-y-1.5">
                        <div class="flex flex-wrap items-center justify-between gap-2 text-[10px] tracking-[0.14em] uppercase text-neutral-400">
                            <span class="font-semibold text-emerald-300">Balasan Admin</span>
                            @if (!empty($msg->replied_at))
                                <span>{{ \Illuminate\Support\Carbon::parse($msg->replied_at)->format('d M Y H:i') }}</span>
                            @endif
                        </div>
                        <p class="text-xs text-white whitespace-pre-line">{{ $msg->admin_reply }}</p>
                    </div>
                @endif

                <div class="flex items-center justify-end gap-2 border-t border-white/10 pt-2.5">
                    <button type="button"
                            onclick="toggleEditPanel('{{ $replyPanelId }}')"
                            class="btn-press-anim border border-white/25 text-neutral-200 hover:bg-white hover:text-neutral-950 px-3 py-1 text-[10px] tracking-[0.15em] uppercase cursor-pointer">
                        {{ $hasReply ? 'Edit Balasan' : 'Balas Pesan' }}
                    </button>

                    @if ($hasReply)
                        <form action="{{ route('dashboard.messages.reply.destroy', $msg) }}"
                              method="POST"
                              onsubmit="return confirm('Hapus balasan untuk pesan ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="btn-press-anim border border-rose-400/40 text-rose-300 hover:bg-rose-950/50 px-3 py-1 text-[10px] tracking-[0.15em] uppercase cursor-pointer">
                                Hapus Balasan
                            </button>
                        </form>
                    @endif
                </div>

                <form id="{{ $replyPanelId }}"
                      action="{{ route('dashboard.messages.reply', $msg) }}"
                      method="POST"
                      class="dash-panel-anim hidden space-y-2.5 border-t border-white/10 pt-3">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-[10px] tracking-[0.14em] uppercase text-neutral-400 mb-1">
                            {{ $hasReply ? 'Edit Balasan untuk ' : 'Balasan untuk ' }}{{ $senderName }}
                        </label>
                        <textarea name="admin_reply"
                                  rows="3"
                                  placeholder="Tulis balasan untuk pesan ini..."
                                  required
                                  class="dash-field-anim w-full bg-[#151515] border border-white/15 px-3 py-1.5 text-xs text-white focus:outline-none focus:border-white/50">{{ old('admin_reply', $msg->admin_reply ?? '') }}</textarea>
                        @error('admin_reply')
                            <p class="mt-1 text-[11px] text-rose-300">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="flex items-center justify-end gap-2">
                        <button type="button"
                                onclick="toggleEditPanel('{{ $replyPanelId }}', false)"
                                class="btn-press-anim border border-white/15 text-neutral-300 hover:text-white px-2.5 py-1 text-[10px] tracking-[0.14em] uppercase cursor-pointer">
                            Batal
                        </button>
                        <button type="submit"
                                class="btn-press-anim bg-white text-neutral-950 hover:bg-neutral-200 px-3 py-1 text-[10px] font-semibold tracking-[0.14em] uppercase cursor-pointer">
                            {{ $hasReply ? 'Update Balasan' : 'Simpan Balasan' }}
                        </button>
                    </div>
                </form>
            </div>
        @empty
            <p class="text-xs text-neutral-400">Belum ada pesan masuk</p>
        @endforelse
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const stayInContact = @json(
        !empty($successMessage) ||
        session('active_admin_section') === 'messages' ||
        !empty($repliedMessageId) ||
        $errors->any()
    ) || window.location.hash === '#adminContactModule';

    const moduleEl = document.getElementById('adminContactModule');
    const repliedId = @json($repliedMessageId);

    if (stayInContact && moduleEl) {
        if (typeof window.setActiveAdminTab === 'function') {
            window.setActiveAdminTab('messages');
        } else if (typeof window.switchAdminSection === 'function') {
            window.switchAdminSection('messages');
        }

        const contactTrigger = document.querySelector(
            '[data-admin-nav="messages"], [data-admin-tab="messages"], [data-section="messages"], [data-tab="messages"], [href="#adminContactModule"]'
        );
        if (contactTrigger) {
            contactTrigger.click();
        }

        const sectionEl = moduleEl.closest('[data-admin-section], [data-section], .admin-section');
        if (sectionEl) {
            document.querySelectorAll('[data-admin-section], [data-section], .admin-section').forEach((sec) => {
                sec.classList.toggle('hidden', sec !== sectionEl);
            });
        }

        const focusTarget = repliedId
            ? (document.getElementById(`contact-msg-card-${repliedId}`) || moduleEl)
            : moduleEl;

        setTimeout(() => {
            focusTarget.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }, 90);
    }

    const popupEl = document.getElementById('contactReplySuccessPopup');
    if (popupEl) {
        setTimeout(() => {
            popupEl.remove();
        }, 4000);
    }
});
</script>