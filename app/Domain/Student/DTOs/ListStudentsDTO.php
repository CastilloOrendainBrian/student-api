<?php

declare(strict_types=1);

namespace App\Domain\Student\DTOs;

final readonly class ListStudentsDTO
{
    public function __construct(
        public int $perPage = 25,
        public ?string $name = null,
        public ?string $lastName = null,
    ) {
    }
}
