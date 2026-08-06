<?php

declare(strict_types=1);

namespace App\Http\Requests\Subscriptions;

use App\Domain\Subscription\DTOs\UpdateSubscriptionDTO;
use Illuminate\Foundation\Http\FormRequest;

final class UpdateSubscriptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'grade' => ['sometimes', 'string'],
            'price' => ['sometimes', 'numeric'],
        ];
    }

    public function toDto(): UpdateSubscriptionDTO
    {
        return new UpdateSubscriptionDTO(
            grade: $this->validated('grade'),
            price: $this->validated('price') !== null ? (float) $this->validated('price') : null,
        );
    }
}
