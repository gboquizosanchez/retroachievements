<?php

declare(strict_types=1);

namespace RetroAchievements\Data\Game;

use RetroAchievements\Data;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Mappers\StudlyCaseMapper;

#[MapName(StudlyCaseMapper::class)]
final class GameProgressionData extends Data
{
    #[MapName('ID')]
    public int $id;

    public string $title;

    #[MapName('ConsoleID')]
    public int $consoleId;

    public string $consoleName;

    public string $imageIcon;

    public int $numDistinctPlayers;

    public int | null $timesUsedInBeatMedian = null;

    public int | null $timesUsedInHardcoreBeatMedian = null;

    public int | null $medianTimeToBeat = null;

    public int | null $medianTimeToBeatHardcore = null;

    public int | null $timesUsedInCompletionMedian = null;

    public int | null $timesUsedInMasteryMedian = null;

    public int | null $medianTimeToComplete = null;

    public int | null $medianTimeToMaster = null;

    public int $numAchievements;

    /** @var list<\RetroAchievements\Data\Game\GameProgressionAchievement> */
    #[DataCollectionOf(GameProgressionAchievement::class)]
    public array $achievements;
}
