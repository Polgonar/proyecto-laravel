<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Character;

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
    }
}
