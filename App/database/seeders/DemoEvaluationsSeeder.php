<?php

namespace Database\Seeders;

use App\Enums\ActivityStatus;
use App\Enums\ActivityType;
use App\Enums\QuestionType;
use App\Enums\QuizAttemptStatus;
use App\Enums\SubmissionStatus;
use App\Enums\UnitStatus;
use App\Models\Activity;
use App\Models\AssignmentSubmission;
use App\Models\Enrollment;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\QuizAnswer;
use App\Models\QuizAttempt;
use App\Models\TeachingAssignment;
use App\Models\Unit;
use Illuminate\Database\Seeder;

class DemoEvaluationsSeeder extends Seeder
{
    public function run(): void
    {
        $assignments = TeachingAssignment::with(['parallel', 'teacher'])->get();

        foreach ($assignments as $assignment) {
            $teacher = $assignment->teacher;
            $students = Enrollment::where('parallel_id', $assignment->parallel_id)
                ->pluck('student_id')
                ->values();

            $publishedUnits = Unit::where('teaching_assignment_id', $assignment->id)
                ->where('status', UnitStatus::PUBLISHED)
                ->orderBy('position')
                ->get();

            foreach ($publishedUnits as $uIdx => $unit) {
                $unitNum = $uIdx + 1;

                // 1. Cuestionario (QUIZ)
                $quiz = Activity::firstOrCreate(
                    [
                        'unit_id' => $unit->id,
                        'type' => ActivityType::QUIZ,
                        'title' => "Evaluación {$unitNum}: ".($unitNum === 1 ? 'Comprensión Lectora' : ($unitNum === 2 ? 'Géneros Literarios' : 'Gramática y Ortografía')),
                    ],
                    [
                        'description' => "Cuestionario de evaluación objetiva para medir los aprendizajes de la Unidad {$unitNum}.",
                        'max_score' => 10.00,
                        'opens_at' => now()->subDays(15),
                        'due_at' => now()->addDays(15),
                        'attempts_allowed' => 2,
                        'allow_late_submissions' => false,
                        'status' => ActivityStatus::PUBLISHED,
                    ]
                );

                // Preguntas del cuestionario (5 preguntas por cuestionario = 10 puntos)
                $questionsData = [
                    [
                        'prompt' => '¿Cuál es la función principal de la lectura crítica en el análisis narrativo?',
                        'type' => QuestionType::SINGLE_CHOICE,
                        'points' => 2.00,
                        'options' => [
                            ['text' => 'Evaluar y comprender de forma reflexiva las intenciones del autor.', 'is_correct' => true],
                            ['text' => 'Memorizar exactamente cada palabra del texto sin cuestionar.', 'is_correct' => false],
                            ['text' => 'Ignorar las ideas secundarias del cuento.', 'is_correct' => false],
                            ['text' => 'Contar el número de párrafos de la lectura.', 'is_correct' => false],
                        ],
                    ],
                    [
                        'prompt' => 'Seleccione dos recursos estilísticos frecuentes en el género lírico:',
                        'type' => QuestionType::MULTIPLE_CHOICE,
                        'points' => 2.00,
                        'options' => [
                            ['text' => 'Metáfora explícita e implícita', 'is_correct' => true],
                            ['text' => 'Símil o comparación', 'is_correct' => true],
                            ['text' => 'Diagrama de flujo informativo', 'is_correct' => false],
                            ['text' => 'Cálculo estadístico', 'is_correct' => false],
                        ],
                    ],
                    [
                        'prompt' => 'La tilde diacrítica permite diferenciar palabras que se escriben igual pero tienen diferente significado gramatical.',
                        'type' => QuestionType::TRUE_FALSE,
                        'points' => 2.00,
                        'options' => [
                            ['text' => 'Verdadero', 'is_correct' => true],
                            ['text' => 'Falso', 'is_correct' => false],
                        ],
                    ],
                    [
                        'prompt' => 'Complete el espacio en blanco: La _____ consiste en atribuir cualidades humanas a objetos inanimados o animales.',
                        'type' => QuestionType::FILL_BLANK,
                        'correct_text' => 'personificación',
                        'points' => 2.00,
                        'options' => [],
                    ],
                    [
                        'prompt' => '¿Qué elemento forma la estructura dramática principal en el análisis de una obra?',
                        'type' => QuestionType::SINGLE_CHOICE,
                        'points' => 2.00,
                        'options' => [
                            ['text' => 'El conflicto central entre los personajes', 'is_correct' => true],
                            ['text' => 'La tipografía usada en la impresión', 'is_correct' => false],
                            ['text' => 'El índice de contenido del libro', 'is_correct' => false],
                            ['text' => 'La biografía del editor comercial', 'is_correct' => false],
                        ],
                    ],
                ];

                $createdQuestions = [];
                foreach ($questionsData as $qIdx => $qD) {
                    $question = Question::firstOrCreate(
                        [
                            'activity_id' => $quiz->id,
                            'prompt' => $qD['prompt'],
                        ],
                        [
                            'type' => $qD['type'],
                            'correct_text' => $qD['correct_text'] ?? null,
                            'points' => $qD['points'],
                            'position' => $qIdx + 1,
                        ]
                    );

                    $createdOptions = [];
                    foreach ($qD['options'] as $oIdx => $oD) {
                        $opt = QuestionOption::firstOrCreate(
                            [
                                'question_id' => $question->id,
                                'text' => $oD['text'],
                            ],
                            [
                                'is_correct' => $oD['is_correct'],
                                'position' => $oIdx + 1,
                            ]
                        );
                        $createdOptions[] = $opt;
                    }

                    $createdQuestions[] = [
                        'question' => $question,
                        'options' => $createdOptions,
                    ];
                }

                // Intentos de cuestionario para los estudiantes
                foreach ($students as $sIdx => $studentId) {
                    // Tiers de rendimiento:
                    // 0..7 (Altos): score 9.00 - 10.00
                    // 8..15 (Medios): score 6.50 - 8.50
                    // 16..23 (Bajos): score 3.00 - 5.00 o sin intento
                    if ($sIdx >= 20 && $unitNum > 1) {
                        continue; // Dejar algunos de rendimiento bajo sin intento
                    }

                    $targetScore = 10.00;
                    if ($sIdx >= 8 && $sIdx < 16) {
                        $targetScore = 7.00;
                    } elseif ($sIdx >= 16) {
                        $targetScore = 4.00;
                    }

                    $attempt = QuizAttempt::firstOrCreate(
                        [
                            'activity_id' => $quiz->id,
                            'student_id' => $studentId,
                            'number' => 1,
                        ],
                        [
                            'status' => QuizAttemptStatus::GRADED,
                            'score' => $targetScore,
                            'submitted_at' => now()->subDays(rand(2, 10)),
                        ]
                    );

                    // Registrar respuestas coherentes con el puntaje alcanzado
                    foreach ($createdQuestions as $qItem) {
                        $qObj = $qItem['question'];
                        $opts = $qItem['options'];

                        if ($qObj->type === QuestionType::FILL_BLANK) {
                            $isCorrect = ($targetScore >= 6.00);
                            QuizAnswer::firstOrCreate(
                                [
                                    'quiz_attempt_id' => $attempt->id,
                                    'question_id' => $qObj->id,
                                ],
                                [
                                    'option_id' => null,
                                    'answer_text' => $isCorrect ? 'personificación' : 'metáfora',
                                    'is_correct' => $isCorrect,
                                    'points' => $isCorrect ? $qObj->points : 0.00,
                                ]
                            );
                        } else {
                            $correctOpt = collect($opts)->firstWhere('is_correct', true) ?? ($opts[0] ?? null);
                            $incorrectOpt = collect($opts)->firstWhere('is_correct', false) ?? ($opts[0] ?? null);

                            $isCorrect = ($targetScore >= 6.00);
                            $chosenOpt = $isCorrect ? $correctOpt : $incorrectOpt;

                            if ($chosenOpt) {
                                QuizAnswer::firstOrCreate(
                                    [
                                        'quiz_attempt_id' => $attempt->id,
                                        'question_id' => $qObj->id,
                                    ],
                                    [
                                        'option_id' => $chosenOpt->id,
                                        'answer_text' => null,
                                        'is_correct' => $isCorrect,
                                        'points' => $isCorrect ? $qObj->points : 0.00,
                                    ]
                                );
                            }
                        }
                    }
                }

                // 2. Tarea (ASSIGNMENT)
                $task = Activity::firstOrCreate(
                    [
                        'unit_id' => $unit->id,
                        'type' => ActivityType::ASSIGNMENT,
                        'title' => "Tarea {$unitNum}: ".($unitNum === 1 ? 'Análisis Literario Escrito' : ($unitNum === 2 ? 'Composición Poética' : 'Taller Práctico Ortográfico')),
                    ],
                    [
                        'description' => "Redacte un informe escrito aplicando los contenidos estudiados en la Unidad {$unitNum}.",
                        'max_score' => 10.00,
                        'opens_at' => now()->subDays(15),
                        'due_at' => now()->addDays(10),
                        'attempts_allowed' => 1,
                        'allow_late_submissions' => true,
                        'status' => ActivityStatus::PUBLISHED,
                    ]
                );

                // Entregas de tareas
                foreach ($students as $sIdx => $studentId) {
                    if ($sIdx >= 21 && $unitNum > 1) {
                        continue; // Estudiantes sin entregar
                    }

                    if ($sIdx < 8) {
                        // Alto rendimiento
                        AssignmentSubmission::firstOrCreate(
                            [
                                'activity_id' => $task->id,
                                'student_id' => $studentId,
                            ],
                            [
                                'text_answer' => 'Desarrollo del ensayo académico: El texto narrativo analiza críticamente los aspectos estilísticos e ideológicos planteados en la unidad didáctica.',
                                'file_path' => null,
                                'status' => SubmissionStatus::GRADED,
                                'score' => 9.50,
                                'feedback' => 'Excelente trabajo. Demuestra dominio conceptual y excelente redacción.',
                                'graded_by' => $teacher->id,
                                'submitted_at' => now()->subDays(8),
                                'graded_at' => now()->subDays(5),
                            ]
                        );
                    } elseif ($sIdx < 16) {
                        // Rendimiento medio
                        $isGraded = ($sIdx % 2 === 0);
                        AssignmentSubmission::firstOrCreate(
                            [
                                'activity_id' => $task->id,
                                'student_id' => $studentId,
                            ],
                            [
                                'text_answer' => 'Respuesta a la tarea asignada: Se abordaron los principales puntos teóricos requeridos por la consigna docente.',
                                'file_path' => null,
                                'status' => $isGraded ? SubmissionStatus::GRADED : SubmissionStatus::SUBMITTED,
                                'score' => $isGraded ? 7.50 : null,
                                'feedback' => $isGraded ? 'Buen trabajo. Se sugiere profundizar en las conclusiones.' : null,
                                'graded_by' => $isGraded ? $teacher->id : null,
                                'submitted_at' => now()->subDays(4),
                                'graded_at' => $isGraded ? now()->subDays(2) : null,
                            ]
                        );
                    } else {
                        // Rendimiento bajo (algunas calificadas con baja nota)
                        AssignmentSubmission::firstOrCreate(
                            [
                                'activity_id' => $task->id,
                                'student_id' => $studentId,
                            ],
                            [
                                'text_answer' => 'Entrega breve de la tarea.',
                                'file_path' => null,
                                'status' => SubmissionStatus::GRADED,
                                'score' => 4.50,
                                'feedback' => 'Entrega incompleta. Requiere corregir la ortografía y ampliar el contenido.',
                                'graded_by' => $teacher->id,
                                'submitted_at' => now()->subDays(1),
                                'graded_at' => now()->subHours(12),
                            ]
                        );
                    }
                }
            }
        }
    }
}
