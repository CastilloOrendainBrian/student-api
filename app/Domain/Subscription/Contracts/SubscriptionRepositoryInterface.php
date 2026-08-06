<?php

declare(strict_types=1);

namespace App\Domain\Subscription\Contracts;

use App\Domain\Subscription\DTOs\CreateSubscriptionDTO;
use App\Domain\Subscription\DTOs\ListSubscriptionsDTO;
use App\Domain\Subscription\DTOs\UpdateSubscriptionDTO;
use App\Models\Subscription;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface SubscriptionRepositoryInterface
{
    public function find(int $id): ?Subscription;

    public function paginate(ListSubscriptionsDTO $dto): LengthAwarePaginator;

    public function create(CreateSubscriptionDTO $dto): Subscription;

    public function update(Subscription $subscription, UpdateSubscriptionDTO $dto): Subscription;

    public function delete(Subscription $subscription): void;
}
