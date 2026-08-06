<?php

declare(strict_types=1);

namespace App\Http\Resources\StudentSubscriptions;

use App\Http\Resources\Students\StudentResource;
use App\Http\Resources\Subscriptions\SubscriptionResource;
use App\Models\StudentSubscription;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin StudentSubscription */
final class StudentSubscriptionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $this->loadMissing(['student', 'subscription']);

        return [
            'id' => $this->id,
            'student' => new StudentResource($this->student),
            'subscription' => new SubscriptionResource($this->subscription),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
