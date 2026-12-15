<?php

declare(strict_types=1);

namespace RetroAchievements\Concerns;

use RetroAchievements\Data\Leaderboard\LeaderboardEntriesData;
use RetroAchievements\Data\Leaderboard\LeaderboardsData;

trait HasLeaderboard
{
    /**
     * @link https://api-docs.retroachievements.org/v1/get-game-leaderboards.html
     *
     * @return \RetroAchievements\Data\Leaderboard\LeaderboardsData|array<string, mixed>
     *
     * @throws \RetroAchievements\Exceptions\ConnectionFailedException
     * @throws \RetroAchievements\Exceptions\GenericException
     * @throws \RetroAchievements\Exceptions\NotFoundException
     * @throws \RetroAchievements\Exceptions\UnauthorizedException
     */
    final public function getGameLeaderboards(
        int $gameId,
        int | null $count = null,
        int | null $offset = null,
    ): LeaderboardsData | array {
        $data = $this->call('API_GetGameLeaderboards.php', [
            'i' => $gameId,
            'c' => $count,
            'o' => $offset,
        ]);

        return $this->response($data, LeaderboardsData::class);
    }

    /**
     * @link https://api-docs.retroachievements.org/v1/get-leaderboard-entries.html
     *
     * @return \RetroAchievements\Data\Leaderboard\LeaderboardEntriesData|array<string, mixed>
     *
     * @throws \RetroAchievements\Exceptions\ConnectionFailedException
     * @throws \RetroAchievements\Exceptions\GenericException
     * @throws \RetroAchievements\Exceptions\NotFoundException
     * @throws \RetroAchievements\Exceptions\UnauthorizedException
     */
    final public function getLeaderboardEntries(
        int $leaderboardId,
        int | null $count = null,
        int | null $offset = null,
    ): LeaderboardEntriesData | array {
        $data = $this->call('API_GetLeaderboardEntries.php', [
            'i' => $leaderboardId,
            'c' => $count,
            'o' => $offset,
        ]);

        return $this->response($data, LeaderboardEntriesData::class);
    }
}
