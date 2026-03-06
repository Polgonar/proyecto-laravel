<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Character;
use App\Models\Log;

class CharacterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Character::query()->delete();
        Character::factory()->count(2)->userId(2)->create();
        Character::factory()->count(2)->userId(3)->create();
        Character::factory()->count(2)->userId(4)->create();

        foreach (Character::all() as $character) {
            Log::create([
            'action' => 'seed_create_character',
            'user_id' => $character->user_id,
            'character_id' => $character->id,
            'item_id' => null,
            'metadata' => [
                'name' => $character->name,
                'level' => $character->level,
                'source' => 'DatabaseSeeder',
            ]
            ]);
        }
    }
}
