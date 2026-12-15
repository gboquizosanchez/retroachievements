<?php

declare(strict_types=1);

namespace RetroAchievements\Data\User;

use Spatie\LaravelData\Optional;
use RetroAchievements\Data;
use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Mappers\StudlyCaseMapper;

#[MapName(StudlyCaseMapper::class)]
final class UserClaim extends Data
{
    #[MapName('ID')]
    public int $id;

    public string $user;

    #[MapName('ULID')]
    public string | Optional $ulid;

    #[MapName('GameID')]
    public int $gameId;

    public string $gameTitle;

    public string $gameIcon;

    #[MapName('ConsoleID')]
    public int $consoleId;

    public string $consoleName;

    public int $claimType;

    public int $setType;

    public int $status;

    public int $extension;

    public int $special;

    public string $created;

    public string $doneTime;

    public string $updated;

    public bool $userIsJrDev;

    public int $minutesLeft;
}
