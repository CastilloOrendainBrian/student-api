<?php

declare(strict_types=1);

namespace App\Domain\StudentSubscription\DTOs;

final readonly class ListStudentSubscriptionsDTO
{
    public function __construct(
        public int $perPage = 25,
        public ?int $studentId = null,
        public ?int $subscriptionId = null,
    ) {
    }
}
