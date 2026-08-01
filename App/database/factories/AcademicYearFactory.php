<?php

namespace Database\Factories;

use App\Models\AcademicYear;
use Illuminate\Database\Eloquent\Factories\Factory;

class AcademicYearFactory extends Factory
{
    protected $model = AcademicYear::class;

    public function definition(): array
    {
        $year = fake()->unique()->numberBetween(2025, 2030);

        return [
            'name' => "Año Lectivo {$year}-".($year + 1),
            'starts_at' => "{$year}-09-01",
            'ends_at' => ($year + 1).'-06-30',
            'active' => true,
        ];
    }
}
