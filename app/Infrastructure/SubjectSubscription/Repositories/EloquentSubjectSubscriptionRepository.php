<?php

declare(strict_types=1);

namespace App\Infrastructure\SubjectSubscription\Repositories;

use App\Domain\SubjectSubscription\Contracts\SubjectSubscriptionRepositoryInterface;
use App\Domain\SubjectSubscription\DTOs\CreateSubjectSubscriptionDTO;
use App\Domain\SubjectSubscription\DTOs\ListSubjectSubscriptionsDTO;
use App\Domain\SubjectSubscription\DTOs\UpdateSubjectSubscriptionDTO;
use App\Models\SubjectSubscription;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

final class EloquentSubjectSubscriptionRepository implements SubjectSubscriptionRepositoryInterface
{
    public function find(int $id): ?SubjectSubscription
    {
        return SubjectSubscription::find($id);
    }

    public function paginate(ListSubjectSubscriptionsDTO $dto): LengthAwarePaginator
    {
        return SubjectSubscription::query()
            ->when($dto->subjectId !== null, static fn ($query) => $query->where('subject_id', $dto->subjectId))
            ->when($dto->subscriptionId !== null, static fn ($query) => $query->where('subscription_id', $dto->subscriptionId))
            ->orderByDesc('created_at')
            ->paginate($dto->perPage);
    }

    public function create(CreateSubjectSubscriptionDTO $dto): SubjectSubscription
    {
        return SubjectSubscription::create([
            'subject_id' => $dto->subjectId,
            'subscription_id' => $dto->subscriptionId,
        ]);
    }

    public function update(SubjectSubscription $subjectSubscription, UpdateSubjectSubscriptionDTO $dto): SubjectSubscription
    {
        $data = array_filter([
            'subject_id' => $dto->subjectId,
            'subscription_id' => $dto->subscriptionId,
        ], static fn (mixed $value): bool => $value !== null);

        if ($data !== []) {
            $subjectSubscription->update($data);
        }

        return $subjectSubscription->fresh();
    }

    public function delete(SubjectSubscription $subjectSubscription): void
    {
        $subjectSubscription->delete();
    }
}
