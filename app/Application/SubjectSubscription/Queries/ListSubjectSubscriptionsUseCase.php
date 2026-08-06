<?php

declare(strict_types=1);

namespace App\Application\SubjectSubscription\Queries;

use App\Domain\SubjectSubscription\Contracts\SubjectSubscriptionRepositoryInterface;
use App\Domain\SubjectSubscription\DTOs\ListSubjectSubscriptionsDTO;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

final readonly class ListSubjectSubscriptionsUseCase
{
    public function __construct(
        private SubjectSubscriptionRepositoryInterface $subjectSubscriptions,
    ) {
    }

    public function execute(ListSubjectSubscriptionsDTO $dto): LengthAwarePaginator
    {
        return $this->subjectSubscriptions->paginate($dto);
    }
}
