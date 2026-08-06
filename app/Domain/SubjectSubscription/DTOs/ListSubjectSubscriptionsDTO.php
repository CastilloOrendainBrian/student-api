<?php

declare(strict_types=1);

namespace App\Domain\SubjectSubscription\DTOs;

final readonly class ListSubjectSubscriptionsDTO
{
    public function __construct(
        public int $perPage = 25,
        public ?int $subjectId = null,
        public ?int $subscriptionId = null,
    ) {
    }
}
