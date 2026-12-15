<?php

declare(strict_types=1);

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use RetroAchievements\Exceptions\ConnectionFailedException;
use RetroAchievements\Exceptions\NotFoundException;
use RetroAchievements\Exceptions\UnauthorizedException;
use RetroAchievements\RetroClient;

it('has the documented HTTP defaults', function (): void {
    expect(config('retro-achievements.http'))->toBe([
        'timeout' => 10,
        'retries' => 0,
        'retry_sleep_ms' => 100,
    ]);
});

it('applies the configured timeout', function (): void {
    config()->set('retro-achievements.http.timeout', 3);
    $timeout = null;
    Http::fake(static function (Request $request, array $options) use (&$timeout) {
        $timeout = $options['timeout'] ?? null;

        return Http::response(['1' => 5]);
    });

    RetroClient::getAchievementDistribution(gameId: 1);

    expect($timeout)->toBe(3);
});

it('does not retry by default', function (): void {
    $calls = 0;
    Http::fake(static function () use (&$calls): never {
        $calls++;

        throw new ConnectionException('boom');
    });

    try {
        RetroClient::getAchievementDistribution(gameId: 1);
    } catch (ConnectionFailedException) {
    }

    expect($calls)->toBe(1);
});

it('retries connection failures the configured number of times', function (): void {
    config()->set('retro-achievements.http.retries', 2);
    config()->set('retro-achievements.http.retry_sleep_ms', 0);
    $calls = 0;
    Http::fake(static function () use (&$calls): never {
        $calls++;

        throw new ConnectionException('boom');
    });

    expect(static fn() => RetroClient::getAchievementDistribution(gameId: 1))
        ->toThrow(ConnectionFailedException::class)
        ->and($calls)->toBe(3);
});

it('retries 5xx answers and then succeeds', function (): void {
    config()->set('retro-achievements.http.retries', 2);
    config()->set('retro-achievements.http.retry_sleep_ms', 0);
    Http::fake(['*' => Http::sequence()
        ->push('oops', 503)
        ->push(['1' => 5], 200)]);

    expect(RetroClient::getAchievementDistribution(gameId: 1))->toBe(['1' => 5]);
});

it('keeps mapping 404 and 401 to package exceptions when retrying', function (
    int $status,
    string $exception,
): void {
    config()->set('retro-achievements.http.retries', 2);
    config()->set('retro-achievements.http.retry_sleep_ms', 0);
    $calls = 0;
    Http::fake(static function () use (&$calls, $status) {
        $calls++;

        return Http::response('nope', $status);
    });

    expect(static fn() => RetroClient::getAchievementDistribution(gameId: 1))
        ->toThrow($exception)
        ->and($calls)->toBe(1);
})->with([
    'not found' => [404, NotFoundException::class],
    'unauthorized' => [401, UnauthorizedException::class],
]);
