<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Application\SubjectSubscription\Commands\CreateSubjectSubscriptionUseCase;
use App\Application\SubjectSubscription\Commands\DeleteSubjectSubscriptionUseCase;
use App\Application\SubjectSubscription\Commands\UpdateSubjectSubscriptionUseCase;
use App\Application\SubjectSubscription\Queries\ListSubjectSubscriptionsUseCase;
use App\Application\SubjectSubscription\Queries\ShowSubjectSubscriptionUseCase;
use App\Http\Requests\SubjectSubscriptions\ListSubjectSubscriptionsRequest;
use App\Http\Requests\SubjectSubscriptions\StoreSubjectSubscriptionRequest;
use App\Http\Requests\SubjectSubscriptions\UpdateSubjectSubscriptionRequest;
use App\Http\Resources\SubjectSubscriptions\SubjectSubscriptionResource;
use App\Models\SubjectSubscription;
use Illuminate\Http\JsonResponse;

final class SubjectSubscriptionController extends Controller
{
    public function index(ListSubjectSubscriptionsRequest $request, ListSubjectSubscriptionsUseCase $useCase): JsonResponse
    {
        $subjectSubscriptions = $useCase->execute($request->toDto());

        return $this->jsonResponse([
            'success' => true,
            'data' => SubjectSubscriptionResource::collection($subjectSubscriptions->items())->resolve(),
            'error' => null,
            'meta' => [
                'page' => $subjectSubscriptions->currentPage(),
                'per_page' => $subjectSubscriptions->perPage(),
                'total' => $subjectSubscriptions->total(),
                'last_page' => $subjectSubscriptions->lastPage(),
            ],
        ]);
    }

    public function store(StoreSubjectSubscriptionRequest $request, CreateSubjectSubscriptionUseCase $useCase): JsonResponse
    {
        $subjectSubscription = $useCase->execute($request->toDto());

        return $this->jsonResponse([
            'success' => true,
            'data' => SubjectSubscriptionResource::make($subjectSubscription)->resolve(),
            'error' => null,
            'meta' => null,
        ], 201);
    }

    public function show(SubjectSubscription $subjectSubscription, ShowSubjectSubscriptionUseCase $useCase): JsonResponse
    {
        $subjectSubscription = $useCase->execute($subjectSubscription);

        return $this->jsonResponse([
            'success' => true,
            'data' => SubjectSubscriptionResource::make($subjectSubscription)->resolve(),
            'error' => null,
            'meta' => null,
        ]);
    }

    public function update(SubjectSubscription $subjectSubscription, UpdateSubjectSubscriptionRequest $request, UpdateSubjectSubscriptionUseCase $useCase): JsonResponse
    {
        $subjectSubscription = $useCase->execute($subjectSubscription, $request->toDto());

        return $this->jsonResponse([
            'success' => true,
            'data' => SubjectSubscriptionResource::make($subjectSubscription)->resolve(),
            'error' => null,
            'meta' => null,
        ]);
    }

    public function destroy(SubjectSubscription $subjectSubscription, DeleteSubjectSubscriptionUseCase $useCase): JsonResponse
    {
        $useCase->execute($subjectSubscription);

        return $this->jsonResponse([
            'success' => true,
            'data' => null,
            'error' => null,
            'meta' => null,
        ], 204);
    }
}
