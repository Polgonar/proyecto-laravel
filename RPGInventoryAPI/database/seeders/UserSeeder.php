<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::query()->delete();

        User::create([
            'name' => 'Jordi Ros',
            'email' => 'jorgex1412@gmail.com',
            'password' => Hash::make('12345'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Pol Gonzalez',
            'email' => 'polgonar@gmail.com',
            'password' => Hash::make('12345'),
            'role' => 'player',
        ]);

        User::create([
            'name' => 'Gerard Fornes',
            'email' => 'gerardforness@gmail.com',
            'password' => Hash::make('12345'),
            'role' => 'player',
        ]);

        User::create([
            'name' => 'Noel Rubio',
            'email' => 'rubiox333@gmail.com',
            'password' => Hash::make('12345'),
            'role' => 'player',
        ]);

        //User::factory()->count(6)->create();
    }
}
