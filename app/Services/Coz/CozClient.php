<?php

namespace App\Services\Coz;

use App\Services\Coz\Contracts\CozClientInterface;
use App\Services\Coz\DTO\LinkCreateData;
use App\Services\Coz\DTO\LinkData;
use App\Services\Coz\DTO\LinkUpdateData;
use App\Services\Coz\Enums\Endpoint;
use App\Services\Coz\Exceptions\CozException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Http;

class CozClient implements CozClientInterface
{
    public function __construct(
        private readonly string $baseUri,
        private readonly ?string $token,
        private readonly int $timeout,
        private readonly int $retryTimes,
        private readonly int $retrySleepMs,
    ) {}

    public static function fromConfig(array $config): self
    {
        return new self(
            baseUri: (string) ($config['base_uri'] ?? 'https://coz.jp/api'),
            token: $config['token'] ?? null,
            timeout: (int) ($config['timeout'] ?? 10),
            retryTimes: (int) Arr::get($config, 'retry.times', 0),
            retrySleepMs: (int) Arr::get($config, 'retry.sleep_ms', 100),
        );
    }

    private function baseRequest(): PendingRequest
    {
        $req = Http::withOptions([
            'base_uri' => $this->baseUri,
            'http_errors' => false,
        ])->timeout($this->timeout);

        if ($this->retryTimes > 0) {
            $req = $req->retry($this->retryTimes, $this->retrySleepMs);
        }

        if ($this->token) {
            $req = $req->withToken($this->token);
        }

        return $req->acceptJson()->asJson();
    }

    /**
     * @inheritDoc
     */
    public function listLinks(): array
    {
        $res = $this->baseRequest()->get(Endpoint::LINKS->value);
        if ($res->unauthorized()) {
            throw new CozException('Unauthenticated');
        }
        if (!$res->successful()) {
            throw new CozException('Unexpected response: ' . $res->status());
        }

        $payload = $res->json('data');
        $list = [];
        if (is_array($payload)) {
            foreach ($payload as $item) {
                if (is_array($item)) {
                    $list[] = LinkData::from($item);
                }
            }
        }
        return $list;
    }

    public function createLink(LinkCreateData $payload): LinkData
    {
        $res = $this->baseRequest()->post(Endpoint::LINKS->value, $payload->toArray());
        if ($res->unauthorized()) {
            throw new CozException('Unauthenticated');
        }
        if ($res->status() === 422) {
            throw new CozException('Validation error');
        }
        if ($res->status() !== 201) {
            throw new CozException('Unexpected response: ' . $res->status());
        }
        return LinkData::from((array) $res->json('data'));
    }

    public function getLink(string $id): LinkData
    {
        $res = $this->baseRequest()->get(Endpoint::LINK->format($id));
        if ($res->unauthorized()) {
            throw new CozException('Unauthenticated');
        }
        if ($res->status() === 404) {
            throw new CozException('Not found');
        }
        if (!$res->successful()) {
            throw new CozException('Unexpected response: ' . $res->status());
        }
        return LinkData::from((array) $res->json('data'));
    }

    public function updateLink(string $id, LinkUpdateData $payload): LinkData
    {
        $res = $this->baseRequest()->patch(Endpoint::LINK->format($id), $payload->toArray());
        if ($res->unauthorized()) {
            throw new CozException('Unauthenticated');
        }
        if ($res->status() === 404) {
            throw new CozException('Not found');
        }
        if ($res->status() === 422) {
            throw new CozException('Validation error');
        }
        if (!$res->successful()) {
            throw new CozException('Unexpected response: ' . $res->status());
        }
        return LinkData::from((array) $res->json('data'));
    }

    public function deleteLink(string $id): bool
    {
        $res = $this->baseRequest()->delete(Endpoint::LINK->format($id));
        if ($res->status() === 204) {
            return true;
        }
        if ($res->unauthorized()) {
            throw new CozException('Unauthenticated');
        }
        if ($res->status() === 404) {
            throw new CozException('Not found');
        }
        if ($res->status() === 403) {
            throw new CozException('Forbidden');
        }
        throw new CozException('Unexpected response: ' . $res->status());
    }
}
