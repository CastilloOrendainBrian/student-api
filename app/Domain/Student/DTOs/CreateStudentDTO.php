<?php

declare(strict_types=1);

namespace App\Domain\Student\DTOs;

final readonly class CreateStudentDTO
{
    public function __construct(
        public string $name,
        public string $lastName,
    ) {
    }
}
