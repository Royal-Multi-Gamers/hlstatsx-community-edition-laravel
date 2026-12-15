# Commandes Artisan et planificateur

🇫🇷 Français · [🇬🇧 English](Artisan-Commands-en)

Commandes CLI du projet et tâches exécutées par le planificateur Laravel.

## Tâches planifiées

Le planificateur doit être déclenché chaque minute par le cron système (voir [Installation](Installation#planificateur-cron)). Définition : `routes/console.php`.

| Commande | Fréquence | Description |
|----------|-----------|-------------|
| `hlstats:check-servers` | Toutes les 5 min | Vérifie le statut en ligne des serveurs |
| `hlstats:steam-sync` | Toutes les heures (`withoutOverlapping`) | Synchronise les avatars Steam |
| `hlstats:update-geoip` | Toutes les 15 min (`withoutOverlapping`) | Géolocalise les joueurs sans pays |
| `hlstats:compute-awards` | Quotidien à 00:05 | Calcule les prix journaliers |
| `hlstats:prune-events --days=90` | Hebdomadaire | Purge les anciens événements |
| `location:update` | Mensuel | Met à jour la base GeoIP MaxMind |

## Commandes HLStatsX

| Commande | Options | Rôle |
|----------|---------|------|
| `hlstats:check-servers` | aucune | Ping UDP A2S_INFO des serveurs visibles (ou API HTTP personnalisée du jeu) |
| `hlstats:steam-sync` | `--limit=5000`, `--force` | Avatars Steam |
| `hlstats:update-geoip` | `--all`, `--limit=0`, `--chunk=500` | IP des joueurs vers pays/ville/coordonnées |
| `hlstats:compute-awards` | `--date=YYYY-MM-DD` | Prix journaliers |
| `hlstats:prune-events` | `--days=90` | Purge des événements |
| `hlstats:check-update` | `--fresh`, `--json` | Cherche une nouvelle release sur GitHub |
| `hlstats:debug-custom-query {game}` | argument : code du jeu | Diagnostique l'API HTTP personnalisée de max-players d'un jeu |
| `location:update` | aucune | Met à jour la base MaxMind (package `stevebauman/location`) |

### `hlstats:check-servers`

Met à jour `last_event` des serveurs joignables et affiche leur statut.

```text
192.168.1.10:27015 — online
192.168.1.11:27015 — offline
Done. 1/2 servers online.
```

Les jeux disposant d'une API HTTP personnalisée (par exemple BattleBit) sont interrogés par cette API, qui peut aussi mettre à jour `max_players`.

### `hlstats:steam-sync`

Synchronise **uniquement les avatars** Steam, dans la table `hlstats_SteamProfiles` (`steamId64`, `avatar`, `updated_at`).

```bash
php artisan hlstats:steam-sync
php artisan hlstats:steam-sync --limit=1000   # défaut : 5000 joueurs par exécution
php artisan hlstats:steam-sync --force        # rafraîchit aussi les avatars récents
```

- Lots de 100 SteamID64 par appel `GetPlayerSummaries`, 1 seconde entre deux appels.
- Joueurs les mieux classés d'abord ; avatars de moins de 7 jours ignorés (sauf `--force`).
- Arrêt à la première erreur Steam (429, délai dépassé) : l'exécution suivante reprend.
- Requiert `STEAM_API_KEY` ([Configuration](Configuration#steam)) ; sans clé, la commande ne fait rien.
- Les avatars étant en base, `cache:clear` et `optimize:clear` ne les suppriment pas.

### `hlstats:compute-awards`

```bash
php artisan hlstats:compute-awards
php artisan hlstats:compute-awards --date=2025-01-15
```

Met à jour `d_winner_id`, `d_winner_name` et `d_winner_count` de `hlstats_Awards` :

- type `W` : meilleur joueur par arme (kills cumulés dans `hlstats_PlayerWeapons`) ;
- autres types : meilleur joueur par action du jour (`hlstats_Events_Actions`).

### `hlstats:prune-events`

```bash
php artisan hlstats:prune-events --days=60
```

Supprime les lignes plus anciennes que `--days` dans `hlstats_Events_Frags`, `hlstats_Events_Connects`, `hlstats_Events_Chat` et `hlstats_Events_PlayerActions`.

> [!WARNING]
> La suppression est définitive et touche les données du daemon : sauvegardez avant de réduire `--days`.

### `hlstats:update-geoip`

Reproduit le géocodage du daemon Perl : renseigne `city`, `state`, `country`, `flag`, `lat`, `lng` de `hlstats_Players` depuis `lastAddress`, avec `database/maxmind/GeoLite2-City.mmdb`. Si le fichier est absent, lancez `php artisan location:update` (clé MaxMind requise, voir [Configuration](Configuration#geoip-maxmind)).

## Commandes Laravel utiles

```bash
php artisan optimize:clear   # vider tous les caches
php artisan optimize         # régénérer les caches de production
php artisan schedule:list    # lister les tâches planifiées
php artisan migrate --force  # appliquer les migrations (après une mise à jour)
```

← [Accueil](Home)
