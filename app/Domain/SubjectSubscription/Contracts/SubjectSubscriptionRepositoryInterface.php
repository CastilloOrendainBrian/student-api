<?php

declare(strict_types=1);

namespace App\Domain\SubjectSubscription\Contracts;

use App\Domain\SubjectSubscription\DTOs\CreateSubjectSubscriptionDTO;
use App\Domain\SubjectSubscription\DTOs\ListSubjectSubscriptionsDTO;
use App\Domain\SubjectSubscription\DTOs\UpdateSubjectSubscriptionDTO;
use App\Models\SubjectSubscription;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface SubjectSubscriptionRepositoryInterface
{
    public function find(int $id): ?SubjectSubscription;

    public function paginate(ListSubjectSubscriptionsDTO $dto): LengthAwarePaginator;

    public function create(CreateSubjectSubscriptionDTO $dto): SubjectSubscription;

    public function update(SubjectSubscription $subjectSubscription, UpdateSubjectSubscriptionDTO $dto): SubjectSubscription;

    public function delete(SubjectSubscription $subjectSubscription): void;
}
