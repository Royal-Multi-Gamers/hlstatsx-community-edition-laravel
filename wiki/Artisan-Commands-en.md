# Artisan Commands and Scheduler

[🇫🇷 Français](Artisan-Commands) · 🇬🇧 English

Project CLI commands and tasks executed by the Laravel scheduler.

## Scheduled Tasks

The scheduler must be triggered every minute by the system cron (see [Installation](Installation-en#cron-scheduler)). Definition: `routes/console.php`.

| Command | Frequency | Description |
|----------|-----------|-------------|
| `hlstats:check-servers` | Every 5 min | Checks the online status of servers |
| `hlstats:steam-sync` | Every hour (`withoutOverlapping`) | Synchronizes Steam avatars |
| `hlstats:update-geoip` | Every 15 min (`withoutOverlapping`) | Geolocates players without a country |
| `hlstats:compute-awards` | Daily at 00:05 | Calculates daily awards |
| `hlstats:prune-events --days=90` | Weekly | Purges old events |
| `location:update` | Monthly | Updates the MaxMind GeoIP database |

## HLStatsX Commands

| Command | Options | Role |
|----------|---------|------|
| `hlstats:check-servers` | none | UDP A2S_INFO ping of visible servers (or game's custom HTTP API) |
| `hlstats:steam-sync` | `--limit=5000`, `--force` | Steam avatars |
| `hlstats:update-geoip` | `--all`, `--limit=0`, `--chunk=500` | Player IPs to country/city/coordinates |
| `hlstats:compute-awards` | `--date=YYYY-MM-DD` | Daily awards |
| `hlstats:prune-events` | `--days=90` | Event purging |
| `hlstats:check-update` | `--fresh`, `--json` | Checks for a new release on GitHub |
| `hlstats:debug-custom-query {game}` | argument: game code | Diagnoses the custom HTTP API for max-players of a game |
| `location:update` | none | Updates the MaxMind database (`stevebauman/location` package) |

### `hlstats:check-servers`

Updates `last_event` for reachable servers and displays their status.

```text
192.168.1.10:27015 — online
192.168.1.11:27015 — offline
Done. 1/2 servers online.
```

Games with a custom HTTP API (for example BattleBit) are queried via this API, which can also update `max_players`.

### `hlstats:steam-sync`

Synchronizes **only Steam avatars**, in the `hlstats_SteamProfiles` table (`steamId64`, `avatar`, `updated_at`).

```bash
php artisan hlstats:steam-sync
php artisan hlstats:steam-sync --limit=1000   # default: 5000 players per run
php artisan hlstats:steam-sync --force        # also refreshes recent avatars
```

- Batches of 100 SteamID64 per `GetPlayerSummaries` call, 1 second between calls.
- Top-ranked players first; avatars less than 7 days old are ignored (unless `--force`).
- Stops at the first Steam error (429, timeout): the next run resumes.
- Requires `STEAM_API_KEY` ([Configuration](Configuration-en#steam)); without a key, the command does nothing.
- Since avatars are stored in the database, `cache:clear` and `optimize:clear` do not delete them.

### `hlstats:compute-awards`

```bash
php artisan hlstats:compute-awards
php artisan hlstats:compute-awards --date=2025-01-15
```

Updates `d_winner_id`, `d_winner_name` and `d_winner_count` in `hlstats_Awards`:

- type `W`: best player per weapon (cumulative kills in `hlstats_PlayerWeapons`);
- other types: best player per action of the day (`hlstats_Events_Actions`).

### `hlstats:prune-events`

```bash
php artisan hlstats:prune-events --days=60
```

Deletes rows older than `--days` in `hlstats_Events_Frags`, `hlstats_Events_Connects`, `hlstats_Events_Chat` and `hlstats_Events_PlayerActions`.

> [!WARNING]
> Deletion is permanent and affects daemon data: back up before reducing `--days`.

### `hlstats:update-geoip`

Replicates the Perl daemon geocoding: populates `city`, `state`, `country`, `flag`, `lat`, `lng` in `hlstats_Players` from `lastAddress`, using `database/maxmind/GeoLite2-City.mmdb`. If the file is missing, run `php artisan location:update` (MaxMind key required, see [Configuration](Configuration-en#geoip-maxmind)).

## Useful Laravel Commands

```bash
php artisan optimize:clear   # clear all caches
php artisan optimize         # regenerate production caches
php artisan schedule:list    # list scheduled tasks
php artisan migrate --force  # apply migrations (after an update)
```

← [Home](Home-en)
