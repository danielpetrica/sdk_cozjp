<?php

namespace App\Services\Coz\Contracts;

use App\Services\Coz\DTO\LinkCreateData;
use App\Services\Coz\DTO\LinkData;
use App\Services\Coz\DTO\LinkUpdateData;

interface CozClientInterface
{
    /**
     * Returns the authenticated user's links ordered by last update time.
     *
     * @return array<LinkData>
     */
    public function listLinks(): array;

    public function createLink(LinkCreateData $payload): LinkData;

    public function getLink(string $id): LinkData;

    public function updateLink(string $id, LinkUpdateData $payload): LinkData;

    public function deleteLink(string $id): bool;
}
