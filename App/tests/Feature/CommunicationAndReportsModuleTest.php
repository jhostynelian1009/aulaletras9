<?php

namespace Tests\Feature;

use App\Enums\ActivityStatus;
use App\Enums\ActivityType;
use App\Enums\QuestionType;
use App\Enums\SubmissionStatus;
use App\Enums\UserRole;
use App\Models\AcademicYear;
use App\Models\Activity;
use App\Models\Announcement;
use App\Models\AssignmentSubmission;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Forum;
use App\Models\ForumPost;
use App\Models\Message;
use App\Models\Parallel;
use App\Models\Question;
use App\Models\Subject;
use App\Models\TeachingAssignment;
use App\Models\Unit;
use App\Models\User;
use App\Services\DatabaseBackupService;
use App\Services\QuizGradingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CommunicationAndReportsModuleTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected User $rector;

    protected User $teacher1;

    protected User $teacher2;

    protected User $student1;

    protected User $student2;

    protected Parallel $parallel1;

    protected Parallel $parallel2;

    protected TeachingAssignment $assignment1;

    protected Unit $unit1;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');

        $this->admin = User::factory()->create(['role' => UserRole::ADMIN, 'active' => true]);
        $this->rector = User::factory()->create(['role' => UserRole::RECTOR, 'active' => true]);
        $this->teacher1 = User::factory()->create(['role' => UserRole::TEACHER, 'active' => true]);
        $this->teacher2 = User::factory()->create(['role' => UserRole::TEACHER, 'active' => true]);
        $this->student1 = User::factory()->create(['role' => UserRole::STUDENT, 'active' => true]);
        $this->student2 = User::factory()->create(['role' => UserRole::STUDENT, 'active' => true]);

        $year = AcademicYear::create(['name' => '2026', 'starts_at' => '2026-01-01', 'ends_at' => '2026-12-31', 'active' => true]);
        $course = Course::create(['name' => '9no EGB', 'level' => 9, 'active' => true]);
        $subject = Subject::create(['name' => 'Lengua y Literatura', 'code' => 'LL9', 'active' => true]);

        $this->parallel1 = Parallel::create(['academic_year_id' => $year->id, 'course_id' => $course->id, 'name' => 'A', 'active' => true]);
        $this->parallel2 = Parallel::create(['academic_year_id' => $year->id, 'course_id' => $course->id, 'name' => 'B', 'active' => true]);

        $this->assignment1 = TeachingAssignment::create([
            'academic_year_id' => $year->id,
            'teacher_id' => $this->teacher1->id,
            'subject_id' => $subject->id,
            'parallel_id' => $this->parallel1->id,
        ]);

        Enrollment::create([
            'student_id' => $this->student1->id,
            'parallel_id' => $this->parallel1->id,
            'status' => 'active',
        ]);

        Enrollment::create([
            'student_id' => $this->student2->id,
            'parallel_id' => $this->parallel2->id,
            'status' => 'active',
        ]);

        $this->unit1 = Unit::create([
            'teaching_assignment_id' => $this->assignment1->id,
            'title' => 'Unidad 1 - Literatura',
            'position' => 1,
        ]);
    }

    public function test_fill_blank_normalizes_multibyte_accents_and_spaces_correctly(): void
    {
        $service = new QuizGradingService;

        $question = Question::create([
            'activity_id' => Activity::create([
                'unit_id' => $this->unit1->id,
                'title' => 'Quiz',
                'type' => ActivityType::QUIZ,
                'max_score' => 10,
                'status' => ActivityStatus::PUBLISHED,
            ])->id,
            'prompt' => 'Definición',
            'type' => QuestionType::FILL_BLANK,
            'points' => 10,
            'position' => 1,
            'correct_text' => 'Sustantivo Cómputo',
        ]);

        $result = $service->gradeAnswer($question, null, null, '   sustantivo   cómputo   ');
        $this->assertTrue($result['is_correct']);
        $this->assertEquals(10.0, $result['points']);
    }

    public function test_teacher_grading_and_authorization_rules(): void
    {
        $activity = Activity::create([
            'unit_id' => $this->unit1->id,
            'title' => 'Tarea 1',
            'type' => ActivityType::ASSIGNMENT,
            'max_score' => 10,
            'status' => ActivityStatus::PUBLISHED,
        ]);

        // Student 1 submits
        $this->actingAs($this->student1)
            ->post(route('submissions.store', $activity), ['text_answer' => 'Mi respuesta'])
            ->assertRedirect();

        $submission = AssignmentSubmission::where('activity_id', $activity->id)->first();

        // Unassigned teacher cannot grade
        $this->actingAs($this->teacher2)
            ->post(route('submissions.grade', $submission), ['score' => 8, 'feedback' => 'Ok'])
            ->assertStatus(403);

        // Score out of range rejected
        $this->actingAs($this->teacher1)
            ->post(route('submissions.grade', $submission), ['score' => 15, 'feedback' => 'Supera el máximo'])
            ->assertSessionHasErrors('score');

        // Assigned teacher grades successfully
        $this->actingAs($this->teacher1)
            ->post(route('submissions.grade', $submission), ['score' => 9.5, 'feedback' => 'Excelente'])
            ->assertRedirect();

        $this->assertEquals(9.5, $submission->fresh()->score);
        $this->assertEquals(SubmissionStatus::GRADED, $submission->fresh()->status);

        // Modification after graded rejected
        $this->actingAs($this->student1)
            ->post(route('submissions.store', $activity), ['text_answer' => 'Intento modificar'])
            ->assertSessionHasErrors();

        $activity2 = Activity::create([
            'unit_id' => $this->unit1->id,
            'title' => 'Tarea 2 Adjunto',
            'type' => ActivityType::ASSIGNMENT,
            'max_score' => 10,
            'status' => ActivityStatus::PUBLISHED,
        ]);

        // Student 2 cannot download student 1 file
        $fileSubmission = AssignmentSubmission::create([
            'activity_id' => $activity2->id,
            'student_id' => $this->student1->id,
            'file_path' => UploadedFile::fake()->create('doc.pdf', 100)->store('academic_files', 'local'),
            'status' => SubmissionStatus::SUBMITTED,
        ]);

        $this->actingAs($this->student2)
            ->get(route('submissions.download', $fileSubmission))
            ->assertStatus(403);
    }

    public function test_announcements_scope_and_creation_restrictions(): void
    {
        // Teacher cannot publish global announcement
        $this->actingAs($this->teacher1)
            ->post(route('announcements.store'), [
                'title' => 'Anuncio Global Prohibido',
                'body' => 'Texto',
                'parallel_id' => null,
            ])->assertStatus(403);

        // Teacher publishes for their assigned parallel
        $this->actingAs($this->teacher1)
            ->post(route('announcements.store'), [
                'title' => 'Anuncio Paralelo A',
                'body' => 'Contenido de prueba',
                'parallel_id' => $this->parallel1->id,
            ])->assertRedirect();

        $this->assertDatabaseHas('announcements', ['title' => 'Anuncio Paralelo A']);

        // Student 1 sees announcement for Parallel A
        $this->actingAs($this->student1)
            ->get(route('announcements.index'))
            ->assertOk()
            ->assertSee('Anuncio Paralelo A');

        // Student 2 in Parallel B does not see announcement for Parallel A
        $this->actingAs($this->student2)
            ->get(route('announcements.index'))
            ->assertOk()
            ->assertDontSee('Anuncio Paralelo A');

        // Expired announcement not visible to student
        Announcement::create([
            'author_id' => $this->admin->id,
            'title' => 'Anuncio Vencido',
            'body' => 'Contenido vencido',
            'published_at' => now()->subDays(10),
            'expires_at' => now()->subDays(1),
        ]);

        $this->actingAs($this->student1)
            ->get(route('announcements.index'))
            ->assertOk()
            ->assertDontSee('Anuncio Vencido');
    }

    public function test_forums_isolation_parent_id_check_and_lock_toggle(): void
    {
        $forum1 = Forum::create([
            'unit_id' => $this->unit1->id,
            'title' => 'Debate Literario 1',
            'created_by' => $this->teacher1->id,
            'locked' => false,
        ]);

        $forum2 = Forum::create([
            'unit_id' => $this->unit1->id,
            'title' => 'Debate Literario 2',
            'created_by' => $this->teacher1->id,
            'locked' => false,
        ]);

        // Student 1 posts in Forum 1
        $this->actingAs($this->student1)
            ->post(route('forums.posts.store', $forum1), ['body' => 'Mi opinión inicial'])
            ->assertRedirect();

        $postInForum1 = ForumPost::where('forum_id', $forum1->id)->first();

        // Cross-forum parent_id rejection test
        $this->actingAs($this->student1)
            ->post(route('forums.posts.store', $forum2), [
                'body' => 'Respuesta cruzada inválida',
                'parent_id' => $postInForum1->id,
            ])->assertSessionHasErrors('parent_id');

        // Student 2 (Parallel B) cannot view or post in Forum 1
        $this->actingAs($this->student2)
            ->get(route('forums.show', $forum1))
            ->assertStatus(403);

        // Teacher locks forum
        $this->actingAs($this->teacher1)
            ->post(route('forums.toggle-lock', $forum1))
            ->assertRedirect();

        $this->assertTrue((bool) $forum1->fresh()->locked);

        // Student 1 cannot post when locked
        $this->actingAs($this->student1)
            ->post(route('forums.posts.store', $forum1), ['body' => 'Intento enviar bloqueado'])
            ->assertStatus(403);
    }

    public function test_internal_messaging_rules_and_privacy(): void
    {
        // Student 1 can message assigned Teacher 1
        $this->actingAs($this->student1)
            ->post(route('messages.store'), [
                'recipient_id' => $this->teacher1->id,
                'subject' => 'Consulta de tareas',
                'body' => 'Estimado profesor, tengo una duda.',
            ])->assertRedirect();

        $message = Message::first();

        // Student 1 cannot message unassigned Teacher 2
        $this->actingAs($this->student1)
            ->post(route('messages.store'), [
                'recipient_id' => $this->teacher2->id,
                'subject' => 'Consulta no permitida',
                'body' => 'Intento hablar con docente no asignado.',
            ])->assertStatus(403);

        // Teacher 1 opens message and read_at updates
        $this->actingAs($this->teacher1)
            ->get(route('messages.show', $message))
            ->assertOk();

        $this->assertNotNull($message->fresh()->read_at);

        // Student 2 cannot read Student 1's message
        $this->actingAs($this->student2)
            ->get(route('messages.show', $message))
            ->assertStatus(403);
    }

    public function test_reports_and_export_pdf_xlsx_functionality(): void
    {
        $this->actingAs($this->admin)
            ->get(route('reports.index'))
            ->assertOk()
            ->assertSee('Reportes de Rendimiento Académico');

        $this->actingAs($this->student1)
            ->get(route('reports.export.pdf'))
            ->assertOk();

        $this->actingAs($this->student1)
            ->get(route('reports.export.xlsx'))
            ->assertOk();
    }

    public function test_backups_service_and_admin_controller_access(): void
    {
        $service = new DatabaseBackupService;
        $backup = $service->runBackup($this->admin->id);

        $this->assertDatabaseHas('backups', ['id' => $backup->id]);
        $this->assertGreaterThan(0, $backup->fresh()->size);

        // Non-admin blocked from backups
        $this->actingAs($this->teacher1)
            ->get(route('backups.index'))
            ->assertStatus(403);

        $this->actingAs($this->teacher1)
            ->get(route('backups.download', $backup))
            ->assertStatus(403);

        // Admin accesses backups and downloads
        $this->actingAs($this->admin)
            ->get(route('backups.index'))
            ->assertOk();

        $this->actingAs($this->admin)
            ->get(route('backups.download', $backup))
            ->assertOk();

        // Check console daily scheduler registration
        $events = collect(Schedule::events())->filter(fn ($e) => str_contains($e->command, 'backup:database'));
        $this->assertNotEmpty($events);
    }

    public function test_dashboards_render_without_data_leaks_for_all_4_roles(): void
    {
        $this->actingAs($this->admin)->get(route('dashboard'))->assertOk()->assertSee('Panel de Control — Administrador');
        $this->actingAs($this->rector)->get(route('dashboard'))->assertOk()->assertSee('Panel de Control — Rectoría');
        $this->actingAs($this->teacher1)->get(route('dashboard'))->assertOk()->assertSee('Panel de Control — Docente');
        $this->actingAs($this->student1)->get(route('dashboard'))->assertOk()->assertSee('Mi Panel de Aprendizaje');
    }
}
