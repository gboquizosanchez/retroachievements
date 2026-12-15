<?php

declare(strict_types=1);

namespace RetroAchievements\Data\User;

use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Mappers\StudlyCaseMapper;

#[MapName(StudlyCaseMapper::class)]
final class UserLeaderboardEntry extends Data
{
    public string $user;

    #[MapName('ULID')]
    public string $ulid;

    public int $score;

    public string $formattedScore;

    public int $rank;

    public string $dateUpdated;
}
