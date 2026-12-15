# 1.0.0-beta6

This release adds a hit-location view on player profiles, a server requirements check at the start of the installer, a safer "delete inactive players" tool, Steam avatars in the player ranking, and moves all MyISAM tables to InnoDB, plus faster chat and activity-chart queries. It includes three database migrations (see Upgrade notes).

## Highlights

- Player profiles show where the player's shots land: a body silhouette with the share of hits on head, chest, stomach, arms and legs.
- The installer checks the server (PHP version, extensions, writable folders) before anything else.
- "Delete inactive players" no longer removes players who have play time, and it now also removes their related rows.
- All MyISAM tables are converted to InnoDB. Website reads are no longer blocked while the daemon writes events.
- Faster chat page and server activity charts.
- Steam avatars in the player ranking, synced in batches and stored in the database.

## Player pages

- New "Hitbox" card in the General tab, next to the statistics summary. Each body zone is shaded by how often it is hit and shows its percentage. A table beside it gives the exact hit count and share for each zone, plus the total. Hover a zone to see its count.
- Data comes from `hlstats_Events_Statsme2`, summed over all weapons and the whole stored history. Players with no hit data see "No data".

## Installer

- New first step, "Requirements", at `/install`:
  - PHP 8.3 or later.
  - PHP extensions `pdo_mysql`, `mbstring`, `openssl`, `ctype`, `fileinfo`, `tokenizer` and `xml`.
  - `storage`, `bootstrap/cache` and `.env` writable.
  - `database/install.sql` present.
  - `gd` is listed as optional (needed for signature images).
- Failed required checks are marked ✘ and block the next step, including when someone opens step 1 directly. Fix them and click "Re-check".
- The former first step (database settings) moves to `/install/step1`.
- `install.sql` now creates every table as InnoDB.

## Performance

- The chat page and the "last kill" time on the home page sort by event ID instead of event time. The order is the same, but MySQL reads the primary key instead of sorting the whole table.
- New index `serverId_eventTime` on `hlstats_Events_Frags`. It speeds up the server activity chart and the admin dashboard kill charts.

## Steam avatars

- `hlstats:steam-sync` works again. It used to read a `steamId` column that does not exist, so it synced nothing.
- Avatars are now stored in the new `hlstats_SteamProfiles` table instead of the cache, so `cache:clear` and `optimize:clear` no longer remove them.
- The sync asks Steam for 100 players per `GetPlayerSummaries` call, waits 1 second between calls and handles at most 5,000 players per run (`--limit`). It refreshes avatars older than 7 days (`--force` refreshes all of them), and stops on a Steam error (HTTP 429 or timeout) so the next hourly run can resume.
- The player ranking (overall and per game/server) now shows each player's Steam avatar, or their initial when none is stored yet. Each page loads its avatars with one query.
- Requires `STEAM_API_KEY`. Without it the sync does nothing, and avatars are still fetched one by one when a profile is opened.

## Admin panel

- Admin > Tools > "Delete inactive players":
  - Only removes players with 0 kills, 0 deaths **and no play time**. Players in modes such as zombie escape, who can have real play time without kills, are kept.
  - Also removes the players' rows in 24 related tables (names, unique IDs, history, awards, ribbons, events). Leftover unique IDs used to make the daemon reuse a player ID that no longer existed.
  - Bans and account links (`hlstats_Users`, `users`) are kept on purpose.
  - Runs in a transaction, in batches of 1,000 players.

## Database

- New migration `2026_12_15_000001_convert_myisam_tables_to_innodb` converts every MyISAM table to InnoDB (`ROW_FORMAT=DYNAMIC`).
- MEMORY tables (`hlstats_Livestats`) are left as they are.
- The migration only touches tables that are still MyISAM, so you can re-run an interrupted run safely.
- It cannot be rolled back (`down()` does nothing).
- New migration `2026_12_15_000002_add_server_time_index_to_events_frags` adds the `serverId_eventTime` index online (`ALGORITHM=INPLACE, LOCK=NONE`), after the InnoDB conversion. It skips the index if it already exists, and `down()` removes it.
- `install.sql` creates the index on new installs.
- New migration `2026_12_15_000003_create_steam_profiles_table` creates `hlstats_SteamProfiles` (web-only, the daemon does not use it).

## Upgrade notes

Run these steps after pulling the release:

1. **Back up the database.** The conversion rewrites every MyISAM table.
2. Stop the HLStatsX daemon, or expect it to wait. Each table is locked while it is converted, and large event tables can take several minutes.
3. `php artisan migrate --force`
4. `php artisan view:clear`, and `php artisan config:cache` / `php artisan route:cache` if you cache them.
5. Restart the daemon.
6. Optional: `php artisan hlstats:steam-sync --limit=20000` fills every avatar now instead of over the next few hourly runs. The scheduler needs the usual cron entry (`* * * * * php artisan schedule:run`).

No Composer or npm changes since beta5. You do not need to rebuild assets.

## Tests

- New feature tests cover the installer requirements step and the inactive-player deletion (related rows removed, players with play time kept).
- New feature tests cover the batched avatar sync and serving stored avatars without calling Steam.

# 1.0.0-beta5

This release redesigns the whole public site and the admin panel on a shared design system, adds team-grouped live players, and removes the visitor theme picker. There is no database migration, but you must rebuild assets and reinstall Composer dependencies (see Upgrade notes).

## Highlights

- Full redesign of the public site and the admin panel (cards, stat tiles, tables, buttons, alerts), built with Tailwind 4 and Alpine.js, with lightweight custom page navigation.
- Live players are now grouped by team on the server page, the game page and the server list cards.
- Numbers, durations and dates follow the visitor's locale everywhere.
- The RCON password is no longer shown in the server edit form.

## Public site

- Numbers use the visitor's locale separators (for example French "17 213" and "24,09"), through a new global helper `format_number()`.
- Ratios are shown with 2 decimals and percentages with 1 decimal.
- Play time is shown as readable text ("1 h 55 min", "40 j 2 h" in French) instead of "0d 01:55:33h", through a new helper `format_duration()`.
- Dates are localized (for example "5 novembre 2026 21:30") on player profiles, history pages, bans, chat and content pages.
- Back links use an icon instead of an arrow character.
- Home: the "Full ranking" link now opens the all-games ranking instead of one server's game.
- Player ranking gains an "All games" option with a Game column.

## Player pages

- Cleaner profile header, translated labels without legacy asterisks.
- Stat tiles use 2 columns on mobile.
- The global awards list is limited to 10 entries with a "View all awards" link.
- The aliases table shows readable play time.
- Events history: event descriptions are translated ("Killed X with weapon", "Left the game").
- Events history: the opponent name links to their profile, and headshots get a badge.

## Clans / Servers / other pages

- Clans: readable play time and locale formatting; activity bars restyled (no red sliver at 0%).
- Server list: the live player list on each card shows 8 rows plus a "+N more players" link instead of a clipped scroll area.
- Server list: the column header explains the kills / deaths score.
- Teams: live players are grouped by team (name, colour and order from `hlstats_Teams`).
- Teams: each team header shows player count, kills and, for CT/Terrorist teams, rounds won on the current map.
- Teams: on server and game pages, teams sit side by side on wide screens, with a Deaths column and players sorted by kills.
- Live API `/api/v1/live/servers` now includes each player's `team` and a `teams` list per server. Existing fields are unchanged.
- Awards, ranks, ribbons and roles pages: images now load when no `?game=` filter is set.
- Image files whose name starts with "#" are now URL-encoded.
- If both an image and its fallback are missing, the image is hidden instead of showing a broken icon.
- Role cards have equal height.

## Admin panel

- New admin shell: grouped sidebar navigation (super-admin items only shown to super admins) and a page header with action buttons.
- Redesigned login and password-migration screens.
- Redesigned dashboard: stat tiles, activity chart, top games.
- All create/edit forms are displayed as cards.
- About 380 admin interface strings are now translatable (English/French).
- Server edit form: the RCON password is never shown again. Leave the field blank to keep the current password, or tick "Remove the RCON password" to clear it.

## Mobile

- Compact one-line cookie notice on phones (desktop unchanged).
- Long text cells (descriptions, chat messages, ban reasons, notes) appear under their label in stacked tables.
- Fixed the admin mobile menu appearing under the header; the admin menu is now a drawer.
- No horizontal overflow on the 36 public pages tested at 390 px width.

## Breaking changes

- The visitor theme picker was removed. Every visitor sees the theme activated by an admin in Admin > Themes.
- The public route `/theme/{slug}` no longer exists and returns 404.
- The theme preference cookie is no longer read.

## Upgrade notes

Run these steps after pulling the release:

1. `composer install`. The new `app/helpers.php` is autoloaded through the `files` entry in `composer.json`. Skipping this causes "Call to undefined function format_number()".
2. `npm ci && npm run build` to build the new CSS and JS assets.
3. `php artisan view:clear`, and `php artisan config:cache` / `php artisan route:cache` if you cache them.

No database migration is needed.

## Dependencies

- laravel/framework 13.19.0 to 13.46.0
- symfony 8.1 to 8.2.1
- nesbot/carbon 3.13.0 to 3.15.2
- league/commonmark 2.10.1 to 2.10.11
- league/flysystem 3.35.2 to 3.36.0
- vite 8.1.3 to 8.4.2
- tailwindcss 4.3.2 to 4.3.5
- alpinejs 3.15.12 to 3.17.6

## Tests

- New feature tests cover `format_number` / `format_duration`, the RCON password keep/replace/clear behaviour, and the removed theme route.
