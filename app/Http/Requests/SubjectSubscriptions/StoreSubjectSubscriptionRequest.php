<?php

declare(strict_types=1);

namespace App\Http\Requests\SubjectSubscriptions;

use App\Domain\SubjectSubscription\DTOs\CreateSubjectSubscriptionDTO;
use Illuminate\Foundation\Http\FormRequest;

final class StoreSubjectSubscriptionRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'subject_id' => ['required', 'integer', 'exists:subjects,id'],
            'subscription_id' => ['required', 'integer', 'exists:subscriptions,id'],
        ];
    }

    public function toDto(): CreateSubjectSubscriptionDTO
    {
        return new CreateSubjectSubscriptionDTO(
            subjectId: (int) $this->validated('subject_id'),
            subscriptionId: (int) $this->validated('subscription_id'),
        );
    }
}
