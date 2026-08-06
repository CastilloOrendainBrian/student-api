<?php

declare(strict_types=1);

namespace App\Application\SubjectSubscription\Commands;

use App\Domain\SubjectSubscription\Contracts\SubjectSubscriptionRepositoryInterface;
use App\Domain\SubjectSubscription\DTOs\CreateSubjectSubscriptionDTO;
use App\Models\SubjectSubscription;

final readonly class CreateSubjectSubscriptionUseCase
{
    public function __construct(
        private SubjectSubscriptionRepositoryInterface $subjectSubscriptions,
    ) {
    }

    public function execute(CreateSubjectSubscriptionDTO $dto): SubjectSubscription
    {
        return $this->subjectSubscriptions->create($dto);
    }
}
