<?php

declare(strict_types=1);

namespace RetroAchievements\Data\User;

use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Mappers\StudlyCaseMapper;

#[MapName(StudlyCaseMapper::class)]
final class UserGameLeaderboard extends Data
{
    #[MapName('ID')]
    public int $id;

    public bool $rankAsc;

    public string $title;

    public string $description;

    public string $format;

    public UserLeaderboardEntry $userEntry;
}
