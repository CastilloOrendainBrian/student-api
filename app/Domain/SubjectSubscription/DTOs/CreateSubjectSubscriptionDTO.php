<?php

declare(strict_types=1);

namespace App\Domain\SubjectSubscription\DTOs;

final readonly class CreateSubjectSubscriptionDTO
{
    public function __construct(
        public int $subjectId,
        public int $subscriptionId,
    ) {
    }
}
