<?php $__env->startSection('title', 'Ubah Password Mahasiswa'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-5xl mx-auto">

    <div class="flex items-center gap-3 mb-6">
        <a href="<?php echo e(route('dosen.dashboard')); ?>" class="text-gray-500 hover:text-gray-700 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </a>
        <div>
            <h1 class="text-xl font-bold text-gray-900">Ubah Password Mahasiswa</h1>
            <p class="text-sm text-gray-500">Atur ulang password akun mahasiswa yang lupa password.</p>
        </div>
    </div>

    <div class="mb-5">
        <input type="text" id="search-mhs" placeholder="Cari nama atau NIM mahasiswa…"
               class="w-full sm:w-80 px-4 py-2.5 border border-gray-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
    </div>

    <?php if($mahasiswas->isEmpty()): ?>
        <div class="bg-white rounded-2xl border shadow-sm px-6 py-12 text-center text-gray-400">
            Belum ada mahasiswa yang terdaftar.
        </div>
    <?php else: ?>
        <div class="grid gap-4 md:grid-cols-2" id="daftar-mahasiswa">
            <?php $__currentLoopData = $mahasiswas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mhs): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="bg-white rounded-2xl border shadow-sm p-5" id="mhs-<?php echo e($mhs->id); ?>"
                 data-search="<?php echo e(strtolower($mhs->name . ' ' . ($mhs->nim ?? ''))); ?>">
                <div class="flex items-start gap-3 mb-4">
                    <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-700 font-bold flex items-center justify-center flex-shrink-0">
                        <?php echo e(strtoupper(mb_substr($mhs->name, 0, 1))); ?>

                    </div>
                    <div class="min-w-0">
                        <p class="font-bold text-gray-800 truncate"><?php echo e($mhs->name); ?></p>
                        <p class="text-xs text-gray-500">
                            NIM: <span class="font-mono font-semibold"><?php echo e($mhs->nim ?? '-'); ?></span>
                        </p>
                        <p class="text-xs text-gray-400 truncate"><?php echo e($mhs->email); ?></p>
                    </div>
                </div>

                <form method="POST" action="<?php echo e(route('dosen.password.update', $mhs->id)); ?>">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>
                    <input type="hidden" name="_target" value="<?php echo e($mhs->id); ?>">

                    <div class="mb-3">
                        <label class="block text-xs font-bold text-gray-600 mb-1.5">Password Baru <span class="text-red-500">*</span></label>
                        <input type="password" name="password" required minlength="6" autocomplete="new-password"
                               placeholder="Minimal 6 karakter"
                               class="w-full px-3 py-2 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-400 <?php if((string) old('_target') === (string) $mhs->id && $errors->has('password')): ?> border-red-400 bg-red-50 <?php else: ?> border-gray-300 <?php endif; ?>">
                    </div>

                    <div class="mb-3">
                        <label class="block text-xs font-bold text-gray-600 mb-1.5">Ulangi Password Baru <span class="text-red-500">*</span></label>
                        <input type="password" name="password_confirmation" required minlength="6" autocomplete="new-password"
                               placeholder="Ketik ulang password baru"
                               class="w-full px-3 py-2 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-400 <?php if((string) old('_target') === (string) $mhs->id && $errors->has('password')): ?> border-red-400 bg-red-50 <?php else: ?> border-gray-300 <?php endif; ?>">
                    </div>

                    <?php if((string) old('_target') === (string) $mhs->id): ?>
                        <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="mb-3 text-xs text-red-600"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    <?php endif; ?>

                    <button type="submit"
                            class="w-full bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold py-2.5 rounded-xl transition shadow">
                        Simpan Password
                    </button>
                </form>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <p id="kosong" class="hidden bg-white rounded-2xl border shadow-sm px-6 py-10 text-center text-gray-400">
            Mahasiswa tidak ditemukan.
        </p>
    <?php endif; ?>

</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
const searchInput = document.getElementById('search-mhs');
if (searchInput) {
    searchInput.addEventListener('input', function () {
        const keyword = this.value.toLowerCase().trim();
        let visible = 0;

        document.querySelectorAll('#daftar-mahasiswa [data-search]').forEach(function (card) {
            const match = card.dataset.search.includes(keyword);
            card.classList.toggle('hidden', !match);
            if (match) visible++;
        });

        document.getElementById('kosong').classList.toggle('hidden', visible > 0);
    });
}
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\uas-pemrograman-web\resources\views\dosen\password.blade.php ENDPATH**/ ?>