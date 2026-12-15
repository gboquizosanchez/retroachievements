<?php

declare(strict_types=1);

namespace RetroAchievements\Data\User;

use Spatie\LaravelData\Optional;
use RetroAchievements\Data;
use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Mappers\StudlyCaseMapper;

#[MapName(StudlyCaseMapper::class)]
final class LastGame extends Data
{
    #[MapName('ID')]
    public int $id;

    public string $title;

    #[MapName('ConsoleID')]
    public int $consoleId;

    public string $consoleName;

    #[MapName('ForumTopicID')]
    public int $forumTopicId;

    public int $flags;

    public string $imageIcon;

    public string $imageTitle;

    #[MapName('ImageIngame')]
    public string $imageInGame;

    public string $imageBoxArt;

    public string | null $publisher;

    public string | null $developer;

    public string | null $genre;

    public string | null $released;

    public string | Optional | null $releasedAtGranularity;

    public bool $isFinal;
}
