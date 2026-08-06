<?php

declare(strict_types=1);

namespace App\Infrastructure\StudentSubscription\Repositories;

use App\Domain\StudentSubscription\Contracts\StudentSubscriptionRepositoryInterface;
use App\Domain\StudentSubscription\DTOs\CreateStudentSubscriptionDTO;
use App\Domain\StudentSubscription\DTOs\ListStudentSubscriptionsDTO;
use App\Domain\StudentSubscription\DTOs\UpdateStudentSubscriptionDTO;
use App\Models\StudentSubscription;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

final class EloquentStudentSubscriptionRepository implements StudentSubscriptionRepositoryInterface
{
    public function find(int $id): ?StudentSubscription
    {
        return StudentSubscription::find($id);
    }

    public function paginate(ListStudentSubscriptionsDTO $dto): LengthAwarePaginator
    {
        return StudentSubscription::query()
            ->when($dto->studentId !== null, static fn ($query) => $query->where('student_id', $dto->studentId))
            ->when($dto->subscriptionId !== null, static fn ($query) => $query->where('subscription_id', $dto->subscriptionId))
            ->orderByDesc('created_at')
            ->paginate($dto->perPage);
    }

    public function create(CreateStudentSubscriptionDTO $dto): StudentSubscription
    {
        return StudentSubscription::create([
            'student_id' => $dto->studentId,
            'subscription_id' => $dto->subscriptionId,
        ]);
    }

    public function update(StudentSubscription $studentSubscription, UpdateStudentSubscriptionDTO $dto): StudentSubscription
    {
        $data = array_filter([
            'student_id' => $dto->studentId,
            'subscription_id' => $dto->subscriptionId,
        ], static fn (mixed $value): bool => $value !== null);

        if ($data !== []) {
            $studentSubscription->update($data);
        }

        return $studentSubscription->fresh();
    }

    public function delete(StudentSubscription $studentSubscription): void
    {
        $studentSubscription->delete();
    }
}
