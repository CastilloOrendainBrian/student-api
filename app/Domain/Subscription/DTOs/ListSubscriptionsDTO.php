<?php

declare(strict_types=1);

namespace App\Domain\Subscription\DTOs;

final readonly class ListSubscriptionsDTO
{
    public function __construct(
        public int $perPage = 25,
        public ?string $grade = null,
        public ?float $priceMin = null,
        public ?float $priceMax = null,
    ) {
    }
}
