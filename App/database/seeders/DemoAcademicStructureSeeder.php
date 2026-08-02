<?php

namespace Database\Seeders;

use App\Enums\EnrollmentStatus;
use App\Models\AcademicYear;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Parallel;
use App\Models\Subject;
use App\Models\TeachingAssignment;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoAcademicStructureSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Año Lectivo, Asignatura y Curso
        $academicYear = AcademicYear::firstOrCreate(
            ['name' => 'Año Lectivo 2026-2027'],
            [
                'starts_at' => '2026-09-01',
                'ends_at' => '2027-06-30',
                'active' => true,
            ]
        );

        $subject = Subject::firstOrCreate(
            ['name' => 'Lengua y Literatura'],
            ['active' => true]
        );

        $course = Course::firstOrCreate(
            ['name' => 'Noveno de EGB'],
            ['level' => '9', 'active' => true]
        );

        // 2. Paralelos (Noveno A, B, C)
        $letters = ['A', 'B', 'C'];
        $teacherCodes = ['DOC-DEMO-001', 'DOC-DEMO-002', 'DOC-DEMO-003'];

        foreach ($letters as $idx => $letter) {
            $parallel = Parallel::firstOrCreate(
                [
                    'academic_year_id' => $academicYear->id,
                    'course_id' => $course->id,
                    'name' => 'Noveno '.$letter,
                ],
                ['active' => true]
            );

            // Docente correspondiente
            $teacher = User::where('institutional_code', $teacherCodes[$idx])->firstOrFail();

            // Asignación Docente
            TeachingAssignment::firstOrCreate([
                'teacher_id' => $teacher->id,
                'parallel_id' => $parallel->id,
                'subject_id' => $subject->id,
            ]);

            // Matrículas de 24 estudiantes por paralelo
            for ($i = 1; $i <= 24; $i++) {
                $studentCode = sprintf('EST-DEMO-%s-%03d', $letter, $i);
                $student = User::where('institutional_code', $studentCode)->firstOrFail();

                Enrollment::firstOrCreate(
                    [
                        'student_id' => $student->id,
                        'parallel_id' => $parallel->id,
                    ],
                    [
                        'status' => EnrollmentStatus::ACTIVE,
                        'enrolled_at' => '2026-09-01 08:00:00',
                    ]
                );
            }
        }
    }
}
