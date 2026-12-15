<?php

declare(strict_types=1);

namespace RetroAchievements\Data\User;

use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Mappers\StudlyCaseMapper;

#[MapName(StudlyCaseMapper::class)]
final class FollowingMeUser extends Data
{
    public string $user;

    #[MapName('ULID')]
    public string $ulid;

    public int $points;

    public int $pointsSoftcore;

    public bool $amIFollowing;
}
