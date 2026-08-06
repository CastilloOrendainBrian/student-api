<?php

declare(strict_types=1);

namespace App\Application\Student\Commands;

use App\Domain\Student\Contracts\StudentRepositoryInterface;
use App\Domain\Student\DTOs\UpdateStudentDTO;
use App\Models\Student;

final readonly class UpdateStudentUseCase
{
    public function __construct(
        private StudentRepositoryInterface $students,
    ) {
    }

    public function execute(Student $student, UpdateStudentDTO $dto): Student
    {
        return $this->students->update($student, $dto);
    }
}
