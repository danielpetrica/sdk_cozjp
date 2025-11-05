<?php

namespace App\Services\Coz\DTO;

use DateTimeImmutable;
use Spatie\LaravelData\Data;

class LinkData extends Data
{
    public function __construct(
        public string $id,
        public string $url,
        public string $short_url,
        public ?DateTimeImmutable $created_at = null,
        public ?DateTimeImmutable $updated_at = null,
    ) {}
}
