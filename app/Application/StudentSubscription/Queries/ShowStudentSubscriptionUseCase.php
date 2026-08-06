<?php

declare(strict_types=1);

namespace App\Application\StudentSubscription\Queries;

use App\Models\StudentSubscription;

final readonly class ShowStudentSubscriptionUseCase
{
    public function execute(StudentSubscription $studentSubscription): StudentSubscription
    {
        return $studentSubscription;
    }
}
