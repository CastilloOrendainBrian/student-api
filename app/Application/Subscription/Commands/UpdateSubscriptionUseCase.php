<?php

declare(strict_types=1);

namespace App\Application\Subscription\Commands;

use App\Domain\Subscription\Contracts\SubscriptionRepositoryInterface;
use App\Domain\Subscription\DTOs\UpdateSubscriptionDTO;
use App\Models\Subscription;

final readonly class UpdateSubscriptionUseCase
{
    public function __construct(
        private SubscriptionRepositoryInterface $subscriptions,
    ) {
    }

    public function execute(Subscription $subscription, UpdateSubscriptionDTO $dto): Subscription
    {
        return $this->subscriptions->update($subscription, $dto);
    }
}
