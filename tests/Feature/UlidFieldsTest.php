<?php

declare(strict_types=1);

use RetroAchievements\Data\Leaderboard\LeaderboardEntry;
use RetroAchievements\Data\Leaderboard\TopEntryData;

it('reads the ULID of a leaderboard top entry', function (): void {
    $entry = TopEntryData::from([
        'User' => 'vani11a',
        'ULID' => '00003EMFWR7XB8SDPEHB3K56ZQ',
        'Score' => 1986,
        'FormattedScore' => '0:33.10',
    ]);

    expect($entry->ulid)->toBe('00003EMFWR7XB8SDPEHB3K56ZQ');
});

it('leaves the ULID out when an older response does not carry it', function (): void {
    $entry = TopEntryData::from([
        'User' => 'vani11a',
        'Score' => 1986,
        'FormattedScore' => '0:33.10',
    ]);

    expect($entry->toArray())->not->toHaveKey('ULID');
});

it('reads the ULID of a leaderboard entry', function (): void {
    $entry = LeaderboardEntry::from([
        'Rank' => 1,
        'User' => 'vani11a',
        'ULID' => '00003EMFWR7XB8SDPEHB3K56ZQ',
        'Score' => 1986,
        'FormattedScore' => '0:33.10',
        'DateSubmitted' => '2024-01-01T00:00:00+00:00',
    ]);

    expect($entry->ulid)->toBe('00003EMFWR7XB8SDPEHB3K56ZQ');
});
