<?php

declare(strict_types=1);

namespace RetroAchievements\Data\User;

use RetroAchievements\Data;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Mappers\StudlyCaseMapper;

#[MapName(StudlyCaseMapper::class)]
final class UserSetRequestsData extends Data
{
    /** @var list<\RetroAchievements\Data\User\RequestedSet> */
    #[DataCollectionOf(RequestedSet::class)]
    public array $requestedSets;

    public int $totalRequests;

    public int $pointsForNext;
}
