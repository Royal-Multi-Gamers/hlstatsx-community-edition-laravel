# Frontend Pages

[🇫🇷 Français](Frontend-Pages) · 🇬🇧 English

The public site requires no authentication: only the [Steam](#steam-area) space and the [admin panel](Admin-Panel-en) do. Navigation happens without page reloads (custom SPA router), Chart.js and Leaflet are loaded on demand, and the interface is responsive down to 320 px.

> [!NOTE]
> The routes below are those from `routes/web.php`. JSON endpoints are described in [API](API-en) and the MOTD overlay in [Ingame-Overlay](Ingame-Overlay-en).

## Overview

| Page | URL | Content |
|------|-----|---------|
| Home | `/` | Global statistics, live servers, recent activity, charts, top players, games, world map, voice server |
| Players | `/players` | Overall or per-game ranking |
| Player profile | `/players/{id}` | Full profile (see below) |
| Clans | `/clans`, `/clans/{id}` | Ranking and clan details |
| Servers | `/servers`, `/servers/{id}` | List, details, connected players |
| Game | `/game/{code}` | Dedicated page for a game |
| Weapons | `/weapons`, `/weapons/{code}` | Ranking and top players per weapon |
| Maps | `/maps`, `/maps/{map}` | Ranking and top players per map |
| Chat | `/chat` | In-game messages, paginated, filterable by game |
| Countries | `/countries`, `/countries/clans`, `/countries/clans/{flag}` | Rankings by country |
| Awards | `/awards`, `/awards/{id}/detail`, `/awards/rank/{id}`, `/awards/ribbon/{id}` | Prizes, ranks, and ribbons |
| Roles | `/roles`, `/roles/{code}` | In-game roles and their top players |
| Actions | `/actions`, `/actions/{id}` | Bonus actions and their top players |
| Bans | `/bans` | Public list of banned players |
| Voice servers | `/voicecomm` | Discord, TeamSpeak servers, and Steam group (`/voicecomm/discord/{id}`, `/voicecomm/teamspeak/{id}`, `/voicecomm/steam/{id}`) |
| Search | `/search` | Global search |
| Help | `/help` | Introduction, skill system, in-game commands |
| Editable pages | `/privacy`, `/cookies`, `/legal`, `/pages/{slug}` | Content managed in [Admin → Pages](Admin-Panel-en#pages) |

Numbers, durations, and dates follow the visitor's language (`en` or `fr`).

## Players

`/players` accepts the following parameters:

| Parameter | Description |
|-----------|-------------|
| `game` | Game code (empty: all games, with a Game column) |
| `search` | Search by nickname |
| `sort` | `skill` (default), `kills`, `deaths`, `headshots`, `connection_time`, `kd_ratio`, `hs_percent`, `accuracy` |
| `country` | Country code |
| `period` | `0` global (default), `1` yesterday, `2` last weekend, `3` last 7 days, `4` last 28 days |

Each row displays the player's Steam avatar (or their initial), for both overall and per-game or per-server rankings. Avatars come from the `hlstats_SteamProfiles` table, populated by [`hlstats:steam-sync`](Artisan-Commands-en). A map of the top 500 geolocated players accompanies the list.

### Player profile

`/players/{id}` displays a header (avatar, statistics tiles) followed by five tabs:

| Tab | Content |
|--------|---------|
| General | Profile, **Hitbox** map, statistics summary, trend, forum signature, ranks, awards, aliases |
| Teams and actions | Chosen teams, actions, player-vs-player actions |
| Weapons | Statistics per weapon |
| Maps and servers | Performance per map and per server |
| Killstats | Skill evolution over 30 days, main victims and killers |

The Hitbox map is a silhouette where each impact zone (head, torso, belly, arms, legs) is colored according to the share of shots received, with a table of the exact number of hits. It reads from `hlstats_Events_Statsme2`, covering all weapons and the entire history; without data, it displays "No data".

Related pages: `/players/{id}/events` (frag history), `/players/{id}/sessions`, `/players/{id}/awards`, `/players/{id}/chat`.

### Forum signature

`/players/{id}/signature.png` returns a 400×75 PNG image generated on the fly (GD + FreeType), intended for forum signatures: game logo, flag, nickname (prefixed with the clan tag), rank, then skill, kills, deaths, K:D, accuracy, and headshot percentage.

- Background: `hlstatsimg/games/{game}/sig/{1..11}.png`, with a fallback to `hlstatsimg/sig/{1..11}.png`. The number is derived from the `playerId`, or forced with `?background=N` (`?bg=N` accepted, bounded to 1-11).
- Response cached for 5 minutes on both the server and client side (`Cache-Control: public, max-age=300`).
- The ready-to-copy BBCode is displayed on the player profile.

> [!WARNING]
> The PHP extension **GD compiled with FreeType** is required. Without it, the route responds with `503` and logs an explicit error rather than serving a broken image.

## Clans, servers, weapons, maps

- **Clans**: sorted by `avg_skill` (default), `kills`, `deaths`, `headshots`, `members_count`, `total_connection_time`, `name`, `tag`. The details page offers tabs for Members, Weapons, Maps, Teams, and Actions.
- **Servers**: cards with online/offline status and connected players grouped by team. The details page adds a Chart.js activity graph. `/servers/{id}/status` returns JSON with `online`, `act_players`, `max_players`, and `act_map`.
- **Weapons** and **Maps**: rankings by kills and headshots; the details page lists the top players (frags, headshots, HPK).

## Steam Area

| URL | Role |
|-----|------|
| `/auth/steam` | Initiates Steam OpenID login |
| `/account` | Connected player's space: account email (confirmed via link), profile update, account deletion |

Account deletion is performed via a signed link sent by email. An administrator logged in with a password who connects via Steam links their Steam account to their admin entry (see [Admin-Panel](Admin-Panel-en#admin-users)).

## Legacy redirect — `/hlstats.php`

URLs from the old HLstatsX interface are still indexed by Google and present in forum signatures. They therefore respond with **301** (permanent redirect, so the index consolidates on the new URL) or **404** for removed modes, never by redirecting to the home page, which Search Console flags as a *soft 404* / "Page with redirect".

The `mode` parameter is case-insensitive. The `game`, `q`, `sort`, and `country` parameters are preserved during the redirect.

### Listing pages (301)

| `mode` | Destination |
|---|---|
| *(empty)*, `home`, `main`, `index` | `/` |
| `search` | `/search` |
| `players`, `top10` | `/players` |
| `clans` | `/clans` |
| `servers`, `livestats` | `/servers` |
| `weapons` | `/weapons` |
| `maps` | `/maps` |
| `actions` | `/actions` |
| `awards`, `ribbons` | `/awards` |
| `chat` | `/chat` |
| `countries` | `/countries` |
| `bans`, `cheaters` | `/bans` |
| `roles` | `/roles` |
| `help` | `/help` |

### Detail pages (301)

| `mode` | Parameter | Destination |
|---|---|---|
| `playerinfo`, `player` | `player` | `/players/{id}` |
| `claninfo`, `clan` | `clan` | `/clans/{id}` |
| `serverinfo`, `server` | `server` | `/servers/{id}` |
| `awardinfo` | `award` | `/awards/{id}/detail` |
| `weaponinfo`, `weapon` | `weapon` | `/weapons/{code}` |
| `roleinfo`, `role` | `role` | `/roles/{code}` |
| `mapinfo`, `map` | `map` | `/maps/{map}` |
| `gamepage`, `game` | `game` | `/game/{code}` |

A missing, empty, non-numeric, or negative identifier results in a **404**.

### Special cases

- `mode=playersig&player={id}` is **not** a redirect: it serves the signature image directly.
- Any other `mode` (`rss`, `trend`, `herotracker`, `statsme`…) responds with **404**.

```text
/hlstats.php?mode=players&game=cstrike   →  301  /players?game=cstrike
/hlstats.php?mode=playerinfo&player=7212 →  301  /players/7212
/hlstats.php?mode=playersig&player=7212  →  200  image/png
/hlstats.php?mode=rss                    →  404
```

## Error pages

Custom views in `resources/views/errors/`, all set to `noindex`:

| Code | View | Rendering |
|---|---|---|
| 403 | `errors/403` | Full layout |
| 404 | `errors/404` | Full layout + search field |
| 410 | `errors/410` | Full layout |
| 419 | `errors/419` | Full layout |
| 429 | `errors/429` | Full layout |
| 500 | `errors/500` | **Standalone** |
| 503 | `errors/503` | **Standalone** |

> [!NOTE]
> The 500 and 503 pages are intentionally standalone: they do not use the database, cache, or Vite manifest. The main layout queries `hlstats_Options` via the header; using it here would trigger a second exception when these dependencies are down.

## SEO and language

- **`robots.txt`** is served by `SitemapController@robots` (and not by a static file) so that the `Sitemap:` line contains an absolute URL. `/admin`, `/install`, `/account`, `/auth/`, `/api/`, and `/ingame/` are excluded; `/hlstats.php` remains crawlable so Google can observe the 301s and 404s. The sitemap is at `/sitemap.xml`.
- **Language**: `POST /language/{locale}` switches the interface (`en` or `fr`) and returns to the previous page.

---

← [Home](Home-en)
