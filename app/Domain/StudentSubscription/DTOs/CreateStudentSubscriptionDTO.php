<?php

declare(strict_types=1);

namespace App\Domain\StudentSubscription\DTOs;

final readonly class CreateStudentSubscriptionDTO
{
    public function __construct(
        public int $studentId,
        public int $subscriptionId,
    ) {
    }
}
