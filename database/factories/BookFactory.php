<?php

namespace Database\Factories;

use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

class BookFactory extends Factory
{
    public function definition(): array
    {
        return [
            'tenant_id' => Tenant::factory(),
            'title'     => $this->faker->sentence(3),
            'author'    => $this->faker->name(),
            'cover_url' => null,
            'year'      => $this->faker->numberBetween(1800, 2024),
            'notes'     => null,
        ];
    }
}
