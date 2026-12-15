# Admin Panel

[🇫🇷 Français](Admin-Panel) · 🇬🇧 English

The admin panel is accessible at `/admin`. It uses the `admin` guard (`hlstats_Admins` table) and a common layout: grouped sidebar, page header with action buttons, and card-based forms. On mobile, the menu becomes a drawer. The interface is translated into English and French.

## Login

| Route | Role |
|-------|------|
| `GET/POST /admin/login` | Login with username and password |
| `GET/POST /admin/migrate-password` | Migration of an old `hlstats_Users` account (MD5 password) to bcrypt |
| `POST /admin/logout` | Logout |

An admin can also log in with Steam: their SteamID64 is stored on their `hlstats_Admins` entry (see [Admin Users](#admin-users)). The "Link my Steam account" button in the sidebar links the Steam account of an already logged-in admin.

## Access Levels

| Level | Access |
|--------|-------|
| Super admin (`accessLevel = superadmin`) | All sections |
| Admin (`accessLevel = admin`) | "Content", "Game Data" sections, and non-restricted configuration sections |

> [!WARNING]
> The sections marked **super admin** below (options, admin accounts, pages, themes, tools, update) affect the entire installation: theme injected on every page, destructive tools, code updates. They are hidden from the sidebar and refused server-side for other admins.

## Sections

The sidebar groups entries as follows.

### Content

| Section | URL | Actions |
|---------|-----|---------|
| Players | `/admin/players` | List, edit (nickname, clan, skill, flag, `hideranking`), delete, reset skill, merge two profiles |
| Clans | `/admin/clans` | List, edit, delete |
| Servers | `/admin/servers` | Full CRUD (IP, port, name, game, public address, RCON) |
| Games | `/admin/games` | CRUD and game duplication |
| Weapons | `/admin/weapons` | Edit (name, damage modifier), delete |
| Bans | `/admin/bans` | List, create (SteamID, reason, duration), lift a ban |
| Voice Servers | `/admin/voicecomm` | CRUD for TeamSpeak 3 and Discord servers displayed on [`/voicecomm`](Frontend-Pages-en) |

> [!NOTE]
> In the server form, the RCON password is never re-displayed. Leave the field empty to keep it, or check "Remove the RCON password" to clear it.

### Game Data

| Section | URL | Role |
|---------|-----|------|
| Ranks | `/admin/ranks` | Ranks assigned based on kill count |
| Teams | `/admin/teams` | In-game teams (name, color, order), used to group players live |
| Roles | `/admin/roles` | In-game roles |
| Actions | `/admin/actions` | Bonus actions and associated skill |
| Awards | `/admin/awards` | Prizes: type `W` (weapon), `1` (player action), `2` (player vs player action) |
| Ribbons | `/admin/ribbons` | Ribbons (visual achievements) |

### Configuration

| Section | URL | Access | Role |
|---------|-----|-------|------|
| Options | `/admin/options` | super admin | Global options for `hlstats_Options` (site name, links, navigation, award columns, map region, etc.) |
| Admin Users | `/admin/admin-users` | super admin | Admin accounts |
| Pages | `/admin/pages` | super admin | Editable pages (see below) |
| Clan Tags | `/admin/clan-tags` | admin | Patterns for automatic clan detection in nicknames |
| Host Groups | `/admin/host-groups` | admin | Grouping IPs under a logical name |
| Server Config | `/admin/server-config` | admin | Server-specific settings, with "populate defaults" |

#### Admin Users

Creation and editing of an account (`hlstats_Users` + `hlstats_Admins`). The chosen level is synchronized to `hlstats_Admins`, which is read by the guard:

| Level | Effect |
|--------|-------|
| `100` (Administrator) | Super admin |
| `80` (Restricted) | Standard admin |
| `0` (No Access) | The `hlstats_Admins` entry is deleted: no more access to the panel |

A SteamID64 (format `7656119XXXXXXXXXX`) can be provided for Steam login; a Steam-only account does not need a password. A password must be at least 12 characters long.

#### Pages

Content pages stored in `hlstats_Pages` (one row per `slug` and language): privacy policy (`/privacy`), cookies (`/cookies`), legal notices (`/legal`) and custom pages (`/pages/{slug}`). Each page has a title, a body, a language, an order, a published status, and a footer display option. If the visitor's language does not exist, the site falls back to English.

### System

| Section | URL | Access | Role |
|---------|-----|-------|------|
| Themes | `/admin/themes` | super admin | Active site theme, see [Themes](Themes-en) |
| Tools | `/admin/tools` | super admin | See below |
| Update | `/admin/update` | super admin | Update from the latest GitHub release |

#### Tools

| Tool | Effect |
|-------|-------|
| Optimize database | `OPTIMIZE TABLE` on main tables |
| Reset a game | Resets statistics for a game and deletes its events; confirmation by typing `RESET` |
| Delete inactive players | See warning below; confirmation by typing `DELETE` |
| Full or partial reset | Erases selected data, globally or for a specific game |
| Reset collations | Converts tables and columns to `utf8mb4_unicode_ci` (useful after migration from HLstats(X)) |

Confirmation words are accepted in English and in the active interface language.

> [!WARNING]
> "Delete inactive players" only removes players with **0 kills, 0 deaths, and 0 playtime** (players in kill-less modes, such as zombie escape, are kept) and cleans their rows in 24 related tables (names, unique identifiers, history, awards, ribbons, events). Bans and account links (`hlstats_Users`, `users`) are preserved. The operation runs in a transaction, in batches of 1,000 players. Back up the database before any destructive tool.

#### Update

The screen follows the steps live: downloading the release, extraction, file copying, database migrations, `composer install`, cache rebuilding. `.env`, `storage`, `.git`, `vendor`, `node_modules`, and `public/storage` are never overwritten.

## Dashboard — `/admin`

Statistics tiles (players, clans, servers, games, total kills, active bans), version banner with link to update when a release is available, kill and connection charts (selectable period), and game ranking.

---

← [Home](Home-en)
