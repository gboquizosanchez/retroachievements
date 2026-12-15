<?php

declare(strict_types=1);

namespace RetroAchievements\Data\Feed;

use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Mappers\StudlyCaseMapper;
use Spatie\LaravelData\Optional;

#[MapName(StudlyCaseMapper::class)]
final class AchievementOfTheWeekAchievement extends Data
{
    #[MapName('ID')]
    public int | null $id = null;

    public string | null $title = null;

    public string | null $description = null;

    public int | null $points = null;

    public int | null $trueRatio = null;

    public string | null $type = null;

    public string | null $author = null;

    #[MapName('AuthorULID')]
    public string | Optional | null $authorUlid;

    public string | Optional | null $badgeName;

    #[MapName('BadgeURL')]
    public string | Optional | null $badgeUrl;

    public string | null $dateCreated = null;

    public string | null $dateModified = null;
}
