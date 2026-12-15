<?php

declare(strict_types=1);

namespace RetroAchievements\Data\Game;

use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Mappers\StudlyCaseMapper;

#[MapName(StudlyCaseMapper::class)]
final class GameProgressionAchievement extends Data
{
    #[MapName('ID')]
    public int $id;

    public string $title;

    public string $description;

    public int $points;

    public int $trueRatio;

    public string | null $type = null;

    public string $badgeName;

    public int $numAwarded;

    public int $numAwardedHardcore;

    public int | null $timesUsedInUnlockMedian = null;

    public int | null $timesUsedInHardcoreUnlockMedian = null;

    public int | null $medianTimeToUnlock = null;

    public int | null $medianTimeToUnlockHardcore = null;
}
