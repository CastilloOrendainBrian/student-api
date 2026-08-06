<?php

declare(strict_types=1);

namespace App\Application\Subscription\Queries;

use App\Domain\Subscription\Contracts\SubscriptionRepositoryInterface;
use App\Models\Subscription;

final readonly class ShowSubscriptionUseCase
{
    public function __construct(
        private SubscriptionRepositoryInterface $subscriptions,
    ) {
    }

    public function execute(Subscription $subscription): Subscription
    {
        $found = $this->subscriptions->find($subscription->id);

        if ($found === null) {
            abort(404);
        }

        return $found;
    }
}
