<?php

declare(strict_types=1);

namespace RetroAchievements\Concerns;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use RetroAchievements\Exceptions\ConnectionFailedException;
use RetroAchievements\Exceptions\GenericException;
use RetroAchievements\Exceptions\NotFoundException;
use RetroAchievements\Exceptions\UnauthorizedException;

trait MakesHttpRequests
{
    protected PendingRequest $client;

    /**
     * @param  array<string, mixed>  $payload
     *
     * @throws ConnectionFailedException
     * @throws GenericException
     * @throws NotFoundException
     * @throws UnauthorizedException
     */
    final public function request(string $uri, array $payload = []): mixed
    {
        $options = $payload === [] ? $payload : ['form_params' => $payload];

        try {
            $response = $this->client->send('GET', $uri, $options);
        } catch (ConnectionException) {
            // The original message carries the full URL, API key included,
            // so it is dropped on purpose and not chained as previous.
            throw new ConnectionFailedException(
                'Could not connect to the RetroAchievements API.',
            );
        }

        if (! $this->isSuccessful($response)) {
            $this->handleRequestError($response);
        }

        $body = $response->body();

        if (! json_validate($body)) {
            throw new GenericException('Invalid JSON response');
        }

        return json_decode($body, true);
    }

    private function isSuccessful(Response $response): bool
    {
        return (int) mb_substr((string) $response->status(), 0, 1) === 2;
    }

    /**
     * @throws GenericException
     * @throws NotFoundException
     * @throws UnauthorizedException
     */
    private function handleRequestError(Response $response): void
    {
        $body = $response->body();
        $status = $response->status();

        if ($status === 404) {
            throw new NotFoundException($body);
        }

        if ($status === 401) {
            throw new UnauthorizedException($body);
        }

        if (! json_validate($body)) {
            throw new GenericException(
                sprintf('Invalid JSON response (HTTP %d)', $status),
            );
        }

        throw new GenericException($body);
    }
}
