<?php

declare(strict_types=1);

namespace App\Application\Student\Queries;

use App\Domain\Student\Contracts\StudentRepositoryInterface;
use App\Models\Student;
use Illuminate\Support\Collection;

final readonly class GetStudentSubjectsUseCase
{
    public function __construct(
        private StudentRepositoryInterface $students,
    ) {
    }

    public function execute(Student $student): Collection
    {
        return $this->students->getSubjects($student);
    }
}
