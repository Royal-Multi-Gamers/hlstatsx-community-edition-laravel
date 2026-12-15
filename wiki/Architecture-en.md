# Architecture

[🇫🇷 Français](Architecture) · 🇬🇧 English

Code organization, Eloquent models, services, and authentication. The Laravel application is located at the **root** of the repository.

## Project structure

```text
hlstatsx-community-edition-laravel/
├── app/
│   ├── Auth/HlstatsAdminProvider.php   # Admin authentication provider
│   ├── Console/Commands/               # Artisan commands (see Artisan-Commands)
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/                  # Admin panel
│   │   │   ├── Frontend/               # Public pages and JSON API
│   │   │   ├── Auth/                   # Breeze controllers
│   │   │   ├── InstallController.php   # /install wizard
│   │   │   └── LocaleController.php
│   │   └── Middleware/                 # SetLocale, SyncSteamAdmin, EnsureNotInstalled,
│   │                                   # EnsureSteamUserAuthenticated, EnsureSuperAdmin
│   ├── Mail/PhpMailTransport.php       # MAIL_MAILER=php transport
│   ├── Models/                         # Eloquent models
│   ├── Providers/AppServiceProvider.php
│   └── Services/
├── database/
│   ├── install.sql                     # Schema imported by the wizard
│   ├── maxmind/                        # GeoLite2-City.mmdb
│   └── migrations/
├── lang/                               # en.json, fr.json
├── resources/
│   ├── css/ js/                        # Tailwind, Alpine, SPA router
│   ├── themes/                         # Built-in themes (JSON)
│   └── views/                          # admin, frontend, install, layouts, components
├── routes/                             # web.php, admin.php, auth.php, console.php
├── storage/app/themes/                 # Custom themes (runtime)
├── tests/                              # Pest
└── wiki/
```

## Eloquent models

The models map to the `hlstats_*` tables of the daemon.

| Model | Table |
|--------|-------|
| `Player` | `hlstats_Players` |
| `Clan`, `ClanMember`, `ClanTag` | `hlstats_Clans`, `hlstats_ClanMembers`, `hlstats_ClanTags` |
| `Server`, `ServerConfig` | `hlstats_Servers`, `hlstats_Servers_Config` |
| `Game`, `GameMap` | `hlstats_Games`, `hlstats_Maps_Counts` |
| `Weapon`, `Role`, `Team`, `Action` | `hlstats_Weapons`, `hlstats_Roles`, `hlstats_Teams`, `hlstats_Actions` |
| `Award`, `Rank`, `Ribbon`, `Ban` | `hlstats_Awards`, `hlstats_Ranks`, `hlstats_Ribbons`, `hlstats_Bans` |
| `EventKill`, `EventChat`, `EventConnect`, `EventAction` | `hlstats_Events_Frags`, `_Chat`, `_Connects`, `_Actions` |
| `PlayerUniqueId`, `PlayerWeapon`, `PlayerMap` | `hlstats_PlayerUniqueIds`, `hlstats_PlayerWeapons`, `hlstats_PlayerMaps` |
| `HostGroup`, `Country` | `hlstats_HostGroups`, `hlstats_Countries` |
| `Option` | `hlstats_Options` (key/value pairs) |
| `Admin` | `hlstats_Admins` (linked to a SteamID64 via `steam_id`) |
| `Page` | `hlstats_pages` (editable static pages) |
| `User` | `users` (visitors' Steam accounts) |

Tables added by the project, without a dedicated model: `hlstats_SteamProfiles` (Steam avatars, see [Artisan Commands](Artisan-Commands-en#hlstatssteam-sync)).

> [!NOTE]
> Tables and columns used by the Perl daemon are never renamed or deleted. Migrations only add compatible tables, indexes, and columns.

## Services

| Service | Role |
|---------|------|
| `StatsService` | Statistical queries: leaderboards, profiles, activity, live, awards |
| `ThemeService` | Loading/activating themes, CSS variables, ZIP import/export, duplication (active theme cached for 1 h) |
| `SteamService` | SteamID32 to SteamID64 conversion, avatars (`hlstats_SteamProfiles` table), nickname |
| `ServerStatusService` | UDP A2S_INFO ping, custom HTTP API per game |
| `GeoIPService` | IP to country/coordinates resolution via MaxMind |
| `AdminService` | Bans, profile merging, skill reset |
| `PlayerSignatureService` | PNG signature images (GD extension) |

`ThemeService` is a singleton registered in `AppServiceProvider`, which also applies the site name defined in `hlstats_Options`. The theme is selected only by the admin: see [Theme System](Themes-en).

## Authentication

| Guard | Table | Usage |
|-------|-------|-------|
| `web` | `users` | Visitors logged in via Steam (`/auth/steam`, `/account`) |
| `admin` | `hlstats_Admins` | Administrators of the `/admin` panel |

- Admin passwords are **bcrypt**. Legacy `hlstats_Users` accounts (MD5) are converted via `/admin/migrate-password`.
- An admin can be linked to a Steam account: the `SyncSteamAdmin` middleware then aligns the admin session with the logged-in Steam account.
- `superadmin` role required for sensitive settings (middleware `admin.superadmin`): admin accounts, themes, options, pages, data tools, update.

## Internationalization

- Translations: `lang/en.json`, `lang/fr.json`. Any new language is detected by adding a `lang/xx.json` file.
- `SetLocale` middleware: `?lang=xx` parameter, otherwise session, otherwise `Accept-Language` header, otherwise `APP_LOCALE`.
- Language change: `POST /language/{locale}`.

← [Home](Home-en)
