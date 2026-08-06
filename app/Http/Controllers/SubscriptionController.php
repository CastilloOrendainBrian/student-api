<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Application\Subscription\Commands\CreateSubscriptionUseCase;
use App\Application\Subscription\Commands\DeleteSubscriptionUseCase;
use App\Application\Subscription\Commands\UpdateSubscriptionUseCase;
use App\Application\Subscription\Queries\ListSubscriptionsUseCase;
use App\Application\Subscription\Queries\ShowSubscriptionUseCase;
use App\Http\Requests\Subscriptions\ListSubscriptionsRequest;
use App\Http\Requests\Subscriptions\StoreSubscriptionRequest;
use App\Http\Requests\Subscriptions\UpdateSubscriptionRequest;
use App\Http\Resources\Subscriptions\SubscriptionResource;
use App\Models\Subscription;
use Illuminate\Http\JsonResponse;

final class SubscriptionController extends Controller
{
    public function index(ListSubscriptionsRequest $request, ListSubscriptionsUseCase $useCase): JsonResponse
    {
        $subscriptions = $useCase->execute($request->toDto());

        return $this->jsonResponse([
            'success' => true,
            'data' => SubscriptionResource::collection($subscriptions->items())->resolve(),
            'error' => null,
            'meta' => [
                'page' => $subscriptions->currentPage(),
                'per_page' => $subscriptions->perPage(),
                'total' => $subscriptions->total(),
                'last_page' => $subscriptions->lastPage(),
            ],
        ]);
    }

    public function store(StoreSubscriptionRequest $request, CreateSubscriptionUseCase $useCase): JsonResponse
    {
        $subscription = $useCase->execute($request->toDto());

        return $this->jsonResponse([
            'success' => true,
            'data' => SubscriptionResource::make($subscription)->resolve(),
            'error' => null,
            'meta' => null,
        ], 201);
    }

    public function show(Subscription $subscription, ShowSubscriptionUseCase $useCase): JsonResponse
    {
        $subscription = $useCase->execute($subscription);

        return $this->jsonResponse([
            'success' => true,
            'data' => SubscriptionResource::make($subscription)->resolve(),
            'error' => null,
            'meta' => null,
        ]);
    }

    public function update(Subscription $subscription, UpdateSubscriptionRequest $request, UpdateSubscriptionUseCase $useCase): JsonResponse
    {
        $subscription = $useCase->execute($subscription, $request->toDto());

        return $this->jsonResponse([
            'success' => true,
            'data' => SubscriptionResource::make($subscription)->resolve(),
            'error' => null,
            'meta' => null,
        ]);
    }

    public function destroy(Subscription $subscription, DeleteSubscriptionUseCase $useCase): JsonResponse
    {
        $useCase->execute($subscription);

        return $this->jsonResponse([
            'success' => true,
            'data' => null,
            'error' => null,
            'meta' => null,
        ], 204);
    }
}
