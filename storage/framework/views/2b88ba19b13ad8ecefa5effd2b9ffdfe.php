<?php $__env->startSection('title', 'Daftar Mahasiswa'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-6xl mx-auto">

    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div class="flex items-center gap-3">
            <a href="<?php echo e(route('dosen.dashboard')); ?>" class="text-gray-500 hover:text-gray-700 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Daftar Mahasiswa</h1>
                <p class="text-sm text-gray-500">Kelola profil dan lihat riwayat ujian mahasiswa.</p>
            </div>
        </div>
        <a href="<?php echo e(route('dosen.ujian.index')); ?>"
           class="text-sm bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2.5 rounded-xl transition flex items-center gap-2 shadow">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            Kelola Ujian
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border overflow-hidden">
        <div class="px-6 py-4 border-b bg-gray-50 flex flex-wrap items-center justify-between gap-3">
            <h2 class="font-bold text-gray-800">Total: <?php echo e($mahasiswas->count()); ?> mahasiswa</h2>
            <form method="GET" action="<?php echo e(route('dosen.mahasiswa.index')); ?>" class="flex items-center gap-2">
                <input type="text" name="q" value="<?php echo e($search); ?>" placeholder="Cari nama, NIM, atau email…"
                       class="w-full sm:w-64 px-4 py-2 border border-gray-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-3 py-2 rounded-xl transition">
                    Cari
                </button>
                <?php if($search !== ''): ?>
                    <a href="<?php echo e(route('dosen.mahasiswa.index')); ?>"
                       class="text-xs text-gray-500 hover:text-gray-700 font-semibold whitespace-nowrap">Reset</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 text-left text-xs text-gray-500 uppercase tracking-wider">
                        <th class="px-5 py-3 font-semibold">No</th>
                        <th class="px-5 py-3 font-semibold">Nama</th>
                        <th class="px-5 py-3 font-semibold">NIM</th>
                        <th class="px-5 py-3 font-semibold">Email</th>
                        <th class="px-5 py-3 font-semibold">Ujian Diikuti</th>
                        <th class="px-5 py-3 font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php $__empty_1 = true; $__currentLoopData = $mahasiswas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $mhs): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-5 py-3 text-gray-500"><?php echo e($i + 1); ?></td>
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-3">
                                <?php if($mhs->foto_wajah): ?>
                                    <img src="<?php echo e(asset($mhs->foto_wajah)); ?>" alt="Foto <?php echo e($mhs->name); ?>"
                                         class="w-9 h-9 rounded-full object-cover border-2 border-blue-200 flex-shrink-0">
                                <?php else: ?>
                                    <div class="w-9 h-9 rounded-full bg-blue-100 text-blue-700 font-bold flex items-center justify-center flex-shrink-0">
                                        <?php echo e(strtoupper(mb_substr($mhs->name, 0, 1))); ?>

                                    </div>
                                <?php endif; ?>
                                <span class="font-semibold text-gray-800"><?php echo e($mhs->name); ?></span>
                            </div>
                        </td>
                        <td class="px-5 py-3 font-mono font-semibold text-gray-700"><?php echo e($mhs->nim ?? '-'); ?></td>
                        <td class="px-5 py-3 text-gray-600"><?php echo e($mhs->email); ?></td>
                        <td class="px-5 py-3">
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold <?php echo e($mhs->exam_sessions_count > 0 ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-500'); ?>">
                                <?php echo e($mhs->exam_sessions_count); ?> ujian
                            </span>
                        </td>
                        <td class="px-5 py-3">
                            <div class="flex flex-wrap items-center gap-2">
                                <a href="<?php echo e(route('dosen.mahasiswa.show', $mhs->id)); ?>"
                                   class="text-xs bg-blue-600 hover:bg-blue-700 text-white px-3 py-1.5 rounded-lg transition font-semibold">
                                    Riwayat &amp; Profil
                                </a>
                                <a href="<?php echo e(route('dosen.mahasiswa.edit', $mhs->id)); ?>"
                                   class="text-xs bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1.5 rounded-lg transition font-semibold">
                                    Edit Profil
                                </a>
                                <form method="POST" action="<?php echo e(route('dosen.mahasiswa.destroy', $mhs->id)); ?>"
                                      onsubmit="return confirm('Hapus mahasiswa ini? Semua data ujian dan jawabannya juga akan terhapus dan tidak bisa dikembalikan.')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit"
                                            class="text-xs bg-red-600 hover:bg-red-700 text-white px-3 py-1.5 rounded-lg transition font-semibold">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-400">
                            <?php if($search !== ''): ?>
                                Tidak ada mahasiswa yang cocok dengan pencarian "<?php echo e($search); ?>".
                            <?php else: ?>
                                Belum ada mahasiswa yang terdaftar.
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\uas-pemrograman-web\resources\views\dosen\mahasiswa\index.blade.php ENDPATH**/ ?>