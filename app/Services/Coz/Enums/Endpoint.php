<?php

namespace App\Services\Coz\Enums;

enum Endpoint: string
{
    case LINKS = '/links';
    case LINK = '/links/%s';

    public function format(string ...$args): string
    {
        return vsprintf($this->value, $args);
    }
}
