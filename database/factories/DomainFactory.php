<?php

namespace Database\Factories;

use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

class DomainFactory extends Factory
{
    public function definition(): array
    {
        return [
            'tenant_id'   => Tenant::factory(),
            'name'        => $this->faker->unique()->randomElement([
                'Filosofia', 'Economia', 'História', 'Teologia', 'Literatura',
                'Matemática', 'Biologia', 'Física', 'Política', 'Idiomas',
            ]),
            'description' => $this->faker->sentence(),
            'color'       => $this->faker->hexColor(),
            'icon'        => null,
            'priority'    => $this->faker->numberBetween(1, 5),
            'is_active'   => true,
        ];
    }
}
