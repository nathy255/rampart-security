<?php

namespace Database\Seeders;
use App\Models\TeamMember;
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
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        TeamMember::insert([
    [
        'name' => 'John Mwakalukwa',
        'role' => 'Managing Director',
        'photo' => 'https://via.placeholder.com/150'
    ],
    [
        'name' => 'Grace Mushi',
        'role' => 'Operations Manager',
        'photo' => 'https://via.placeholder.com/150'
    ],
    [
        'name' => 'Peter Mrema',
        'role' => 'Technical Supervisor',
        'photo' => 'https://via.placeholder.com/150'
    ]
        ]);
    }
}
