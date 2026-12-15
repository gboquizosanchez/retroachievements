<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Http;
use RetroAchievements\Data\User\UsersIFollowData;
use RetroAchievements\RetroClient;

/** @see \RetroAchievements\Concerns\HasUser::getUsersIFollow */
beforeEach(function (): void {
    $this->body = [
        'Count' => 1,
        'Total' => 120,
        'Results' => [[
            'User' => 'zuliman92',
            'ULID' => '00003EMFWR7XB8SDPEHB3K56ZQ',
            'Points' => 1882,
            'PointsSoftcore' => 258,
            'IsFollowingMe' => true,
        ]],
    ];

    Http::fake(['*' => $this->body]);
});

it('maps the response to a DTO', function (): void {
    $response = RetroClient::getUsersIFollow();

    expect($response)
        ->toBeInstanceOf(UsersIFollowData::class)
        ->and($response->transformed())
        ->toBe([
            'count' => 1,
            'total' => 120,
            'results' => [[
                'user' => 'zuliman92',
                'ulid' => '00003EMFWR7XB8SDPEHB3K56ZQ',
                'points' => 1882,
                'pointsSoftcore' => 258,
                'isFollowingMe' => true,
            ]],
        ]);
});

it('returns an array when DTO mapping is disabled', function (): void {
    $this->app['config']->set('retro-achievements.mapping.dto', false);

    expect(RetroClient::getUsersIFollow())->toBe([
        'count' => 1,
        'total' => 120,
        'results' => [[
            'user' => 'zuliman92',
            'ulid' => '00003EMFWR7XB8SDPEHB3K56ZQ',
            'points' => 1882,
            'pointsSoftcore' => 258,
            'isFollowingMe' => true,
        ]],
    ]);
});

it('returns the raw body with RAW properties', function (): void {
    $this->app['config']->set('retro-achievements.mapping.raw_properties', true);
    $this->app['config']->set('retro-achievements.mapping.dto', false);

    expect(RetroClient::getUsersIFollow())->toBe($this->body);
});

it('sends the expected request', function (): void {
    RetroClient::getUsersIFollow();

    Http::assertSent(static fn($request): bool => str_contains($request->url(), 'API_GetUsersIFollow.php'));
});
