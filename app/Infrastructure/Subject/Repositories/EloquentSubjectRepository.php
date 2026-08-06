<?php

declare(strict_types=1);

namespace App\Infrastructure\Subject\Repositories;

use App\Domain\Subject\Contracts\SubjectRepositoryInterface;
use App\Domain\Subject\DTOs\CreateSubjectDTO;
use App\Domain\Subject\DTOs\ListSubjectsDTO;
use App\Domain\Subject\DTOs\UpdateSubjectDTO;
use App\Models\Subject;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

final class EloquentSubjectRepository implements SubjectRepositoryInterface
{
    public function find(int $id): ?Subject
    {
        return Subject::find($id);
    }

    public function paginate(ListSubjectsDTO $dto): LengthAwarePaginator
    {
        return Subject::query()
            ->when($dto->name !== null, static fn ($query) => $query->where('name', 'ilike', "%{$dto->name}%"))
            ->orderByDesc('created_at')
            ->paginate($dto->perPage);
    }

    public function create(CreateSubjectDTO $dto): Subject
    {
        return Subject::create([
            'name' => $dto->name,
        ]);
    }

    public function update(Subject $subject, UpdateSubjectDTO $dto): Subject
    {
        $data = array_filter([
            'name' => $dto->name,
        ], static fn (mixed $value): bool => $value !== null);

        if ($data !== []) {
            $subject->update($data);
        }

        return $subject->fresh();
    }

    public function delete(Subject $subject): void
    {
        $subject->delete();
    }
}
