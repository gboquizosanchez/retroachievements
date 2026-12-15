<?php

declare(strict_types=1);

namespace RetroAchievements\Data\User;

use Spatie\LaravelData\Optional;
use RetroAchievements\Data;
use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Mappers\StudlyCaseMapper;

#[MapName(StudlyCaseMapper::class)]
final class UserGameRankAndScore extends Data
{
    public string $user;

    #[MapName('ULID')]
    public string | Optional $ulid;

    #[MapName('UserRank')]
    public int | null $rank;

    #[MapName('TotalScore')]
    public int $score;

    public string $lastAward;
}
