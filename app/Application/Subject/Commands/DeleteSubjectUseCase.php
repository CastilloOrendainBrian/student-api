<?php

declare(strict_types=1);

namespace App\Application\Subject\Commands;

use App\Domain\Subject\Contracts\SubjectRepositoryInterface;
use App\Models\Subject;

final readonly class DeleteSubjectUseCase
{
    public function __construct(
        private SubjectRepositoryInterface $subjects,
    ) {
    }

    public function execute(Subject $subject): void
    {
        $this->subjects->delete($subject);
    }
}
