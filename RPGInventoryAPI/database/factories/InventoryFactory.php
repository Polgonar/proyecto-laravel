<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Character;
use App\Models\Item;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Item>
 */
class InventoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'character_id' => Character::inRandomOrder()->first()->id,
            'item_id' => Character::inRandomOrder()->first()->id,
            'type' => $this->faker->randomElement(['LOOT', 'EQUIP', 'UNEQUIP', 'DROP']),
        ];
    }

    public function loot(): self
    {
        return $this->state(function () {
            return [
                'type' => 'LOOT',
            ];
        });
    }

    public function equip(): self
    {
        return $this->state(function () {
            return [
                'type' => 'EQUIP',
            ];
        });
    }

    public function unequip(): self
    {
        return $this->state(function () {
            return [
                'type' => 'UNEQUIP',
            ];
        });
    }

    public function drop(): self
    {
        return $this->state(function () {
            return [
                'type' => 'DROP',
            ];
        });
    }

    public function characterID(int $id): self
    {
        return $this->state(function (array $attributes) use ($id) {
            return [
                'character_id' => $id,
            ];
        });
    }

    public function itemID(int $id): self
    {
        return $this->state(function (array $attributes) use ($id) {
            return [
                'item_id' => $id,
            ];
        });
    }
}
