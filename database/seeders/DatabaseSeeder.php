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
    \App\Models\Service::insert([
        ['name' => 'General Consultation', 'description' => 'Full doctor check-up & health screening', 'duration_minutes' => 30, 'price' => 65.00, 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Dental Scaling & Polishing', 'description' => 'Routine ultrasonic cleaning & oral exam', 'duration_minutes' => 45, 'price' => 140.00, 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Physiotherapy Session', 'description' => 'Targeted sports & posture recovery therapy', 'duration_minutes' => 60, 'price' => 120.00, 'created_at' => now(), 'updated_at' => now()],
    ]);
}
}
