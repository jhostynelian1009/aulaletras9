<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Activity;
use App\Models\Announcement;
use App\Models\AssignmentSubmission;
use App\Models\Content;
use App\Models\Enrollment;
use App\Models\Forum;
use App\Models\ForumPost;
use App\Models\Message;
use App\Models\QuizAttempt;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class RealisticAcademicDemoSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Salvaguarda de Seguridad para Producción
        if (app()->environment('production')) {
            throw new RuntimeException('El seeder sintético realista no puede ejecutarse en un entorno de producción.');
        }

        // 2. Validación Estricta de Contraseña de Entorno
        $demoPasswordRaw = config('demo.password');
        if (empty($demoPasswordRaw) && app()->environment('testing')) {
            $demoPasswordRaw = 'TestDemoPassword123!';
        }

        if (empty($demoPasswordRaw)) {
            throw new RuntimeException('DEMO_PASSWORD no está configurado en el entorno (.env). Configure la variable DEMO_PASSWORD antes de ejecutar el seeder.');
        }

        // 3. Ejecución Transaccional e Idempotente de Seeders Subordinados
        DB::transaction(function (): void {
            $this->call(DemoUsersSeeder::class);
            $this->call(DemoAcademicStructureSeeder::class);
            $this->call(DemoContentsSeeder::class);
            $this->call(DemoEvaluationsSeeder::class);
            $this->call(DemoCommunicationSeeder::class);
        });

        // 4. Reporte Resumen de Consola (Sin revelar credenciales ni datos sensibles)
        $teachersCount = User::where('role', UserRole::TEACHER)->count();
        $studentsCount = User::where('role', UserRole::STUDENT)->count();
        $enrollmentsCount = Enrollment::count();
        $unitsCount = Unit::count();
        $contentsCount = Content::count();
        $activitiesCount = Activity::count();
        $attemptsCount = QuizAttempt::count();
        $submissionsCount = AssignmentSubmission::count();
        $announcementsCount = Announcement::count();
        $forumsCount = Forum::count();
        $forumPostsCount = ForumPost::count();
        $messagesCount = Message::count();

        $this->command?->info('=== Resumen de Generación de Datos Sintéticos Académicos ===');
        $this->command?->info("• Docentes creados/actualizados: {$teachersCount}");
        $this->command?->info("• Estudiantes creados/actualizados: {$studentsCount}");
        $this->command?->info("• Matrículas activas: {$enrollmentsCount}");
        $this->command?->info("• Unidades didácticas: {$unitsCount}");
        $this->command?->info("• Contenidos educativos: {$contentsCount}");
        $this->command?->info("• Actividades y evaluaciones: {$activitiesCount}");
        $this->command?->info("• Intentos de cuestionario: {$attemptsCount}");
        $this->command?->info("• Entregas de tareas: {$submissionsCount}");
        $this->command?->info("• Comunicaciones (Anuncios: {$announcementsCount}, Foros: {$forumsCount}, Posts: {$forumPostsCount}, Mensajes: {$messagesCount})");
        $this->command?->info('===========================================================');
    }
}
