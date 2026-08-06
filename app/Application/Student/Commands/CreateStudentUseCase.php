<?php

declare(strict_types=1);

namespace App\Application\Student\Commands;

use App\Domain\Student\Contracts\StudentRepositoryInterface;
use App\Domain\Student\DTOs\CreateStudentDTO;
use App\Models\Student;

final readonly class CreateStudentUseCase
{
    public function __construct(
        private StudentRepositoryInterface $students,
    ) {
    }

    public function execute(CreateStudentDTO $dto): Student
    {
        return $this->students->create($dto);
    }
}
