<?php $__env->startSection('title', 'Riwayat Peringkat'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-4xl mx-auto">

    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div class="flex items-center gap-3">
            <a href="<?php echo e(route('ujian.enter-code')); ?>" class="text-gray-500 hover:text-gray-700 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Riwayat Peringkat</h1>
                <p class="text-sm text-gray-500">Peringkat Anda pada ujian-ujian yang telah diselesaikan.</p>
            </div>
        </div>
    </div>

    <?php if($history->isEmpty()): ?>
        <div class="bg-white rounded-2xl shadow-sm border px-6 py-12 text-center text-gray-400">
            Belum ada ujian yang diselesaikan.
        </div>
    <?php else: ?>
        <div class="bg-white rounded-2xl shadow-sm border overflow-hidden">
            <div class="px-6 py-4 border-b bg-gray-50">
                <h2 class="font-bold text-gray-800">Total: <?php echo e($history->count()); ?> ujian</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-xs text-gray-500 uppercase tracking-wider">
                            <th class="px-5 py-3 font-semibold">No</th>
                            <th class="px-5 py-3 font-semibold">Ujian</th>
                            <th class="px-5 py-3 font-semibold">Selesai</th>
                            <th class="px-5 py-3 font-semibold">Poin</th>
                            <th class="px-5 py-3 font-semibold">Peringkat</th>
                            <th class="px-5 py-3 font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php $__currentLoopData = $history; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-5 py-3 text-gray-500"><?php echo e($i + 1); ?></td>
                            <td class="px-5 py-3">
                                <p class="font-semibold text-gray-800"><?php echo e($item['exam']->name); ?></p>
                                <code class="text-xs text-gray-400 font-mono"><?php echo e($item['exam']->code); ?></code>
                            </td>
                            <td class="px-5 py-3 text-gray-500"><?php echo e($item['session']->finished_at->format('d M Y, H:i')); ?></td>
                            <td class="px-5 py-3">
                                <span class="font-bold text-gray-700"><?php echo e($item['score']); ?></span>
                                <span class="text-xs text-gray-400">/ <?php echo e($item['total_points']); ?> poin</span>
                            </td>
                            <td class="px-5 py-3">
                                <?php if($item['rank']): ?>
                                    <span class="px-2.5 py-1 rounded-full text-xs font-bold <?php echo e($item['rank'] === 1 ? 'bg-yellow-100 text-yellow-700' : ($item['rank'] === 2 ? 'bg-gray-200 text-gray-700' : ($item['rank'] === 3 ? 'bg-amber-100 text-amber-700' : 'bg-blue-50 text-blue-600'))); ?>">
                                        #<?php echo e($item['rank']); ?>

                                    </span>
                                    <span class="text-xs text-gray-400">dari <?php echo e($item['participants']); ?></span>
                                <?php else: ?>
                                    <span class="text-gray-400">—</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-5 py-3">
                                <a href="<?php echo e(route('ujian.hasil', $item['exam']->code)); ?>"
                                   class="text-xs bg-blue-600 hover:bg-blue-700 text-white px-3 py-1.5 rounded-lg transition font-semibold whitespace-nowrap">
                                    Lihat Peringkat
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\uas-pemrograman-web\resources\views\exam\peringkat.blade.php ENDPATH**/ ?>