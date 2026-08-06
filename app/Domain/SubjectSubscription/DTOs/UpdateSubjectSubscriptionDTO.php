<?php

declare(strict_types=1);

namespace App\Domain\SubjectSubscription\DTOs;

final readonly class UpdateSubjectSubscriptionDTO
{
    public function __construct(
        public ?int $subjectId = null,
        public ?int $subscriptionId = null,
    ) {
    }
}
