<h1 align="center">HLStatsX Community Edition — Laravel</h1>

<p align="center">
  A modern web frontend for <b>HLStatsX:CE</b>, rebuilt on <b>Laravel 13</b>.<br>
  Same database, same Perl daemon — a brand new site and admin panel.
</p>

<p align="center">
  <a href="https://github.com/Royal-Multi-Gamers/hlstatsx-community-edition-laravel/releases"><img src="https://img.shields.io/github/v/release/Royal-Multi-Gamers/hlstatsx-community-edition-laravel?include_prereleases&label=release" alt="Latest release"></a>
  <img src="https://img.shields.io/badge/PHP-8.3%2B-777BB4?logo=php&logoColor=white" alt="PHP 8.3+">
  <img src="https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white" alt="Laravel 13">
  <img src="https://img.shields.io/badge/Tailwind-4-06B6D4?logo=tailwindcss&logoColor=white" alt="Tailwind 4">
  <a href="LICENSE"><img src="https://img.shields.io/badge/license-GPL--2.0-blue" alt="GPL-2.0"></a>
</p>

<p align="center">
  <a href="#features">Features</a> ·
  <a href="#requirements">Requirements</a> ·
  <a href="#installation">Installation</a> ·
  <a href="#upgrading">Upgrading</a> ·
  <a href="#scheduler">Scheduler</a> ·
  <a href="wiki/Home-en.md">Wiki</a>
</p>

---

This project replaces the legacy PHP 5 web pages of HLStatsX:CE. It reads the same `hlstats_*` MySQL tables, so it runs next to your existing Perl daemon.

> [!NOTE]
> The Perl daemon scripts come from [SnipeZilla/HLSTATS-2](https://github.com/SnipeZilla/HLSTATS-2).

## Features

**Public site**
- Player, clan, server, weapon, map and award rankings, with Steam avatars
- Player profiles: history charts, weapons, maps, and a hit-location view (head, chest, stomach, arms, legs)
- Live server status, players grouped by team, activity charts and a world map
- Chat log, bans, country stats, player signature images
- Fast page navigation without full reloads, mobile layouts down to 320 px
- English and French, numbers and dates in the visitor's locale
- Old `hlstats.php?mode=…` links redirect to the new pages

**Admin panel** (`/admin`)
- Players, clans, servers, games, weapons, actions, awards, ranks, ribbons, teams, bans
- Admin users and roles, optional link to a Steam account
- Themes: 7 built-in themes, chosen by the admin
- Tools: inactive player cleanup, update check, editable pages

**In-game overlay**
- MOTD / HUD pages for game servers under `/ingame`

## Stack

| Layer | Technology |
|---|---|
| Framework | Laravel 13 · PHP 8.3+ |
| Frontend | Blade · Vite 8 · Tailwind CSS 4 · Alpine.js |
| Charts / maps | Chart.js · Leaflet + OpenStreetMap |
| Database | MySQL / MariaDB (existing HLStatsX schema) |
| GeoIP | MaxMind GeoLite2 |
| Tests | Pest 4 |

## Requirements

- PHP **8.3+** with `pdo_mysql`, `mbstring`, `openssl`, `ctype`, `fileinfo`, `tokenizer`, `xml` (`gd` optional, for signature images)
- Composer 2 and Node.js 20.19+ (or 22.12+)
- An existing HLStatsX:CE MySQL database
- Write access to `storage/`, `bootstrap/cache/` and `.env`
- Optional: Redis, a [Steam Web API key](https://steamcommunity.com/dev/apikey), a free [MaxMind](https://dev.maxmind.com/geoip/geolite2-free-geolocation-data) account for GeoLite2

## Installation

```bash
git clone https://github.com/Royal-Multi-Gamers/hlstatsx-community-edition-laravel.git
cd hlstatsx-community-edition-laravel

composer install --no-dev --optimize-autoloader
npm ci && npm run build

cp .env.example .env
php artisan key:generate
```

Then open **`/install`** in your browser. The wizard checks the server, asks for the database credentials, runs the migrations and creates the first super admin.

> [!IMPORTANT]
> `/install` needs no login. It locks itself once the wizard finishes or an admin account exists. To be safe, also add `APP_INSTALLED=true` to `.env` and run `php artisan config:clear`.

For production, also set `APP_ENV=production` and `APP_DEBUG=false`, then run `php artisan optimize`.

### Main `.env` settings

```dotenv
APP_INSTALLED=true

DB_HOST=127.0.0.1          # an IP is faster than a hostname
DB_DATABASE=hlstats

STEAM_API_KEY=             # Steam avatars
MAXMIND_USER_ID=            # GeoLite2, downloaded by location:update
MAXMIND_LICENSE_KEY=

HLSTATS_SITE_NAME="HLstatsX | My Community"
HLSTATS_HISTORY_DAYS=28

MAIL_MAILER=php            # or smtp, log…
```

See the [Configuration](wiki/Configuration-en.md) page for the full list.

## Upgrading

```bash
git pull
composer install --no-dev --optimize-autoloader
npm ci && npm run build
php artisan migrate --force
php artisan optimize
```

Read [RELEASE_NOTES.md](RELEASE_NOTES.md) first: some releases need extra steps.

> [!NOTE]
> The tables and columns used by the Perl daemon are never renamed or removed. Migrations only add tables, columns and indexes, and convert MyISAM tables to InnoDB.

## Scheduler

Add one cron entry:

```cron
* * * * * cd /path/to/hlstatsx-community-edition-laravel && php artisan schedule:run >> /dev/null 2>&1
```

| Command | Runs | Does |
|---|---|---|
| `hlstats:check-servers` | every 5 min | Pings servers for live status |
| `hlstats:update-geoip` | every 15 min | Fills in player countries and locations |
| `hlstats:steam-sync` | hourly | Fetches Steam avatars |
| `hlstats:compute-awards` | daily, 00:05 | Computes daily awards |
| `hlstats:prune-events` | weekly | Deletes events older than 90 days |
| `location:update` | monthly | Refreshes the GeoLite2 databases |

More in [Artisan commands](wiki/Artisan-Commands-en.md).

## Documentation

| Page | Content |
|---|---|
| [Installation](wiki/Installation-en.md) | Step-by-step setup, web server config |
| [Configuration](wiki/Configuration-en.md) | `.env` variables and options |
| [Architecture](wiki/Architecture-en.md) | Folders, services, models |
| [Frontend pages](wiki/Frontend-Pages-en.md) | Every public page |
| [Admin panel](wiki/Admin-Panel-en.md) | Everything under `/admin` |
| [Themes](wiki/Themes-en.md) | Built-in themes and custom themes |
| [Artisan commands](wiki/Artisan-Commands-en.md) | Scheduled tasks and CLI |
| [API](wiki/API-en.md) | Internal JSON endpoints |
| [In-game overlay](wiki/Ingame-Overlay-en.md) | MOTD / HUD for game servers |
| [Discord notifications](wiki/Discord-Release-Notifications-en.md) | Release announcements on Discord |

Every page is also available in French ([Accueil](wiki/Home.md)).

## License

[GPL-2.0](LICENSE), like the original HLStatsX:CE.
