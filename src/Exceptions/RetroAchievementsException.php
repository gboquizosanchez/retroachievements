<?php

declare(strict_types=1);

namespace RetroAchievements\Exceptions;

/**
 * Marker interface implemented by every exception this package throws.
 * It is NOT a base class (it does not extend Throwable), so use it in a
 * catch block: `catch (RetroAchievementsException $e)`.
 *
 * Implementations: ConnectionFailedException, GenericException,
 * NotFoundException and UnauthorizedException.
 */
interface RetroAchievementsException {}
