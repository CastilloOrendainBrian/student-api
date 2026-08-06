<?php

declare(strict_types=1);

namespace App\Http\Requests\Students;

use App\Domain\Student\DTOs\CreateStudentDTO;
use App\Models\Student;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class StoreStudentRequest extends FormRequest
{
    // public function authorize(): bool
    // {
    //     return true;
    // }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string'],
            'last_name' => ['required', 'string'],
        ];
    }

    public function toDto(): CreateStudentDTO
    {
        return new CreateStudentDTO(
            name: (string) $this->validated('name'),
            lastName: (string) $this->validated('last_name'),
        );
    }
}
