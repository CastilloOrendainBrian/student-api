<?php

declare(strict_types=1);

namespace App\Application\SubjectSubscription\Commands;

use App\Domain\SubjectSubscription\Contracts\SubjectSubscriptionRepositoryInterface;
use App\Domain\SubjectSubscription\DTOs\UpdateSubjectSubscriptionDTO;
use App\Models\SubjectSubscription;

final readonly class UpdateSubjectSubscriptionUseCase
{
    public function __construct(
        private SubjectSubscriptionRepositoryInterface $subjectSubscriptions,
    ) {
    }

    public function execute(SubjectSubscription $subjectSubscription, UpdateSubjectSubscriptionDTO $dto): SubjectSubscription
    {
        return $this->subjectSubscriptions->update($subjectSubscription, $dto);
    }
}
