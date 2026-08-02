<?php

namespace Database\Seeders;

use App\Enums\ContentType;
use App\Enums\UnitStatus;
use App\Models\Content;
use App\Models\ContentProgress;
use App\Models\Enrollment;
use App\Models\TeachingAssignment;
use App\Models\Unit;
use Illuminate\Database\Seeder;

class DemoContentsSeeder extends Seeder
{
    public function run(): void
    {
        $assignments = TeachingAssignment::with(['parallel', 'teacher'])->get();

        $unitsTemplates = [
            [
                'title' => 'Unidad 1: Comprensión y Análisis de Textos Narrativos',
                'description' => 'Estrategias de lectura crítica, análisis de mitos, leyendas y narrativa ecuatoriana contemporánea.',
                'position' => 1,
                'status' => UnitStatus::PUBLISHED,
                'contents' => [
                    [
                        'title' => 'Guía de Lectura: El Cuento Contemporáneo',
                        'type' => ContentType::READING,
                        'body' => 'Texto pedagógico sobre la estructura del cuento: planteamiento, nudo, clímax y desenlace.',
                        'url' => null,
                        'position' => 1,
                        'published_at' => '2026-09-05 08:00:00',
                    ],
                    [
                        'title' => 'Recursos Narrativos y Figuras Literarias',
                        'type' => ContentType::TEXT,
                        'body' => 'Explicación detallada de la metáfora, símil, personificación e hipérbole en los textos narrativos.',
                        'url' => null,
                        'position' => 2,
                        'published_at' => '2026-09-08 08:00:00',
                    ],
                    [
                        'title' => 'Biblioteca Digital de Literatura Latinoamericana',
                        'type' => ContentType::LINK,
                        'body' => null,
                        'url' => 'https://www.biblioteca.org/literatura',
                        'position' => 3,
                        'published_at' => '2026-09-12 08:00:00',
                    ],
                ],
            ],
            [
                'title' => 'Unidad 2: Géneros Literarios y Expresión Poética',
                'description' => 'Estudio del género lírico, estructura de versos, estrofas y figuras estilísticas en la poesía.',
                'position' => 2,
                'status' => UnitStatus::PUBLISHED,
                'contents' => [
                    [
                        'title' => 'Introducción a la Poesía y Métrica',
                        'type' => ContentType::READING,
                        'body' => 'Lectura guiada sobre el ritmo, la rima asonante/consonante y la medida de versos en el género lírico.',
                        'url' => null,
                        'position' => 1,
                        'published_at' => '2026-10-01 08:00:00',
                    ],
                    [
                        'title' => 'Análisis Poético de Autores Latinoamericanos',
                        'type' => ContentType::TEXT,
                        'body' => 'Estudio de obras líricas destacadas en Ecuador e Hispanoamérica durante el siglo XX.',
                        'url' => null,
                        'position' => 2,
                        'published_at' => '2026-10-05 08:00:00',
                    ],
                    [
                        'title' => 'Portal de Antologías Poéticas Educativas',
                        'type' => ContentType::LINK,
                        'body' => null,
                        'url' => 'https://www.poesiaeducativa.org',
                        'position' => 3,
                        'published_at' => '2026-10-10 08:00:00',
                    ],
                ],
            ],
            [
                'title' => 'Unidad 3: Ortografía, Gramática y Reglas de Acentuación',
                'description' => 'Normas de acentuación diacrítica, uso de mayúsculas y corrección de vicios sintácticos.',
                'position' => 3,
                'status' => UnitStatus::PUBLISHED,
                'contents' => [
                    [
                        'title' => 'Reglas de Acentuación Diacrítica y Ortografía',
                        'type' => ContentType::READING,
                        'body' => 'Diferenciación de tildes diacríticas en monosílabos y palabras complejas.',
                        'url' => null,
                        'position' => 1,
                        'published_at' => '2026-11-01 08:00:00',
                    ],
                    [
                        'title' => 'Signos de Puntuación y Vicios del Lenguaje',
                        'type' => ContentType::TEXT,
                        'body' => 'Uso correcto de la coma, punto y coma, dequeísmo y barbarismos en textos redactados.',
                        'url' => null,
                        'position' => 2,
                        'published_at' => '2026-11-05 08:00:00',
                    ],
                    [
                        'title' => 'Diccionario de la Real Academia Española',
                        'type' => ContentType::LINK,
                        'body' => null,
                        'url' => 'https://www.rae.es',
                        'position' => 3,
                        'published_at' => '2026-11-10 08:00:00',
                    ],
                ],
            ],
            [
                'title' => 'Unidad 4: Producción de Textos Argumentativos y Ensayos',
                'description' => 'Borrador: Estructura del ensayo académico, formulación de tesis y técnicas de contraargumentación.',
                'position' => 4,
                'status' => UnitStatus::DRAFT,
                'contents' => [
                    [
                        'title' => 'Estructura del Ensayo Académico',
                        'type' => ContentType::TEXT,
                        'body' => 'Borrador de guía técnica para la estructuración de la tesis central.',
                        'url' => null,
                        'position' => 1,
                        'published_at' => null,
                    ],
                    [
                        'title' => 'Citación y Referencias Normas APA',
                        'type' => ContentType::READING,
                        'body' => 'Borrador sobre el uso de citas textuales y referencias bibliográficas.',
                        'url' => null,
                        'position' => 2,
                        'published_at' => null,
                    ],
                    [
                        'title' => 'Guía de Conectores Lógicos',
                        'type' => ContentType::TEXT,
                        'body' => 'Listado de conectores argumentativos y marcadores textuales.',
                        'url' => null,
                        'position' => 3,
                        'published_at' => null,
                    ],
                ],
            ],
        ];

        foreach ($assignments as $assignment) {
            $enrolledStudents = Enrollment::where('parallel_id', $assignment->parallel_id)
                ->pluck('student_id')
                ->values();

            foreach ($unitsTemplates as $uData) {
                $unit = Unit::firstOrCreate(
                    [
                        'teaching_assignment_id' => $assignment->id,
                        'title' => $uData['title'],
                    ],
                    [
                        'description' => $uData['description'],
                        'position' => $uData['position'],
                        'status' => $uData['status'],
                    ]
                );

                $createdContents = [];
                foreach ($uData['contents'] as $cData) {
                    $content = Content::firstOrCreate(
                        [
                            'unit_id' => $unit->id,
                            'title' => $cData['title'],
                        ],
                        [
                            'type' => $cData['type'],
                            'body' => $cData['body'],
                            'url' => $cData['url'],
                            'file_path' => null, // Sin rutas ficticias
                            'position' => $cData['position'],
                            'published_at' => $cData['published_at'],
                        ]
                    );

                    if ($cData['published_at'] !== null) {
                        $createdContents[] = $content;
                    }
                }

                // Generación de avance sintético para las unidades publicadas
                if ($unit->status === UnitStatus::PUBLISHED && count($createdContents) > 0) {
                    foreach ($enrolledStudents as $index => $studentId) {
                        // Tiers de progreso:
                        // Estudiantes 0..7 (1-8): completan todos los contenidos de la unidad
                        // Estudiantes 8..15 (9-16): completan 2 de los 3 contenidos
                        // Estudiantes 16..23 (17-24): completan 1 o 0 contenidos
                        $contentsToComplete = [];
                        if ($index < 8) {
                            $contentsToComplete = $createdContents;
                        } elseif ($index < 16) {
                            $contentsToComplete = array_slice($createdContents, 0, 2);
                        } else {
                            $contentsToComplete = array_slice($createdContents, 0, 1);
                        }

                        foreach ($contentsToComplete as $contentObj) {
                            ContentProgress::firstOrCreate([
                                'content_id' => $contentObj->id,
                                'student_id' => $studentId,
                            ], [
                                'completed_at' => now()->subDays(rand(1, 15)),
                            ]);
                        }
                    }
                }
            }
        }
    }
}
