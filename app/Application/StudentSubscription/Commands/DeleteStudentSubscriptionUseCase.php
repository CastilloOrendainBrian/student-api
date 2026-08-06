<?php

declare(strict_types=1);

namespace App\Application\StudentSubscription\Commands;

use App\Domain\StudentSubscription\Contracts\StudentSubscriptionRepositoryInterface;
use App\Models\StudentSubscription;

final readonly class DeleteStudentSubscriptionUseCase
{
    public function __construct(
        private StudentSubscriptionRepositoryInterface $studentSubscriptions,
    ) {
    }

    public function execute(StudentSubscription $studentSubscription): void
    {
        $this->studentSubscriptions->delete($studentSubscription);
    }
}
