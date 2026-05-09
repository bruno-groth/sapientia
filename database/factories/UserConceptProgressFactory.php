<?php

namespace Database\Factories;

use App\Models\Concept;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class UserConceptProgressFactory extends Factory
{
    public function definition(): array
    {
        return [
            'tenant_id'       => Tenant::factory(),
            'user_id'         => User::factory(),
            'concept_id'      => Concept::factory(),
            'status'          => $this->faker->randomElement(['not_started', 'in_progress', 'completed']),
            'mastery_score'   => $this->faker->randomFloat(2, 0, 1),
            'last_reviewed_at' => $this->faker->optional(0.7)->dateTimeBetween('-30 days', 'now'),
        ];
    }
}
