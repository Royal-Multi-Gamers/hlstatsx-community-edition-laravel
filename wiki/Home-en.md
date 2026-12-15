# HLStatsX Community Edition — Laravel Rebase

[🇫🇷 Français](Home) · 🇬🇧 English

Complete rewrite of the HLStatsX:CE PHP 5 frontend in **Laravel 13**. The original MySQL schema and Perl daemon remain compatible: the daemon continues to populate the database, while this frontend displays and manages it.

Current version: **1.0.0-beta6** — license **GPL v2**.

> [!NOTE]
> The Perl daemon scripts are from [SnipeZilla/HLSTATS-2](https://github.com/SnipeZilla/HLSTATS-2).

## Tech Stack

| Layer   | Technology |
|----------|-------------|
| Framework | Laravel 13 (PHP 8.3+) |
| Frontend | Blade + Vite 8 + Tailwind CSS 4.3 + Alpine.js 3.15 (custom SPA router) |
| Charts | Chart.js 4.5 |
| Maps | Leaflet 1.9 + OpenStreetMap |
| Authentication | `admin` guard on `hlstats_Admins` (password or Steam account), `web` guard for visitor Steam accounts |
| Cache / sessions | Choice of: `database` (default in `.env.example`), `file`, or Redis (predis 3.5) |
| GeoIP | MaxMind GeoLite2 (geoip2 3.3, `stevebauman/location`) |
| i18n | JSON files in `lang/` (EN / FR), automatic detection |
| Tests | Pest 4.7 |

## Wiki Pages

| Page | Content |
|------|---------|
| 🚀 [Installation](Installation-en) | Prerequisites, `/install` wizard, updates |
| ⚙️ [Configuration](Configuration-en) | `.env` variables and production optimization |
| 🧱 [Architecture](Architecture-en) | Project structure, models, services, authentication |
| 🌐 [Frontend Pages](Frontend-Pages-en) | Public pages |
| 🛠️ [Admin Panel](Admin-Panel-en) | Management via `/admin` |
| 🎨 [Theme System](Themes-en) | Built-in themes and customization |
| ⏱️ [Artisan Commands](Artisan-Commands-en) | CLI commands and scheduled tasks |
| 🔌 [API](API-en) | Public JSON endpoints |
| 🎮 [In-game Overlay](Ingame-Overlay-en) | MOTD/HUD interface for servers |
| 📣 [Discord Notifications](Discord-Release-Notifications-en) | GitHub Release announcements on Discord |

## Compatibility with the Perl Daemon

Tables and columns used by the daemon are **never renamed or deleted**. The project only adds compatible tables, indexes, and columns (for example `hlstats_SteamProfiles`, `hlstats_Pages`, the `steam_id` column in `hlstats_Admins`, the `(serverId, eventTime)` index in `hlstats_Events_Frags`) and converts MyISAM tables to InnoDB.

> [!IMPORTANT]
> After each update, run `php artisan migrate --force`: see [Installation](Installation-en#update).
