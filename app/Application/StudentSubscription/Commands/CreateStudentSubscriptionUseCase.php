<?php

declare(strict_types=1);

namespace App\Application\StudentSubscription\Commands;

use App\Domain\StudentSubscription\Contracts\StudentSubscriptionRepositoryInterface;
use App\Domain\StudentSubscription\DTOs\CreateStudentSubscriptionDTO;
use App\Models\StudentSubscription;

final readonly class CreateStudentSubscriptionUseCase
{
    public function __construct(
        private StudentSubscriptionRepositoryInterface $studentSubscriptions,
    ) {
    }

    public function execute(CreateStudentSubscriptionDTO $dto): StudentSubscription
    {
        return $this->studentSubscriptions->create($dto);
    }
}
