<?php

namespace Tests\Feature;

use App\Enums\ActivityStatus;
use App\Enums\ActivityType;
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
use Database\Seeders\DatabaseSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class DatabaseSchemaAndRelationshipsTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_polkdev_tables_exist_in_database(): void
    {
        $tables = [
            'users',
            'password_reset_tokens',
            'sessions',
            'academic_years',
            'subjects',
            'courses',
            'parallels',
            'enrollments',
            'teaching_assignments',
            'units',
            'contents',
            'content_progress',
            'activities',
            'questions',
            'question_options',
            'quiz_attempts',
            'quiz_answers',
            'assignment_submissions',
            'announcements',
            'forums',
            'forum_posts',
            'messages',
            'backups',
        ];

        foreach ($tables as $table) {
            $this->assertTrue(Schema::hasTable($table), "La tabla {$table} debe existir en la base de datos.");
        }
    }

    public function test_users_and_activities_table_have_polkdev_fields(): void
    {
        $this->assertTrue(Schema::hasColumn('users', 'institutional_code'));
        $this->assertTrue(Schema::hasColumn('users', 'role'));
        $this->assertTrue(Schema::hasColumn('users', 'active'));
        $this->assertTrue(Schema::hasColumn('activities', 'allow_late_submissions'));
    }

    public function test_models_relationships_and_enums(): void
    {
        $admin = User::factory()->admin()->create(['institutional_code' => 'ADM-TEST-1']);
        $teacher = User::factory()->teacher()->create(['institutional_code' => 'DOC-TEST-1']);
        $student = User::factory()->student()->create(['institutional_code' => 'EST-TEST-1']);

        $this->assertEquals(UserRole::ADMIN, $admin->role);
        $this->assertEquals(UserRole::TEACHER, $teacher->role);
        $this->assertEquals(UserRole::STUDENT, $student->role);

        $academicYear = AcademicYear::factory()->create();
        $course = Course::factory()->create();
        $parallel = Parallel::factory()->create([
            'academic_year_id' => $academicYear->id,
            'course_id' => $course->id,
        ]);
        $subject = Subject::factory()->create();

        $enrollment = Enrollment::factory()->create([
            'student_id' => $student->id,
            'parallel_id' => $parallel->id,
            'status' => EnrollmentStatus::ACTIVE,
        ]);

        $assignment = TeachingAssignment::factory()->create([
            'teacher_id' => $teacher->id,
            'parallel_id' => $parallel->id,
            'subject_id' => $subject->id,
        ]);

        $unit = Unit::factory()->create([
            'teaching_assignment_id' => $assignment->id,
            'status' => UnitStatus::PUBLISHED,
        ]);

        $content = Content::factory()->create([
            'unit_id' => $unit->id,
            'type' => ContentType::VIDEO,
            'url' => 'https://example.com/video',
        ]);

        $progress = ContentProgress::factory()->create([
            'content_id' => $content->id,
            'student_id' => $student->id,
        ]);

        $activity = Activity::factory()->create([
            'unit_id' => $unit->id,
            'type' => ActivityType::QUIZ,
            'allow_late_submissions' => true,
            'status' => ActivityStatus::PUBLISHED,
        ]);

        $question = Question::factory()->create([
            'activity_id' => $activity->id,
            'type' => QuestionType::FILL_BLANK,
        ]);

        $option = QuestionOption::factory()->create([
            'question_id' => $question->id,
            'is_correct' => true,
        ]);

        $attempt = QuizAttempt::factory()->create([
            'activity_id' => $activity->id,
            'student_id' => $student->id,
            'status' => QuizAttemptStatus::COMPLETED,
        ]);

        $answer = QuizAnswer::factory()->create([
            'quiz_attempt_id' => $attempt->id,
            'question_id' => $question->id,
            'option_id' => $option->id,
            'is_correct' => true,
        ]);

        $submission = AssignmentSubmission::factory()->create([
            'activity_id' => $activity->id,
            'student_id' => $student->id,
            'status' => SubmissionStatus::GRADED,
        ]);

        $announcement = Announcement::factory()->create([
            'author_id' => $teacher->id,
            'parallel_id' => $parallel->id,
        ]);

        $forum = Forum::factory()->create([
            'unit_id' => $unit->id,
            'created_by' => $teacher->id,
        ]);

        $post = ForumPost::factory()->create([
            'forum_id' => $forum->id,
            'user_id' => $student->id,
        ]);

        $message = Message::factory()->create([
            'sender_id' => $teacher->id,
            'recipient_id' => $student->id,
        ]);

        $backup = Backup::factory()->create([
            'created_by' => $admin->id,
        ]);

        $this->assertEquals($student->id, $enrollment->student->id);
        $this->assertEquals($parallel->id, $assignment->parallel->id);
        $this->assertEquals($unit->id, $content->unit->id);
        $this->assertEquals(ContentType::VIDEO, $content->type);
        $this->assertEquals($student->id, $progress->student->id);
        $this->assertEquals($activity->id, $question->activity->id);
        $this->assertEquals(QuestionType::FILL_BLANK, $question->type);
        $this->assertEquals($question->id, $option->question->id);
        $this->assertEquals($attempt->id, $answer->quizAttempt->id);
        $this->assertEquals($student->id, $submission->student->id);
        $this->assertEquals($teacher->id, $announcement->author->id);
        $this->assertEquals($forum->id, $post->forum->id);
        $this->assertEquals($student->id, $message->recipient->id);
        $this->assertEquals($admin->id, $backup->creator->id);
    }

    public function test_academic_history_is_protected_from_deletion(): void
    {
        $student = User::factory()->student()->create();
        $activity = Activity::factory()->create();

        AssignmentSubmission::factory()->create([
            'activity_id' => $activity->id,
            'student_id' => $student->id,
        ]);

        $this->expectException(QueryException::class);
        $student->delete();
    }

    public function test_database_seeder_runs_idempotently(): void
    {
        $this->seed(DatabaseSeeder::class);
        $usersCountFirst = User::count();
        $this->assertGreaterThanOrEqual(4, $usersCountFirst);

        $this->seed(DatabaseSeeder::class);
        $usersCountSecond = User::count();

        $this->assertEquals($usersCountFirst, $usersCountSecond, 'El seeder debe ser idempotente y no duplicar usuarios.');
    }
}
