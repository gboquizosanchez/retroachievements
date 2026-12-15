<?php

declare(strict_types=1);

namespace RetroAchievements\Models;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use RetroAchievements\Concerns\HasAchievement;
use RetroAchievements\Concerns\HasComment;
use RetroAchievements\Concerns\HasEvent;
use RetroAchievements\Concerns\HasFeed;
use RetroAchievements\Concerns\HasGame;
use RetroAchievements\Concerns\HasLeaderboard;
use RetroAchievements\Concerns\HasSystem;
use RetroAchievements\Concerns\HasTicket;
use RetroAchievements\Concerns\HasUser;
use RetroAchievements\Concerns\MakesHttpRequests;
use RetroAchievements\Data\AuthData;
use RetroAchievements\Exceptions\ConnectionFailedException;
use RetroAchievements\Exceptions\GenericException;
use RetroAchievements\Exceptions\NotFoundException;
use RetroAchievements\Exceptions\UnauthorizedException;
use RetroAchievements\Data;
use Throwable;

final class RetroAchievements
{
    use HasAchievement;
    use HasComment;
    use HasEvent;
    use HasFeed;
    use HasGame;
    use HasLeaderboard;
    use HasSystem;
    use HasTicket;
    use HasUser;
    use MakesHttpRequests;

    public function __construct(
        private readonly AuthData $authorization,
    ) {
        $url = Config::get('retro-achievements.base_url');

        assert(is_string($url));

        $this->client = Http::baseUrl($url)
            ->withHeader(
                'User-Agent',
                'RetroAchievements API Client',
            )
            ->acceptJson()
            ->contentType('application/json')
            ->timeout(Config::integer('retro-achievements.http.timeout', 10));

        $retries = Config::integer('retro-achievements.http.retries', 0);

        if ($retries > 0) {
            // throw: false keeps 401/404 flowing to handleRequestError().
            $this->client->retry(
                $retries + 1,
                Config::integer('retro-achievements.http.retry_sleep_ms', 100),
                static fn(Throwable $exception): bool => $exception instanceof ConnectionException
                    || ($exception instanceof RequestException
                        && ($exception->response->serverError()
                            || $exception->response->status() === 429)),
                throw: false,
            );
        }
    }

    /**
     * @throws ConnectionFailedException
     * @throws GenericException
     * @throws NotFoundException
     * @throws UnauthorizedException
     *
     * @phpstan-ignore-next-line
     */
    public function call(
        string $endpoint,
        array $parameters = [],
        bool $filtered = true,
    ): array {
        if ($filtered) {
            $parameters = array_filter($parameters);
        }

        $request = $this->request(
            $this->url($endpoint, $parameters),
        );

        if (! is_array($request)) {
            throw new GenericException('Invalid JSON response');
        }

        return $request;
    }

    /**
     * @param array<string, mixed> $parameters
     */
    public function url(string $endpoint, array $parameters): string
    {
        return sprintf('%s?%s', $endpoint, $this->buildQuery($parameters));
    }

    /**
     * @param array<string, mixed> $parameters
     */
    private function buildQuery(array $parameters = []): string
    {
        return http_build_query(
            $this->authorization->credentials() + $parameters,
        );
    }

    /**
     * @param array<string, mixed>|array<int, int|string|true|null> $data
     * @param class-string<Data> $dto
     *
     * @template Data of \RetroAchievements\Data
     * @return array<mixed>|Data
     */
    public function response(
        array $data,
        string $dto,
        ?string $mapKey = null,
    ): array | Data {
        if (Config::boolean('retro-achievements.mapping.raw_properties', false)) {
            return $data;
        }

        $dtoInstance = $mapKey === null ? $dto::from($data) : $dto::from([
            $mapKey => $data,
        ]);

        if (Config::boolean('retro-achievements.mapping.dto', true)) {
            return $dtoInstance;
        }

        return $dtoInstance->transformed();
    }
}
