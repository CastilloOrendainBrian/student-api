<?php

declare(strict_types=1);

namespace App\Http\Requests\Subscriptions;

use App\Domain\Subscription\DTOs\CreateSubscriptionDTO;
use Illuminate\Foundation\Http\FormRequest;

final class StoreSubscriptionRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'grade' => ['required', 'string'],
            'price' => ['required', 'numeric'],
        ];
    }

    public function toDto(): CreateSubscriptionDTO
    {
        return new CreateSubscriptionDTO(
            grade: (string) $this->validated('grade'),
            price: (float) $this->validated('price'),
        );
    }
}
