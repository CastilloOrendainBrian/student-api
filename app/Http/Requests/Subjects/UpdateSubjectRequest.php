<?php

declare(strict_types=1);

namespace App\Http\Requests\Subjects;

use App\Domain\Subject\DTOs\UpdateSubjectDTO;
use Illuminate\Foundation\Http\FormRequest;

final class UpdateSubjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'string'],
        ];
    }

    public function toDto(): UpdateSubjectDTO
    {
        return new UpdateSubjectDTO(
            name: $this->validated('name'),
        );
    }
}
