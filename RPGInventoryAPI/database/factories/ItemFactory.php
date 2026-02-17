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

    // GENERAR ITEM DE TIPO WEAPONS
    public function weapons(): self
    {
        return $this->state(function () {
            return [
                'type' => 'weapons',
            ];
        });
    }

    // GENERAR ITEM DE TIPO ARMOR
    public function armor(): self
    {
        return $this->state(function () {
            return [
                'type' => 'armor',
            ];
        });
    }

    // GENERAR ITEM DE TIPO CONSUMABLE
    public function consumable(): self
    {
        return $this->state(function () {
            return [
                'type' => 'consumable',
            ];
        });
    }

    // GENERAR ITEM EN SLOT WEAPON
    public function weapon(): self
    {
        return $this->state(function () {
            return [
                'slot' => 'weapon',
            ];
        });
    }

    // GENERAR ITEM EN SLOT HEAD
    public function head(): self
    {
        return $this->state(function () {
            return [
                'slot' => 'head',
            ];
        });
    }

    // GENERAR ITEM EN SLOT BODY
    public function body(): self
    {
        return $this->state(function () {
            return [
                'slot' => 'body',
            ];
        });
    }

    // GENERAR ITEM EN SLOT NULLABLE
    public function nullable(): self
    {
        return $this->state(function () {
            return [
                'slot' => 'nullable',
            ];
        });
    }
}
