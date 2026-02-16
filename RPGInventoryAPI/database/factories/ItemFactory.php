<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Item>
 */
class ItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->word(),
            'type' => $this->faker->randomElement(['weapons', 'armor', 'consumable']),
            'slot' => $this->faker->randomElement(['head', 'body', 'weapon', 'nullable']),
            'power' => $this->faker->numberBetween(1, 100),
        ];
    }

    public function weapons(): self
    {
        return $this->state(function () {
            return [
                'type' => 'weapons',
            ];
        });
    }

    public function armor(): self
    {
        return $this->state(function () {
            return [
                'type' => 'armor',
            ];
        });
    }

    public function consumable(): self
    {
        return $this->state(function () {
            return [
                'type' => 'consumable',
            ];
        });
    }

    public function weapon(): self
    {
        return $this->state(function () {
            return [
                'slot' => 'weapon',
            ];
        });
    }

    public function head(): self
    {
        return $this->state(function () {
            return [
                'slot' => 'head',
            ];
        });
    }

    public function body(): self
    {
        return $this->state(function () {
            return [
                'slot' => 'body',
            ];
        });
    }

    public function nullable(): self
    {
        return $this->state(function () {
            return [
                'slot' => 'nullable',
            ];
        });
    }
}
