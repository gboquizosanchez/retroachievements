<?php

declare(strict_types=1);

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use RetroAchievements\Exceptions\ConnectionFailedException;
use RetroAchievements\Exceptions\RetroAchievementsException;
use RetroAchievements\RetroClient;

it('throws a package exception without leaking the API key', function (): void {
    Http::fake(static function (): never {
        throw new ConnectionException(
            'cURL error 28: Operation timed out for '
            . 'https://retroachievements.org/API/API_GetGame.php?z=myUsername&y=myWebApiKey&i=1',
        );
    });

    try {
        RetroClient::getGame(gameId: 1);
    } catch (ConnectionFailedException $exception) {
        expect($exception)->toBeInstanceOf(RetroAchievementsException::class)
            ->and($exception->getMessage())->not->toContain('myWebApiKey')
            ->and($exception->getMessage())->not->toContain('retroachievements.org')
            ->and($exception->getPrevious())->toBeNull();

        return;
    }

    $this->fail('ConnectionFailedException was not thrown.');
});
