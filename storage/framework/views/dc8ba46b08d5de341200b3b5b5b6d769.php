<?php $__env->startSection('title', 'Soal UAS — ' . $exam->name); ?>

<?php $__env->startPush('styles'); ?>
<style>
.question-card, .question-card * {
    -webkit-user-select: none;
    -moz-user-select: none;
    -ms-user-select: none;
    user-select: none;
}
.answer-textarea, .option-radio {
    -webkit-user-select: text;
    -moz-user-select: text;
    -ms-user-select: text;
    user-select: text;
}
.nav-question {
    background: #f3f4f6;
    color: #6b7280;
    border: 1px solid #e5e7eb;
}
.nav-question:hover {
    background: #e5e7eb;
}
.nav-question.answered {
    background: #dcfce7;
    color: #15803d;
    border-color: #86efac;
}
.nav-question.current {
    background: #2563eb;
    color: #ffffff;
    border-color: #2563eb;
    box-shadow: 0 0 0 3px #bfdbfe;
}
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-6xl mx-auto">

    <?php
        $initialAnswered = $answers->filter(fn ($answer) => trim($answer->answer_text ?? '') !== '' || $answer->selected_option)->count();
    ?>

    
    <div class="bg-white border border-blue-200 rounded-2xl p-4 mb-6 flex flex-wrap gap-4 items-center justify-between shadow-sm">
        <div>
            <h1 class="text-lg font-bold text-gray-900"><?php echo e($exam->name); ?></h1>
            <p class="text-sm text-gray-500">Kode: <code class="font-mono font-bold"><?php echo e($exam->code); ?></code></p>
        </div>
        <div class="flex flex-wrap gap-3 text-sm text-gray-600">
            <span class="bg-gray-100 px-3 py-1 rounded-lg"><b><?php echo e($totalQuestions); ?></b> soal</span>
            <span class="bg-gray-100 px-3 py-1 rounded-lg"><b><?php echo e($totalPoints); ?></b> poin total</span>
            <span id="answered-badge" class="bg-green-100 text-green-700 px-3 py-1 rounded-lg font-semibold">
                <span id="answered-count"><?php echo e($initialAnswered); ?></span>/<?php echo e($totalQuestions); ?> dijawab
            </span>
        </div>
    </div>

    
    <div class="bg-blue-50 border-l-4 border-blue-500 px-5 py-3 rounded-r-xl mb-6 text-sm text-blue-800">
        <b>Petunjuk:</b>
        Satu soal ditampilkan per halaman. Gunakan tombol <b>Mundur</b> / <b>Lanjut</b> atau klik nomor soal
        untuk berpindah. Nomor <span class="font-semibold text-green-700">hijau</span> berarti sudah dijawab,
        <span class="font-semibold text-gray-600">abu-abu</span> belum dijawab, dan
        <span class="font-semibold text-blue-700">biru</span> adalah soal yang sedang aktif.
        Jawaban tersimpan otomatis saat Anda berpindah soal.
    </div>

    <div class="grid gap-6 lg:grid-cols-4">

        
        <aside class="lg:col-span-1 bg-white border border-gray-200 rounded-2xl shadow-sm p-4 h-fit lg:sticky lg:top-20">
            <div class="flex items-center justify-between mb-3">
                <h2 class="font-bold text-gray-800 text-sm">Navigasi Soal</h2>
                <span class="text-xs text-gray-500">
                    <span id="answered-count-sidebar"><?php echo e($initialAnswered); ?></span>/<?php echo e($totalQuestions); ?>

                </span>
            </div>

            <div class="grid grid-cols-8 sm:grid-cols-10 lg:grid-cols-5 gap-2" id="question-nav">
                <?php $__currentLoopData = $questions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $question): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $navAnswer = $answers[$question->id] ?? null;
                        $navAnswered = $navAnswer && (trim($navAnswer->answer_text ?? '') !== '' || $navAnswer->selected_option);
                    ?>
                    <button type="button"
                            class="nav-question h-9 rounded-lg text-xs font-bold transition <?php echo e($navAnswered ? 'answered' : ''); ?>"
                            data-index="<?php echo e($loop->index); ?>"
                            data-question-id="<?php echo e($question->id); ?>"
                            onclick="goToQuestion(<?php echo e($loop->index); ?>)">
                        <?php echo e($question->number); ?>

                    </button>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <div class="mt-4 space-y-1.5 text-xs text-gray-500">
                <div class="flex items-center gap-2">
                    <span class="w-3 h-3 rounded bg-green-200 border border-green-300"></span> Sudah dijawab
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-3 h-3 rounded bg-gray-100 border border-gray-200"></span> Belum dijawab
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-3 h-3 rounded bg-blue-600"></span> Soal aktif
                </div>
            </div>
        </aside>

        
        <div class="lg:col-span-3">
            <div id="question-stage" class="scroll-mt-24">
                <?php $__currentLoopData = $questions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $question): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $answer = $answers[$question->id] ?? null;
                        $answered = $answer && (trim($answer->answer_text ?? '') !== '' || $answer->selected_option);
                    ?>

                    <div class="question-card bg-white border rounded-2xl p-5 shadow-sm transition-all duration-200
                                <?php echo e($answered ? 'border-green-400' : 'border-gray-200'); ?> <?php echo e($loop->first ? '' : 'hidden'); ?>"
                         id="card-<?php echo e($question->id); ?>"
                         data-index="<?php echo e($loop->index); ?>">

                        <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                            <span class="section-<?php echo e($question->section); ?> text-xs font-bold tracking-widest uppercase px-3 py-1 rounded-full">
                                Bagian — <?php echo e($question->section_label); ?>

                            </span>
                            <span class="text-xs font-semibold text-gray-400">
                                Soal <?php echo e($loop->iteration); ?> dari <?php echo e($totalQuestions); ?>

                            </span>
                        </div>

                        
                        <div class="flex items-start gap-3 mb-4">
                            <div class="flex-shrink-0 w-9 h-9 num-<?php echo e($question->section); ?> rounded-full flex items-center justify-center text-white font-bold text-sm">
                                <?php echo e($question->number); ?>

                            </div>
                            <div class="flex-1">
                                <div class="flex items-start justify-between gap-2">
                                    <p class="text-sm leading-relaxed text-gray-800 whitespace-pre-line"><?php echo e($question->question_text); ?></p>
                                    <div class="flex-shrink-0 flex items-center gap-2">
                                        <span class="text-xs bg-gray-100 text-gray-500 px-2 py-0.5 rounded-lg"><?php echo e($question->type_label); ?></span>
                                        <span class="text-xs font-bold bg-gray-100 text-gray-500 px-2 py-0.5 rounded-lg"><?php echo e($question->points); ?> poin</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        
                        <div class="ml-12">
                            <?php if($question->type === 'pilihan_ganda' && !empty($question->options)): ?>
                                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Pilih jawaban Anda:</label>
                                <div class="space-y-2">
                                    <?php $__currentLoopData = $question->options; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $letter => $optionText): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <label class="flex items-start gap-3 p-3 border rounded-xl cursor-pointer transition hover:bg-blue-50 <?php echo e(($answer && $answer->selected_option === $letter) ? 'border-blue-500 bg-blue-50' : 'border-gray-200'); ?>"
                                           id="option-<?php echo e($question->id); ?>-<?php echo e($letter); ?>">
                                        <input type="radio" name="option_<?php echo e($question->id); ?>" value="<?php echo e($letter); ?>"
                                               <?php echo e(($answer && $answer->selected_option === $letter) ? 'checked' : ''); ?>

                                               class="mt-1 option-radio"
                                               data-question-id="<?php echo e($question->id); ?>"
                                               onchange="selectOption(<?php echo e($question->id); ?>, '<?php echo e($letter); ?>')">
                                        <div>
                                            <span class="font-bold text-blue-700"><?php echo e($letter); ?>.</span>
                                            <span class="text-sm text-gray-700"><?php echo e($optionText); ?></span>
                                        </div>
                                    </label>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>

                            <?php elseif($question->type === 'coding'): ?>
                                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Jawaban Anda:</label>
                                <textarea
                                    id="answer-<?php echo e($question->id); ?>"
                                    class="answer-textarea w-full border rounded-xl p-3 text-sm resize-none focus:outline-none focus:ring-2 focus:ring-blue-400 font-mono transition-colors <?php echo e($answered ? 'border-green-400 bg-green-50' : 'border-gray-300'); ?>"
                                    rows="8"
                                    placeholder="Tuliskan kode Anda di sini..."
                                    data-question-id="<?php echo e($question->id); ?>"
                                ><?php echo e($answer->answer_text ?? ''); ?></textarea>

                            <?php else: ?>
                                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Jawaban Anda:</label>
                                <textarea
                                    id="answer-<?php echo e($question->id); ?>"
                                    class="answer-textarea w-full border rounded-xl p-3 text-sm resize-none focus:outline-none focus:ring-2 focus:ring-blue-400 transition-colors <?php echo e($answered ? 'border-green-400 bg-green-50' : 'border-gray-300'); ?>"
                                    rows="5"
                                    placeholder="Tuliskan jawaban Anda di sini..."
                                    data-question-id="<?php echo e($question->id); ?>"
                                ><?php echo e($answer->answer_text ?? ''); ?></textarea>
                            <?php endif; ?>

                            <div class="flex items-center justify-between mt-2">
                                <span class="save-status text-xs text-gray-400" id="status-<?php echo e($question->id); ?>">
                                    <?php if($answered): ?> ✅ Tersimpan <?php else: ?> Belum dijawab <?php endif; ?>
                                </span>
                                <button type="button"
                                        onclick="saveAnswer(<?php echo e($question->id); ?>)"
                                        class="text-xs bg-blue-600 hover:bg-blue-700 text-white px-4 py-1.5 rounded-lg transition font-semibold">
                                    💾 Simpan
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            
            <div class="flex items-center justify-between gap-3 mt-5">
                <button type="button" id="prev-btn" onclick="goPrev()"
                        class="text-sm font-semibold px-5 py-2.5 rounded-xl transition bg-gray-100 text-gray-700 hover:bg-gray-200">
                    ← Mundur
                </button>
                <span id="position-indicator" class="text-xs font-semibold text-gray-500"></span>
                <button type="button" id="next-btn" onclick="goNext()"
                        class="text-sm font-bold px-6 py-2.5 rounded-xl transition text-white shadow bg-blue-600 hover:bg-blue-700">
                    Lanjut →
                </button>
            </div>

            
            <div class="mt-8 bg-white border-2 border-gray-200 rounded-2xl p-6 text-center shadow-sm">
                <h2 class="font-bold text-gray-800 mb-1">Selesai Mengerjakan?</h2>
                <p class="text-sm text-gray-500 mb-4">Pastikan semua jawaban sudah tersimpan sebelum klik Selesai.</p>
                <a href="<?php echo e(route('ujian.selesai', $exam->code)); ?>"
                   onclick="return confirm('Apakah Anda yakin ingin mengakhiri ujian? Tindakan ini tidak dapat dibatalkan.')"
                   class="inline-block bg-red-600 hover:bg-red-700 text-white font-bold px-8 py-3 rounded-xl transition text-sm shadow-md">
                    🏁 Selesai Ujian
                </a>
            </div>
        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
const CSRF       = document.querySelector('meta[name="csrf-token"]').content;
const EXAM_CODE  = '<?php echo e($exam->code); ?>';
const FINISH_URL = '<?php echo e(route("ujian.selesai", $exam->code)); ?>';
let   elapsed    = <?php echo e($session->elapsed_seconds); ?>;
let   timerStart = Date.now();
const EXAM_DURATION = <?php echo e($exam->duration_minutes * 60); ?>;

const cards = Array.from(document.querySelectorAll('.question-card'));
const navButtons = Array.from(document.querySelectorAll('.nav-question'));
let currentIndex = 0;

// ─── Timer ──────────────────────────────────────────────
function formatTime(sec) {
    if (sec <= 0) return '00:00:00';
    const h = Math.floor(sec / 3600);
    const m = Math.floor((sec % 3600) / 60);
    const s = sec % 60;
    return [h, m, s].map(v => String(v).padStart(2, '0')).join(':');
}

const display = document.getElementById('timer-display');
function updateTimer() {
    const now = Date.now();
    const delta = Math.floor((now - timerStart) / 1000);
    const current = elapsed + delta;
    const remaining = Math.max(0, EXAM_DURATION - current);

    if (display) {
        display.textContent = formatTime(remaining);

        if (remaining <= 300) {
            display.classList.add('timer-warning', 'bg-red-600');
            display.classList.remove('bg-blue-800', 'bg-yellow-600');
        } else if (remaining <= 600) {
            display.classList.add('bg-yellow-600');
            display.classList.remove('bg-blue-800');
        }

        if (remaining === 0) {
            clearInterval(timerInterval);
            alert('⏰ Waktu ujian telah habis! Anda akan diarahkan ke halaman submit.');
            window.location.href = FINISH_URL;
        }
    }
}

const timerInterval = setInterval(updateTimer, 1000);
updateTimer();

// Sync ke server setiap 30 detik
setInterval(() => {
    const delta = Math.floor((Date.now() - timerStart) / 1000);
    const current = elapsed + delta;
    fetch(`/ujian/${EXAM_CODE}/sync-timer`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF },
        body: JSON.stringify({ elapsed: current }),
    });
}, 30000);

// ─── Navigasi soal ───────────────────────────────────────
function isAnsweredQuestion(questionId) {
    const textarea = document.getElementById('answer-' + questionId);
    if (textarea) return textarea.value.trim() !== '';

    const checked = document.querySelector(`input[name="option_${questionId}"]:checked`);
    return !!checked;
}

function refreshNav() {
    navButtons.forEach((btn, index) => {
        const questionId = parseInt(btn.dataset.questionId);
        btn.classList.toggle('answered', isAnsweredQuestion(questionId));
        btn.classList.toggle('current', index === currentIndex);
    });

    updateAnsweredCount();

    const position = document.getElementById('position-indicator');
    if (position) position.textContent = `Soal ${currentIndex + 1} dari ${cards.length}`;

    const prev = document.getElementById('prev-btn');
    const next = document.getElementById('next-btn');

    if (prev) {
        prev.disabled = currentIndex === 0;
        prev.classList.toggle('opacity-50', currentIndex === 0);
        prev.classList.toggle('cursor-not-allowed', currentIndex === 0);
    }

    if (next) {
        if (currentIndex === cards.length - 1) {
            next.textContent = 'Selesai Ujian →';
            next.classList.remove('bg-blue-600', 'hover:bg-blue-700');
            next.classList.add('bg-red-600', 'hover:bg-red-700');
        } else {
            next.textContent = 'Lanjut →';
            next.classList.remove('bg-red-600', 'hover:bg-red-700');
            next.classList.add('bg-blue-600', 'hover:bg-blue-700');
        }
    }
}

function showQuestion(index, scroll = true) {
    if (index < 0 || index >= cards.length) return;

    currentIndex = index;
    cards.forEach((card, i) => card.classList.toggle('hidden', i !== index));
    history.replaceState(null, '', '#soal-' + (index + 1));
    refreshNav();

    if (scroll) {
        document.getElementById('question-stage')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
}

function saveCurrentIfNeeded() {
    const card = cards[currentIndex];
    if (!card) return;

    const questionId = parseInt(card.id.replace('card-', ''));
    const textarea = document.getElementById('answer-' + questionId);

    if (textarea && textarea.value.trim() !== '') {
        saveAnswer(questionId);
    }
}

function goToQuestion(index) {
    if (index === currentIndex) return;
    saveCurrentIfNeeded();
    showQuestion(index);
}

function goPrev() {
    if (currentIndex <= 0) return;
    saveCurrentIfNeeded();
    showQuestion(currentIndex - 1);
}

function goNext() {
    if (currentIndex >= cards.length - 1) {
        if (confirm('Apakah Anda yakin ingin mengakhiri ujian? Tindakan ini tidak dapat dibatalkan.')) {
            window.location.href = FINISH_URL;
        }
        return;
    }

    saveCurrentIfNeeded();
    showQuestion(currentIndex + 1);
}

// ─── Auto-save on blur ───────────────────────────────────
document.querySelectorAll('.answer-textarea').forEach(textarea => {
    textarea.addEventListener('blur', () => {
        saveAnswer(parseInt(textarea.dataset.questionId));
    });
    textarea.addEventListener('input', () => {
        const qid = parseInt(textarea.dataset.questionId);
        const statusEl = document.getElementById('status-' + qid);
        if (statusEl) {
            statusEl.textContent = '⏳ Belum disimpan...';
            statusEl.className = 'save-status text-xs text-gray-400';
        }
    });
});

// ─── Select Option (PG) ──────────────────────────────────
function selectOption(questionId, letter) {
    document.querySelectorAll(`[id^="option-${questionId}-"]`).forEach(el => {
        el.classList.remove('border-blue-500', 'bg-blue-50');
        el.classList.add('border-gray-200');
    });
    const selected = document.getElementById(`option-${questionId}-${letter}`);
    if (selected) {
        selected.classList.add('border-blue-500', 'bg-blue-50');
        selected.classList.remove('border-gray-200');
    }

    saveAnswer(questionId, letter);
}

// ─── Save Answer ─────────────────────────────────────────
async function saveAnswer(questionId, selectedOption = null) {
    const textarea = document.getElementById('answer-' + questionId);
    const statusEl = document.getElementById('status-' + questionId);
    const card = document.getElementById('card-' + questionId);

    const body = { question_id: questionId };

    if (textarea) {
        body.answer_text = textarea.value;
    }
    if (selectedOption) {
        body.selected_option = selectedOption;
    } else {
        const checked = document.querySelector(`input[name="option_${questionId}"]:checked`);
        if (checked) body.selected_option = checked.value;
    }

    if (statusEl) statusEl.textContent = '💾 Menyimpan...';

    try {
        const res = await fetch(`/ujian/${EXAM_CODE}/jawab`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF },
            body: JSON.stringify(body),
        });

        const data = await res.json();
        if (data.success) {
            if (statusEl) {
                statusEl.textContent = '✅ Tersimpan';
                statusEl.className = 'save-status text-xs text-green-600';
            }
            if (card) {
                card.classList.add('border-green-400');
                card.classList.remove('border-gray-200');
            }
            if (textarea && textarea.value.trim() !== '') {
                textarea.classList.add('border-green-400', 'bg-green-50');
                textarea.classList.remove('border-gray-300');
            }
            refreshNav();
        } else {
            if (statusEl) {
                statusEl.textContent = '❌ Gagal disimpan';
                statusEl.className = 'save-status text-xs text-red-600';
            }
        }
    } catch (e) {
        if (statusEl) {
            statusEl.textContent = '❌ Error jaringan';
            statusEl.className = 'save-status text-xs text-red-600';
        }
    }
}

function updateAnsweredCount() {
    let filled = 0;

    document.querySelectorAll('.answer-textarea').forEach(t => {
        if (t.value.trim() !== '') filled++;
    });

    document.querySelectorAll('.option-radio').forEach(radio => {
        if (radio.checked) {
            const qid = radio.dataset.questionId;
            const textarea = document.getElementById('answer-' + qid);
            if (!textarea) filled++;
        }
    });

    const counter = document.getElementById('answered-count');
    if (counter) counter.textContent = filled;

    const sidebarCounter = document.getElementById('answered-count-sidebar');
    if (sidebarCounter) sidebarCounter.textContent = filled;
}

// ─── Init navigasi ───────────────────────────────────────
(function initNavigation() {
    if (!cards.length) return;

    const match = location.hash.match(/^#soal-(\d+)$/);
    if (match) {
        const index = parseInt(match[1]) - 1;
        if (index >= 0 && index < cards.length) {
            currentIndex = index;
        }
    }

    cards.forEach((card, index) => card.classList.toggle('hidden', index !== currentIndex));
    refreshNav();
})();

// ─── Before unload: sync timer ───────────────────────────
window.addEventListener('beforeunload', () => {
    const delta = Math.floor((Date.now() - timerStart) / 1000);
    const current = elapsed + delta;
    navigator.sendBeacon(`/ujian/${EXAM_CODE}/sync-timer`,
        JSON.stringify({ elapsed: current, _token: CSRF }));
});

// ─── Anti-copy protection ─────────────────────────────────
document.addEventListener('contextmenu', e => {
    if (e.target.closest('.question-card') && !e.target.closest('.answer-textarea')) {
        e.preventDefault();
    }
});

document.addEventListener('keydown', e => {
    if (e.target.closest('.answer-textarea')) return;
    if ((e.ctrlKey || e.metaKey) && ['c','x','a','p','s'].includes(e.key.toLowerCase())) {
        e.preventDefault();
        e.stopPropagation();
    }
    if (e.key === 'PrintScreen' || e.key === 'F12') {
        e.preventDefault();
    }
});

document.querySelectorAll('.question-card').forEach(card => {
    card.addEventListener('copy', e => {
        if (!e.target.closest('.answer-textarea')) {
            e.preventDefault();
        }
    });
    card.addEventListener('cut', e => e.preventDefault());
    card.addEventListener('selectstart', e => {
        if (!e.target.closest('.answer-textarea')) {
            e.preventDefault();
        }
    });
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\uas-pemrograman-web\resources\views\exam\index.blade.php ENDPATH**/ ?>