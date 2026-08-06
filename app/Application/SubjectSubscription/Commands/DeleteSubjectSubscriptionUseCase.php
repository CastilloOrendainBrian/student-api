<?php

declare(strict_types=1);

namespace App\Application\SubjectSubscription\Commands;

use App\Domain\SubjectSubscription\Contracts\SubjectSubscriptionRepositoryInterface;
use App\Models\SubjectSubscription;

final readonly class DeleteSubjectSubscriptionUseCase
{
    public function __construct(
        private SubjectSubscriptionRepositoryInterface $subjectSubscriptions,
    ) {
    }

    public function execute(SubjectSubscription $subjectSubscription): void
    {
        $this->subjectSubscriptions->delete($subjectSubscription);
    }
}
