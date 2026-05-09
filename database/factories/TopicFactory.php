<?php

namespace Database\Factories;

use App\Models\Subdomain;
use Illuminate\Database\Eloquent\Factories\Factory;

class TopicFactory extends Factory
{
    public function definition(): array
    {
        $subdomain = Subdomain::factory()->create();
        return [
            'tenant_id'    => $subdomain->tenant_id,
            'subdomain_id' => $subdomain->id,
            'name'         => $this->faker->words(3, true),
            'description'  => $this->faker->sentence(),
            'order'        => $this->faker->numberBetween(0, 10),
            'is_skipped'   => false,
        ];
    }
}
