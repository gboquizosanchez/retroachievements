<?php

declare(strict_types=1);

namespace RetroAchievements\Data\Feed;

use RetroAchievements\Data;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Mappers\StudlyCaseMapper;

#[MapName(StudlyCaseMapper::class)]
final class AchievementOfTheWeekData extends Data
{
    public AchievementOfTheWeekAchievement $achievement;

    public Console | null $console = null;

    public ForumTopic | null $forumTopic = null;

    public Game | null $game = null;

    public string | null $startAt = null;

    public int $totalPlayers = 0;

    /**
     * @var array<int, AchievementUnlocks>
     */
    #[DataCollectionOf(AchievementUnlocks::class)]
    public array $unlocks = [];

    public int $unlocksCount = 0;

    public int $unlocksHardcoreCount = 0;
}
