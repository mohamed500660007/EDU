<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            StagesGradesSubjectsSeeder::class,
        ]);

        // User::factory(10)->create(); // You can uncomment this if you want to seed more users

        // User::factory()->create([ // This creates a single test user, keep it if needed
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
    }
}
