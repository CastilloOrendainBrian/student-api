<?php

declare(strict_types=1);

namespace App\Application\Student\Queries;

use App\Models\Student;

final readonly class ShowStudentUseCase
{

    public function execute(Student $student): Student
    {
        return $student;
    }
}
