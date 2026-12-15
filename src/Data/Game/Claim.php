<?php

declare(strict_types=1);

namespace RetroAchievements\Data\Game;

use Spatie\LaravelData\Optional;
use RetroAchievements\Data;
use RetroAchievements\Enums\ClaimType;
use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Mappers\StudlyCaseMapper;

#[MapName(StudlyCaseMapper::class)]
final class Claim extends Data
{
    public string $user;

    #[MapName('ULID')]
    public string | Optional $ulid;

    public int $setType;

    #[MapName('GameID')]
    public int $gameId;

    public ClaimType $claimType;

    public string $created;

    public string $expiration;
}
