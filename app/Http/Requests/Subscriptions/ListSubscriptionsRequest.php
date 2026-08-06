<?php

declare(strict_types=1);

namespace App\Http\Requests\Subscriptions;

use App\Domain\Subscription\DTOs\ListSubscriptionsDTO;
use Illuminate\Foundation\Http\FormRequest;

final class ListSubscriptionsRequest extends FormRequest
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
            'grade' => ['sometimes', 'string'],
            'price_min' => ['sometimes', 'numeric', 'min:0'],
            'price_max' => ['sometimes', 'numeric', 'min:0'],
        ];
    }

    public function toDto(): ListSubscriptionsDTO
    {
        return new ListSubscriptionsDTO(
            perPage: (int) ($this->validated('per_page') ?? 25),
            grade: $this->validated('grade'),
            priceMin: $this->validated('price_min') !== null ? (float) $this->validated('price_min') : null,
            priceMax: $this->validated('price_max') !== null ? (float) $this->validated('price_max') : null,
        );
    }
}
