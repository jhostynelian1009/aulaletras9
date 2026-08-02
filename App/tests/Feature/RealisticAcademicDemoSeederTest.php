<?php

namespace Tests\Feature;

use App\Enums\EnrollmentStatus;
use App\Enums\SubmissionStatus;
use App\Enums\UserRole;
use App\Models\Activity;
use App\Models\AssignmentSubmission;
use App\Models\Content;
use App\Models\ContentProgress;
use App\Models\Enrollment;
use App\Models\Forum;
use App\Models\ForumPost;
use App\Models\Message;
use App\Models\Parallel;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\QuizAnswer;
use App\Models\QuizAttempt;
use App\Models\TeachingAssignment;
use App\Models\Unit;
use App\Models\User;
use Database\Seeders\RealisticAcademicDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use RuntimeException;
use Tests\TestCase;

class RealisticAcademicDemoSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_aborts_in_production_environment(): void
    {
        $this->app['env'] = 'production';

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('El seeder sintético realista no puede ejecutarse en un entorno de producción.');

        $seeder = new RealisticAcademicDemoSeeder;
        $seeder->run();
    }

    public function test_seeder_runs_idempotently_without_duplicating_data(): void
    {
        config(['demo.password' => 'TestDemoPassword123!']);

        $this->seed(RealisticAcademicDemoSeeder::class);

        $initialStudents = User::where('role', UserRole::STUDENT)->count();
        $initialParallels = Parallel::count();
        $initialEnrollments = Enrollment::count();
        $initialUnits = Unit::count();
        $initialContents = Content::count();
        $initialActivities = Activity::count();

        // Segunda ejecución
        $this->seed(RealisticAcademicDemoSeeder::class);

        $this->assertEquals($initialStudents, User::where('role', UserRole::STUDENT)->count());
        $this->assertEquals($initialParallels, Parallel::count());
        $this->assertEquals($initialEnrollments, Enrollment::count());
        $this->assertEquals($initialUnits, Unit::count());
        $this->assertEquals($initialContents, Content::count());
        $this->assertEquals($initialActivities, Activity::count());
    }

    public function test_demo_structure_has_exactly_three_parallels_and_seventy_two_students(): void
    {
        config(['demo.password' => 'TestDemoPassword123!']);
        $this->seed(RealisticAcademicDemoSeeder::class);

        $this->assertEquals(3, Parallel::whereIn('name', ['Noveno A', 'Noveno B', 'Noveno C'])->count());
        $this->assertEquals(72, User::where('role', UserRole::STUDENT)->where('institutional_code', 'like', 'EST-DEMO-%')->count());
        $this->assertEquals(3, User::where('role', UserRole::TEACHER)->where('institutional_code', 'like', 'DOC-DEMO-%')->count());
    }

    public function test_each_student_has_single_active_enrollment(): void
    {
        config(['demo.password' => 'TestDemoPassword123!']);
        $this->seed(RealisticAcademicDemoSeeder::class);

        $students = User::where('role', UserRole::STUDENT)->where('institutional_code', 'like', 'EST-DEMO-%')->get();

        foreach ($students as $student) {
            $activeCount = Enrollment::where('student_id', $student->id)
                ->where('status', EnrollmentStatus::ACTIVE)
                ->count();

            $this->assertEquals(1, $activeCount, "El estudiante {$student->institutional_code} debe tener exactamente 1 matrícula activa.");
        }
    }

    public function test_each_parallel_has_teaching_assignment(): void
    {
        config(['demo.password' => 'TestDemoPassword123!']);
        $this->seed(RealisticAcademicDemoSeeder::class);

        $parallels = Parallel::whereIn('name', ['Noveno A', 'Noveno B', 'Noveno C'])->get();

        foreach ($parallels as $parallel) {
            $assignmentCount = TeachingAssignment::where('parallel_id', $parallel->id)->count();
            $this->assertGreaterThanOrEqual(1, $assignmentCount, "El paralelo {$parallel->name} debe poseer al menos una asignación docente.");
        }
    }

    public function test_no_orphaned_foreign_keys(): void
    {
        config(['demo.password' => 'TestDemoPassword123!']);
        $this->seed(RealisticAcademicDemoSeeder::class);

        $this->assertEquals(0, Enrollment::whereNotIn('student_id', User::pluck('id'))->count());
        $this->assertEquals(0, TeachingAssignment::whereNotIn('teacher_id', User::pluck('id'))->count());
        $this->assertEquals(0, Unit::whereNotIn('teaching_assignment_id', TeachingAssignment::pluck('id'))->count());
        $this->assertEquals(0, Content::whereNotIn('unit_id', Unit::pluck('id'))->count());
        $this->assertEquals(0, ContentProgress::whereNotIn('content_id', Content::pluck('id'))->count());
        $this->assertEquals(0, Activity::whereNotIn('unit_id', Unit::pluck('id'))->count());
        $this->assertEquals(0, Question::whereNotIn('activity_id', Activity::pluck('id'))->count());
        $this->assertEquals(0, QuestionOption::whereNotIn('question_id', Question::pluck('id'))->count());
        $this->assertEquals(0, QuizAttempt::whereNotIn('activity_id', Activity::pluck('id'))->count());
        $this->assertEquals(0, QuizAnswer::whereNotIn('quiz_attempt_id', QuizAttempt::pluck('id'))->count());
        $this->assertEquals(0, AssignmentSubmission::whereNotIn('activity_id', Activity::pluck('id'))->count());
        $this->assertEquals(0, Forum::whereNotIn('unit_id', Unit::pluck('id'))->count());
        $this->assertEquals(0, ForumPost::whereNotIn('forum_id', Forum::pluck('id'))->count());
        $this->assertEquals(0, Message::whereNotIn('sender_id', User::pluck('id'))->count());
    }

    public function test_scores_are_within_valid_range(): void
    {
        config(['demo.password' => 'TestDemoPassword123!']);
        $this->seed(RealisticAcademicDemoSeeder::class);

        $attempts = QuizAttempt::with('activity')->get();
        foreach ($attempts as $attempt) {
            $maxScore = (float) $attempt->activity->max_score;
            $score = (float) $attempt->score;
            $this->assertGreaterThanOrEqual(0.0, $score);
            $this->assertLessThanOrEqual($maxScore, $score);
        }

        $submissions = AssignmentSubmission::with('activity')->get();
        foreach ($submissions as $submission) {
            if ($submission->score !== null) {
                $maxScore = (float) $submission->activity->max_score;
                $score = (float) $submission->score;
                $this->assertGreaterThanOrEqual(0.0, $score);
                $this->assertLessThanOrEqual($maxScore, $score);
            }
        }
    }

    public function test_graded_submissions_have_teacher_and_graded_at(): void
    {
        config(['demo.password' => 'TestDemoPassword123!']);
        $this->seed(RealisticAcademicDemoSeeder::class);

        $gradedSubmissions = AssignmentSubmission::where('status', SubmissionStatus::GRADED)->get();
        $this->assertNotEmpty($gradedSubmissions);

        foreach ($gradedSubmissions as $submission) {
            $this->assertNotNull($submission->graded_by, 'Una entrega calificada debe tener un docente calificador.');
            $this->assertNotNull($submission->graded_at, 'Una entrega calificada debe tener fecha de calificación.');
        }
    }

    public function test_messages_respect_academic_scope(): void
    {
        config(['demo.password' => 'TestDemoPassword123!']);
        $this->seed(RealisticAcademicDemoSeeder::class);

        $messages = Message::with(['sender', 'recipient'])->get();

        foreach ($messages as $msg) {
            $sender = $msg->sender;
            $recipient = $msg->recipient;

            if ($sender->role === UserRole::TEACHER && $recipient->role === UserRole::STUDENT) {
                $teacherAssignments = TeachingAssignment::where('teacher_id', $sender->id)->pluck('parallel_id');
                $studentEnrollments = Enrollment::where('student_id', $recipient->id)->pluck('parallel_id');

                $commonParallel = $teacherAssignments->intersect($studentEnrollments);
                $this->assertNotEmpty($commonParallel, "El docente {$sender->name} y el estudiante {$recipient->name} deben compartir paralelo en la mensajería.");
            }
        }
    }

    public function test_no_fake_file_paths_exist(): void
    {
        config(['demo.password' => 'TestDemoPassword123!']);
        $this->seed(RealisticAcademicDemoSeeder::class);

        $fakeContentFiles = Content::whereNotNull('file_path')->count();
        $fakeSubmissionFiles = AssignmentSubmission::whereNotNull('file_path')->count();

        $this->assertEquals(0, $fakeContentFiles, 'No deben crearse file_path sintéticos no existentes en la tabla contents.');
        $this->assertEquals(0, $fakeSubmissionFiles, 'No deben crearse file_path sintéticos no existentes en la tabla assignment_submissions.');
    }

    public function test_user_accounts_use_configured_demo_password(): void
    {
        $rawPassword = 'TestDemoPassword123!';
        config(['demo.password' => $rawPassword]);

        $this->seed(RealisticAcademicDemoSeeder::class);

        $student = User::where('institutional_code', 'EST-DEMO-A-001')->firstOrFail();
        $teacher = User::where('institutional_code', 'DOC-DEMO-001')->firstOrFail();

        $this->assertTrue(Hash::check($rawPassword, $student->password));
        $this->assertTrue(Hash::check($rawPassword, $teacher->password));
    }
}
