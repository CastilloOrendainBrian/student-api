<?php

declare(strict_types=1);

namespace App\Application\Subject\Commands;

use App\Domain\Subject\Contracts\SubjectRepositoryInterface;
use App\Domain\Subject\DTOs\UpdateSubjectDTO;
use App\Models\Subject;

final readonly class UpdateSubjectUseCase
{
    public function __construct(
        private SubjectRepositoryInterface $subjects,
    ) {
    }

    public function execute(Subject $subject, UpdateSubjectDTO $dto): Subject
    {
        return $this->subjects->update($subject, $dto);
    }
}
