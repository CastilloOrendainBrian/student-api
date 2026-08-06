<?php

declare(strict_types=1);

namespace App\Application\Student\Queries;

use App\Domain\Student\Contracts\StudentRepositoryInterface;
use App\Domain\Student\DTOs\ListStudentsDTO;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

final readonly class ListStudentsUseCase
{
    public function __construct(
        private StudentRepositoryInterface $students,
    ) {
    }

    public function execute(ListStudentsDTO $dto): LengthAwarePaginator
    {
        return $this->students->paginate($dto);
    }
}
