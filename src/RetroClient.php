<?php

declare(strict_types=1);

namespace RetroAchievements;

use DateTime;
use Illuminate\Support\Facades\Facade;
use Override;
use RetroAchievements\Data\User\UserCompletedGamesData;
use RetroAchievements\Enums\AchievementDistributionFlags;
use RetroAchievements\Models\RetroAchievements;

/**
 * Start user methods.
 * @method static \RetroAchievements\Data\User\UserProfileData|array<string, mixed> getUserProfile(string $username)
 * @method static \RetroAchievements\Data\User\UserRecentAchievementsData|array<string, mixed> getUserRecentAchievements(string $username, int|null $minutes = null)
 * @method static \RetroAchievements\Data\User\DateUserAchievementsData|array<string, mixed> getAchievementsEarnedBetween(string $username, DateTime $fromDate, DateTime $toDate)
 * @method static \RetroAchievements\Data\User\DateUserAchievementsData|array<string, mixed> getAchievementsEarnedOnDay(string $username, DateTime $onDate)
 * @method static \RetroAchievements\Data\User\GameInfoAndUserProgressData|array<string, mixed> getGameInfoAndUserProgress(string $username, int $gameId, true|null $shouldIncludeHighestAwardMetadata = null)
 * @method static \RetroAchievements\Data\User\UserCompletionProgressData|array<string, mixed> getUserCompletionProgress(string $username, int $count = 100, int $offset = 0)
 * @method static \RetroAchievements\Data\User\UserAwardsData|array<string, mixed> getUserAwards(string $username)
 * @method static \RetroAchievements\Data\User\UserClaimsData|array<string, mixed> getUserClaims(string $username)
 * @method static \RetroAchievements\Data\User\UserGameRankAndScoreData|array<string, mixed> getUserGameRankAndScore(string $username, int $gameId)
 * @method static \RetroAchievements\Data\User\UserPointsData|array<string, mixed> getUserPoints(string $username)
 * @method static \RetroAchievements\Data\User\UserProgressData|array<string, mixed> getUserProgress(string $username, array<int, string|int> $gameIds)
 * @method static \RetroAchievements\Data\User\UserRecentlyPlayedGamesData|array<string, mixed> getUserRecentlyPlayedGames(string $username, int $count = 10, int $offset = 0)
 * @method static \RetroAchievements\Data\User\UserSummaryData|array<string, mixed> getUserSummary(string $username, int $recentGamesCount = 0, int $recentAchievementsCount = 10)
 * @method static \RetroAchievements\Data\User\UserGameLeaderboardsData|array<string, mixed> getUserGameLeaderboards(string $username, int $gameId, int|null $count = null, int|null $offset = null)
 * @method static \RetroAchievements\Data\User\UserSetRequestsData|array<string, mixed> getUserSetRequests(string|null $username = null, bool $includeAll = false)
 * @method static \RetroAchievements\Data\User\UsersFollowingMeData|array<string, mixed> getUsersFollowingMe(int|null $count = null, int|null $offset = null)
 * @method static \RetroAchievements\Data\User\UsersIFollowData|array<string, mixed> getUsersIFollow(int|null $count = null, int|null $offset = null)
 * Start game methods.
 * @method static \RetroAchievements\Data\Game\GameData|array<string, mixed> getGame(int $gameId)
 * @method static \RetroAchievements\Data\Game\GameExtendedData|array<string, mixed> getGameExtended(int $gameId, bool $isRequestingUnofficialAchievements = false)
 * @method static \RetroAchievements\Data\Game\GameHashesData|array<string, mixed> getGameHashes(int $gameId)
 * @method static \RetroAchievements\Data\Game\AchievementCountData|array<string, mixed> getAchievementCount(int $gameId)
 * @method static array<string, mixed> getAchievementDistribution(int $gameId, AchievementDistributionFlags|null $flags = null, bool|null $hardcore = null)
 * @method static \RetroAchievements\Data\Game\RankAndScoreData|array<string, mixed> getGameRankAndScore(int $gameId, string $type)
 * @method static \RetroAchievements\Data\Game\GameProgressionData|array<string, mixed> getGameProgression(int $gameId, bool $preferHardcore = false)
 * Start system methods.
 * @method static \RetroAchievements\Data\System\SystemData|array<string, mixed> getConsoleIds(bool $shouldOnlyRetrieveActiveSystems = false, bool $shouldOnlyRetrieveGameSystems = false)
 * @method static \RetroAchievements\Data\System\GameData|array<string, mixed> getGameList(int $consoleId, bool $shouldOnlyRetrieveGamesWithAchievements = false, bool $shouldRetrieveGameHashes = false, int|null $count = null, int|null $offset = null)
 * Start achievement methods.
 * @method static \RetroAchievements\Data\Achievement\AchievementUnlocksData|array<string, mixed> getAchievementUnlocks(int $achievementId, int|null $count = null, int|null $offset = null)
 * Start feed methods.
 * @method static \RetroAchievements\Data\Feed\RecentTicketData|array<string, mixed> getRecentGameAwards(string|null $startDate = null, int|null $count = null, int|null $offset = null, array<int, string>|null $desiredAwardKinds = null)
 * @method static \RetroAchievements\Data\Feed\ClaimData|array<string, mixed> getActiveClaims()
 * @method static \RetroAchievements\Data\Feed\ClaimData|array<string, mixed> getClaims(string $claimKind = 'completed')
 * @method static \RetroAchievements\Data\Feed\TopTenUserData|array<string, mixed> getTopTenUsers()
 * @method static \RetroAchievements\Data\Feed\AchievementOfTheWeekData|array<string, mixed> getAchievementOfTheWeek()
 * Start ticket methods.
 * @method static \RetroAchievements\Data|array<string, mixed> getTicketData(int|string|null $ticketId = null, int|null $offset = null, int|null $count = null, true|null $isGettingMostTicketedGame = null, string|null $username = null, int|string|null $gameId = null, true|null $isGettingTicketsForUnofficialAchievements = null, true|null $shouldReturnTicketsList = null, int|string|null $achievementId = null)
 * Start comment methods.
 * @method static \RetroAchievements\Data\Comment\CommentsData|array<string, mixed> getComments(string $type, int|null $id = null, int|null $count = null, int|null $offset = null)
 * Start leaderboard methods.
 * @method static \RetroAchievements\Data\Leaderboard\LeaderboardsData|array<string, mixed> getGameLeaderboards(int $gameId, int|null $count = null, int|null $offset = null)
 * @method static \RetroAchievements\Data\Leaderboard\LeaderboardEntriesData|array<string, mixed> getLeaderboardEntries(int $leaderboardId, int|null $count = null, int|null $offset = null)
 *
 * @see RetroAchievements
 */
final class RetroClient extends Facade
{
    #[Override]
    public static function getFacadeAccessor(): string
    {
        return 'retro-achievements';
    }

    /**
     * @internal It's duplicated to have IDE completion with a deprecated message.
     *
     * @link https://api-docs.retroachievements.org/v1/get-user-completed-games.html
     *
     * @uses getUserCompletionProgress instead
     *
     * @return UserCompletedGamesData|array<string, mixed>
     *
     * @throws \RetroAchievements\Exceptions\ConnectionFailedException
     * @throws \RetroAchievements\Exceptions\GenericException
     * @throws \RetroAchievements\Exceptions\NotFoundException
     * @throws \RetroAchievements\Exceptions\UnauthorizedException
     *
     * @deprecated
     */
    public static function getUserCompletedGames(
        string $username
    ): UserCompletedGamesData | array {
        $model = app('retro-achievements');

        assert($model instanceof RetroAchievements);

        return $model->getUserCompletedGames($username);
    }
}
