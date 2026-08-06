<?php

declare(strict_types=1);

namespace App\Domain\StudentSubscription\Contracts;

use App\Domain\StudentSubscription\DTOs\CreateStudentSubscriptionDTO;
use App\Domain\StudentSubscription\DTOs\ListStudentSubscriptionsDTO;
use App\Domain\StudentSubscription\DTOs\UpdateStudentSubscriptionDTO;
use App\Models\StudentSubscription;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface StudentSubscriptionRepositoryInterface
{
    public function find(int $id): ?StudentSubscription;

    public function paginate(ListStudentSubscriptionsDTO $dto): LengthAwarePaginator;

    public function create(CreateStudentSubscriptionDTO $dto): StudentSubscription;

    public function update(StudentSubscription $studentSubscription, UpdateStudentSubscriptionDTO $dto): StudentSubscription;

    public function delete(StudentSubscription $studentSubscription): void;
}
