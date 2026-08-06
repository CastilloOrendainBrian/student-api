<?php

declare(strict_types=1);

namespace App\Http\Requests\StudentSubscriptions;

use App\Domain\StudentSubscription\DTOs\UpdateStudentSubscriptionDTO;
use Illuminate\Foundation\Http\FormRequest;

final class UpdateStudentSubscriptionRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'student_id' => ['sometimes', 'integer', 'exists:students,id'],
            'subscription_id' => ['sometimes', 'integer', 'exists:subscriptions,id'],
        ];
    }

    public function toDto(): UpdateStudentSubscriptionDTO
    {
        return new UpdateStudentSubscriptionDTO(
            studentId: $this->has('student_id') ? (int) $this->validated('student_id') : null,
            subscriptionId: $this->has('subscription_id') ? (int) $this->validated('subscription_id') : null,
        );
    }
}
