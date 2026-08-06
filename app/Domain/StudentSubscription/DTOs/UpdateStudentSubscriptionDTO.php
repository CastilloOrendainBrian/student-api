<?php

declare(strict_types=1);

namespace App\Domain\StudentSubscription\DTOs;

final readonly class UpdateStudentSubscriptionDTO
{
    public function __construct(
        public ?int $studentId = null,
        public ?int $subscriptionId = null,
    ) {
    }
}
