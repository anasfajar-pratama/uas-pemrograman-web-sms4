<?php if (! $__env->hasRenderedOnce('318faa19-14c2-4432-8ced-531e083c91ec')): $__env->markAsRenderedOnce('318faa19-14c2-4432-8ced-531e083c91ec'); ?>
    
    <div id="foto-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/70 backdrop-blur-sm"
         onclick="if (event.target === this) closeFotoModal()">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg overflow-hidden">
            <div class="px-5 py-3 border-b bg-gray-50 flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <p id="foto-modal-nama" class="font-bold text-gray-800 text-sm truncate"></p>
                    <p class="text-xs text-gray-400">Preview foto wajah</p>
                </div>
                <button type="button" onclick="closeFotoModal()"
                        class="w-8 h-8 flex items-center justify-center rounded-full hover:bg-gray-200 transition text-gray-500 hover:text-gray-700 flex-shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="p-4 bg-gray-100 flex items-center justify-center">
                <img id="foto-modal-img" src="" alt="Preview foto mahasiswa"
                     class="max-h-[70vh] max-w-full rounded-xl object-contain shadow">
            </div>
        </div>
    </div>

    <?php $__env->startPush('scripts'); ?>
    <script>
        (function () {
            const fotoModal = document.getElementById('foto-modal');
            if (!fotoModal) return;

            const fotoModalImg = document.getElementById('foto-modal-img');
            const fotoModalNama = document.getElementById('foto-modal-nama');

            window.openFotoModal = function (src, nama) {
                fotoModalImg.src = src;
                fotoModalImg.alt = 'Foto ' + (nama || 'mahasiswa');
                fotoModalNama.textContent = nama || 'Foto Mahasiswa';
                fotoModal.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
            };

            window.closeFotoModal = function () {
                fotoModal.classList.add('hidden');
                fotoModalImg.src = '';
                document.body.classList.remove('overflow-hidden');
            };

            document.addEventListener('click', function (event) {
                const trigger = event.target.closest('.foto-trigger');
                if (!trigger) return;

                const img = trigger.tagName === 'IMG' ? trigger : trigger.querySelector('img');
                const src = trigger.dataset.foto || (img ? img.src : null);
                if (!src) return;

                event.preventDefault();

                const nama = trigger.dataset.nama
                    || (img && img.alt ? img.alt.replace(/^Foto\s+/i, '') : '');

                window.openFotoModal(src, nama);
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape' && !fotoModal.classList.contains('hidden')) {
                    window.closeFotoModal();
                }
            });
        })();
    </script>
    <?php $__env->stopPush(); ?>
<?php endif; ?>
<?php /**PATH F:\uas-pemrograman-web\resources\views\partials\foto-modal.blade.php ENDPATH**/ ?>