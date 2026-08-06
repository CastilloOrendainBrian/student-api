<?php

declare(strict_types=1);

namespace App\Infrastructure\Student\Repositories;

use App\Domain\Student\Contracts\StudentRepositoryInterface;
use App\Domain\Student\DTOs\CreateStudentDTO;
use App\Domain\Student\DTOs\ListStudentsDTO;
use App\Domain\Student\DTOs\UpdateStudentDTO;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

final class EloquentStudentRepository implements StudentRepositoryInterface
{
    public function find(int $id): ?Student
    {
        return Student::find($id);
    }

    public function paginate(ListStudentsDTO $dto): LengthAwarePaginator
    {
        return Student::query()
            ->when($dto->name !== null, static fn($query) => $query->where('name', 'ilike', "%{$dto->name}%"))
            ->when($dto->lastName !== null, static fn($query) => $query->where('last_name', 'ilike', "%{$dto->lastName}%"))
            ->orderByDesc('created_at')
            ->paginate($dto->perPage);
    }

    public function create(CreateStudentDTO $dto): Student
    {
        return Student::create([
            'name' => $dto->name,
            'last_name' => $dto->lastName,
        ]);
    }

    public function update(Student $student, UpdateStudentDTO $dto): Student
    {
        $data = array_filter([
            'name' => $dto->name,
            'last_name' => $dto->lastName,
        ], static fn(mixed $value): bool => $value !== null);

        if ($data !== []) {
            $student->update($data);
        }

        return $student->fresh();
    }

    public function delete(Student $student): void
    {
        $student->delete();
    }

    public function getSubjects(Student $student): Collection
    {
        return Subject::query()
            ->whereHas('subscriptions.studentSubscriptions', fn($query) => $query->where('student_id', $student->id))
            ->distinct()
            ->get();
    }
}
