<?php $__env->startSection('title', 'Hasil Ujian'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-4xl mx-auto">

    
    <div class="bg-gradient-to-r from-green-600 to-emerald-700 rounded-2xl p-6 mb-6 text-white shadow-xl">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold">✅ Ujian Telah Dikumpulkan</h1>
                <p class="text-green-100 text-sm mt-1"><?php echo e(auth()->user()->name); ?> — <?php echo e(auth()->user()->nim); ?></p>
                <p class="text-green-200 text-xs mt-0.5"><?php echo e($exam->name); ?> | Selesai: <?php echo e($session->finished_at->format('d M Y, H:i')); ?></p>
            </div>
            <div class="text-center">
                <div class="text-4xl font-black"><?php echo e($session->estimated_grade); ?><span class="text-xl">/100</span></div>
                <div class="text-green-100 text-xs mt-1">Estimasi Nilai Sistem</div>
            </div>
        </div>
    </div>

    
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl p-4 text-center shadow-sm border">
            <div class="text-2xl font-bold text-blue-600"><?php echo e($answers->count()); ?></div>
            <div class="text-xs text-gray-500 mt-1">Soal Dijawab</div>
        </div>
        <div class="bg-white rounded-xl p-4 text-center shadow-sm border">
            <div class="text-2xl font-bold text-green-600"><?php echo e($session->estimated_grade); ?></div>
            <div class="text-xs text-gray-500 mt-1">Estimasi Nilai</div>
        </div>
        <div class="bg-white rounded-xl p-4 text-center shadow-sm border">
            <div class="text-2xl font-bold text-purple-600"><?php echo e($session->expected_grade); ?></div>
            <div class="text-xs text-gray-500 mt-1">Nilai Harapan</div>
        </div>
        <div class="bg-white rounded-xl p-4 text-center shadow-sm border">
            <div class="text-2xl font-bold text-orange-600"><?php echo e(round($session->elapsed_seconds / 60)); ?>'</div>
            <div class="text-xs text-gray-500 mt-1">Waktu Dipakai</div>
        </div>
    </div>

    
    <div class="bg-white rounded-2xl shadow-sm border overflow-hidden mb-6">
        <div class="px-5 py-4 border-b bg-gray-50 flex flex-wrap items-center justify-between gap-2">
            <div>
                <h2 class="font-bold text-gray-800">Peringkat Ujian</h2>
                <p class="text-xs text-gray-500">Diurutkan dari poin tertinggi ke terendah.</p>
            </div>
            <?php if($myRow): ?>
                <span class="px-3 py-1.5 rounded-full bg-blue-100 text-blue-700 text-xs font-bold">
                    Peringkat Anda: #<?php echo e($myRow['rank']); ?> dari <?php echo e($ranking->count()); ?>

                </span>
            <?php endif; ?>
        </div>

        <div class="divide-y divide-gray-100">
            <?php $__empty_1 = true; $__currentLoopData = $ranking; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php $isMe = $row['user']->id === auth()->id(); ?>
                <div class="px-5 py-3 flex items-center gap-3 <?php echo e($isMe ? 'bg-blue-50' : ''); ?>">
                    <div class="w-8 flex-shrink-0 text-center font-black <?php echo e($row['rank'] === 1 ? 'text-yellow-500' : ($row['rank'] === 2 ? 'text-gray-500' : ($row['rank'] === 3 ? 'text-amber-700' : 'text-gray-400'))); ?>">
                        <?php echo e($row['rank']); ?>

                    </div>

                    <?php if($row['user']->foto_wajah): ?>
                        <img src="<?php echo e(asset($row['user']->foto_wajah)); ?>" alt="Foto <?php echo e($row['user']->name); ?>"
                             class="w-9 h-9 rounded-full object-cover border-2 border-blue-200 flex-shrink-0">
                    <?php else: ?>
                        <div class="w-9 h-9 rounded-full bg-blue-100 text-blue-700 font-bold flex items-center justify-center flex-shrink-0">
                            <?php echo e(strtoupper(mb_substr($row['user']->name, 0, 1))); ?>

                        </div>
                    <?php endif; ?>

                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold truncate <?php echo e($isMe ? 'text-blue-700' : 'text-gray-800'); ?>">
                            <?php echo e($row['user']->name); ?>

                            <?php if($isMe): ?><span class="text-xs font-normal text-blue-500">(Anda)</span><?php endif; ?>
                        </p>
                    </div>

                    <div class="flex-shrink-0 text-right">
                        <span class="text-sm font-bold text-gray-700"><?php echo e($row['score']); ?></span>
                        <span class="text-xs text-gray-400">/ <?php echo e($totalPoints); ?> poin</span>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="px-5 py-8 text-center text-gray-400 text-sm">
                    Belum ada peserta yang menyelesaikan ujian ini.
                </div>
            <?php endif; ?>
        </div>
    </div>

    
    <div class="bg-white rounded-2xl shadow-sm border p-5 mb-6">
        <h2 class="font-bold text-gray-800 mb-2">Alasan Nilai yang Diharapkan</h2>
        <p class="text-sm text-gray-600 whitespace-pre-line"><?php echo e($session->grade_reason); ?></p>
    </div>

    
    <div class="bg-white rounded-2xl shadow-sm border overflow-hidden">
        <div class="px-5 py-4 border-b bg-gray-50">
            <h2 class="font-bold text-gray-800">Rekap Jawaban & Estimasi Penilaian</h2>
            <p class="text-xs text-gray-500 mt-0.5">Estimasi dihitung otomatis berdasarkan kesesuaian kata kunci jawaban.</p>
        </div>

        <?php $__currentLoopData = $answers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $answer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="px-5 py-4 border-b last:border-b-0 hover:bg-gray-50 transition">
            <div class="flex items-start gap-3">
                <div class="flex-shrink-0 w-8 h-8 num-<?php echo e($answer->question->section); ?> rounded-full flex items-center justify-center text-white font-bold text-xs">
                    <?php echo e($answer->question->number); ?>

                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2 mb-1">
                        <p class="text-xs text-gray-500 truncate"><?php echo e(Str::limit($answer->question->question_text, 100)); ?></p>
                        <span class="text-xs bg-gray-100 text-gray-500 px-2 py-0.5 rounded-full flex-shrink-0"><?php echo e($answer->question->type_label); ?></span>
                    </div>
                    <div class="bg-gray-50 border rounded-lg px-3 py-2 text-sm text-gray-700 whitespace-pre-line max-h-28 overflow-y-auto">
                        <?php if($answer->question->type === 'pilihan_ganda'): ?>
                            <?php if($answer->selected_option): ?>
                                <span class="font-bold text-blue-700"><?php echo e($answer->selected_option); ?>.</span>
                                <?php echo e($answer->selected_option_text ?? '(opsi tidak ditemukan)'); ?>

                            <?php else: ?>
                                <span class="text-gray-400">(tidak dijawab)</span>
                            <?php endif; ?>
                        <?php else: ?>
                            <?php echo e($answer->answer_text ?: '(tidak dijawab)'); ?>

                        <?php endif; ?>
                    </div>
                </div>
                <div class="flex-shrink-0 text-center">
                    <div class="text-lg font-bold <?php echo e($answer->estimated_score >= 4 ? 'text-green-600' : ($answer->estimated_score >= 2 ? 'text-yellow-600' : 'text-red-500')); ?>">
                        <?php echo e($answer->estimated_score); ?>

                    </div>
                    <div class="text-xs text-gray-400">/<?php echo e($answer->question->points); ?></div>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <div class="mt-4 text-center flex flex-wrap justify-center gap-2">
        <a href="<?php echo e(route('ujian.enter-code')); ?>"
           class="inline-block text-sm bg-blue-600 hover:bg-blue-700 text-white px-6 py-2.5 rounded-xl transition font-semibold shadow">
            ← Kembali ke Daftar Ujian
        </a>
        <a href="<?php echo e(route('ujian.peringkat')); ?>"
           class="inline-block text-sm bg-white border border-gray-200 hover:border-blue-300 text-gray-700 px-6 py-2.5 rounded-xl transition font-semibold shadow-sm">
            🏆 Riwayat Peringkat
        </a>
    </div>

    <div class="mt-4 text-center text-xs text-gray-400">
        Estimasi nilai adalah perkiraan awal berdasarkan kata kunci. Nilai akhir ditentukan oleh dosen.
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\uas-pemrograman-web\resources\views\exam\hasil.blade.php ENDPATH**/ ?>