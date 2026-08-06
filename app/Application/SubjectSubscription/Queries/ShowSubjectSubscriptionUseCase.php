<?php

declare(strict_types=1);

namespace App\Application\SubjectSubscription\Queries;

use App\Models\SubjectSubscription;

final readonly class ShowSubjectSubscriptionUseCase
{
    public function execute(SubjectSubscription $subjectSubscription): SubjectSubscription
    {
        return $subjectSubscription;
    }
}
