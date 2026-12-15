# API

[🇫🇷 Français](API) · 🇬🇧 English

Read-only JSON endpoints used by the frontend (charts, map, live refresh, search). They require no authentication and only expose public columns.

| Method | Endpoint | Role |
|---------|----------|------|
| GET | `/api/v1/live-feed` | Global site statistics |
| GET | `/api/v1/live/servers` | Servers, players in game, and recent activity |
| GET | `/api/v1/search?q=` | Search suggestions (limited to 60 requests/min) |
| GET | `/api/v1/chart/activity/{serverId}` | Kills per hour over 24 h |
| GET | `/api/v1/map/markers` | Geolocated servers (Leaflet map) |
| GET | `/servers/{id}/status` | Server status |

> [!NOTE]
> Several responses are cached for a few seconds to minutes (`live/servers` 15 s, recent activity 30 s, global statistics 5 min, suggestions 60 s).

## Global statistics: `GET /api/v1/live-feed`

```json
{
  "players": 12840,
  "clans": 42,
  "games": 5,
  "servers": 9,
  "kills": 8123456,
  "lastKill": "2026-12-15 14:32:01"
}
```

## Live servers: `GET /api/v1/live/servers`

```json
{
  "servers": [
    {
      "id": 1,
      "name": "RMG CS:GO #1",
      "game": "Counter-Strike: Global Offensive",
      "gameCode": "csgo",
      "realgame": "csgo",
      "address": "192.168.1.10:27015",
      "online": true,
      "map": "de_dust2",
      "players": 12,
      "maxPlayers": 24,
      "live": [{ "id": 1234, "name": "xXSniper42Xx", "flag": "FR", "team": "CT", "kills": 5, "deaths": 2 }],
      "teams": [{ "code": "CT", "name": "Counter-Terrorists", "color": "#5d79ae" }]
    }
  ],
  "online": 12,
  "activity": [
    { "type": "kill", "time": "2026-12-15 14:32:01", "server": "RMG CS:GO #1",
      "playerId": 1234, "player": "xXSniper42Xx", "flag": "FR",
      "targetId": 5678, "target": "noob_player", "weapon": "awp", "headshot": true }
  ]
}
```

`activity` events are of type `kill`, `connect`, or `disconnect` (the latter two without `target`, `weapon`, or `headshot`).

## Search: `GET /api/v1/search?q=texte`

`q` must contain between 2 and 64 characters, otherwise the three lists are empty.

```json
{
  "players": [{ "url": "https://stats.example.com/players/1234", "name": "xXSniper42Xx", "meta": "csgo", "flag": "FR" }],
  "clans":   [{ "url": "https://stats.example.com/clans/7", "name": "Royal Multi Gamers", "meta": "RmG" }],
  "servers": [{ "url": "https://stats.example.com/servers/1", "name": "RMG CS:GO #1", "meta": "csgo" }]
}
```

## Activity chart: `GET /api/v1/chart/activity/{serverId}`

| Parameter | Type | Description |
|-----------|------|-------------|
| `serverId` | int (path) | Server identifier |

```json
{
  "labels": ["2026-12-15 13:00:00", "2026-12-15 14:00:00"],
  "kills": [45, 78]
}
```

## Map markers: `GET /api/v1/map/markers`

Visible servers with coordinates. Identical alias: `GET /maps/markers`.

```json
[
  { "lat": 48.8566, "lng": 2.3522, "name": "RMG CS:GO #1", "address": "192.168.1.10:27015", "online": true }
]
```

## Server status: `GET /servers/{id}/status`

`online` is `true` if the server emitted an event within the last 5 minutes.

```json
{ "online": true, "act_players": 12, "max_players": 24, "act_map": "de_dust2" }
```

← [Home](Home-en)
