<?php

declare(strict_types=1);

namespace App\Http\Requests\Students;

use App\Domain\Student\DTOs\UpdateStudentDTO;
use App\Models\Student;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class UpdateStudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'string'],
            'last_name' => ['sometimes', 'string'],
        ];
    }

    public function toDto(): UpdateStudentDTO
    {
        return new UpdateStudentDTO(
            name: $this->validated('name'),
            lastName: $this->validated('last_name'),
        );
    }
}
