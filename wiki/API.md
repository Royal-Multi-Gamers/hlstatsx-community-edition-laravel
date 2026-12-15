# API

🇫🇷 Français · [🇬🇧 English](API-en)

Endpoints JSON en lecture seule, utilisés par le frontend (graphiques, carte, rafraîchissement en direct, recherche). Ils n'exigent aucune authentification et n'exposent que des colonnes publiques.

| Méthode | Endpoint | Rôle |
|---------|----------|------|
| GET | `/api/v1/live-feed` | Statistiques globales du site |
| GET | `/api/v1/live/servers` | Serveurs, joueurs en jeu et activité récente |
| GET | `/api/v1/search?q=` | Suggestions de recherche (limité à 60 requêtes/min) |
| GET | `/api/v1/chart/activity/{serverId}` | Kills par heure sur 24 h |
| GET | `/api/v1/map/markers` | Serveurs géolocalisés (carte Leaflet) |
| GET | `/servers/{id}/status` | Statut d'un serveur |

> [!NOTE]
> Plusieurs réponses sont mises en cache quelques secondes à minutes (`live/servers` 15 s, activité récente 30 s, statistiques globales 5 min, suggestions 60 s).

## Statistiques globales : `GET /api/v1/live-feed`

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

## Serveurs en direct : `GET /api/v1/live/servers`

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

Les événements d'`activity` sont de type `kill`, `connect` ou `disconnect` (ces deux derniers sans `target`, `weapon` ni `headshot`).

## Recherche : `GET /api/v1/search?q=texte`

`q` doit contenir entre 2 et 64 caractères, sinon les trois listes sont vides.

```json
{
  "players": [{ "url": "https://stats.example.com/players/1234", "name": "xXSniper42Xx", "meta": "csgo", "flag": "FR" }],
  "clans":   [{ "url": "https://stats.example.com/clans/7", "name": "Royal Multi Gamers", "meta": "RmG" }],
  "servers": [{ "url": "https://stats.example.com/servers/1", "name": "RMG CS:GO #1", "meta": "csgo" }]
}
```

## Graphique d'activité : `GET /api/v1/chart/activity/{serverId}`

| Paramètre | Type | Description |
|-----------|------|-------------|
| `serverId` | int (chemin) | Identifiant du serveur |

```json
{
  "labels": ["2026-12-15 13:00:00", "2026-12-15 14:00:00"],
  "kills": [45, 78]
}
```

## Marqueurs de carte : `GET /api/v1/map/markers`

Serveurs visibles disposant de coordonnées. Alias identique : `GET /maps/markers`.

```json
[
  { "lat": 48.8566, "lng": 2.3522, "name": "RMG CS:GO #1", "address": "192.168.1.10:27015", "online": true }
]
```

## Statut d'un serveur : `GET /servers/{id}/status`

`online` vaut `true` si le serveur a émis un événement au cours des 5 dernières minutes.

```json
{ "online": true, "act_players": 12, "max_players": 24, "act_map": "de_dust2" }
```

← [Accueil](Home)
