<?php

declare(strict_types=1);

namespace App\Domain\Student\DTOs;

final readonly class UpdateStudentDTO
{
    public function __construct(
        public ?string $name = null,
        public ?string $lastName = null,
    ) {
    }
}
