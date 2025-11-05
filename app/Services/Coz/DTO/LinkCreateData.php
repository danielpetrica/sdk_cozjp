<?php

namespace App\Services\Coz\DTO;

use Spatie\LaravelData\Attributes\Validation\Url;
use Spatie\LaravelData\Data;

class LinkCreateData extends Data
{
    public function __construct(
        #[Url]
        public string $url,
    ) {}
}
