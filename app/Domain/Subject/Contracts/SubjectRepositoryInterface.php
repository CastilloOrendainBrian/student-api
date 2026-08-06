<?php

declare(strict_types=1);

namespace App\Domain\Subject\Contracts;

use App\Domain\Subject\DTOs\CreateSubjectDTO;
use App\Domain\Subject\DTOs\ListSubjectsDTO;
use App\Domain\Subject\DTOs\UpdateSubjectDTO;
use App\Models\Subject;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface SubjectRepositoryInterface
{
    public function find(int $id): ?Subject;

    public function paginate(ListSubjectsDTO $dto): LengthAwarePaginator;

    public function create(CreateSubjectDTO $dto): Subject;

    public function update(Subject $subject, UpdateSubjectDTO $dto): Subject;

    public function delete(Subject $subject): void;
}
