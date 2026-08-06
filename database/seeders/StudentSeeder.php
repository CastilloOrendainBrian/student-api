<?php

namespace Database\Seeders;

use App\Models\Student;
use Illuminate\Database\Seeder;

final class StudentSeeder extends Seeder
{
    public function run(): void
    {
        Student::factory()->count(100)->create();
    }
}
