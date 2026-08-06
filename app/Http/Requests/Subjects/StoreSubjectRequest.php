<?php

declare(strict_types=1);

namespace App\Http\Requests\Subjects;

use App\Domain\Subject\DTOs\CreateSubjectDTO;
use Illuminate\Foundation\Http\FormRequest;

final class StoreSubjectRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string'],
        ];
    }

    public function toDto(): CreateSubjectDTO
    {
        return new CreateSubjectDTO(
            name: (string) $this->validated('name'),
        );
    }
}
