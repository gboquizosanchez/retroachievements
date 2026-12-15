<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Http;
use RetroAchievements\Data\Game\GameProgressionData;
use RetroAchievements\RetroClient;

/** @see \RetroAchievements\Concerns\HasGame::getGameProgression */
beforeEach(function (): void {
    $this->body = [
        'ID' => 228,
        'Title' => 'Super Mario World',
        'ConsoleID' => 3,
        'ConsoleName' => 'SNES/Super Famicom',
        'ImageIcon' => '/Images/112443.png',
        'NumDistinctPlayers' => 79281,
        'TimesUsedInBeatMedian' => 4493,
        'TimesUsedInHardcoreBeatMedian' => 8249,
        'MedianTimeToBeat' => 17878,
        'MedianTimeToBeatHardcore' => 19224,
        'TimesUsedInCompletionMedian' => 155,
        'TimesUsedInMasteryMedian' => 1091,
        'MedianTimeToComplete' => 67017,
        'MedianTimeToMaster' => 79744,
        'NumAchievements' => 89,
        'Achievements' => [[
            'ID' => 342,
            'Title' => 'Giddy Up!',
            'Description' => 'Catch a ride with a friend',
            'Points' => 1,
            'TrueRatio' => 1,
            'Type' => null,
            'BadgeName' => '46580',
            'NumAwarded' => 75168,
            'NumAwardedHardcore' => 37024,
            'TimesUsedInUnlockMedian' => 63,
            'TimesUsedInHardcoreUnlockMedian' => 69,
            'MedianTimeToUnlock' => 274,
            'MedianTimeToUnlockHardcore' => 323,
        ]],
    ];

    Http::fake(['*' => $this->body]);
});

it('maps the response to a DTO', function (): void {
    $response = RetroClient::getGameProgression(gameId: 228);

    expect($response)
        ->toBeInstanceOf(GameProgressionData::class)
        ->and($response->transformed())
        ->toBe([
            'id' => 228,
            'title' => 'Super Mario World',
            'consoleId' => 3,
            'consoleName' => 'SNES/Super Famicom',
            'imageIcon' => '/Images/112443.png',
            'numDistinctPlayers' => 79281,
            'timesUsedInBeatMedian' => 4493,
            'timesUsedInHardcoreBeatMedian' => 8249,
            'medianTimeToBeat' => 17878,
            'medianTimeToBeatHardcore' => 19224,
            'timesUsedInCompletionMedian' => 155,
            'timesUsedInMasteryMedian' => 1091,
            'medianTimeToComplete' => 67017,
            'medianTimeToMaster' => 79744,
            'numAchievements' => 89,
            'achievements' => [[
                'id' => 342,
                'title' => 'Giddy Up!',
                'description' => 'Catch a ride with a friend',
                'points' => 1,
                'trueRatio' => 1,
                'type' => null,
                'badgeName' => '46580',
                'numAwarded' => 75168,
                'numAwardedHardcore' => 37024,
                'timesUsedInUnlockMedian' => 63,
                'timesUsedInHardcoreUnlockMedian' => 69,
                'medianTimeToUnlock' => 274,
                'medianTimeToUnlockHardcore' => 323,
            ]],
        ]);
});

it('returns an array when DTO mapping is disabled', function (): void {
    $this->app['config']->set('retro-achievements.mapping.dto', false);

    expect(RetroClient::getGameProgression(gameId: 228))->toBe([
        'id' => 228,
        'title' => 'Super Mario World',
        'consoleId' => 3,
        'consoleName' => 'SNES/Super Famicom',
        'imageIcon' => '/Images/112443.png',
        'numDistinctPlayers' => 79281,
        'timesUsedInBeatMedian' => 4493,
        'timesUsedInHardcoreBeatMedian' => 8249,
        'medianTimeToBeat' => 17878,
        'medianTimeToBeatHardcore' => 19224,
        'timesUsedInCompletionMedian' => 155,
        'timesUsedInMasteryMedian' => 1091,
        'medianTimeToComplete' => 67017,
        'medianTimeToMaster' => 79744,
        'numAchievements' => 89,
        'achievements' => [[
            'id' => 342,
            'title' => 'Giddy Up!',
            'description' => 'Catch a ride with a friend',
            'points' => 1,
            'trueRatio' => 1,
            'type' => null,
            'badgeName' => '46580',
            'numAwarded' => 75168,
            'numAwardedHardcore' => 37024,
            'timesUsedInUnlockMedian' => 63,
            'timesUsedInHardcoreUnlockMedian' => 69,
            'medianTimeToUnlock' => 274,
            'medianTimeToUnlockHardcore' => 323,
        ]],
    ]);
});

it('returns the raw body with RAW properties', function (): void {
    $this->app['config']->set('retro-achievements.mapping.raw_properties', true);
    $this->app['config']->set('retro-achievements.mapping.dto', false);

    expect(RetroClient::getGameProgression(gameId: 228))->toBe($this->body);
});

it('sends the expected request', function (): void {
    RetroClient::getGameProgression(gameId: 228);

    Http::assertSent(static fn($request): bool => str_contains($request->url(), 'API_GetGameProgression.php'));
});
