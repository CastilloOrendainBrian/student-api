<?php

declare(strict_types=1);

namespace App\Application\StudentSubscription\Commands;

use App\Domain\StudentSubscription\Contracts\StudentSubscriptionRepositoryInterface;
use App\Domain\StudentSubscription\DTOs\UpdateStudentSubscriptionDTO;
use App\Models\StudentSubscription;

final readonly class UpdateStudentSubscriptionUseCase
{
    public function __construct(
        private StudentSubscriptionRepositoryInterface $studentSubscriptions,
    ) {
    }

    public function execute(StudentSubscription $studentSubscription, UpdateStudentSubscriptionDTO $dto): StudentSubscription
    {
        return $this->studentSubscriptions->update($studentSubscription, $dto);
    }
}
