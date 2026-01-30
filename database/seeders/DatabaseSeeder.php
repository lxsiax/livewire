<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        DB::table('todos')->insert([
            [
                'title' => 'Primera tarea',
                'description' => 'Esta es la primera tarea.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Segunda tarea',
                'description' => 'Esta es la segunda tarea.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Tercera tarea',
                'description' => 'Esta es la tercera tarea.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Cuarta tarea',
                'description' => 'Esta es la cuarta tarea.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
