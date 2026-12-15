<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Http;
use RetroAchievements\Data\User\UserSetRequestsData;
use RetroAchievements\RetroClient;

/** @see \RetroAchievements\Concerns\HasUser::getUserSetRequests */
beforeEach(function (): void {
    $this->body = [
        'RequestedSets' => [[
            'GameID' => 8149,
            'Title' => 'Jurassic Park Institute Tour: Dinosaur Rescue',
            'ConsoleID' => 5,
            'ConsoleName' => 'Game Boy Advance',
            'ImageIcon' => '/Images/000001.png',
        ]],
        'TotalRequests' => 5,
        'PointsForNext' => 5000,
    ];

    Http::fake(['*' => $this->body]);
});

it('maps the response to a DTO', function (): void {
    $response = RetroClient::getUserSetRequests(username: 'someone');

    expect($response)
        ->toBeInstanceOf(UserSetRequestsData::class)
        ->and($response->transformed())
        ->toBe([
            'requestedSets' => [[
                'gameId' => 8149,
                'title' => 'Jurassic Park Institute Tour: Dinosaur Rescue',
                'consoleId' => 5,
                'consoleName' => 'Game Boy Advance',
                'imageIcon' => '/Images/000001.png',
            ]],
            'totalRequests' => 5,
            'pointsForNext' => 5000,
        ]);
});

it('returns an array when DTO mapping is disabled', function (): void {
    $this->app['config']->set('retro-achievements.mapping.dto', false);

    expect(RetroClient::getUserSetRequests(username: 'someone'))->toBe([
        'requestedSets' => [[
            'gameId' => 8149,
            'title' => 'Jurassic Park Institute Tour: Dinosaur Rescue',
            'consoleId' => 5,
            'consoleName' => 'Game Boy Advance',
            'imageIcon' => '/Images/000001.png',
        ]],
        'totalRequests' => 5,
        'pointsForNext' => 5000,
    ]);
});

it('returns the raw body with RAW properties', function (): void {
    $this->app['config']->set('retro-achievements.mapping.raw_properties', true);
    $this->app['config']->set('retro-achievements.mapping.dto', false);

    expect(RetroClient::getUserSetRequests(username: 'someone'))->toBe($this->body);
});

it('sends the expected request', function (): void {
    RetroClient::getUserSetRequests(username: 'someone');

    Http::assertSent(static fn($request): bool => str_contains($request->url(), 'API_GetUserSetRequests.php'));
});
