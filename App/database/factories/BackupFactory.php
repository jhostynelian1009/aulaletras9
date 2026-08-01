<?php

namespace Database\Factories;

use App\Enums\BackupStatus;
use App\Models\Backup;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class BackupFactory extends Factory
{
    protected $model = Backup::class;

    public function definition(): array
    {
        return [
            'created_by' => User::factory()->admin(),
            'path' => 'backups/backup-'.now()->format('Y-m-d-His').'.sql.gz',
            'size' => fake()->numberBetween(1048576, 52428800),
            'status' => BackupStatus::COMPLETED,
            'completed_at' => now(),
        ];
    }
}
