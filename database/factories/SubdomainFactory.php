<?php

namespace Database\Factories;

use App\Models\Domain;
use Illuminate\Database\Eloquent\Factories\Factory;

class SubdomainFactory extends Factory
{
    public function definition(): array
    {
        $domain = Domain::factory()->create();
        return [
            'tenant_id' => $domain->tenant_id,
            'domain_id' => $domain->id,
            'name'      => $this->faker->words(2, true),
            'description' => $this->faker->sentence(),
            'order'     => $this->faker->numberBetween(0, 10),
        ];
    }
}
