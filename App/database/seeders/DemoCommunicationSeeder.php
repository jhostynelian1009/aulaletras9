<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Enrollment;
use App\Models\Forum;
use App\Models\ForumPost;
use App\Models\Message;
use App\Models\TeachingAssignment;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoCommunicationSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@aulaletras.test')->first();
        $rector = User::where('email', 'rector@aulaletras.test')->first();

        // 1. Anuncios Globales
        if ($admin) {
            Announcement::firstOrCreate(
                [
                    'title' => 'Bienvenida Oficial al Periodo Académico 2026-2027',
                    'author_id' => $admin->id,
                ],
                [
                    'parallel_id' => null,
                    'body' => 'Estimada comunidad educativa de AulaLetras 9, les damos la bienvenida al nuevo año lectivo. Recordamos revisar los horarios y guías de estudio.',
                    'published_at' => now()->subDays(15),
                    'expires_at' => now()->addDays(45),
                ]
            );

            Announcement::firstOrCreate(
                [
                    'title' => 'Inauguración del Periodo Lectivo',
                    'author_id' => $admin->id,
                ],
                [
                    'parallel_id' => null,
                    'body' => 'Comunicado de la ceremonia de inauguración efectuada al inicio del año escolar.',
                    'published_at' => now()->subDays(40),
                    'expires_at' => now()->subDays(10), // Anuncio vencido
                ]
            );
        }

        if ($rector) {
            Announcement::firstOrCreate(
                [
                    'title' => 'Lineamientos Académicos y Código de Convivencia',
                    'author_id' => $rector->id,
                ],
                [
                    'parallel_id' => null,
                    'body' => 'Rectorado recuerda los valores institucionales y la importancia de la honestidad académica en la entrega de tareas.',
                    'published_at' => now()->subDays(10),
                    'expires_at' => now()->addDays(50),
                ]
            );
        }

        // 2. Anuncios por Paralelo, Foros y Mensajería Aislada
        $assignments = TeachingAssignment::with(['parallel', 'teacher'])->get();

        foreach ($assignments as $assignment) {
            $teacher = $assignment->teacher;
            $parallel = $assignment->parallel;

            $students = Enrollment::where('parallel_id', $parallel->id)
                ->with('student')
                ->get()
                ->pluck('student')
                ->filter();

            // Anuncio por paralelo
            Announcement::firstOrCreate(
                [
                    'title' => "Recordatorio de Actividades — {$parallel->name}",
                    'author_id' => $teacher->id,
                    'parallel_id' => $parallel->id,
                ],
                [
                    'body' => "Estimados estudiantes de {$parallel->name}, recuerden revisar la Unidad 1 y completar los cuestionarios pendientes.",
                    'published_at' => now()->subDays(5),
                    'expires_at' => now()->addDays(20),
                ]
            );

            // Foros por Unidad
            $units = Unit::where('teaching_assignment_id', $assignment->id)->get();
            foreach ($units as $uIdx => $unit) {
                if ($unit->status->value === 'published') {
                    $isLocked = ($uIdx === 1); // Unidad 2 foro bloqueado

                    $forum = Forum::firstOrCreate(
                        [
                            'unit_id' => $unit->id,
                            'title' => 'Foro de Discusión: '.($uIdx === 0 ? 'La Narrativa y sus Personajes' : 'Expresión Poética e Identidad'),
                        ],
                        [
                            'description' => "Espacio de debate académico para compartir reflexiones sobre los contenidos de la {$unit->title}.",
                            'created_by' => $teacher->id,
                            'locked' => $isLocked,
                        ]
                    );

                    // Publicación inicial del docente
                    $teacherPost = ForumPost::firstOrCreate(
                        [
                            'forum_id' => $forum->id,
                            'user_id' => $teacher->id,
                            'parent_id' => null,
                        ],
                        [
                            'body' => 'Bienvenidos al foro. Por favor compartan su opinión respondiendo a la pregunta central planteada en la guía.',
                        ]
                    );

                    // Respuestas de estudiantes del paralelo
                    $sampleStudents = $students->take(3);
                    foreach ($sampleStudents as $studentObj) {
                        $studentPost = ForumPost::firstOrCreate(
                            [
                                'forum_id' => $forum->id,
                                'user_id' => $studentObj->id,
                                'parent_id' => $teacherPost->id,
                            ],
                            [
                                'body' => "Considero que los elementos estudiados en la {$unit->title} nos permiten comprender de mejor manera el mensaje del autor.",
                            ]
                        );

                        // Réplica del docente
                        ForumPost::firstOrCreate(
                            [
                                'forum_id' => $forum->id,
                                'user_id' => $teacher->id,
                                'parent_id' => $studentPost->id,
                            ],
                            [
                                'body' => "Excelente aporte, {$studentObj->name}. Buen análisis reflexivo.",
                            ]
                        );
                    }
                }
            }

            // Mensajería directa aislada académicamente (solo entre docente y sus estudiantes matriculados)
            if ($students->count() >= 2) {
                $st1 = $students->get(0);
                $st2 = $students->get(1);

                // Mensaje 1: Docente -> Estudiante 1 (Leído)
                Message::firstOrCreate(
                    [
                        'sender_id' => $teacher->id,
                        'recipient_id' => $st1->id,
                        'subject' => 'Consulta sobre avance en plataforma',
                    ],
                    [
                        'body' => "Estimado/a {$st1->name}, felicitaciones por su constante cumplimiento de las actividades de la asignatura.",
                        'read_at' => now()->subHours(10),
                    ]
                );

                // Mensaje 2: Estudiante 1 -> Docente (Leído)
                Message::firstOrCreate(
                    [
                        'sender_id' => $st1->id,
                        'recipient_id' => $teacher->id,
                        'subject' => 'Re: Consulta sobre avance en plataforma',
                    ],
                    [
                        'body' => 'Muchas gracias por sus comentarios, profesor. Continuaré atenta/o a las guías.',
                        'read_at' => now()->subHours(4),
                    ]
                );

                // Mensaje 3: Docente -> Estudiante 2 (No leído / Pendiente)
                Message::firstOrCreate(
                    [
                        'sender_id' => $teacher->id,
                        'recipient_id' => $st2->id,
                        'subject' => 'Recordatorio de tareas por calificar',
                    ],
                    [
                        'body' => "Estimado/a {$st2->name}, le solicito revisar su bandeja de entregas para completar la actividad 1.",
                        'read_at' => null,
                    ]
                );
            }
        }
    }
}
