<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Http;
use RetroAchievements\Data\Feed\TopTenUserData;
use RetroAchievements\RetroClient;

/** @see \RetroAchievements\Concerns\HasFeed::getTopTenUsers() */
beforeEach(function (): void {
    Http::fake([
        '*' => fakeTopTenUsers(),
    ]);
});

function fakeTopTenUsers(): array
{
    return [
        [
            1 => 'MaxMilyin',
            2 => 424503,
            3 => 1707389,
            4 => '00003EMFWR7XB8SDPEHB3K56ZQ',
        ],
        [
            1 => 'Sarconius',
            2 => 379078,
            3 => 2736913,
            4 => '00003EMFWR7XB8SDPEHB3K56ZQ',
        ],
        [
            1 => 'HippopotamusRex',
            2 => 372395,
            3 => 2501879,
            4 => '00003EMFWR7XB8SDPEHB3K56ZQ',
        ],
        [
            1 => 'Infernum',
            2 => 308366,
            3 => 1041351,
            4 => '00003EMFWR7XB8SDPEHB3K56ZQ',
        ],
        [
            1 => 'Andrey199650',
            2 => 296781,
            3 => 805194,
            4 => '00003EMFWR7XB8SDPEHB3K56ZQ',
        ],
        [
            1 => 'ChronoGear',
            2 => 289525,
            3 => 1539260,
            4 => '00003EMFWR7XB8SDPEHB3K56ZQ',
        ],
        [
            1 => 'guineu',
            2 => 268716,
            3 => 777686,
            4 => '00003EMFWR7XB8SDPEHB3K56ZQ',
        ],
        [
            1 => 'Wendigo',
            2 => 253783,
            3 => 1475590,
            4 => '00003EMFWR7XB8SDPEHB3K56ZQ',
        ],
        [
            1 => 'Amir96lx',
            2 => 249611,
            3 => 796925,
            4 => '00003EMFWR7XB8SDPEHB3K56ZQ',
        ],
        [
            1 => 'AmericanNinja',
            2 => 246602,
            3 => 923508,
            4 => '00003EMFWR7XB8SDPEHB3K56ZQ',
        ],
    ];
}
function expectedTopTenUsers(): array
{
    return [
        [
            'username' => 'MaxMilyin',
            'totalPoints' => 424503,
            'totalRatioPoints' => 1707389,
            'ulid' => '00003EMFWR7XB8SDPEHB3K56ZQ',
        ],
        [
            'username' => 'Sarconius',
            'totalPoints' => 379078,
            'totalRatioPoints' => 2736913,
            'ulid' => '00003EMFWR7XB8SDPEHB3K56ZQ',
        ],
        [
            'username' => 'HippopotamusRex',
            'totalPoints' => 372395,
            'totalRatioPoints' => 2501879,
            'ulid' => '00003EMFWR7XB8SDPEHB3K56ZQ',
        ],
        [
            'username' => 'Infernum',
            'totalPoints' => 308366,
            'totalRatioPoints' => 1041351,
            'ulid' => '00003EMFWR7XB8SDPEHB3K56ZQ',
        ],
        [
            'username' => 'Andrey199650',
            'totalPoints' => 296781,
            'totalRatioPoints' => 805194,
            'ulid' => '00003EMFWR7XB8SDPEHB3K56ZQ',
        ],
        [
            'username' => 'ChronoGear',
            'totalPoints' => 289525,
            'totalRatioPoints' => 1539260,
            'ulid' => '00003EMFWR7XB8SDPEHB3K56ZQ',
        ],
        [
            'username' => 'guineu',
            'totalPoints' => 268716,
            'totalRatioPoints' => 777686,
            'ulid' => '00003EMFWR7XB8SDPEHB3K56ZQ',
        ],
        [
            'username' => 'Wendigo',
            'totalPoints' => 253783,
            'totalRatioPoints' => 1475590,
            'ulid' => '00003EMFWR7XB8SDPEHB3K56ZQ',
        ],
        [
            'username' => 'Amir96lx',
            'totalPoints' => 249611,
            'totalRatioPoints' => 796925,
            'ulid' => '00003EMFWR7XB8SDPEHB3K56ZQ',
        ],
        [
            'username' => 'AmericanNinja',
            'totalPoints' => 246602,
            'totalRatioPoints' => 923508,
            'ulid' => '00003EMFWR7XB8SDPEHB3K56ZQ',
        ],
    ];
}

it('retrieves metadata about the current top ten users on the site', function (): void {
    $response = RetroClient::getTopTenUsers();

    expect($response)
        ->toBeInstanceOf(TopTenUserData::class)
        ->and($response->transformed())
        ->toBe(expectedTopTenUsers());
});

it('retrieves metadata about the current top ten users on the site array mode', function (): void {
    $this->app['config']->set('retro-achievements.mapping.dto', false);

    $response = RetroClient::getTopTenUsers();

    expect($response)
        ->toBe(expectedTopTenUsers());
});

it('retrieves metadata about the current top ten users on the site array mode with RAW properties', function (): void {
    $this->app['config']->set('retro-achievements.mapping.raw_properties', true);
    $this->app['config']->set('retro-achievements.mapping.dto', false);

    $response = RetroClient::getTopTenUsers();

    expect($response)
        ->toBe(fakeTopTenUsers());
});
