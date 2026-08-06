<?php

declare(strict_types=1);

namespace App\Http\Requests\Subjects;

use App\Domain\Subject\DTOs\ListSubjectsDTO;
use Illuminate\Foundation\Http\FormRequest;

final class ListSubjectsRequest extends FormRequest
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
        ];
    }

    public function toDto(): ListSubjectsDTO
    {
        return new ListSubjectsDTO(
            perPage: (int) ($this->validated('per_page') ?? 25),
            name: $this->validated('name'),
        );
    }
}
