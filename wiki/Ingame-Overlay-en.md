# In-game Overlay

[🇫🇷 Français](Ingame-Overlay) · 🇬🇧 English

The in-game interface displays statistics in the MOTD or the embedded browser of game servers, using minimalist HTML pages. All routes are prefixed with `/ingame/` and are public.

## Routes

| URL | Content |
|-----|---------|
| `/ingame/players` | Top 20 players (nickname, kills, deaths, skill) |
| `/ingame/clans` | Top 20 clans |
| `/ingame/maps` | Top 20 maps (kills) |
| `/ingame/servers` | Servers (name, map, players) |
| `/ingame/weapons` | Top 20 weapons (kills, headshots) |
| `/ingame/statsme` | Player statistics |
| `/ingame/motd` | Top 10 players, for the message of the day |

## Parameters

| Parameter | Pages | Description |
|-----------|-------|-------------|
| `game` | all | Game code, for example `?game=cstrike` |
| `pid` | `statsme` | Player identifier (`playerId`) |
| `steamid` | `statsme` | Unique player identifier (`hlstats_PlayerUniqueIds`), filtered by `game` if provided |

`statsme` displays the name, kills, deaths, K/D ratio, skill, and headshots, with a link to the full profile. Without a matching `pid` or `steamid`, the page displays "Player not found".

## Layout

The layout `components/layouts/ingame.blade.php` is intentionally lightweight: inline CSS, no JavaScript, and right-aligned numeric columns (`.num`). It is suitable for the embedded browsers of Source games.

## Examples

```text
http://stats.example.com/ingame/motd?game=cstrike
http://stats.example.com/ingame/statsme?game=cstrike&steamid=<uniqueId>
```

> [!NOTE]
> Where to configure these URLs on the game server or HLStatsX plugin side depends on your configuration; this is not handled by this repository.

> [!TIP]
> `/ingame/` is excluded from indexing by `robots.txt` (see [Frontend-Pages](Frontend-Pages-en)).

---

← [Home](Home-en)
