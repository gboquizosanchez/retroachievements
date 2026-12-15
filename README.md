<div align="center">

<img src="https://media.retroachievements.org/UserPic/Cheke.png" width="100" alt="RetroAchievements">

# `gboquizosanchez/retroachievements`

**RetroAchievements.org API client for Laravel**

[![CI](https://github.com/gboquizosanchez/retroachievements/actions/workflows/ci.yml/badge.svg)](https://github.com/gboquizosanchez/retroachievements/actions/workflows/ci.yml)
[![Latest Stable Version](https://img.shields.io/packagist/v/gboquizosanchez/retroachievements.svg)](https://packagist.org/packages/gboquizosanchez/retroachievements)
[![Total Downloads](https://img.shields.io/packagist/dt/gboquizosanchez/retroachievements.svg)](https://packagist.org/packages/gboquizosanchez/retroachievements)
[![PHP](https://img.shields.io/badge/PHP-%5E8.3-777BB4?logo=php&logoColor=white)](https://packagist.org/packages/gboquizosanchez/retroachievements)
[![Laravel](https://img.shields.io/badge/Laravel-12%20%7C%2013-FF2D20?logo=laravel&logoColor=white)](https://packagist.org/packages/gboquizosanchez/retroachievements)
[![License: MIT](https://img.shields.io/badge/License-MIT-22C55E.svg)](LICENSE.md)

---

*Fetch achievements, user stats, and game data from RetroAchievements.org directly in your Laravel app.*

</div>

---

## Overview

A Laravel package that wraps the full [RetroAchievements API](https://api-docs.retroachievements.org/getting-started.html), giving you access to game data, user profiles, achievement lists, and more — with optional DTO mapping via [spatie/laravel-data](https://github.com/spatie/laravel-data).

> **Note:** You need a [RetroAchievements account](https://retroachievements.org/createaccount.php) and a Web API key from your [control panel](https://retroachievements.org/controlpanel.php) to use this package.

---

## 📦 Installation

```bash
composer require gboquizosanchez/retroachievements
```

Add your credentials to `.env`:

```env
RA_USERNAME=your_username
RA_WEB_API_KEY=your_api_key
```

`RA_WEB_API_KEY` is always required. `RA_USERNAME` is only sent as the `z` query parameter and not every endpoint needs it: for example `API_GetGame.php` (`getGame()`) works with just the key and an empty username. Set it if you call user-related endpoints or are unsure.

Optionally, publish the configuration file:

```bash
php artisan vendor:publish --provider="RetroAchievements\RetroAchievementsServiceProvider"
```

---

## 🚀 Usage

### Via facade

The facade reads credentials directly from your `.env`:

```php
use RetroAchievements\RetroClient;

RetroClient::getGame(gameId: 1);
```

### Via the client directly

Useful when working with multiple accounts or custom credentials:

```php
use RetroAchievements\Data\AuthData;
use RetroAchievements\Models\RetroAchievements;

$auth = new AuthData(
    username: 'your_username',
    webApiKey: 'your_api_key',
);

$client = new RetroAchievements($auth);
$client->getGame(gameId: 1);
```

You can also use the default credentials from config:

```php
$auth = new AuthData(...config('retro-achievements.credentials'));
```

---

## ⚙️ HTTP options

Requests use these settings (all in `config/retro-achievements.php`, under `http`):

| Key | Env | Default | Meaning |
| --- | --- | --- | --- |
| `timeout` | `RA_HTTP_TIMEOUT` | `10` | Seconds to wait for the API. Laravel's own default is 30, so this is stricter than before. |
| `retries` | `RA_HTTP_RETRIES` | `0` | Extra attempts after a connection failure, a 429 (rate limit) or a 5xx answer. `0` means no retries (same as before). 401/404 are never retried. |
| `retry_sleep_ms` | `RA_HTTP_RETRY_SLEEP_MS` | `100` | Milliseconds between attempts. |

---

## 🧯 Errors

- Unknown game: `getGame()` throws `NotFoundException` when the API answers with an empty list (RetroAchievements replies HTTP 200 and `[]` for an id that does not exist). Other endpoints are unchanged.
- API unreachable or timed out: `ConnectionFailedException`. Its message is generic on purpose, because the original one contains the request URL, and the URL contains your API key.
- A 200 answer that is not valid JSON: `GenericException('Invalid JSON response')`.

### Exception types

`RetroAchievements\Exceptions\RetroAchievementsException` is an **interface**, not a base class: it does not extend `Throwable`, so you can catch it but you cannot `extends` it or rely on `getMessage()` through that type. Every exception thrown by the package implements it, and each one extends PHP's `Exception`:

| Exception | When |
| --- | --- |
| `ConnectionFailedException` | The API could not be reached (network error, timeout). |
| `NotFoundException` | HTTP 404, or `getGame()` with an unknown id. |
| `UnauthorizedException` | HTTP 401 (bad username or API key). |
| `GenericException` | Any other error status, or a body that is not valid JSON. |

```php
use RetroAchievements\Exceptions\RetroAchievementsException;

try {
    RetroClient::getGame(gameId: 1);
} catch (RetroAchievementsException $e) {
    // $e is one of the four exceptions above; at runtime it is also an Exception.
}
```

PHP's own `InvalidArgumentException` is still thrown for invalid arguments (`getGameRankAndScore()` `$type`, `getClaims()` `$claimKind`).

---

## 🗺️ Response mapping

By default, the package maps responses to typed DTOs. You can switch to raw responses via `.env`:

```env
# Default — typed DTOs via spatie/laravel-data
RA_DTO_MAPPING=true
RA_RAW_PROPERTIES=false

# Raw responses — disable DTO mapping first
RA_DTO_MAPPING=false
RA_RAW_PROPERTIES=true
```

> `RAW` mapping only works when `RA_DTO_MAPPING` is set to `false`.

---

## 📚 Available methods

This package covers all endpoints from the [RetroAchievements API](https://api-docs.retroachievements.org/getting-started.html). See [`RetroClient`](src/RetroClient.php) for the full method list.

---

## 🧪 Testing

```bash
composer test
```

---

## Contributing

Contributions are welcome!

- 🐛 **Report bugs** via [GitHub Issues](https://github.com/gboquizosanchez/retroachievements/issues/new)
- 💡 **Suggest features** or improvements
- 🔧 **Submit pull requests** with fixes or enhancements

---

## Credits

- **Author**: [Germán Boquizo Sánchez](mailto:germanboquizosanchez@gmail.com)
- **Contributors**: [View all contributors](../../contributors)

---

## 📄 License

This package is open-source software licensed under the [MIT License](LICENSE.md).
