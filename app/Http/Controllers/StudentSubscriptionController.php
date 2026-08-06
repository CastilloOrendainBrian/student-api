<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Application\StudentSubscription\Commands\CreateStudentSubscriptionUseCase;
use App\Application\StudentSubscription\Commands\DeleteStudentSubscriptionUseCase;
use App\Application\StudentSubscription\Commands\UpdateStudentSubscriptionUseCase;
use App\Application\StudentSubscription\Queries\ListStudentSubscriptionsUseCase;
use App\Application\StudentSubscription\Queries\ShowStudentSubscriptionUseCase;
use App\Http\Requests\StudentSubscriptions\ListStudentSubscriptionsRequest;
use App\Http\Requests\StudentSubscriptions\StoreStudentSubscriptionRequest;
use App\Http\Requests\StudentSubscriptions\UpdateStudentSubscriptionRequest;
use App\Http\Resources\StudentSubscriptions\StudentSubscriptionResource;
use App\Models\StudentSubscription;
use Illuminate\Http\JsonResponse;

final class StudentSubscriptionController extends Controller
{
    public function index(ListStudentSubscriptionsRequest $request, ListStudentSubscriptionsUseCase $useCase): JsonResponse
    {
        $studentSubscriptions = $useCase->execute($request->toDto());

        return $this->jsonResponse([
            'success' => true,
            'data' => StudentSubscriptionResource::collection($studentSubscriptions->items())->resolve(),
            'error' => null,
            'meta' => [
                'page' => $studentSubscriptions->currentPage(),
                'per_page' => $studentSubscriptions->perPage(),
                'total' => $studentSubscriptions->total(),
                'last_page' => $studentSubscriptions->lastPage(),
            ],
        ]);
    }

    public function store(StoreStudentSubscriptionRequest $request, CreateStudentSubscriptionUseCase $useCase): JsonResponse
    {
        $studentSubscription = $useCase->execute($request->toDto());

        return $this->jsonResponse([
            'success' => true,
            'data' => StudentSubscriptionResource::make($studentSubscription)->resolve(),
            'error' => null,
            'meta' => null,
        ], 201);
    }

    public function show(StudentSubscription $studentSubscription, ShowStudentSubscriptionUseCase $useCase): JsonResponse
    {
        $studentSubscription = $useCase->execute($studentSubscription);

        return $this->jsonResponse([
            'success' => true,
            'data' => StudentSubscriptionResource::make($studentSubscription)->resolve(),
            'error' => null,
            'meta' => null,
        ]);
    }

    public function update(StudentSubscription $studentSubscription, UpdateStudentSubscriptionRequest $request, UpdateStudentSubscriptionUseCase $useCase): JsonResponse
    {
        $studentSubscription = $useCase->execute($studentSubscription, $request->toDto());

        return $this->jsonResponse([
            'success' => true,
            'data' => StudentSubscriptionResource::make($studentSubscription)->resolve(),
            'error' => null,
            'meta' => null,
        ]);
    }

    public function destroy(StudentSubscription $studentSubscription, DeleteStudentSubscriptionUseCase $useCase): JsonResponse
    {
        $useCase->execute($studentSubscription);

        return $this->jsonResponse([
            'success' => true,
            'data' => null,
            'error' => null,
            'meta' => null,
        ], 204);
    }
}
