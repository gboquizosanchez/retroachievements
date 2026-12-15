<?php

declare(strict_types=1);

use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use RetroAchievements\Data\Game\GameData;
use RetroAchievements\RetroClient;

it('works when credentials only has the api key', function (): void {
    config()->set('retro-achievements.credentials', [
        'web_api_key' => 'onlyKey',
    ]);
    Http::fake(['*' => Http::response(['1' => 5])]);

    RetroClient::getAchievementDistribution(gameId: 1);

    Http::assertSent(static function (Request $request): bool {
        parse_str((string) parse_url($request->url(), PHP_URL_QUERY), $query);

        return $query['y'] === 'onlyKey' && $query['z'] === '';
    });
});

it('works when credentials only has the username', function (): void {
    config()->set('retro-achievements.credentials', ['username' => 'someone']);
    Http::fake(['*' => Http::response(['1' => 5])]);

    RetroClient::getAchievementDistribution(gameId: 1);

    Http::assertSent(static function (Request $request): bool {
        parse_str((string) parse_url($request->url(), PHP_URL_QUERY), $query);

        return $query['z'] === 'someone' && $query['y'] === '';
    });
});

it('keeps DTO mapping on when mapping is only partially overridden', function (): void {
    config()->set('retro-achievements.mapping', ['raw_properties' => false]);
    Http::fake(['*' => Http::response([
        'ID' => 1,
        'Title' => 'x',
        'GameTitle' => 'x',
        'ConsoleID' => 1,
        'ConsoleName' => 'c',
        'Console' => 'c',
        'ForumTopicID' => null,
        'Flags' => 0,
        'GameIcon' => 'i',
        'ImageIcon' => 'i',
        'ImageTitle' => 'i',
        'ImageIngame' => 'i',
        'ImageBoxArt' => 'i',
        'Publisher' => null,
        'Developer' => null,
        'Genre' => null,
        'Released' => null,
        'ReleasedAtGranularity' => null,
    ])]);

    expect(RetroClient::getGame(gameId: 1))->toBeInstanceOf(GameData::class);
});
