<?php

declare(strict_types=1);

namespace App\Http\Requests\SubjectSubscriptions;

use App\Domain\SubjectSubscription\DTOs\UpdateSubjectSubscriptionDTO;
use Illuminate\Foundation\Http\FormRequest;

final class UpdateSubjectSubscriptionRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'subject_id' => ['sometimes', 'integer', 'exists:subjects,id'],
            'subscription_id' => ['sometimes', 'integer', 'exists:subscriptions,id'],
        ];
    }

    public function toDto(): UpdateSubjectSubscriptionDTO
    {
        return new UpdateSubjectSubscriptionDTO(
            subjectId: $this->has('subject_id') ? (int) $this->validated('subject_id') : null,
            subscriptionId: $this->has('subscription_id') ? (int) $this->validated('subscription_id') : null,
        );
    }
}
