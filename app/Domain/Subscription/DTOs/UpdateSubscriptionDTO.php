<?php

declare(strict_types=1);

namespace App\Domain\Subscription\DTOs;

final readonly class UpdateSubscriptionDTO
{
    public function __construct(
        public ?string $grade = null,
        public ?float $price = null,
    ) {
    }
}
