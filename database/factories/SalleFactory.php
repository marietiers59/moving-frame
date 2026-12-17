<?php

namespace Database\Factories;

use App\Models\Salle;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Salle>
 */
class SalleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'nom' => $this->faker->words(3, true),
            'theme' => $this->faker->randomElement(['Fractales', 'Images 3D', 'Images AI', 'Lancer Rayons']),
            'description' => $this->faker->paragraph(),
            'plan_url' => sprintf('images/salles/salle-%d.jpeg', $this->faker->numberBetween(1, 3)),
            'user_id' => User::factory(),
            'editable' => true,
        ];
    }
}
