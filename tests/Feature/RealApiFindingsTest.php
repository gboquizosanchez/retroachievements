<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Http;
use RetroAchievements\Data\Leaderboard\LeaderboardsData;
use RetroAchievements\Data\User\UserAwardsData;
use RetroAchievements\Exceptions\GenericException;
use RetroAchievements\RetroClient;

// Shapes seen in real answers of retroachievements.org.

it('accepts a user award without title nor console', function (): void {
    Http::fake(['*' => Http::response([
        'TotalAwardsCount' => 1,
        'HiddenAwardsCount' => 0,
        'MasteryAwardsCount' => 0,
        'CompletionAwardsCount' => 0,
        'BeatenHardcoreAwardsCount' => 0,
        'BeatenSoftcoreAwardsCount' => 0,
        'EventAwardsCount' => 1,
        'SiteAwardsCount' => 0,
        'VisibleUserAwards' => [[
            'AwardedAt' => '2025-01-01T00:00:00+00:00',
            'AwardType' => 'Event',
            'AwardData' => 1,
            'AwardDataExtra' => 0,
            'DisplayOrder' => 0,
            'Title' => null,
            'ConsoleID' => null,
            'ConsoleName' => null,
            'Flags' => null,
            'ImageIcon' => '/Images/000001.png',
            'display_award_tier' => 1,
        ]],
    ])]);

    $awards = RetroClient::getUserAwards('Scott');

    expect($awards)->toBeInstanceOf(UserAwardsData::class);
});

it('accepts a leaderboard without top entry', function (): void {
    Http::fake(['*' => Http::response([
        'Count' => 1,
        'Total' => 1,
        'Results' => [[
            'ID' => 1,
            'RankAsc' => true,
            'Title' => 'Empty',
            'Description' => 'Nobody played it',
            'Format' => 'VALUE',
            'State' => 'active',
            'Author' => 'Scott',
            'AuthorULID' => '00003EMFWR7XB8SDPEHB3K56ZQ',
            'TopEntry' => null,
        ]],
    ])]);

    $leaderboards = RetroClient::getGameLeaderboards(10);

    expect($leaderboards)->toBeInstanceOf(LeaderboardsData::class)
        ->and($leaderboards->results[0]->topEntry)->toBeNull();
});

it('reports the HTTP status when an error answer is not JSON', function (): void {
    Http::fake(['*' => Http::response('<html>429 Too Many Requests</html>', 429)]);

    RetroClient::getGame(1);
})->throws(GenericException::class, 'Invalid JSON response (HTTP 429)');

it('retries rate limited requests', function (): void {
    config()->set('retro-achievements.http.retries', 2);
    config()->set('retro-achievements.http.retry_sleep_ms', 0);
    Http::fake(['*' => Http::sequence()
        ->push('<html>429</html>', 429)
        ->push(['1' => 5], 200)]);

    expect(RetroClient::getAchievementDistribution(gameId: 1))->toBe(['1' => 5]);
});

it('accepts a username as comment target for user comments', function (): void {
    Http::fake(['*' => Http::response(['Count' => 0, 'Total' => 0, 'Results' => []])]);

    RetroClient::getComments('user', 'Scott');

    Http::assertSent(static function ($request): bool {
        parse_str((string) parse_url($request->url(), PHP_URL_QUERY), $query);

        return $query['i'] === 'Scott' && $query['t'] === '3';
    });
});
