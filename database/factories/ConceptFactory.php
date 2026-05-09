<?php

namespace Database\Factories;

use App\Models\Topic;
use Illuminate\Database\Eloquent\Factories\Factory;

class ConceptFactory extends Factory
{
    public function definition(): array
    {
        $topic = Topic::factory()->create();
        return [
            'tenant_id'   => $topic->tenant_id,
            'topic_id'    => $topic->id,
            'name'        => $this->faker->words(4, true),
            'description' => $this->faker->paragraph(),
            'difficulty'  => $this->faker->numberBetween(1, 5),
            'weight'      => $this->faker->randomFloat(2, 0.5, 2.0),
            'order'       => $this->faker->numberBetween(0, 20),
            'is_skipped'  => false,
        ];
    }
}
