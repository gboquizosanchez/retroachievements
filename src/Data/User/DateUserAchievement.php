<?php

declare(strict_types=1);

namespace RetroAchievements\Data\User;

use Spatie\LaravelData\Optional;
use RetroAchievements\Data;
use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Mappers\StudlyCaseMapper;

#[MapName(StudlyCaseMapper::class)]
final class DateUserAchievement extends Data
{
    public string $date;

    public bool $hardcoreMode;

    #[MapName('AchievementID')]
    public int $achievementId;

    public string $title;

    public string $description;

    public string $badgeName;

    public int $points;

    public int $trueRatio;

    public string | null $type;

    public string $author;

    #[MapName('AuthorULID')]
    public string | Optional $authorUlid;

    public string $gameTitle;

    public string $gameIcon;

    #[MapName('GameID')]
    public int $gameId;

    public string $consoleName;

    public int $cumulScore;

    #[MapName('BadgeURL')]
    public string $badgeUrl;

    #[MapName('GameURL')]
    public string $gameUrl;
}
