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
