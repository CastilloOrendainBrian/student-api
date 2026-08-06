<?php

declare(strict_types=1);

namespace App\Http\Requests\Students;

use App\Domain\Student\DTOs\ListStudentsDTO;
use App\Models\Student;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class ListStudentsRequest extends FormRequest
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
            'name' => ['sometimes', 'string'],
            'last_name' => ['sometimes', 'string'],
        ];
    }

    public function toDto(): ListStudentsDTO
    {
        return new ListStudentsDTO(
            perPage: (int) ($this->validated('per_page') ?? 25),
            name: $this->validated('name'),
            lastName: $this->validated('last_name'),
        );
    }
}
