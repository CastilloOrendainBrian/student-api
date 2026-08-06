<?php

declare(strict_types=1);

namespace App\Providers;

use App\Domain\Student\Contracts\StudentRepositoryInterface;
use App\Domain\StudentSubscription\Contracts\StudentSubscriptionRepositoryInterface;
use App\Domain\Subject\Contracts\SubjectRepositoryInterface;
use App\Domain\SubjectSubscription\Contracts\SubjectSubscriptionRepositoryInterface;
use App\Domain\Subscription\Contracts\SubscriptionRepositoryInterface;
use App\Infrastructure\Student\Repositories\EloquentStudentRepository;
use App\Infrastructure\StudentSubscription\Repositories\EloquentStudentSubscriptionRepository;
use App\Infrastructure\Subject\Repositories\EloquentSubjectRepository;
use App\Infrastructure\SubjectSubscription\Repositories\EloquentSubjectSubscriptionRepository;
use App\Infrastructure\Subscription\Repositories\EloquentSubscriptionRepository;
use Illuminate\Support\ServiceProvider;

final class RepositoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(StudentRepositoryInterface::class, EloquentStudentRepository::class);
        $this->app->bind(StudentSubscriptionRepositoryInterface::class, EloquentStudentSubscriptionRepository::class);
        $this->app->bind(SubjectRepositoryInterface::class, EloquentSubjectRepository::class);
        $this->app->bind(SubjectSubscriptionRepositoryInterface::class, EloquentSubjectSubscriptionRepository::class);
        $this->app->bind(SubscriptionRepositoryInterface::class, EloquentSubscriptionRepository::class);
    }
}
