<?php

declare(strict_types=1);

namespace App\Domain\Subject\DTOs;

final readonly class ListSubjectsDTO
{
    public function __construct(
        public int $perPage = 25,
        public ?string $name = null,
    ) {
    }
}
