<?php

declare(strict_types=1);

namespace RetroAchievements\Data\User;

use RetroAchievements\Data;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Mappers\StudlyCaseMapper;

#[MapName(StudlyCaseMapper::class)]
final class UsersIFollowData extends Data
{
    public int $count;

    public int $total;

    /** @var list<\RetroAchievements\Data\User\FollowedUser> */
    #[DataCollectionOf(FollowedUser::class)]
    public array $results;
}
