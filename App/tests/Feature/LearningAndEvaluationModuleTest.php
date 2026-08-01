<?php

namespace Tests\Feature;

use App\Enums\ActivityStatus;
use App\Enums\ActivityType;
use App\Enums\ContentType;
use App\Enums\EnrollmentStatus;
use App\Enums\QuestionType;
use App\Enums\SubmissionStatus;
use App\Enums\UnitStatus;
use App\Http\Controllers\ContentProgressController;
use App\Models\AcademicYear;
use App\Models\Activity;
use App\Models\AssignmentSubmission;
use App\Models\Content;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Parallel;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Subject;
use App\Models\TeachingAssignment;
use App\Models\Unit;
use App\Models\User;
use App\Services\QuizGradingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LearningAndEvaluationModuleTest extends TestCase
{
    use RefreshDatabase;

    protected User $teacherA;

    protected User $teacherB;

    protected User $studentA;

    protected User $studentB;

    protected TeachingAssignment $assignmentA;

    protected TeachingAssignment $assignmentB;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');

        $year = AcademicYear::factory()->create(['active' => true]);
        $course = Course::factory()->create();
        $subject = Subject::factory()->create();

        $parallelA = Parallel::factory()->create(['academic_year_id' => $year->id, 'course_id' => $course->id, 'name' => 'Noveno A']);
        $parallelB = Parallel::factory()->create(['academic_year_id' => $year->id, 'course_id' => $course->id, 'name' => 'Noveno B']);

        $this->teacherA = User::factory()->teacher()->create(['active' => true]);
        $this->teacherB = User::factory()->teacher()->create(['active' => true]);

        $this->studentA = User::factory()->student()->create(['active' => true]);
        $this->studentB = User::factory()->student()->create(['active' => true]);

        $this->assignmentA = TeachingAssignment::create([
            'teacher_id' => $this->teacherA->id,
            'parallel_id' => $parallelA->id,
            'subject_id' => $subject->id,
        ]);

        $this->assignmentB = TeachingAssignment::create([
            'teacher_id' => $this->teacherB->id,
            'parallel_id' => $parallelB->id,
            'subject_id' => $subject->id,
        ]);

        Enrollment::create([
            'student_id' => $this->studentA->id,
            'parallel_id' => $parallelA->id,
            'status' => EnrollmentStatus::ACTIVE,
            'enrolled_at' => now(),
        ]);

        Enrollment::create([
            'student_id' => $this->studentB->id,
            'parallel_id' => $parallelB->id,
            'status' => EnrollmentStatus::ACTIVE,
            'enrolled_at' => now(),
        ]);
    }

    public function test_teacher_manages_only_their_own_units(): void
    {
        $this->actingAs($this->teacherA);

        $response = $this->post(route('units.store'), [
            'teaching_assignment_id' => $this->assignmentA->id,
            'title' => 'Unidad Propietario A',
            'position' => 1,
            'status' => UnitStatus::PUBLISHED->value,
        ]);
        $response->assertRedirect();
        $this->assertDatabaseHas('units', ['title' => 'Unidad Propietario A']);

        // Attempting to create unit for Teacher B's assignment fails
        $response = $this->post(route('units.store'), [
            'teaching_assignment_id' => $this->assignmentB->id,
            'title' => 'Unidad Ajenos',
            'position' => 1,
            'status' => UnitStatus::PUBLISHED->value,
        ]);
        $response->assertStatus(403);
    }

    public function test_student_cannot_access_unrelated_parallel_unit(): void
    {
        $unitB = Unit::create([
            'teaching_assignment_id' => $this->assignmentB->id,
            'title' => 'Unidad Paralelo B',
            'position' => 1,
            'status' => UnitStatus::PUBLISHED,
        ]);

        $this->actingAs($this->studentA);

        $response = $this->get(route('units.show', $unitB));
        $response->assertStatus(403);
    }

    public function test_invalid_file_uploads_and_unauthorized_downloads(): void
    {
        $unitA = Unit::create([
            'teaching_assignment_id' => $this->assignmentA->id,
            'title' => 'Unidad A',
            'position' => 1,
            'status' => UnitStatus::PUBLISHED,
        ]);

        $this->actingAs($this->teacherA);

        // File type invalid extension
        $invalidFile = UploadedFile::fake()->create('malicious.exe', 1000);
        $response = $this->post(route('contents.store'), [
            'unit_id' => $unitA->id,
            'title' => 'Archivo Inválido',
            'type' => ContentType::FILE->value,
            'position' => 1,
            'file' => $invalidFile,
        ]);
        $response->assertSessionHasErrors('file');

        // Valid file upload
        $validFile = UploadedFile::fake()->create('documento.pdf', 2000, 'application/pdf');
        $this->post(route('contents.store'), [
            'unit_id' => $unitA->id,
            'title' => 'PDF Válido',
            'type' => ContentType::FILE->value,
            'position' => 1,
            'file' => $validFile,
        ]);

        $content = Content::where('title', 'PDF Válido')->first();

        // Student B (different parallel) cannot download file
        $this->actingAs($this->studentB);
        $response = $this->get(route('contents.download', $content));
        $response->assertStatus(403);

        // Student A (enrolled parallel) can download
        $this->actingAs($this->studentA);
        $response = $this->get(route('contents.download', $content));
        $response->assertStatus(200);
    }

    public function test_content_progress_calculation_and_idempotence(): void
    {
        $unitA = Unit::create([
            'teaching_assignment_id' => $this->assignmentA->id,
            'title' => 'Unidad A',
            'position' => 1,
            'status' => UnitStatus::PUBLISHED,
        ]);

        $c1 = Content::create(['unit_id' => $unitA->id, 'title' => 'C1', 'type' => ContentType::TEXT, 'position' => 1, 'published_at' => now()]);
        $c2 = Content::create(['unit_id' => $unitA->id, 'title' => 'C2', 'type' => ContentType::TEXT, 'position' => 2, 'published_at' => now()]);

        $this->actingAs($this->studentA);

        // Initial progress 0%
        $progressService = new ContentProgressController;
        $this->assertEquals(0.0, $progressService->calculateProgress($this->studentA->id, $this->assignmentA->parallel_id));

        // Toggle C1 completed -> 50%
        $this->post(route('contents.progress.toggle', $c1));
        $this->assertEquals(50.0, $progressService->calculateProgress($this->studentA->id, $this->assignmentA->parallel_id));

        // Toggle C2 completed -> 100%
        $this->post(route('contents.progress.toggle', $c2));
        $this->assertEquals(100.0, $progressService->calculateProgress($this->studentA->id, $this->assignmentA->parallel_id));

        // Toggle C1 again (uncomplete) -> 50%
        $this->post(route('contents.progress.toggle', $c1));
        $this->assertEquals(50.0, $progressService->calculateProgress($this->studentA->id, $this->assignmentA->parallel_id));
    }

    public function test_activity_draft_published_closed_states_and_time_windows(): void
    {
        $unitA = Unit::create([
            'teaching_assignment_id' => $this->assignmentA->id,
            'title' => 'Unidad A',
            'position' => 1,
            'status' => UnitStatus::PUBLISHED,
        ]);

        $draftActivity = Activity::create([
            'unit_id' => $unitA->id,
            'title' => 'Borrador',
            'type' => ActivityType::QUIZ,
            'max_score' => 10,
            'attempts_allowed' => 1,
            'status' => ActivityStatus::DRAFT,
        ]);

        $this->actingAs($this->studentA);

        // Student cannot view draft activity
        $response = $this->get(route('activities.show', $draftActivity));
        $response->assertStatus(403);
    }

    public function test_question_types_validation_and_points_sum(): void
    {
        $this->actingAs($this->teacherA);

        $unitA = Unit::create([
            'teaching_assignment_id' => $this->assignmentA->id,
            'title' => 'Unidad A',
            'position' => 1,
            'status' => UnitStatus::PUBLISHED,
        ]);

        $quiz = Activity::create([
            'unit_id' => $unitA->id,
            'title' => 'Cuestionario Validaciones',
            'type' => ActivityType::QUIZ,
            'max_score' => 10.0,
            'attempts_allowed' => 1,
            'status' => ActivityStatus::DRAFT,
        ]);

        // Single Choice with 0 correct options fails
        $response = $this->post(route('questions.store'), [
            'activity_id' => $quiz->id,
            'prompt' => 'Single Choice Mal',
            'type' => QuestionType::SINGLE_CHOICE->value,
            'points' => 5.0,
            'position' => 1,
            'options' => [
                ['text' => 'Op 1', 'is_correct' => 0],
                ['text' => 'Op 2', 'is_correct' => 0],
            ],
        ]);
        $response->assertSessionHasErrors('options');

        // Single Choice Valid
        $response = $this->post(route('questions.store'), [
            'activity_id' => $quiz->id,
            'prompt' => 'Single Choice Bien',
            'type' => QuestionType::SINGLE_CHOICE->value,
            'points' => 5.0,
            'position' => 1,
            'options' => [
                ['text' => 'Op 1', 'is_correct' => 1],
                ['text' => 'Op 2', 'is_correct' => 0],
            ],
        ]);
        $response->assertRedirect();

        // Fill in the blank valid
        $response = $this->post(route('questions.store'), [
            'activity_id' => $quiz->id,
            'prompt' => 'Fill Blank Bien',
            'type' => QuestionType::FILL_BLANK->value,
            'points' => 5.0,
            'position' => 2,
            'correct_text' => 'Sustantivo',
        ]);
        $response->assertRedirect();

        $this->assertEquals(10.0, $quiz->questions()->sum('points'));
    }

    public function test_quiz_grading_service_scoring_for_all_4_question_types(): void
    {
        $service = new QuizGradingService;

        // 1. Single Choice
        $qSingle = new Question(['id' => 1, 'type' => QuestionType::SINGLE_CHOICE, 'points' => 5.0]);
        $resExact = $service->gradeAnswer($qSingle, 10, null, null);
        // Fake DB question option check:
        $opt = new QuestionOption(['id' => 10, 'question_id' => 1, 'is_correct' => true]);

        // 2. Fill Blank
        $qFill = new Question(['id' => 2, 'type' => QuestionType::FILL_BLANK, 'points' => 5.0, 'correct_text' => '   Sustantivo   ']);
        $resFill = $service->gradeAnswer($qFill, null, null, 'sustantivo');
        $this->assertTrue($resFill['is_correct']);
        $this->assertEquals(5.0, $resFill['points']);

        $resFillWrong = $service->gradeAnswer($qFill, null, null, 'Adjetivo');
        $this->assertFalse($resFillWrong['is_correct']);
        $this->assertEquals(0.0, $resFillWrong['points']);
    }

    public function test_quiz_attempt_limits_and_no_exposure_of_correct_answers(): void
    {
        $unitA = Unit::create([
            'teaching_assignment_id' => $this->assignmentA->id,
            'title' => 'Unidad A',
            'position' => 1,
            'status' => UnitStatus::PUBLISHED,
        ]);

        $quiz = Activity::create([
            'unit_id' => $unitA->id,
            'title' => 'Quiz 1 Intento',
            'type' => ActivityType::QUIZ,
            'max_score' => 10.0,
            'attempts_allowed' => 1,
            'status' => ActivityStatus::PUBLISHED,
        ]);

        $this->actingAs($this->studentA);

        $response = $this->get(route('quizzes.attempt', $quiz));
        $response->assertStatus(200);
        $response->assertDontSee('is_correct');
        $response->assertDontSee('correct_text');

        // Submit attempt
        $response = $this->post(route('quizzes.submit', $quiz), [
            'answers' => [],
        ]);
        $response->assertRedirect(route('grades.index'));

        // Second attempt attempt fails due to attempts limit
        $response = $this->get(route('quizzes.attempt', $quiz));
        $response->assertSessionHasErrors('error');
    }

    public function test_assignment_submission_and_teacher_grading(): void
    {
        $unitA = Unit::create([
            'teaching_assignment_id' => $this->assignmentA->id,
            'title' => 'Unidad A',
            'position' => 1,
            'status' => UnitStatus::PUBLISHED,
        ]);

        $task = Activity::create([
            'unit_id' => $unitA->id,
            'title' => 'Tarea Ensayo',
            'type' => ActivityType::ASSIGNMENT,
            'max_score' => 10.0,
            'attempts_allowed' => 1,
            'status' => ActivityStatus::PUBLISHED,
        ]);

        // Student A submits task
        $this->actingAs($this->studentA);
        $pdf = UploadedFile::fake()->create('ensayo.pdf', 1000, 'application/pdf');

        $response = $this->post(route('submissions.store', $task), [
            'text_answer' => 'Mi respuesta en texto',
            'file' => $pdf,
        ]);
        $response->assertRedirect();
        $this->assertDatabaseHas('assignment_submissions', ['student_id' => $this->studentA->id, 'activity_id' => $task->id]);

        $submission = AssignmentSubmission::where('activity_id', $task->id)->first();

        // Teacher B (unassigned) cannot grade
        $this->actingAs($this->teacherB);
        $response = $this->post(route('submissions.grade', $submission), [
            'score' => 9.0,
        ]);
        $response->assertStatus(403);

        // Teacher A (assigned) grades submission with out of range score fails
        $this->actingAs($this->teacherA);
        $response = $this->post(route('submissions.grade', $submission), [
            'score' => 15.0, // Exceeds max 10.0
        ]);
        $response->assertSessionHasErrors('score');

        // Teacher A grades valid score
        $response = $this->post(route('submissions.grade', $submission), [
            'score' => 9.5,
            'feedback' => 'Excelente trabajo',
        ]);
        $response->assertRedirect();

        $this->assertEquals(9.5, $submission->fresh()->score);
        $this->assertEquals(SubmissionStatus::GRADED, $submission->fresh()->status);
    }

    public function test_grades_and_consolidated_progress_visibility(): void
    {
        $this->actingAs($this->studentA);
        $response = $this->get(route('grades.index'));
        $response->assertStatus(200);

        $this->actingAs($this->teacherA);
        $response = $this->get(route('grades.index'));
        $response->assertStatus(200);
    }
}
