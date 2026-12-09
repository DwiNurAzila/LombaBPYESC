<!-- Sakura Reusable Fullscreen Lightbox -->
<div id="sakura-lightbox"
     class="fixed inset-0 z-[100] hidden bg-black/90 backdrop-blur-xs flex flex-col justify-between p-4 sm:p-6 select-none"
     role="dialog"
     aria-modal="true"
     aria-label="Penampil Foto Galeri">

    <!-- Header bar -->
    <div class="flex items-center justify-between gap-4 text-white z-10">
        <div class="min-w-0">
            <p id="sakura-lightbox-title" class="font-serif text-base sm:text-lg truncate"></p>
            <p id="sakura-lightbox-counter" class="text-xs text-white/70"></p>
        </div>
        <button type="button"
                id="sakura-lightbox-close"
                class="w-10 h-10 rounded-full bg-white/15 hover:bg-white/25 text-white flex items-center justify-center transition-colors shrink-0"
                title="Tutup (Esc)"
                aria-label="Tutup Lightbox">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    <!-- Image Stage -->
    <div id="sakura-lightbox-stage" class="relative flex-1 flex items-center justify-center my-4 min-h-0">
        <button type="button"
                id="sakura-lightbox-prev"
                class="absolute left-1 sm:left-4 z-10 w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-black/50 hover:bg-black/80 text-white flex items-center justify-center transition-colors border border-white/15"
                title="Foto Sebelumnya (Panah Kiri)"
                aria-label="Foto Sebelumnya">
            <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
            </svg>
        </button>

        <img id="sakura-lightbox-img"
             src=""
             alt="Pratinjau Foto"
             class="max-h-[75vh] max-w-full object-contain rounded-xl shadow-2xl">

        <button type="button"
                id="sakura-lightbox-next"
                class="absolute right-1 sm:right-4 z-10 w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-black/50 hover:bg-black/80 text-white flex items-center justify-center transition-colors border border-white/15"
                title="Foto Berikutnya (Panah Kanan)"
                aria-label="Foto Berikutnya">
            <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
            </svg>
        </button>
    </div>

    <!-- Caption bar -->
    <div class="text-center text-white/90 text-xs sm:text-sm min-h-[24px] px-4">
        <p id="sakura-lightbox-caption" class="max-w-2xl mx-auto truncate"></p>
    </div>
</div>

<script>
(function () {
    if (window.SakuraLightbox) return;

    var modal = document.getElementById('sakura-lightbox');
    var imgEl = document.getElementById('sakura-lightbox-img');
    var titleEl = document.getElementById('sakura-lightbox-title');
    var counterEl = document.getElementById('sakura-lightbox-counter');
    var captionEl = document.getElementById('sakura-lightbox-caption');
    var prevBtn = document.getElementById('sakura-lightbox-prev');
    var nextBtn = document.getElementById('sakura-lightbox-next');
    var closeBtn = document.getElementById('sakura-lightbox-close');
    var stage = document.getElementById('sakura-lightbox-stage');

    var state = { items: [], index: 0, title: '' };
    var touchStartX = null;

    function render() {
        if (!state.items.length) return;
        var item = state.items[state.index];
        // Muat URL resolusi penuh hanya saat lightbox aktif/navigasi
        imgEl.src = item.src;
        imgEl.alt = item.caption || state.title || 'Foto Galeri';
        titleEl.textContent = state.title || 'Galeri Foto';
        counterEl.textContent = (state.index + 1) + ' / ' + state.items.length;
        captionEl.textContent = item.caption || '';

        var multi = state.items.length > 1;
        prevBtn.classList.toggle('hidden', !multi);
        nextBtn.classList.toggle('hidden', !multi);
    }

    function open(items, startIndex, title) {
        if (!Array.isArray(items) || !items.length || !modal) return;
        state.items = items;
        state.index = Math.max(0, Math.min(startIndex || 0, items.length - 1));
        state.title = title || '';
        render();
        modal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    }

    function close() {
        if (!modal) return;
        modal.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
        imgEl.src = '';
    }

    function next() {
        if (state.items.length < 2) return;
        state.index = (state.index + 1) % state.items.length;
        render();
    }

    function prev() {
        if (state.items.length < 2) return;
        state.index = (state.index - 1 + state.items.length) % state.items.length;
        render();
    }

    if (closeBtn) closeBtn.addEventListener('click', close);
    if (prevBtn) prevBtn.addEventListener('click', prev);
    if (nextBtn) nextBtn.addEventListener('click', next);

    if (modal) {
        modal.addEventListener('click', function (e) {
            if (e.target === modal || e.target === stage) {
                close();
            }
        });
    }

    document.addEventListener('keydown', function (e) {
        if (!modal || modal.classList.contains('hidden')) return;
        if (e.key === 'Escape') {
            close();
        } else if (e.key === 'ArrowRight') {
            next();
        } else if (e.key === 'ArrowLeft') {
            prev();
        }
    });

    if (stage) {
        stage.addEventListener('touchstart', function (e) {
            touchStartX = e.changedTouches[0]?.clientX ?? null;
        }, { passive: true });
        stage.addEventListener('touchend', function (e) {
            if (touchStartX === null) return;
            var diff = (e.changedTouches[0]?.clientX ?? touchStartX) - touchStartX;
            if (Math.abs(diff) > 40) {
                diff < 0 ? next() : prev();
            }
            touchStartX = null;
        }, { passive: true });
    }

    window.SakuraLightbox = { open: open, close: close, next: next, prev: prev };
})();
</script>
