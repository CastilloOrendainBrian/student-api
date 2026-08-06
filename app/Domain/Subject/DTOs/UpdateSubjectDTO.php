<?php

declare(strict_types=1);

namespace App\Domain\Subject\DTOs;

final readonly class UpdateSubjectDTO
{
    public function __construct(
        public ?string $name = null,
    ) {
    }
}
