<?php

declare(strict_types=1);

namespace App\Application\Subject\Queries;

use App\Domain\Subject\Contracts\SubjectRepositoryInterface;
use App\Models\Subject;

final readonly class ShowSubjectUseCase
{
    public function __construct(
        private SubjectRepositoryInterface $subjects,
    ) {
    }

    public function execute(Subject $subject): Subject
    {
        $found = $this->subjects->find($subject->id);

        if ($found === null) {
            abort(404);
        }

        return $found;
    }
}
