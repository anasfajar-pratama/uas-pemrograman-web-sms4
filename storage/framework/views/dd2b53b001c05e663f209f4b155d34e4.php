<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kunci Jawaban — <?php echo e($exam->name); ?></title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 32px 16px;
            background: #f3f4f6;
            color: #1f2937;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            line-height: 1.5;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .container {
            max-width: 880px;
            margin: 0 auto;
        }

        .doc-header {
            background: linear-gradient(135deg, #1e3a8a, #1d4ed8);
            color: #ffffff;
            border-radius: 18px;
            padding: 26px 30px;
            margin-bottom: 26px;
            box-shadow: 0 10px 25px rgba(30, 58, 138, 0.18);
        }

        .doc-label {
            font-size: 11px;
            letter-spacing: 0.18em;
            font-weight: 800;
            text-transform: uppercase;
            opacity: 0.75;
            margin-bottom: 8px;
        }

        .doc-header h1 {
            margin: 0 0 14px;
            font-size: 24px;
            line-height: 1.25;
        }

        .doc-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .doc-meta span {
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.18);
            border-radius: 999px;
            padding: 5px 12px;
            font-size: 12px;
            font-weight: 600;
        }

        .section-badge {
            display: inline-block;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            padding: 7px 16px;
            border-radius: 999px;
            margin: 26px 0 12px;
        }

        .section-badge.teori {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .section-badge.logika {
            background: #fef3c7;
            color: #92400e;
        }

        .section-badge.coding {
            background: #d1fae5;
            color: #065f46;
        }

        .question-card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            padding: 18px 20px;
            margin-bottom: 14px;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
            page-break-inside: avoid;
        }

        .question-head {
            display: flex;
            gap: 14px;
            align-items: flex-start;
        }

        .question-number {
            width: 34px;
            height: 34px;
            border-radius: 999px;
            color: #ffffff;
            font-weight: 800;
            font-size: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .question-number.teori {
            background: #2563eb;
        }

        .question-number.logika {
            background: #d97706;
        }

        .question-number.coding {
            background: #059669;
        }

        .question-main {
            flex: 1;
            min-width: 0;
        }

        .question-text {
            margin: 4px 0 10px;
            font-size: 14px;
            font-weight: 500;
            color: #111827;
            white-space: pre-line;
        }

        .question-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        .tag {
            background: #f3f4f6;
            color: #6b7280;
            font-size: 11px;
            font-weight: 700;
            padding: 3px 9px;
            border-radius: 999px;
        }

        .options {
            margin: 14px 0 0 48px;
            display: grid;
            gap: 8px;
        }

        .option {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 9px 13px;
            font-size: 13.5px;
            color: #374151;
        }

        .option-letter {
            font-weight: 800;
            color: #1d4ed8;
            flex-shrink: 0;
        }

        .option-text {
            flex: 1;
            white-space: pre-line;
        }

        .option-check {
            color: #047857;
            font-size: 11px;
            font-weight: 800;
            white-space: nowrap;
        }

        .option.correct {
            background: #ecfdf5;
            border-color: #a7f3d0;
        }

        .answer-box {
            margin: 14px 0 0 48px;
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-left: 4px solid #10b981;
            border-radius: 10px;
            padding: 12px 14px;
        }

        .answer-label {
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.08em;
            color: #047857;
            text-transform: uppercase;
            margin-bottom: 5px;
        }

        .answer-text {
            font-size: 13.5px;
            color: #1f2937;
            white-space: pre-line;
        }

        .keywords {
            margin-top: 7px;
            font-size: 11px;
            color: #6b7280;
        }

        .empty {
            background: #ffffff;
            border: 1px dashed #d1d5db;
            border-radius: 16px;
            padding: 42px;
            text-align: center;
            color: #9ca3af;
            font-size: 14px;
        }

        .doc-footer {
            margin-top: 28px;
            text-align: center;
            font-size: 11px;
            color: #9ca3af;
        }

        @media (max-width: 640px) {
            .options,
            .answer-box {
                margin-left: 0;
            }
        }

        @media print {
            body {
                background: #ffffff;
                padding: 0;
            }

            .container {
                max-width: none;
            }

            .doc-header {
                border-radius: 0;
                box-shadow: none;
            }

            .question-card {
                box-shadow: none;
                break-inside: avoid;
            }
        }
    </style>
</head>
<body>
<div class="container">

    <header class="doc-header">
        <div class="doc-label">Kunci Jawaban</div>
        <h1><?php echo e($exam->name); ?></h1>
        <div class="doc-meta">
            <span>Kode: <?php echo e($exam->code); ?></span>
            <span>Durasi: <?php echo e($exam->duration_minutes); ?> menit</span>
            <span><?php echo e($questions->count()); ?> soal</span>
            <span>Total <?php echo e($questions->sum('points')); ?> poin</span>
        </div>
    </header>

    <?php
        $sectionLabels = [
            'teori'  => 'Bagian — Teori',
            'logika' => 'Bagian — Logika',
            'coding' => 'Bagian — Coding',
        ];
        $currentSection = null;
    ?>

    <?php $__empty_1 = true; $__currentLoopData = $questions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $question): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <?php if($currentSection !== $question->section): ?>
            <?php $currentSection = $question->section; ?>
            <div class="section-badge <?php echo e($question->section); ?>">
                <?php echo e($sectionLabels[$question->section] ?? ucfirst($question->section)); ?>

            </div>
        <?php endif; ?>

        <?php
            $options = $question->options ?? [];
            $correctLetter = null;
            $formattedAnswer = $question->answer_key;

            if ($question->type === 'pilihan_ganda') {
                $correctLetter = strtoupper(trim((string) $question->answer_key));
                $correctText = $options[$correctLetter] ?? null;

                $formattedAnswer = $correctText !== null && $correctText !== ''
                    ? $correctLetter . '. ' . $correctText
                    : $correctLetter;
            }
        ?>

        <article class="question-card">
            <div class="question-head">
                <div class="question-number <?php echo e($question->section); ?>"><?php echo e($question->number); ?></div>
                <div class="question-main">
                    <p class="question-text"><?php echo e($question->question_text); ?></p>
                    <div class="question-tags">
                        <span class="tag"><?php echo e($question->type_label); ?></span>
                        <span class="tag"><?php echo e($question->points); ?> poin</span>
                    </div>
                </div>
            </div>

            <?php if($question->type === 'pilihan_ganda' && !empty($options)): ?>
                <div class="options">
                    <?php $__currentLoopData = $options; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $letter => $optionText): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php $isCorrect = $correctLetter !== null && strtoupper(trim((string) $letter)) === $correctLetter; ?>
                        <div class="option <?php echo e($isCorrect ? 'correct' : ''); ?>">
                            <span class="option-letter"><?php echo e(strtoupper(trim((string) $letter))); ?>.</span>
                            <span class="option-text"><?php echo e($optionText); ?></span>
                            <?php if($isCorrect): ?>
                                <span class="option-check">✓ Kunci</span>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endif; ?>

            <div class="answer-box">
                <div class="answer-label">✅ Kunci Jawaban</div>
                <div class="answer-text"><?php echo e($formattedAnswer); ?></div>
                <?php if(!empty($question->keywords)): ?>
                    <div class="keywords">Keywords: <?php echo e(implode(', ', $question->keywords)); ?></div>
                <?php endif; ?>
            </div>
        </article>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="empty">Belum ada soal pada ujian ini.</div>
    <?php endif; ?>

    <footer class="doc-footer">
        Dicetak dari Sistem UAS Pemrograman Web — <?php echo e(now()->format('d M Y, H:i')); ?>

    </footer>

</div>
</body>
</html>
<?php /**PATH F:\uas-pemrograman-web\resources\views\dosen\ujian\kunci-jawaban.blade.php ENDPATH**/ ?>