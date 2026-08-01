<?php

use App\Http\Controllers\AcademicYearController;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\AssignmentSubmissionController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\ContentController;
use App\Http\Controllers\ContentProgressController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\ForumController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\ParallelController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\QuizAttemptController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\TeachingAssignmentController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('/', function () {
        return redirect()->route('login');
    });
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Auth & Active middleware
Route::middleware(['auth', 'active'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // Admin only routes
    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class)->except(['destroy', 'show']);
        Route::patch('users/{user}/toggle-active', [UserController::class, 'toggleActive'])->name('users.toggle-active');
        Route::post('users/{user}/reset-password', [UserController::class, 'resetPassword'])->name('users.reset-password');

        Route::resource('academic-years', AcademicYearController::class)->except(['create', 'edit', 'destroy', 'show']);
        Route::patch('academic-years/{academicYear}/toggle-active', [AcademicYearController::class, 'toggleActive'])->name('academic-years.toggle-active');

        Route::resource('subjects', SubjectController::class)->except(['create', 'edit', 'destroy', 'show']);
        Route::patch('subjects/{subject}/toggle-active', [SubjectController::class, 'toggleActive'])->name('subjects.toggle-active');

        Route::resource('courses', CourseController::class)->except(['create', 'edit', 'destroy', 'show']);
        Route::patch('courses/{course}/toggle-active', [CourseController::class, 'toggleActive'])->name('courses.toggle-active');

        Route::resource('parallels', ParallelController::class)->except(['create', 'edit', 'destroy', 'show']);
        Route::patch('parallels/{parallel}/toggle-active', [ParallelController::class, 'toggleActive'])->name('parallels.toggle-active');

        Route::resource('teaching-assignments', TeachingAssignmentController::class)->only(['index', 'store', 'destroy']);

        Route::resource('enrollments', EnrollmentController::class)->only(['index', 'store']);
        Route::patch('enrollments/{enrollment}/status', [EnrollmentController::class, 'updateStatus'])->name('enrollments.update-status');

        // B-026: Backups
        Route::get('backups', [BackupController::class, 'index'])->name('backups.index');
        Route::post('backups', [BackupController::class, 'store'])->name('backups.store');
        Route::get('backups/{backup}/download', [BackupController::class, 'download'])->name('backups.download');
    });

    // B-013: Units & Contents
    Route::get('teaching-assignments/{assignment}/units', [UnitController::class, 'index'])->name('units.index');
    Route::post('units', [UnitController::class, 'store'])->name('units.store');
    Route::get('units/{unit}', [UnitController::class, 'show'])->name('units.show');
    Route::put('units/{unit}', [UnitController::class, 'update'])->name('units.update');
    Route::delete('units/{unit}', [UnitController::class, 'destroy'])->name('units.destroy');

    Route::post('contents', [ContentController::class, 'store'])->name('contents.store');
    Route::put('contents/{content}', [ContentController::class, 'update'])->name('contents.update');
    Route::get('contents/{content}/download', [ContentController::class, 'download'])->name('contents.download');
    Route::delete('contents/{content}', [ContentController::class, 'destroy'])->name('contents.destroy');

    // B-014: Progress
    Route::post('contents/{content}/progress', [ContentProgressController::class, 'toggle'])->name('contents.progress.toggle');
    Route::get('parallels/{parallel}/progress', [ContentProgressController::class, 'index'])->name('progress.index');

    // B-015: Activities
    Route::get('units/{unit}/activities', [ActivityController::class, 'index'])->name('activities.index');
    Route::post('activities', [ActivityController::class, 'store'])->name('activities.store');
    Route::get('activities/{activity}', [ActivityController::class, 'show'])->name('activities.show');
    Route::put('activities/{activity}', [ActivityController::class, 'update'])->name('activities.update');
    Route::delete('activities/{activity}', [ActivityController::class, 'destroy'])->name('activities.destroy');

    // B-016: Questions
    Route::post('questions', [QuestionController::class, 'store'])->name('questions.store');
    Route::delete('questions/{question}', [QuestionController::class, 'destroy'])->name('questions.destroy');

    // B-017: Quiz Attempts
    Route::get('activities/{activity}/attempt', [QuizAttemptController::class, 'show'])->name('quizzes.attempt');
    Route::post('activities/{activity}/attempt', [QuizAttemptController::class, 'submit'])->name('quizzes.submit');

    // B-018 & B-019: Submissions & Grading
    Route::get('activities/{activity}/submission', [AssignmentSubmissionController::class, 'show'])->name('submissions.show');
    Route::post('activities/{activity}/submission', [AssignmentSubmissionController::class, 'store'])->name('submissions.store');
    Route::get('submissions/{submission}/download', [AssignmentSubmissionController::class, 'download'])->name('submissions.download');
    Route::post('submissions/{submission}/grade', [AssignmentSubmissionController::class, 'grade'])->name('submissions.grade');

    // B-020: Grades & Consolidated Progress
    Route::get('grades', [GradeController::class, 'index'])->name('grades.index');

    // B-021: Announcements
    Route::get('announcements', [AnnouncementController::class, 'index'])->name('announcements.index');
    Route::post('announcements', [AnnouncementController::class, 'store'])->name('announcements.store');
    Route::delete('announcements/{announcement}', [AnnouncementController::class, 'destroy'])->name('announcements.destroy');

    // B-022: Forums
    Route::get('units/{unit}/forums', [ForumController::class, 'index'])->name('forums.index');
    Route::post('forums', [ForumController::class, 'store'])->name('forums.store');
    Route::get('forums/{forum}', [ForumController::class, 'show'])->name('forums.show');
    Route::post('forums/{forum}/toggle-lock', [ForumController::class, 'toggleLock'])->name('forums.toggle-lock');
    Route::post('forums/{forum}/posts', [ForumController::class, 'storePost'])->name('forums.posts.store');

    // B-023: Messaging
    Route::get('messages', [MessageController::class, 'index'])->name('messages.index');
    Route::get('messages/sent', [MessageController::class, 'sent'])->name('messages.sent');
    Route::get('messages/{message}', [MessageController::class, 'show'])->name('messages.show');
    Route::post('messages', [MessageController::class, 'store'])->name('messages.store');

    // B-024 & B-025: Reports & Export
    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/export/pdf', [ReportController::class, 'exportPdf'])->name('reports.export.pdf');
    Route::get('reports/export/xlsx', [ReportController::class, 'exportXlsx'])->name('reports.export.xlsx');
});
