<?php

namespace Database\Factories;

use App\Models\Concept;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class StudySessionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'tenant_id'        => Tenant::factory(),
            'user_id'          => User::factory(),
            'concept_id'       => Concept::factory(),
            'book_id'          => null,
            'date'             => $this->faker->dateTimeBetween('-60 days', 'now')->format('Y-m-d'),
            'duration_minutes' => $this->faker->numberBetween(15, 120),
            'notes'            => $this->faker->optional(0.5)->paragraph(),
        ];
    }
}
