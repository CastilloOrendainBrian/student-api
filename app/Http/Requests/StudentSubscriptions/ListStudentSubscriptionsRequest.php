<?php

declare(strict_types=1);

namespace App\Http\Requests\StudentSubscriptions;

use App\Domain\StudentSubscription\DTOs\ListStudentSubscriptionsDTO;
use Illuminate\Foundation\Http\FormRequest;

final class ListStudentSubscriptionsRequest extends FormRequest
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
            'student_id' => ['sometimes', 'integer', 'exists:students,id'],
            'subscription_id' => ['sometimes', 'integer', 'exists:subscriptions,id'],
        ];
    }

    public function toDto(): ListStudentSubscriptionsDTO
    {
        return new ListStudentSubscriptionsDTO(
            perPage: (int) ($this->validated('per_page') ?? 25),
            studentId: $this->validated('student_id') !== null ? (int) $this->validated('student_id') : null,
            subscriptionId: $this->validated('subscription_id') !== null ? (int) $this->validated('subscription_id') : null,
        );
    }
}
