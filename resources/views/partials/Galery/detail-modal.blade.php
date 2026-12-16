<style>
    #projectDetailModalPanel {
        scrollbar-width: thin;
        scrollbar-color: rgba(255, 255, 255, 0.2) #101010;
    }

    #projectDetailModalPanel::-webkit-scrollbar {
        width: 6px;
        height: 6px;
    }

    #projectDetailModalPanel::-webkit-scrollbar-track {
        background: #101010;
    }

    #projectDetailModalPanel::-webkit-scrollbar-thumb {
        background: rgba(255, 255, 255, 0.2);
        border-radius: 9999px;
    }

    #projectDetailModalPanel::-webkit-scrollbar-thumb:hover {
        background: rgba(255, 255, 255, 0.36);
    }
</style>

<div id="projectDetailModal"
     class="hidden fixed inset-0 z-50 bg-black/90 items-center justify-center p-4 sm:p-6 opacity-0 transition-opacity duration-300 ease-out"
     role="dialog"
     aria-modal="true"
     aria-labelledby="modalProjectTitle">
    <div id="projectDetailModalPanel"
         class="bg-[#151515] border border-white/15 max-w-3xl w-full max-h-[90vh] overflow-y-auto scale-95 opacity-0 transition-all duration-300 ease-out">
        <div id="modalProjectImageWrap"
             class="w-full bg-[#0e0e0e] border-b border-white/10 flex items-center justify-center p-3 sm:p-4">
            <img id="modalProjectImage"
                 src=""
                 alt=""
                 decoding="async"
                 class="max-h-[60vh] w-auto max-w-full object-contain hidden">
        </div>

        <div class="p-6 space-y-4">
            <div>
                <p id="modalProjectCategory" class="text-[10px] tracking-[0.2em] uppercase text-neutral-400"></p>
                <h3 id="modalProjectTitle" class="mt-1 text-xl font-semibold text-white uppercase"></h3>
                <p id="modalProjectMeta" class="mt-1 text-xs uppercase tracking-[0.14em] text-neutral-400"></p>
            </div>

            <p id="modalProjectDescription" class="text-sm text-neutral-300 leading-relaxed whitespace-pre-line"></p>

            <div class="pt-3 border-t border-white/10 flex items-center justify-between gap-4 text-xs text-neutral-400">
                <span id="modalProjectAuthor"></span>
                <button type="button"
                        id="closeProjectModalBottom"
                        class="border border-white/20 px-4 py-1.5 text-[10px] tracking-[0.18em] uppercase text-white hover:bg-white hover:text-neutral-950 transition duration-200 cursor-pointer shrink-0">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('projectDetailModal');
    const panel = document.getElementById('projectDetailModalPanel');
    if (!modal || !panel) return;

    const imgWrap = document.getElementById('modalProjectImageWrap');
    const imgEl = document.getElementById('modalProjectImage');
    const catEl = document.getElementById('modalProjectCategory');
    const titleEl = document.getElementById('modalProjectTitle');
    const metaEl = document.getElementById('modalProjectMeta');
    const descEl = document.getElementById('modalProjectDescription');
    const authorEl = document.getElementById('modalProjectAuthor');
    const closeBottom = document.getElementById('closeProjectModalBottom');

    let modalCloseTimer = null;

    function openModal(btn) {
        if (modalCloseTimer) {
            clearTimeout(modalCloseTimer);
            modalCloseTimer = null;
        }

        const title = btn.dataset.title || '';
        const category = btn.dataset.category || '';
        const meta = btn.dataset.meta || '';
        const author = btn.dataset.author || '';
        const description = btn.dataset.description || '';
        const image = btn.dataset.image || '';

        catEl.textContent = category;
        titleEl.textContent = title;
        metaEl.textContent = meta;
        descEl.textContent = description;
        authorEl.textContent = author ? 'Karya oleh: ' + author : '';

        if (image) {
            imgEl.src = image;
            imgEl.alt = title;
            imgEl.classList.remove('hidden');
            imgWrap.classList.remove('hidden');
        } else {
            imgEl.src = '';
            imgEl.alt = '';
            imgEl.classList.add('hidden');
            imgWrap.classList.add('hidden');
        }

        document.body.style.overflow = 'hidden';
        modal.classList.remove('hidden');
        modal.classList.add('flex');

        requestAnimationFrame(() => {
            modal.classList.remove('opacity-0');
            modal.classList.add('opacity-100');
            panel.classList.remove('scale-95', 'opacity-0');
            panel.classList.add('scale-100', 'opacity-100');
        });
    }

    function closeModal() {
        if (modal.classList.contains('hidden')) return;

        modal.classList.remove('opacity-100');
        modal.classList.add('opacity-0');
        panel.classList.remove('scale-100', 'opacity-100');
        panel.classList.add('scale-95', 'opacity-0');
        document.body.style.overflow = '';

        modalCloseTimer = setTimeout(() => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            if (imgEl) {
                imgEl.src = '';
                imgEl.alt = '';
            }
            modalCloseTimer = null;
        }, 280);
    }

    document.querySelectorAll('[data-open-project-modal]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            openModal(btn);
        });
    });

    if (closeBottom) closeBottom.addEventListener('click', closeModal);

    modal.addEventListener('click', function (e) {
        if (e.target === modal) {
            closeModal();
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
            closeModal();
        }
    });
});
</script>