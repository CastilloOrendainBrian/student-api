<?php

declare(strict_types=1);

namespace App\Application\Subject\Queries;

use App\Domain\Subject\Contracts\SubjectRepositoryInterface;
use App\Domain\Subject\DTOs\ListSubjectsDTO;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

final readonly class ListSubjectsUseCase
{
    public function __construct(
        private SubjectRepositoryInterface $subjects,
    ) {
    }

    public function execute(ListSubjectsDTO $dto): LengthAwarePaginator
    {
        return $this->subjects->paginate($dto);
    }
}
