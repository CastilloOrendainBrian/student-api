<?php

declare(strict_types=1);

namespace App\Application\StudentSubscription\Queries;

use App\Domain\StudentSubscription\Contracts\StudentSubscriptionRepositoryInterface;
use App\Domain\StudentSubscription\DTOs\ListStudentSubscriptionsDTO;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

final readonly class ListStudentSubscriptionsUseCase
{
    public function __construct(
        private StudentSubscriptionRepositoryInterface $studentSubscriptions,
    ) {
    }

    public function execute(ListStudentSubscriptionsDTO $dto): LengthAwarePaginator
    {
        return $this->studentSubscriptions->paginate($dto);
    }
}
