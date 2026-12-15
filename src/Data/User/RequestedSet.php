<?php

declare(strict_types=1);

namespace RetroAchievements\Data\User;

use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Mappers\StudlyCaseMapper;

#[MapName(StudlyCaseMapper::class)]
final class RequestedSet extends Data
{
    #[MapName('GameID')]
    public int $gameId;

    public string $title;

    #[MapName('ConsoleID')]
    public int $consoleId;

    public string $consoleName;

    public string $imageIcon;
}
