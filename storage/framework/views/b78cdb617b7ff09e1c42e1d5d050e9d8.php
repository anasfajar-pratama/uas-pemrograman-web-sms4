<?php $__env->startSection('title', 'Profil Mahasiswa — ' . $mahasiswa->name); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-5xl mx-auto">

    <div class="flex items-center gap-3 mb-6">
        <a href="<?php echo e(route('dosen.mahasiswa.index')); ?>" class="text-gray-500 hover:text-gray-700 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </a>
        <div class="flex-1">
            <h1 class="text-xl font-bold text-gray-900">Profil Mahasiswa</h1>
            <p class="text-sm text-gray-500">Data profil dan riwayat ujian yang pernah diikuti.</p>
        </div>
        <a href="<?php echo e(route('dosen.mahasiswa.edit', $mahasiswa->id)); ?>"
           class="text-sm bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-xl transition font-semibold flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
            Edit Profil
        </a>
        <form method="POST" action="<?php echo e(route('dosen.mahasiswa.destroy', $mahasiswa->id)); ?>"
              onsubmit="return confirm('Hapus mahasiswa ini? Semua data ujian dan jawabannya juga akan terhapus dan tidak bisa dikembalikan.')">
            <?php echo csrf_field(); ?>
            <?php echo method_field('DELETE'); ?>
            <button type="submit"
                    class="text-sm bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-xl transition font-semibold flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                Hapus
            </button>
        </form>
    </div>

    
    <div class="bg-white rounded-2xl shadow-sm border p-6 mb-6">
        <div class="flex flex-wrap items-center gap-5">
            <?php if($mahasiswa->foto_wajah): ?>
                <img src="<?php echo e(asset($mahasiswa->foto_wajah)); ?>" alt="Foto <?php echo e($mahasiswa->name); ?>"
                     data-nama="<?php echo e($mahasiswa->name); ?>"
                     title="Klik untuk preview foto"
                     class="foto-trigger cursor-zoom-in w-20 h-20 rounded-2xl object-cover border-2 border-blue-200 flex-shrink-0 hover:border-blue-400 transition">
            <?php else: ?>
                <div class="w-20 h-20 rounded-2xl bg-blue-100 text-blue-700 flex items-center justify-center text-3xl font-black flex-shrink-0">
                    <?php echo e(strtoupper(mb_substr($mahasiswa->name, 0, 1))); ?>

                </div>
            <?php endif; ?>
            <div class="flex-1 min-w-0">
                <h2 class="text-lg font-bold text-gray-900"><?php echo e($mahasiswa->name); ?></h2>
                <p class="text-sm text-gray-500">
                    NIM: <span class="font-mono font-semibold text-gray-700"><?php echo e($mahasiswa->nim ?? '-'); ?></span>
                </p>
                <p class="text-sm text-gray-500">
                    Kelas: <span class="font-semibold text-gray-700"><?php echo e($mahasiswa->kelas ?? 'Tanpa Kelas'); ?></span>
                </p>
                <p class="text-sm text-gray-500 break-all"><?php echo e($mahasiswa->email); ?></p>
                <p class="text-xs text-gray-400 mt-1">Terdaftar sejak <?php echo e($mahasiswa->created_at?->format('d M Y')); ?></p>
            </div>
        </div>
    </div>

    
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-2xl p-5 shadow-sm border">
            <div class="text-3xl font-black text-blue-600"><?php echo e($sessions->count()); ?></div>
            <div class="text-sm text-gray-500 mt-1">Ujian Diikuti</div>
        </div>
        <div class="bg-white rounded-2xl p-5 shadow-sm border">
            <div class="text-3xl font-black text-green-600"><?php echo e($selesai); ?></div>
            <div class="text-sm text-gray-500 mt-1">Selesai</div>
        </div>
        <div class="bg-white rounded-2xl p-5 shadow-sm border">
            <div class="text-3xl font-black text-purple-600"><?php echo e($rataRata !== null ? round($rataRata) : '—'); ?></div>
            <div class="text-sm text-gray-500 mt-1">Rata-rata Nilai</div>
        </div>
        <div class="bg-white rounded-2xl p-5 shadow-sm border">
            <div class="text-3xl font-black text-yellow-600"><?php echo e($nilaiTertinggi ?? '—'); ?></div>
            <div class="text-sm text-gray-500 mt-1">Nilai Tertinggi</div>
        </div>
    </div>

    
    <div class="bg-white rounded-2xl shadow-sm border overflow-hidden">
        <div class="px-6 py-4 border-b bg-gray-50">
            <h2 class="font-bold text-gray-800">Riwayat Ujian</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-xs text-gray-500 uppercase tracking-wider">
                        <th class="px-5 py-3 font-semibold">No</th>
                        <th class="px-5 py-3 font-semibold">Ujian</th>
                        <th class="px-5 py-3 font-semibold">Status</th>
                        <th class="px-5 py-3 font-semibold">Mulai</th>
                        <th class="px-5 py-3 font-semibold">Selesai</th>
                        <th class="px-5 py-3 font-semibold">Waktu</th>
                        <th class="px-5 py-3 font-semibold">Estimasi Nilai</th>
                        <th class="px-5 py-3 font-semibold">Nilai Harapan</th>
                        <th class="px-5 py-3 font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php $__empty_1 = true; $__currentLoopData = $sessions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $session): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-5 py-3 text-gray-500"><?php echo e($i + 1); ?></td>
                        <td class="px-5 py-3">
                            <p class="font-semibold text-gray-800"><?php echo e($session->exam->name); ?></p>
                            <code class="text-xs text-gray-400 font-mono"><?php echo e($session->exam->code); ?></code>
                        </td>
                        <td class="px-5 py-3">
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold <?php echo e($session->isFinished() ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700'); ?>">
                                <?php echo e($session->isFinished() ? 'Selesai' : 'Belum Selesai'); ?>

                            </span>
                        </td>
                        <td class="px-5 py-3 text-gray-500"><?php echo e($session->started_at?->format('d M Y, H:i') ?? '—'); ?></td>
                        <td class="px-5 py-3 text-gray-500"><?php echo e($session->finished_at?->format('d M Y, H:i') ?? '—'); ?></td>
                        <td class="px-5 py-3 text-gray-500"><?php echo e(round($session->elapsed_seconds / 60, 1)); ?> menit</td>
                        <td class="px-5 py-3">
                            <?php if($session->estimated_grade !== null): ?>
                                <span class="font-bold <?php echo e($session->estimated_grade >= 70 ? 'text-green-600' : ($session->estimated_grade >= 50 ? 'text-yellow-600' : 'text-red-500')); ?>">
                                    <?php echo e($session->estimated_grade); ?>/100
                                </span>
                            <?php else: ?>
                                <span class="text-gray-400">—</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-5 py-3">
                            <?php if($session->expected_grade !== null): ?>
                                <span class="font-semibold text-purple-600"><?php echo e($session->expected_grade); ?>/100</span>
                            <?php else: ?>
                                <span class="text-gray-400">—</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-5 py-3">
                            <a href="<?php echo e(route('dosen.detail', ['id' => $mahasiswa->id, 'exam_id' => $session->exam_id])); ?>"
                               class="text-xs bg-blue-600 hover:bg-blue-700 text-white px-3 py-1.5 rounded-lg transition font-semibold whitespace-nowrap">
                                Lihat Jawaban
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="9" class="px-6 py-12 text-center text-gray-400">
                            Mahasiswa ini belum pernah mengikuti ujian.
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php echo $__env->make('partials.foto-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\uas-pemrograman-web\resources\views/dosen/mahasiswa/show.blade.php ENDPATH**/ ?>