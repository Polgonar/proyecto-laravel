<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Character>
 */
class CharacterFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'level' => $this->faker->numberBetween(1, 100),

            // ------------ CHAT GPT -----------------
            'user_id' => User::where('role', 'player')
                ->inRandomOrder()
                ->value('id'),
            // ---------------------------------------
        ];
    }

    // DETERMINAR USUARIO DEL CHARACTER
    // ----------------------- CHAT GPT ----------------------------
    public function userId(int $id): self
    {
        return $this->state(function (array $attributes) use ($id) {
            return [
                'user_id' => $id,
            ];
        });
    }
    // -------------------------------------------------------------
}
