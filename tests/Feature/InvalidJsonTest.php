<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Http;
use RetroAchievements\Exceptions\GenericException;
use RetroAchievements\RetroClient;

it('throws GenericException when a 200 body is not JSON', function (
    string $body,
): void {
    Http::fake(['*' => Http::response($body, 200)]);

    RetroClient::getGame(gameId: 1);
})->with([
    'html page' => ['<html>Maintenance</html>'],
    'empty body' => [''],
    'truncated json' => ['{"Title": "Son'],
    'json scalar' => ['"just a string"'],
    'json null' => ['null'],
])->throws(GenericException::class, 'Invalid JSON response');
