# Configuration

[🇫🇷 Français](Configuration) · 🇬🇧 English

All configuration is handled through the `.env` file at the project root (template: `.env.example`).

## Application

```dotenv
APP_NAME="HLStatsX: CE"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://stats.example.com
APP_LOCALE=fr
APP_INSTALLED=true
```

| Variable | Role |
|----------|------|
| `APP_DEBUG` | `false` in production |
| `APP_LOCALE` | Fallback language (`en`, `fr`) when the visitor's browser does not specify an available one |
| `APP_INSTALLED` | `true` locks the `/install` wizard (see [Installation](Installation-en#locking-the-wizard)) |

## Database

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=hlstats
DB_USERNAME=hlstats
DB_PASSWORD=secret
```

## Cache, sessions and queue

`.env.example` uses `database` for all three; Redis is optional.

```dotenv
CACHE_STORE=redis
SESSION_DRIVER=redis
QUEUE_CONNECTION=database

REDIS_CLIENT=predis
REDIS_HOST=127.0.0.1
REDIS_PORT=6379
REDIS_PASSWORD=null
```

## Steam

```dotenv
STEAM_API_KEY=VOTRE_CLE_STEAM
```

The key is required for avatar synchronization (`hlstats:steam-sync`, table `hlstats_SteamProfiles`). Without a key, synchronization does nothing and the avatar is retrieved when a profile is opened, via the public XML profile.

## GeoIP (MaxMind)

```dotenv
MAXMIND_LICENSE_KEY=
MAXMIND_USER_ID=
```

The GeoLite2-City database is read from `database/maxmind/GeoLite2-City.mmdb` (provided with the repository). The `location:update` command updates it (monthly via the scheduler) and requires the MaxMind license key. `hlstats:update-geoip` resolves player IPs using this file.

## Site options

```dotenv
HLSTATS_SITE_NAME="HLstatsX | My Community"
HLSTATS_SITE_SUBTITLE="Statistiques en temps réel"
HLSTATS_HISTORY_DAYS=28
```

The site name defined in **Admin > Options** (`hlstats_Options`) takes precedence over `HLSTATS_SITE_NAME`.

## Mail (optional)

Used for email verification and account deletion for Steam visitors.

```dotenv
MAIL_MAILER=smtp        # log | smtp | sendmail | php
MAIL_HOST=smtp.example.com
MAIL_PORT=587
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_FROM_ADDRESS=noreply@example.com
```

> [!TIP]
> `MAIL_MAILER=php` sends via PHP's `mail()` function (configured by `sendmail_path` / SMTP in `php.ini`), without a dedicated SMTP server.

## Built-in updates

```dotenv
GITHUB_TOKEN=
```

Optional: GitHub token used by `/admin/update` and `hlstats:check-update`. Without a token, the GitHub API is limited to 60 requests/hour per IP (5000 with a token, no scope required for public releases).

## Production optimization

```bash
php artisan optimize        # config, routes, views, events
php artisan optimize:clear  # to clear everything
```

> [!WARNING]
> After any modification to `.env`, run `php artisan optimize:clear` then `php artisan optimize`: the cached configuration is no longer read from `.env`.

← [Home](Home-en)
