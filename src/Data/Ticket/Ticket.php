<?php

declare(strict_types=1);

namespace RetroAchievements\Data\Ticket;

use RetroAchievements\Data;
use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Mappers\StudlyCaseMapper;
use Spatie\LaravelData\Optional;

#[MapName(StudlyCaseMapper::class)]
final class Ticket extends Data
{
    #[MapName('ID')]
    public int $id;

    #[MapName('AchievementID')]
    public int $achievementId;

    public string $achievementTitle;

    public string $achievementDesc;

    public string | null $achievementType;

    public int $points;

    public string $badgeName;

    public string $achievementAuthor;

    #[MapName('AchievementAuthorULID')]
    public string | Optional | null $achievementAuthorUlid;

    #[MapName('GameID')]
    public int $gameId;

    public string $consoleName;

    public string $gameTitle;

    public string $gameIcon;

    public string $reportedAt;

    public int $reportType;

    public int $reportState;

    public int | null $hardcore;

    public string $reportNotes;

    public string $reportedBy;

    #[MapName('ReportedByULID')]
    public string | Optional | null $reportedByUlid;

    public string | null $resolvedAt;

    public string | null $resolvedBy;

    #[MapName('ResolvedByULID')]
    public string | Optional | null $resolvedByUlid;

    public string $reportStateDescription;

    public string $reportTypeDescription;

    #[MapName('URL')]
    public string $url;
}
