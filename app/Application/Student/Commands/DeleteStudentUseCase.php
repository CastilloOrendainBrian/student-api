<?php

declare(strict_types=1);

namespace App\Application\Student\Commands;

use App\Domain\Student\Contracts\StudentRepositoryInterface;
use App\Models\Student;

final readonly class DeleteStudentUseCase
{
    public function __construct(
        private StudentRepositoryInterface $students,
    ) {
    }

    public function execute(Student $student): void
    {
        $this->students->delete($student);
    }
}
