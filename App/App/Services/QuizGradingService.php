<?php

namespace App\Services;

use App\Enums\QuestionType;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\QuizAnswer;
use App\Models\QuizAttempt;
use Illuminate\Support\Str;

class QuizGradingService
{
    public function normalizeText(?string $text): string
    {
        if ($text === null) {
            return '';
        }

        // Safe multibyte lowercasing, trim, collapse consecutive spaces, keep accents
        $clean = Str::lower(trim($text));
        $clean = preg_replace('/\s+/u', ' ', $clean);

        return $clean;
    }

    public function gradeAnswer(Question $question, ?int $optionId, ?array $selectedOptionIds, ?string $answerText): array
    {
        $type = $question->type->value ?? (string) $question->type;
        $maxPoints = (float) $question->points;
        $isCorrect = false;
        $points = 0.0;
        $finalOptionId = $optionId;

        if ($type === QuestionType::SINGLE_CHOICE->value || $type === QuestionType::TRUE_FALSE->value) {
            if ($finalOptionId) {
                $correctOption = QuestionOption::where('question_id', $question->id)
                    ->where('is_correct', true)
                    ->first();

                if ($correctOption && $correctOption->id === (int) $finalOptionId) {
                    $isCorrect = true;
                    $points = $maxPoints;
                }
            }
        } elseif ($type === QuestionType::MULTIPLE_CHOICE->value) {
            $selectedIds = collect($selectedOptionIds)->map(fn ($id) => (int) $id)->unique()->values();
            $correctIds = QuestionOption::where('question_id', $question->id)
                ->where('is_correct', true)
                ->pluck('id')
                ->map(fn ($id) => (int) $id)
                ->sort()
                ->values();

            $sortedSelected = $selectedIds->sort()->values();

            if ($sortedSelected->toArray() === $correctIds->toArray() && $sortedSelected->isNotEmpty()) {
                $isCorrect = true;
                $points = $maxPoints;
            }
            $finalOptionId = $selectedIds->first();
        } elseif ($type === QuestionType::FILL_BLANK->value) {
            if ($answerText !== null && $question->correct_text !== null) {
                $givenClean = $this->normalizeText($answerText);
                $expectedClean = $this->normalizeText($question->correct_text);

                if ($givenClean === $expectedClean && $givenClean !== '') {
                    $isCorrect = true;
                    $points = $maxPoints;
                }
            }
        }

        return [
            'option_id' => $finalOptionId,
            'answer_text' => $answerText,
            'is_correct' => $isCorrect,
            'points' => $points,
        ];
    }

    public function gradeAndSaveAttempt(QuizAttempt $attempt, array $answersInput): QuizAttempt
    {
        $questions = $attempt->activity->questions;
        $totalScore = 0.0;

        foreach ($questions as $question) {
            $input = $answersInput[$question->id] ?? [];
            $optionId = isset($input['option_id']) ? (int) $input['option_id'] : null;
            $selectedOptionIds = isset($input['selected_options']) ? (array) $input['selected_options'] : null;
            $answerText = isset($input['answer_text']) ? (string) $input['answer_text'] : null;

            $result = $this->gradeAnswer($question, $optionId, $selectedOptionIds, $answerText);

            QuizAnswer::updateOrCreate(
                [
                    'quiz_attempt_id' => $attempt->id,
                    'question_id' => $question->id,
                ],
                [
                    'option_id' => $result['option_id'],
                    'answer_text' => $result['answer_text'],
                    'is_correct' => $result['is_correct'],
                    'points' => $result['points'],
                ]
            );

            $totalScore += $result['points'];
        }

        $attempt->update([
            'score' => round($totalScore, 2),
            'status' => 'completed',
            'submitted_at' => now(),
        ]);

        return $attempt;
    }
}
