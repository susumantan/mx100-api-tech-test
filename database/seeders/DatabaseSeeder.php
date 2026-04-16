<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Work;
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
        User::factory()->create([
            'name' => 'Employer 1',
            'email' => 'employer1@example.com',
            'role' => User::ROLE_EMPLOYER,
        ]);
        User::factory()->create([
            'name' => 'Employer 2',
            'email' => 'employer2@example.com',
            'role' => User::ROLE_EMPLOYER,
        ]);
        User::factory()->create([
            'name' => 'Freelancer 1',
            'email' => 'freelancer1@example.com',
            'role' => User::ROLE_FREELANCER,
        ]);
        User::factory()->create([
            'name' => 'Freelancer 2',
            'email' => 'freelancer2@example.com',
            'role' => User::ROLE_FREELANCER,
        ]);

        Work::factory()->create([
            'user_id' => 1,
            'status' => Work::STATUS_DRAFT,
        ]);
        Work::factory()->create([
            'user_id' => 1,
            'status' => Work::STATUS_PUBLISHED,
        ]);
        Work::factory()->create([
            'user_id' => 2,
            'status' => Work::STATUS_DRAFT,
        ]);
        Work::factory()->create([
            'user_id' => 2,
            'status' => Work::STATUS_PUBLISHED,
        ]);
    }
}
