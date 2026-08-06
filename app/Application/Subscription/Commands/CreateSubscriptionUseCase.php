<?php

declare(strict_types=1);

namespace App\Application\Subscription\Commands;

use App\Domain\Subscription\Contracts\SubscriptionRepositoryInterface;
use App\Domain\Subscription\DTOs\CreateSubscriptionDTO;
use App\Models\Subscription;

final readonly class CreateSubscriptionUseCase
{
    public function __construct(
        private SubscriptionRepositoryInterface $subscriptions,
    ) {
    }

    public function execute(CreateSubscriptionDTO $dto): Subscription
    {
        return $this->subscriptions->create($dto);
    }
}
