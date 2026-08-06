<?php

declare(strict_types=1);

namespace App\Domain\Subscription\DTOs;

final readonly class CreateSubscriptionDTO
{
    public function __construct(
        public string $grade,
        public float $price,
    ) {
    }
}
