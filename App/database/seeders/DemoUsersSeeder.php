<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class DemoUsersSeeder extends Seeder
{
    public function run(): void
    {
        $demoPasswordRaw = config('demo.password');

        if (empty($demoPasswordRaw) && app()->environment('testing')) {
            $demoPasswordRaw = 'TestDemoPassword123!';
        }

        if (empty($demoPasswordRaw)) {
            throw new RuntimeException('DEMO_PASSWORD no está configurado en el entorno (.env). Configure la variable DEMO_PASSWORD antes de ejecutar el seeder.');
        }

        $passwordHash = Hash::make($demoPasswordRaw);

        // 1. Cuentas Administrativas Institucionales
        User::updateOrCreate(
            ['email' => 'admin@aulaletras.test'],
            [
                'institutional_code' => 'ADM-001',
                'name' => 'Administrador General',
                'password' => $passwordHash,
                'role' => UserRole::ADMIN,
                'active' => true,
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'rector@aulaletras.test'],
            [
                'institutional_code' => 'REC-001',
                'name' => 'Rectorado U.E. 22 de Marzo',
                'password' => $passwordHash,
                'role' => UserRole::RECTOR,
                'active' => true,
                'email_verified_at' => now(),
            ]
        );

        // 2. Docentes Ficticios
        $teachersData = [
            [
                'code' => 'DOC-DEMO-001',
                'email' => 'docente.mendoza@aulaletras.test',
                'name' => 'Dr. Carlos Eduardo Mendoza Rivera',
            ],
            [
                'code' => 'DOC-DEMO-002',
                'email' => 'docente.jaramillo@aulaletras.test',
                'name' => 'Msc. Beatriz Elena Jaramillo Castro',
            ],
            [
                'code' => 'DOC-DEMO-003',
                'email' => 'docente.ortiz@aulaletras.test',
                'name' => 'Lic. Fernando Gabriel Ortiz Salazar',
            ],
        ];

        foreach ($teachersData as $tData) {
            User::updateOrCreate(
                ['institutional_code' => $tData['code']],
                [
                    'email' => $tData['email'],
                    'name' => $tData['name'],
                    'password' => $passwordHash,
                    'role' => UserRole::TEACHER,
                    'active' => true,
                    'email_verified_at' => now(),
                ]
            );
        }

        // 3. Estudiantes Ficticios (24 por paralelo, 72 en total)
        $parallels = ['A', 'B', 'C'];
        $firstNames = [
            'Sofía', 'Mateo', 'Valeria', 'Sebastián', 'Camila', 'Santiago', 'Lucía', 'Alejandro',
            'Emma', 'Leonardo', 'Martina', 'Diego', 'Isabella', 'Daniel', 'Victoria', 'Nicolás',
            'Gabriela', 'Joaquín', 'Daniela', 'Gabriel', 'Paula', 'Lucas', 'Andrea', 'Samuel',
        ];
        $lastNames = [
            'Andrade', 'Benítez', 'Cárdenas', 'Delgado', 'Espinosa', 'Flores', 'Guerrero', 'Hidalgo',
            'Ibarra', 'Jaramillo', 'Lara', 'Molina', 'Navarro', 'Ortega', 'Paredes', 'Quintero',
            'Ríos', 'Salazar', 'Torres', 'Urbina', 'Vargas', 'Zambrano', 'Alvarez', 'Castillo',
        ];

        foreach ($parallels as $pIndex => $pLetter) {
            for ($i = 1; $i <= 24; $i++) {
                $code = sprintf('EST-DEMO-%s-%03d', $pLetter, $i);
                $email = sprintf('estudiante.%s%02d@aulaletras.test', strtolower($pLetter), $i);
                $nameIndex = ($i - 1) % count($firstNames);
                $surnameIndex = ($i - 1 + $pIndex * 7) % count($lastNames);
                $fullName = $firstNames[$nameIndex].' '.$lastNames[$surnameIndex];

                User::updateOrCreate(
                    ['institutional_code' => $code],
                    [
                        'email' => $email,
                        'name' => $fullName,
                        'password' => $passwordHash,
                        'role' => UserRole::STUDENT,
                        'active' => true,
                        'email_verified_at' => now(),
                    ]
                );
            }
        }
    }
}
