<?php

declare(strict_types=1);

namespace App\Http\Requests\SubjectSubscriptions;

use App\Domain\SubjectSubscription\DTOs\ListSubjectSubscriptionsDTO;
use Illuminate\Foundation\Http\FormRequest;

final class ListSubjectSubscriptionsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
            'page' => ['sometimes', 'integer', 'min:1'],
            'subject_id' => ['sometimes', 'integer', 'exists:subjects,id'],
            'subscription_id' => ['sometimes', 'integer', 'exists:subscriptions,id'],
        ];
    }

    public function toDto(): ListSubjectSubscriptionsDTO
    {
        return new ListSubjectSubscriptionsDTO(
            perPage: (int) ($this->validated('per_page') ?? 25),
            subjectId: $this->validated('subject_id') !== null ? (int) $this->validated('subject_id') : null,
            subscriptionId: $this->validated('subscription_id') !== null ? (int) $this->validated('subscription_id') : null,
        );
    }
}
