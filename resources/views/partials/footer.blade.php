<footer id="site-footer"
        class="border-t border-white/10 bg-[#0d0d0d] text-neutral-400 text-[11px] tracking-[0.16em] uppercase translate-y-2 opacity-0 transition-all duration-700 ease-out">
    <div class="max-w-6xl mx-auto px-6 py-6 flex flex-col sm:flex-row items-center justify-between gap-4">
        <span class="text-center sm:text-left leading-relaxed">
            &copy; {{ date('Y') }} ATELIER LUMIÈRE<br>
            ALL RIGHTS RESERVED.
        </span>

        <div class="flex items-center gap-4">
             <a href="{{ route('home') }}" class="group/f inline-flex items-center gap-1 hover:text-white transition-colors duration-300">
                <span>Home</span>
            </a>
            <span class="text-white/25" aria-hidden="true">|</span>
            <a href="{{ route('profil') }}" class="group/f inline-flex items-center gap-1 hover:text-white transition-colors duration-300">
                <span>Profile</span>
            </a>
            <span class="text-white/25" aria-hidden="true">|</span>
            <a href="{{ route('galery') }}" class="group/f inline-flex items-center gap-1 hover:text-white transition-colors duration-300">
                <span>Galery</span>
            </a>
            <span class="text-white/25" aria-hidden="true">|</span>
            <a href="{{ route('contact') }}" class="group/f inline-flex items-center gap-1 hover:text-white transition-colors duration-300">
                <span>Contact Us</span>
            </a>
        </div>

        <a href="mailto:nasywanursyahada@gmail.com"
           class="group/mail inline-flex items-center gap-1.5 text-neutral-200 hover:text-white transition-colors duration-300 lowercase tracking-normal text-xs">
            <i class="bi bi-envelope text-neutral-400 group-hover/mail:text-white transition-colors duration-300" aria-hidden="true"></i>
            <span>nasywanursyahada@gmail.com</span>
        </a>
    </div>
</footer>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const footer = document.getElementById('site-footer');
        if (!footer) return;

        if (!('IntersectionObserver' in window)) {
            footer.classList.remove('translate-y-2', 'opacity-0');
            footer.classList.add('translate-y-0', 'opacity-100');
            return;
        }

        const observer = new IntersectionObserver((entries, obs) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.remove('translate-y-2', 'opacity-0');
                    entry.target.classList.add('translate-y-0', 'opacity-100');
                    obs.unobserve(entry.target);
                }
            });
        }, { threshold: 0.08 });

        observer.observe(footer);
    });
</script>