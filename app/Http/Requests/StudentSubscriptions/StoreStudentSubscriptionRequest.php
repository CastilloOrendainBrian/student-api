<?php

declare(strict_types=1);

namespace App\Http\Requests\StudentSubscriptions;

use App\Domain\StudentSubscription\DTOs\CreateStudentSubscriptionDTO;
use Illuminate\Foundation\Http\FormRequest;

final class StoreStudentSubscriptionRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'student_id' => ['required', 'integer', 'exists:students,id'],
            'subscription_id' => ['required', 'integer', 'exists:subscriptions,id'],
        ];
    }

    public function toDto(): CreateStudentSubscriptionDTO
    {
        return new CreateStudentSubscriptionDTO(
            studentId: (int) $this->validated('student_id'),
            subscriptionId: (int) $this->validated('subscription_id'),
        );
    }
}
