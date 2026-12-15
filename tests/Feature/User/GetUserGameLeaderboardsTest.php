<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Http;
use RetroAchievements\Data\User\UserGameLeaderboardsData;
use RetroAchievements\RetroClient;

/** @see \RetroAchievements\Concerns\HasUser::getUserGameLeaderboards */
beforeEach(function (): void {
    $this->body = [
        'Count' => 1,
        'Total' => 64,
        'Results' => [[
            'ID' => 19062,
            'RankAsc' => true,
            'Title' => 'New Zealand One',
            'Description' => 'Complete New Zealand S1 in least time',
            'Format' => 'MILLISECS',
            'UserEntry' => [
                'User' => 'zuliman92',
                'ULID' => '00003EMFWR7XB8SDPEHB3K56ZQ',
                'Score' => 12620,
                'FormattedScore' => '2:06.20',
                'Rank' => 2,
                'DateUpdated' => '2024-12-12T16:40:59+00:00',
            ],
        ]],
    ];

    Http::fake(['*' => $this->body]);
});

it('maps the response to a DTO', function (): void {
    $response = RetroClient::getUserGameLeaderboards(username: 'zuliman92', gameId: 1);

    expect($response)
        ->toBeInstanceOf(UserGameLeaderboardsData::class)
        ->and($response->transformed())
        ->toBe([
            'count' => 1,
            'total' => 64,
            'results' => [[
                'id' => 19062,
                'rankAsc' => true,
                'title' => 'New Zealand One',
                'description' => 'Complete New Zealand S1 in least time',
                'format' => 'MILLISECS',
                'userEntry' => [
                    'user' => 'zuliman92',
                    'ulid' => '00003EMFWR7XB8SDPEHB3K56ZQ',
                    'score' => 12620,
                    'formattedScore' => '2:06.20',
                    'rank' => 2,
                    'dateUpdated' => '2024-12-12T16:40:59+00:00',
                ],
            ]],
        ]);
});

it('returns an array when DTO mapping is disabled', function (): void {
    $this->app['config']->set('retro-achievements.mapping.dto', false);

    expect(RetroClient::getUserGameLeaderboards(username: 'zuliman92', gameId: 1))->toBe([
        'count' => 1,
        'total' => 64,
        'results' => [[
            'id' => 19062,
            'rankAsc' => true,
            'title' => 'New Zealand One',
            'description' => 'Complete New Zealand S1 in least time',
            'format' => 'MILLISECS',
            'userEntry' => [
                'user' => 'zuliman92',
                'ulid' => '00003EMFWR7XB8SDPEHB3K56ZQ',
                'score' => 12620,
                'formattedScore' => '2:06.20',
                'rank' => 2,
                'dateUpdated' => '2024-12-12T16:40:59+00:00',
            ],
        ]],
    ]);
});

it('returns the raw body with RAW properties', function (): void {
    $this->app['config']->set('retro-achievements.mapping.raw_properties', true);
    $this->app['config']->set('retro-achievements.mapping.dto', false);

    expect(RetroClient::getUserGameLeaderboards(username: 'zuliman92', gameId: 1))->toBe($this->body);
});

it('sends the expected request', function (): void {
    RetroClient::getUserGameLeaderboards(username: 'zuliman92', gameId: 1);

    Http::assertSent(static fn($request): bool => str_contains($request->url(), 'API_GetUserGameLeaderboards.php'));
});
