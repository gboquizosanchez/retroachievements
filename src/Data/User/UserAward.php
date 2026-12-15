<?php

declare(strict_types=1);

namespace RetroAchievements\Data\User;

use Spatie\LaravelData\Optional;
use RetroAchievements\Data;
use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Mappers\StudlyCaseMapper;

#[MapName(StudlyCaseMapper::class)]
final class UserAward extends Data
{
    public string $awardedAt;

    public string $awardType;

    public int $awardData;

    public int $awardDataExtra;

    public int $displayOrder;

    public string | null $title;

    #[MapName('ConsoleID')]
    public int | Optional | null $consoleId;

    public string | null $consoleName;

    public int | null $flags;

    public string $imageIcon;

    #[MapName('display_award_tier')]
    public int | Optional | null $displayAwardTier;
}
