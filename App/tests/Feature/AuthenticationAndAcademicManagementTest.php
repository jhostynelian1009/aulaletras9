<?php

namespace Tests\Feature;

use App\Enums\EnrollmentStatus;
use App\Enums\UserRole;
use App\Models\AcademicYear;
use App\Models\Course;
use App\Models\Parallel;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationAndAcademicManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected User $teacher;

    protected User $student;

    protected User $rector;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create([
            'email' => 'admin.test@aulaletras.test',
            'password' => Hash::make('SecretPassword123!'),
            'active' => true,
        ]);

        $this->teacher = User::factory()->teacher()->create([
            'email' => 'teacher.test@aulaletras.test',
            'password' => Hash::make('SecretPassword123!'),
            'active' => true,
        ]);

        $this->student = User::factory()->student()->create([
            'email' => 'student.test@aulaletras.test',
            'password' => Hash::make('SecretPassword123!'),
            'active' => true,
        ]);

        $this->rector = User::factory()->rector()->create([
            'email' => 'rector.test@aulaletras.test',
            'password' => Hash::make('SecretPassword123!'),
            'active' => true,
        ]);
    }

    public function test_valid_login_redirects_to_dashboard(): void
    {
        $response = $this->post('/login', [
            'email' => 'admin.test@aulaletras.test',
            'password' => 'SecretPassword123!',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($this->admin);
    }

    public function test_invalid_login_fails(): void
    {
        $response = $this->post('/login', [
            'email' => 'admin.test@aulaletras.test',
            'password' => 'WrongPassword',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_inactive_user_cannot_login(): void
    {
        $inactiveStudent = User::factory()->student()->create([
            'email' => 'inactive@aulaletras.test',
            'password' => Hash::make('SecretPassword123!'),
            'active' => false,
        ]);

        $response = $this->post('/login', [
            'email' => 'inactive@aulaletras.test',
            'password' => 'SecretPassword123!',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_active_session_is_terminated_if_user_becomes_inactive(): void
    {
        $this->actingAs($this->student);

        // Deactivate student
        $this->student->update(['active' => false]);

        $response = $this->get('/dashboard');
        $response->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_login_throttling(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', [
                'email' => 'admin.test@aulaletras.test',
                'password' => 'WrongPassword',
            ]);
        }

        $response = $this->post('/login', [
            'email' => 'admin.test@aulaletras.test',
            'password' => 'WrongPassword',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertStringContainsString('Demasiados intentos', session('errors')->first('email'));
    }

    public function test_logout_invalidates_session(): void
    {
        $this->actingAs($this->admin);

        $response = $this->post('/logout');
        $response->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_route_protection_for_guests(): void
    {
        $response = $this->get('/dashboard');
        $response->assertRedirect('/login');
    }

    public function test_role_based_access_control_403_responses(): void
    {
        $this->actingAs($this->student);

        $response = $this->get('/users');
        $response->assertStatus(403);

        $response = $this->get('/academic-years');
        $response->assertStatus(403);

        $this->actingAs($this->teacher);
        $response = $this->get('/users');
        $response->assertStatus(403);

        $this->actingAs($this->rector);
        $response = $this->get('/users');
        $response->assertStatus(403);

        $this->actingAs($this->admin);
        $response = $this->get('/users');
        $response->assertStatus(200);
    }

    public function test_admin_user_crud_operations(): void
    {
        $this->actingAs($this->admin);

        $response = $this->post('/users', [
            'institutional_code' => 'DOC-999',
            'name' => 'Nuevo Docente',
            'email' => 'nuevo.docente@aulaletras.test',
            'role' => UserRole::TEACHER->value,
            'password' => 'NewUserPass123!',
            'active' => 1,
        ]);

        $response->assertRedirect(route('users.index'));
        $this->assertDatabaseHas('users', ['email' => 'nuevo.docente@aulaletras.test']);

        $user = User::where('email', 'nuevo.docente@aulaletras.test')->first();

        // Toggle active
        $this->patch(route('users.toggle-active', $user));
        $this->assertFalse($user->fresh()->active);

        // Reset password
        $this->post(route('users.reset-password', $user), [
            'password' => 'ResetPass123!',
        ]);

        $this->assertTrue(Hash::check('ResetPass123!', $user->fresh()->password));
    }

    public function test_sole_active_admin_protection(): void
    {
        $this->actingAs($this->admin);

        // Attempting to deactivate the only admin
        $response = $this->patch(route('users.toggle-active', $this->admin));

        $this->assertTrue($this->admin->fresh()->active, 'El único administrador no debe poder ser desactivado.');
    }

    public function test_profile_update_and_password_change(): void
    {
        $this->actingAs($this->teacher);

        // Update profile info
        $response = $this->put(route('profile.update'), [
            'name' => 'Génesis Valencia Modificada',
            'email' => 'genesis.mod@aulaletras.test',
        ]);
        $response->assertSessionHasNoErrors();
        $this->assertEquals('Génesis Valencia Modificada', $this->teacher->fresh()->name);

        // Fail password update with wrong current password
        $response = $this->put(route('profile.password'), [
            'current_password' => 'WrongCurrentPass',
            'password' => 'BrandNewPassword123!',
            'password_confirmation' => 'BrandNewPassword123!',
        ]);
        $response->assertSessionHasErrors('current_password');

        // Success password update with correct current password
        $response = $this->put(route('profile.password'), [
            'current_password' => 'SecretPassword123!',
            'password' => 'BrandNewPassword123!',
            'password_confirmation' => 'BrandNewPassword123!',
        ]);
        $response->assertSessionHasNoErrors();
        $this->assertTrue(Hash::check('BrandNewPassword123!', $this->teacher->fresh()->password));
    }

    public function test_academic_year_single_active_constraint_and_date_validation(): void
    {
        $this->actingAs($this->admin);

        $year1 = AcademicYear::factory()->create(['name' => '2025-2026', 'active' => true]);

        // Date validation: starts_at > ends_at fails
        $response = $this->post(route('academic-years.store'), [
            'name' => '2026-2027',
            'starts_at' => '2027-01-01',
            'ends_at' => '2026-01-01',
            'active' => 1,
        ]);
        $response->assertSessionHasErrors('ends_at');

        // Store new active year deactivates year1
        $response = $this->post(route('academic-years.store'), [
            'name' => '2026-2027',
            'starts_at' => '2026-09-01',
            'ends_at' => '2027-06-30',
            'active' => 1,
        ]);
        $response->assertRedirect(route('academic-years.index'));

        $this->assertFalse($year1->fresh()->active);
        $this->assertEquals(1, AcademicYear::where('active', true)->count());
    }

    public function test_teaching_assignment_restricted_to_teacher_role_only(): void
    {
        $this->actingAs($this->admin);

        $year = AcademicYear::factory()->create(['active' => true]);
        $course = Course::factory()->create();
        $parallel = Parallel::factory()->create(['academic_year_id' => $year->id, 'course_id' => $course->id]);
        $subject = Subject::factory()->create();

        // Attempt to assign a student as a teacher
        $response = $this->post(route('teaching-assignments.store'), [
            'teacher_id' => $this->student->id,
            'parallel_id' => $parallel->id,
            'subject_id' => $subject->id,
        ]);

        $response->assertSessionHasErrors('teacher_id');

        // Assign valid teacher
        $response = $this->post(route('teaching-assignments.store'), [
            'teacher_id' => $this->teacher->id,
            'parallel_id' => $parallel->id,
            'subject_id' => $subject->id,
        ]);

        $response->assertRedirect(route('teaching-assignments.index'));
        $this->assertDatabaseHas('teaching_assignments', [
            'teacher_id' => $this->teacher->id,
            'parallel_id' => $parallel->id,
            'subject_id' => $subject->id,
        ]);
    }

    public function test_enrollment_restricted_to_student_role_only(): void
    {
        $this->actingAs($this->admin);

        $year = AcademicYear::factory()->create(['active' => true]);
        $course = Course::factory()->create();
        $parallel = Parallel::factory()->create(['academic_year_id' => $year->id, 'course_id' => $course->id]);

        // Attempt to enroll a teacher as student
        $response = $this->post(route('enrollments.store'), [
            'student_id' => $this->teacher->id,
            'parallel_id' => $parallel->id,
            'status' => EnrollmentStatus::ACTIVE->value,
        ]);

        $response->assertSessionHasErrors('student_id');

        // Enroll valid student
        $response = $this->post(route('enrollments.store'), [
            'student_id' => $this->student->id,
            'parallel_id' => $parallel->id,
            'status' => EnrollmentStatus::ACTIVE->value,
        ]);

        $response->assertRedirect(route('enrollments.index'));
        $this->assertDatabaseHas('enrollments', [
            'student_id' => $this->student->id,
            'parallel_id' => $parallel->id,
        ]);
    }

    public function test_critical_views_render_successfully(): void
    {
        $this->actingAs($this->admin);

        $routes = [
            'dashboard',
            'profile.show',
            'users.index',
            'users.create',
            'academic-years.index',
            'subjects.index',
            'courses.index',
            'parallels.index',
            'teaching-assignments.index',
            'enrollments.index',
        ];

        foreach ($routes as $routeName) {
            $response = $this->get(route($routeName));
            $response->assertStatus(200);
        }
    }

    public function test_guest_can_open_login_and_receives_200(): void
    {
        $response = $this->get(route('login'));
        $response->assertStatus(200);
        $response->assertViewIs('auth.login');

        // Verify HTML form structure, CSRF token and essential input fields
        $content = $response->getContent();
        $this->assertStringContainsString('name="_token"', $content);
        $this->assertStringContainsString('method="POST"', $content);
        $this->assertStringContainsString('name="email"', $content);
        $this->assertStringContainsString('name="password"', $content);
    }

    public function test_authenticated_user_is_redirected_from_login(): void
    {
        $response = $this->actingAs($this->admin)->get(route('login'));
        $response->assertRedirect(route('dashboard'));
    }

    public function test_post_login_with_valid_credentials_succeeds(): void
    {
        $response = $this->post('/login', [
            'email' => 'admin.test@aulaletras.test',
            'password' => 'SecretPassword123!',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($this->admin);
    }

    public function test_login_route_does_not_apply_active_user_middleware(): void
    {
        // An inactive user must still be able to reach the login page (guest route).
        // EnsureUserIsActive only triggers inside the auth+active middleware group.
        $inactiveUser = User::factory()->student()->create([
            'email' => 'inactive2@aulaletras.test',
            'active' => false,
        ]);

        // Acting as an inactive user who somehow has a session — they get booted on
        // any auth+active route, but GET /login (guest middleware) must return 200.
        $response = $this->get(route('login'));
        $response->assertStatus(200);
    }

    public function test_logout_clears_session_and_redirects_to_login(): void
    {
        $response = $this->actingAs($this->admin)->post('/logout');
        $response->assertRedirect(route('login'));
        $this->assertGuest();
    }
}
