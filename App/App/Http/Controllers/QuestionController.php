<?php

namespace App\Http\Controllers;

use App\Enums\QuestionType;
use App\Models\Activity;
use App\Models\Question;
use App\Models\QuestionOption;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class QuestionController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $activity = Activity::findOrFail($request->input('activity_id'));

        Gate::authorize('update', $activity);

        $type = $request->input('type');

        $validated = $request->validate([
            'activity_id' => ['required', 'exists:activities,id'],
            'prompt' => ['required', 'string'],
            'type' => ['required', Rule::enum(QuestionType::class)],
            'points' => ['required', 'numeric', 'gt:0'],
            'position' => ['required', 'integer', 'min:1'],
            'correct_text' => [$type === QuestionType::FILL_BLANK->value ? 'required' : 'nullable', 'string'],
            'options' => [$type !== QuestionType::FILL_BLANK->value ? 'required' : 'nullable', 'array'],
            'options.*.text' => ['required_with:options', 'string'],
            'options.*.is_correct' => ['nullable', 'boolean'],
        ]);

        $this->validateQuestionStructure($type, $request->input('options', []));

        DB::transaction(function () use ($validated, $activity, $type, $request) {
            $question = Question::create([
                'activity_id' => $activity->id,
                'prompt' => $validated['prompt'],
                'type' => $validated['type'],
                'points' => $validated['points'],
                'position' => $validated['position'],
                'correct_text' => $type === QuestionType::FILL_BLANK->value ? $validated['correct_text'] : null,
            ]);

            if ($type !== QuestionType::FILL_BLANK->value) {
                foreach ($request->input('options', []) as $idx => $opt) {
                    QuestionOption::create([
                        'question_id' => $question->id,
                        'text' => $opt['text'],
                        'is_correct' => ! empty($opt['is_correct']),
                        'position' => $idx + 1,
                    ]);
                }
            }
        });

        return back()->with('success', 'Pregunta agregada correctamente.');
    }

    public function destroy(Question $question): RedirectResponse
    {
        Gate::authorize('update', $question->activity);

        if ($question->activity->quizAttempts()->count() > 0) {
            return back()->withErrors(['error' => 'No se puede eliminar la pregunta porque el cuestionario ya posee intentos realizados.']);
        }

        $question->delete();

        return back()->with('success', 'Pregunta eliminada correctamente.');
    }

    protected function validateQuestionStructure(string $type, array $options): void
    {
        if ($type === QuestionType::FILL_BLANK->value) {
            return;
        }

        if (empty($options)) {
            throw ValidationException::withMessages(['options' => 'Debe registrar opciones para esta pregunta.']);
        }

        $correctCount = collect($options)->where('is_correct', true)->count();

        if ($type === QuestionType::SINGLE_CHOICE->value || $type === QuestionType::TRUE_FALSE->value) {
            if ($correctCount !== 1) {
                throw ValidationException::withMessages(['options' => 'Las preguntas de opción única o verdadero/falso deben tener exactamente una respuesta correcta.']);
            }
        } elseif ($type === QuestionType::MULTIPLE_CHOICE->value) {
            if (count($options) < 2) {
                throw ValidationException::withMessages(['options' => 'Las preguntas de opción múltiple deben incluir al menos dos opciones.']);
            }
            if ($correctCount < 1) {
                throw ValidationException::withMessages(['options' => 'Las preguntas de opción múltiple deben incluir al menos una respuesta correcta.']);
            }
        }
    }
}
