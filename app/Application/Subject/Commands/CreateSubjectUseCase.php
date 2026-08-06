<?php

declare(strict_types=1);

namespace App\Application\Subject\Commands;

use App\Domain\Subject\Contracts\SubjectRepositoryInterface;
use App\Domain\Subject\DTOs\CreateSubjectDTO;
use App\Models\Subject;

final readonly class CreateSubjectUseCase
{
    public function __construct(
        private SubjectRepositoryInterface $subjects,
    ) {
    }

    public function execute(CreateSubjectDTO $dto): Subject
    {
        return $this->subjects->create($dto);
    }
}
