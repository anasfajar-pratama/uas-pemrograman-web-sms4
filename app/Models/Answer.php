<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Answer extends Model
{
    protected $fillable = [
        'user_id',
        'question_id',
        'answer_text',
        'selected_option',
        'estimated_score',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function question()
    {
        return $this->belongsTo(Question::class);
    }

    public function getSelectedOptionTextAttribute(): ?string
    {
        if (!$this->selected_option || $this->question?->type !== 'pilihan_ganda') {
            return null;
        }

        return $this->question->options[$this->selected_option] ?? null;
    }

    public function calculateEstimatedScore(): float
    {
        $question = $this->question;
        $maxPoints = $question->points ?? 5;

        if ($question->type === 'pilihan_ganda') {
            return $this->selected_option === $question->answer_key ? $maxPoints : 0;
        }

        // isian & coding
        $answerText = trim((string) $this->answer_text);
        if ($answerText === '') {
            return 0;
        }

        // Jawaban yang persis sama dengan kunci mendapat nilai penuh.
        $exactMatch = $question->type === 'isian'
            ? $this->normalizeText($answerText, true) === $this->normalizeText((string) $question->answer_key, true)
            : $this->normalizeText($answerText) === $this->normalizeText((string) $question->answer_key);

        if ($exactMatch) {
            return $maxPoints;
        }

        $keywords = $question->keywords ?? [];
        if (empty($keywords)) {
            return 0;
        }

        $answerLower = mb_strtolower($answerText);
        $matched = 0;

        foreach ($keywords as $kw) {
            if (str_contains($answerLower, mb_strtolower($kw))) {
                $matched++;
            }
        }

        $ratio = $matched / count($keywords);

        if ($ratio >= 0.8) {
            return $maxPoints;
        } elseif ($ratio >= 0.5) {
            return round($maxPoints * 0.6, 1);
        } elseif ($ratio >= 0.2) {
            return round($maxPoints * 0.3, 1);
        } elseif ($ratio > 0) {
            return round($maxPoints * 0.1, 1);
        }

        return 0;
    }

    private function normalizeText(string $text, bool $stripPunctuation = false): string
    {
        $text = mb_strtolower(trim($text));
        $text = preg_replace('/\s+/u', ' ', $text);

        if ($stripPunctuation) {
            $text = preg_replace('/[^\p{L}\p{N}\s]/u', '', $text);
        }

        return trim($text);
    }
}
