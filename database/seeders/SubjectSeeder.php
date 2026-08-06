<?php

namespace Database\Seeders;

use App\Models\Subject;
use Illuminate\Database\Seeder;

final class SubjectSeeder extends Seeder
{
    public function run(): void
    {
        $subjects = [
            'Matemáticas',
            'Español',
            'Historia',
            'Geografía',
            'Ciencias Naturales',
            'Física',
            'Química',
            'Biología',
            'Inglés',
            'Educación Física',
            'Artes',
            'Música',
            'Computación',
            'Formación Cívica y Ética',
        ];

        foreach ($subjects as $subject) {
            Subject::firstOrCreate(['name' => $subject]);
        }
    }
}
