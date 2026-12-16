<div class="contact-reveal opacity-0 translate-y-4 transition-all duration-700 ease-out bg-[#151515] border border-white/15 p-6 sm:p-7"
     style="transition-delay: 320ms;">
    <div class="mb-6">
        <p class="text-[10px] tracking-[0.22em] uppercase text-neutral-400">
            Kirim Pesan
        </p>
        <h2 class="mt-1 text-2xl font-semibold tracking-tight uppercase text-white">
            Inquire
        </h2>
    </div>

    @if (session('contact_success'))
        <div class="mb-5 border border-white/25 bg-white/5 px-4 py-3 text-xs text-white leading-relaxed">
            {{ session('contact_success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-5 border border-red-400/40 bg-red-950/30 px-4 py-3 text-xs text-red-200 space-y-1">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('contact.submit') }}" method="POST" class="space-y-4" id="contactUsForm">
        @csrf

        <div>
            <label for="contactTopic" class="block text-[10px] tracking-[0.18em] uppercase text-neutral-400 mb-2">
                Topik Pesan
            </label>
            <select id="contactTopic"
                    name="topic"
                    required
                    class="w-full bg-[#101010] border border-white/15 px-3.5 py-2.5 text-xs sm:text-sm text-white focus:outline-none focus:border-white/50 transition duration-200">
                <option value="Kritik & Saran" {{ old('topic', 'Kritik & Saran') === 'Kritik & Saran' ? 'selected' : '' }}>
                    Kritik &amp; Saran
                </option>
                <option value="Pertanyaan Umum" {{ old('topic') === 'Pertanyaan Umum' ? 'selected' : '' }}>
                    Pertanyaan Umum
                </option>
                <option value="Kolaborasi & Karya" {{ old('topic') === 'Kolaborasi & Karya' ? 'selected' : '' }}>
                    Kolaborasi &amp; Karya
                </option>
            </select>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="firstName" class="sr-only">Nama Depan</label>
                <input id="firstName"
                       type="text"
                       name="first_name"
                       value="{{ old('first_name') }}"
                       placeholder="First Name"
                       required
                       class="w-full bg-[#101010] border border-white/15 px-3.5 py-2.5 text-xs sm:text-sm text-white placeholder:text-neutral-500 focus:outline-none focus:border-white/50 transition duration-200">
            </div>

            <div>
                <label for="lastName" class="sr-only">Nama Belakang</label>
                <input id="lastName"
                       type="text"
                       name="last_name"
                       value="{{ old('last_name') }}"
                       placeholder="Last Name"
                       class="w-full bg-[#101010] border border-white/15 px-3.5 py-2.5 text-xs sm:text-sm text-white placeholder:text-neutral-500 focus:outline-none focus:border-white/50 transition duration-200">
            </div>
        </div>

        <div>
            <label for="contactEmail" class="sr-only">Alamat Email</label>
            <input id="contactEmail"
                   type="email"
                   name="email"
                   value="{{ old('email') }}"
                   placeholder="Email Address"
                   required
                   class="w-full bg-[#101010] border border-white/15 px-3.5 py-2.5 text-xs sm:text-sm text-white placeholder:text-neutral-500 focus:outline-none focus:border-white/50 transition duration-200">
        </div>

        <div>
            <label for="contactPhone" class="sr-only">Nomor Telepon</label>
            <input id="contactPhone"
                   type="text"
                   name="phone"
                   value="{{ old('phone') }}"
                   placeholder="Phone Number (Opsional)"
                   class="w-full bg-[#101010] border border-white/15 px-3.5 py-2.5 text-xs sm:text-sm text-white placeholder:text-neutral-500 focus:outline-none focus:border-white/50 transition duration-200">
        </div>

        <div>
            <label for="contactMessage" class="sr-only">Pesan atau Kritik dan Saran</label>
            <textarea id="contactMessage"
                      name="message"
                      rows="5"
                      placeholder="Tuliskan kritik, saran, atau pertanyaan Anda..."
                      required
                      class="w-full bg-[#101010] border border-white/15 px-3.5 py-2.5 text-xs sm:text-sm text-white placeholder:text-neutral-500 focus:outline-none focus:border-white/50 transition duration-200 resize-y">{{ old('message') }}</textarea>
        </div>

        <div class="pt-1">
            <button type="submit"
                    class="group relative overflow-hidden inline-flex items-center gap-2.5 border border-white/40 bg-[#101010] px-5 py-2.5 text-[11px] tracking-[0.2em] uppercase text-white hover:bg-white hover:text-neutral-950 hover:border-white hover:-translate-y-0.5 active:translate-y-0 transition-all duration-300 ease-out cursor-pointer">
                <span class="pointer-events-none absolute inset-0 -translate-x-full bg-gradient-to-r from-transparent via-white/10 to-transparent transition-transform duration-700 ease-out group-hover:translate-x-full"></span>
                <span class="relative z-10">Submit</span>
                <i class="bi bi-arrow-right relative z-10 text-xs transition-transform duration-300 ease-out group-hover:translate-x-1.5" aria-hidden="true"></i>
            </button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const topicSelect = document.getElementById('contactTopic');
    const messageInput = document.getElementById('contactMessage');

    const placeholders = {
        'Kritik & Saran': 'Tuliskan kritik, masukan, atau saran Anda untuk ATELIER LUMIÈRE...',
        'Pertanyaan Umum': 'Tuliskan pertanyaan Anda seputar studio, jadwal, atau informasi himpunan...',
        'Kolaborasi & Karya': 'Ceritakan rencana kolaborasi, pameran, atau publikasi karya Anda...'
    };

    function syncPlaceholder() {
        if (!topicSelect || !messageInput) return;
        messageInput.placeholder = placeholders[topicSelect.value] || 'Let us know how we can help...';
    }

    if (topicSelect) {
        syncPlaceholder();
        topicSelect.addEventListener('change', syncPlaceholder);
    }

    const items = document.querySelectorAll('.contact-reveal');
    if (!items.length) return;

    requestAnimationFrame(() => {
        items.forEach((el) => {
            el.classList.remove('opacity-0', 'translate-y-4');
            el.classList.add('opacity-100', 'translate-y-0');
        });
    });
});
</script>