<?php

declare(strict_types=1);

namespace App\Application\Subscription\Commands;

use App\Domain\Subscription\Contracts\SubscriptionRepositoryInterface;
use App\Models\Subscription;

final readonly class DeleteSubscriptionUseCase
{
    public function __construct(
        private SubscriptionRepositoryInterface $subscriptions,
    ) {
    }

    public function execute(Subscription $subscription): void
    {
        $this->subscriptions->delete($subscription);
    }
}
