<?php

declare(strict_types=1);

namespace App\Infrastructure\Subscription\Repositories;

use App\Domain\Subscription\Contracts\SubscriptionRepositoryInterface;
use App\Domain\Subscription\DTOs\CreateSubscriptionDTO;
use App\Domain\Subscription\DTOs\ListSubscriptionsDTO;
use App\Domain\Subscription\DTOs\UpdateSubscriptionDTO;
use App\Models\Subscription;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

final class EloquentSubscriptionRepository implements SubscriptionRepositoryInterface
{
    public function find(int $id): ?Subscription
    {
        return Subscription::find($id);
    }

    public function paginate(ListSubscriptionsDTO $dto): LengthAwarePaginator
    {
        return Subscription::query()
            ->when($dto->grade !== null, static fn ($query) => $query->where('grade', 'ilike', "%{$dto->grade}%"))
            ->when(
                $dto->priceMin !== null && $dto->priceMax !== null,
                fn ($q) => $q->whereBetween('price', [$dto->priceMin, $dto->priceMax]),
            )
            ->when(
                $dto->priceMin !== null && $dto->priceMax === null,
                fn ($q) => $q->where('price', '>=', $dto->priceMin),
            )
            ->when(
                $dto->priceMax !== null && $dto->priceMin === null,
                fn ($q) => $q->where('price', '<=', $dto->priceMax),
            )
            ->orderByDesc('created_at')
            ->paginate($dto->perPage);
    }

    public function create(CreateSubscriptionDTO $dto): Subscription
    {
        return Subscription::create([
            'grade' => $dto->grade,
            'price' => $dto->price,
        ]);
    }

    public function update(Subscription $subscription, UpdateSubscriptionDTO $dto): Subscription
    {
        $data = array_filter([
            'grade' => $dto->grade,
            'price' => $dto->price,
        ], static fn (mixed $value): bool => $value !== null);

        if ($data !== []) {
            $subscription->update($data);
        }

        return $subscription->fresh();
    }

    public function delete(Subscription $subscription): void
    {
        $subscription->delete();
    }
}
