<?php

declare(strict_types=1);

namespace App\Domain\Student\Contracts;

use App\Domain\Student\DTOs\CreateStudentDTO;
use App\Domain\Student\DTOs\ListStudentsDTO;
use App\Domain\Student\DTOs\UpdateStudentDTO;
use App\Models\Student;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface StudentRepositoryInterface
{
    public function find(int $id): ?Student;

    public function paginate(ListStudentsDTO $dto): LengthAwarePaginator;

    public function create(CreateStudentDTO $dto): Student;

    public function update(Student $student, UpdateStudentDTO $dto): Student;

    public function delete(Student $student): void;

    public function getSubjects(Student $student): Collection;
}
