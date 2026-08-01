<?php

namespace Database\Seeders;

use App\Enums\ActivityStatus;
use App\Enums\ActivityType;
use App\Enums\BackupStatus;
use App\Enums\ContentType;
use App\Enums\EnrollmentStatus;
use App\Enums\QuestionType;
use App\Enums\QuizAttemptStatus;
use App\Enums\SubmissionStatus;
use App\Enums\UnitStatus;
use App\Enums\UserRole;
use App\Models\AcademicYear;
use App\Models\Activity;
use App\Models\Announcement;
use App\Models\AssignmentSubmission;
use App\Models\Backup;
use App\Models\Content;
use App\Models\ContentProgress;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Forum;
use App\Models\ForumPost;
use App\Models\Message;
use App\Models\Parallel;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\QuizAnswer;
use App\Models\QuizAttempt;
use App\Models\Subject;
use App\Models\TeachingAssignment;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (! in_array(app()->environment(), ['local', 'testing'])) {
            $this->command?->warn('El seeder demostrativo únicamente puede ejecutarse en entornos local y testing.');

            return ;
        }

        $demoPasswordRaw = config('demo.password');

        if (empty($demoPasswordRaw)) {
            if (app()->environment('testing')) {
                $demoPasswordRaw = 'TestDemoPassword123!';
            } else {
                throw new RuntimeException('DEMO_PASSWORD no está configurado en el entorno. Configure la variable DEMO_PASSWORD en su archivo .env antes de ejecutar el seeder.');
            }
        }

        $demoPassword = Hash::make($demoPasswordRaw);

        // 1. Usuarios demo con updateOrCreate
        $admin = User::updateOrCreate(
            ['email' => 'admin@aulaletras.test'],
            [
                'institutional_code' => 'ADM-001',
                'name' => 'Administrador General',
                'password' => $demoPassword,
                'role' => UserRole::ADMIN,
                'active' => true,
                'email_verified_at' => now(),
            ]
        );

        $teacher = User::updateOrCreate(
            ['email' => 'genesis.valencia@aulaletras.test'],
            [
                'institutional_code' => 'DOC-001',
                'name' => 'Génesis Nicole Valencia Charcopa',
                'password' => $demoPassword,
                'role' => UserRole::TEACHER,
                'active' => true,
                'email_verified_at' => now(),
            ]
        );

        $rector = User::updateOrCreate(
            ['email' => 'rector@aulaletras.test'],
            [
                'institutional_code' => 'REC-001',
                'name' => 'Rectorado U.E. 22 de Marzo',
                'password' => $demoPassword,
                'role' => UserRole::RECTOR,
                'active' => true,
                'email_verified_at' => now(),
            ]
        );

        $student1 = User::updateOrCreate(
            ['email' => 'juan.perez@aulaletras.test'],
            [
                'institutional_code' => 'EST-001',
                'name' => 'Juan Carlos Pérez',
                'password' => $demoPassword,
                'role' => UserRole::STUDENT,
                'active' => true,
                'email_verified_at' => now(),
            ]
        );

        $student2 = User::updateOrCreate(
            ['email' => 'maria.lopez@aulaletras.test'],
            [
                'institutional_code' => 'EST-002',
                'name' => 'María José López',
                'password' => $demoPassword,
                'role' => UserRole::STUDENT,
                'active' => true,
                'email_verified_at' => now(),
            ]
        );

        // 2. Estructura académica (Año Lectivo 2026-2027)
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

        $parallelA = Parallel::firstOrCreate(
            [
                'academic_year_id' => $academicYear->id,
                'course_id' => $course->id,
                'name' => 'Noveno A',
            ],
            ['active' => true]
        );

        $parallelB = Parallel::firstOrCreate(
            [
                'academic_year_id' => $academicYear->id,
                'course_id' => $course->id,
                'name' => 'Noveno B',
            ],
            ['active' => true]
        );

        // 3. Matrículas y Asignaciones
        Enrollment::firstOrCreate([
            'student_id' => $student1->id,
            'parallel_id' => $parallelA->id,
        ], [
            'status' => EnrollmentStatus::ACTIVE,
            'enrolled_at' => now(),
        ]);

        Enrollment::firstOrCreate([
            'student_id' => $student2->id,
            'parallel_id' => $parallelB->id,
        ], [
            'status' => EnrollmentStatus::ACTIVE,
            'enrolled_at' => now(),
        ]);

        $assignmentA = TeachingAssignment::firstOrCreate([
            'teacher_id' => $teacher->id,
            'parallel_id' => $parallelA->id,
            'subject_id' => $subject->id,
        ]);

        TeachingAssignment::firstOrCreate([
            'teacher_id' => $teacher->id,
            'parallel_id' => $parallelB->id,
            'subject_id' => $subject->id,
        ]);

        // 4. Unidades y Contenidos
        $unit1 = Unit::firstOrCreate([
            'teaching_assignment_id' => $assignmentA->id,
            'title' => 'Unidad 1: Comprensión Lectora y Análisis de Textos',
        ], [
            'description' => 'Estudio de estrategias de lectura crítica, figuras literarias y comprensión textual.',
            'position' => 1,
            'status' => UnitStatus::PUBLISHED,
        ]);

        Unit::firstOrCreate([
            'teaching_assignment_id' => $assignmentA->id,
            'title' => 'Unidad 2: Producción Escrita y Narrativa',
        ], [
            'description' => 'Desarrollo de ensayos, cuentos cortos y reglas de acentuación.',
            'position' => 2,
            'status' => UnitStatus::PUBLISHED,
        ]);

        $content1 = Content::firstOrCreate([
            'unit_id' => $unit1->id,
            'title' => 'Lectura Guiada: El Cuento Latinoamericano',
        ], [
            'type' => ContentType::READING,
            'body' => 'Texto explicativo sobre los elementos narrativos del cuento latinoamericano contemporáneo.',
            'position' => 1,
            'published_at' => now(),
        ]);

        Content::firstOrCreate([
            'unit_id' => $unit1->id,
            'title' => 'Video explicativo: Figuras Literarias',
        ], [
            'type' => ContentType::VIDEO,
            'url' => 'https://www.youtube.com/watch?v=demo12345',
            'position' => 2,
            'published_at' => now(),
        ]);

        ContentProgress::firstOrCreate([
            'content_id' => $content1->id,
            'student_id' => $student1->id,
        ], [
            'completed_at' => now(),
        ]);

        // 5. Actividades y Evaluaciones
        $quiz = Activity::firstOrCreate([
            'unit_id' => $unit1->id,
            'title' => 'Cuestionario 1: Comprensión Lectora',
        ], [
            'description' => 'Evaluación objetiva sobre la lectura guiada de la Unidad 1.',
            'type' => ActivityType::QUIZ,
            'max_score' => 10.00,
            'opens_at' => now()->subDays(2),
            'due_at' => now()->addDays(5),
            'attempts_allowed' => 2,
            'allow_late_submissions' => false,
            'status' => ActivityStatus::PUBLISHED,
        ]);

        $task = Activity::firstOrCreate([
            'unit_id' => $unit1->id,
            'title' => 'Tarea 1: Redacción de Ensayo Corto',
        ], [
            'description' => 'Escriba un ensayo corto (máximo 500 palabras) sobre el cuento analizado.',
            'type' => ActivityType::ASSIGNMENT,
            'max_score' => 10.00,
            'opens_at' => now()->subDays(2),
            'due_at' => now()->addDays(7),
            'attempts_allowed' => 1,
            'allow_late_submissions' => true,
            'status' => ActivityStatus::PUBLISHED,
        ]);

        $q1 = Question::firstOrCreate([
            'activity_id' => $quiz->id,
            'prompt' => '¿Cuál es el tema principal de la lectura guiada?',
        ], [
            'type' => QuestionType::SINGLE_CHOICE,
            'points' => 5.00,
            'position' => 1,
        ]);

        $op1 = QuestionOption::firstOrCreate([
            'question_id' => $q1->id,
            'text' => 'El análisis de los elementos del cuento latinoamericano.',
        ], [
            'is_correct' => true,
            'position' => 1,
        ]);

        QuestionOption::firstOrCreate([
            'question_id' => $q1->id,
            'text' => 'La historia del teatro clásico universal.',
        ], [
            'is_correct' => false,
            'position' => 2,
        ]);

        $q2 = Question::firstOrCreate([
            'activity_id' => $quiz->id,
            'prompt' => 'La metáfora es una figura literaria que compara dos elementos de forma implícita.',
        ], [
            'type' => QuestionType::TRUE_FALSE,
            'points' => 5.00,
            'position' => 2,
        ]);

        $op2 = QuestionOption::firstOrCreate([
            'question_id' => $q2->id,
            'text' => 'Verdadero',
        ], [
            'is_correct' => true,
            'position' => 1,
        ]);

        QuestionOption::firstOrCreate([
            'question_id' => $q2->id,
            'text' => 'Falso',
        ], [
            'is_correct' => false,
            'position' => 2,
        ]);

        // Intento de cuestionario
        $attempt = QuizAttempt::firstOrCreate([
            'activity_id' => $quiz->id,
            'student_id' => $student1->id,
            'number' => 1,
        ], [
            'status' => QuizAttemptStatus::COMPLETED,
            'score' => 10.00,
            'submitted_at' => now(),
        ]);

        QuizAnswer::firstOrCreate([
            'quiz_attempt_id' => $attempt->id,
            'question_id' => $q1->id,
        ], [
            'option_id' => $op1->id,
            'is_correct' => true,
            'points' => 5.00,
        ]);

        QuizAnswer::firstOrCreate([
            'quiz_attempt_id' => $attempt->id,
            'question_id' => $q2->id,
        ], [
            'option_id' => $op2->id,
            'is_correct' => true,
            'points' => 5.00,
        ]);

        // Entrega de tarea
        AssignmentSubmission::firstOrCreate([
            'activity_id' => $task->id,
            'student_id' => $student1->id,
        ], [
            'text_answer' => 'El cuento latinoamericano refleja la realidad social mediante un lenguaje expresivo y simbólico...',
            'file_path' => 'academic_files/ensayo_juan_perez.pdf',
            'status' => SubmissionStatus::GRADED,
            'score' => 9.50,
            'feedback' => 'Excelente estructura y argumentación. Cuide la puntuación en el segundo párrafo.',
            'graded_by' => $teacher->id,
            'submitted_at' => now()->subHours(12),
            'graded_at' => now()->subHours(2),
        ]);

        // 6. Comunicación y Operaciones
        Announcement::firstOrCreate([
            'title' => 'Bienvenida al Año Lectivo 2026-2027',
            'author_id' => $admin->id,
        ], [
            'parallel_id' => null,
            'body' => 'Estimada comunidad educativa, les damos la más cordial bienvenida al nuevo periodo académico en Lengua y Literatura.',
            'published_at' => now(),
            'expires_at' => now()->addDays(30),
        ]);

        $forum = Forum::firstOrCreate([
            'unit_id' => $unit1->id,
            'title' => 'Foro de Debate: ¿Por qué leemos ficción?',
        ], [
            'description' => 'Compartan sus reflexiones sobre la importancia de la lectura narrativa.',
            'created_by' => $teacher->id,
            'locked' => false,
        ]);

        ForumPost::firstOrCreate([
            'forum_id' => $forum->id,
            'user_id' => $student1->id,
            'body' => 'Opino que leer ficción nos permite desarrollar empatía y conocer nuevas perspectivas del mundo.',
        ]);

        Message::firstOrCreate([
            'sender_id' => $teacher->id,
            'recipient_id' => $student1->id,
            'subject' => 'Retroalimentación sobre su ensayo',
        ], [
            'body' => 'Estimado Juan, su ensayo ha sido calificado exitosamente. Buen trabajo.',
            'read_at' => now(),
        ]);

        Backup::firstOrCreate([
            'path' => 'backups/backup-demo-initial.sql.gz',
        ], [
            'created_by' => $admin->id,
            'size' => 1572864,
            'status' => BackupStatus::COMPLETED,
            'completed_at' => now(),
        ]);
    }
}
