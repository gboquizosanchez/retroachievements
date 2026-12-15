<?php

declare(strict_types=1);

namespace RetroAchievements\Data\Achievement;

use Spatie\LaravelData\Optional;
use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Mappers\StudlyCaseMapper;

#[MapName(StudlyCaseMapper::class)]
final class AchievementUnlocks extends Data
{
    public string $user;

    #[MapName('ULID')]
    public string | Optional $ulid;

    #[MapName('RAPoints')]
    public int $raPoints;

    #[MapName('RASoftcorePoints')]
    public int $raSoftcorePoints;

    public string $dateAwarded;

    public bool $hardcoreMode;
}
