<?php

declare(strict_types=1);

namespace App\Application\Subscription\Queries;

use App\Domain\Subscription\Contracts\SubscriptionRepositoryInterface;
use App\Domain\Subscription\DTOs\ListSubscriptionsDTO;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

final readonly class ListSubscriptionsUseCase
{
    public function __construct(
        private SubscriptionRepositoryInterface $subscriptions,
    ) {
    }

    public function execute(ListSubscriptionsDTO $dto): LengthAwarePaginator
    {
        return $this->subscriptions->paginate($dto);
    }
}
