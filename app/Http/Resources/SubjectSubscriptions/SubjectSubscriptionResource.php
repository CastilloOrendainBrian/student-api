<?php

declare(strict_types=1);

namespace App\Http\Resources\SubjectSubscriptions;

use App\Http\Resources\Subjects\SubjectResource;
use App\Http\Resources\Subscriptions\SubscriptionResource;
use App\Models\SubjectSubscription;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin SubjectSubscription */
final class SubjectSubscriptionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $this->loadMissing(['subject', 'subscription']);

        return [
            'id' => $this->id,
            'subject' => new SubjectResource($this->subject),
            'subscription' => new SubscriptionResource($this->subscription),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
