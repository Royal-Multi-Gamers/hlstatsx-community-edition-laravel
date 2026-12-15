# Configuration

🇫🇷 Français · [🇬🇧 English](Configuration-en)

Toute la configuration passe par le fichier `.env` à la racine du projet (modèle : `.env.example`).

## Application

```dotenv
APP_NAME="HLStatsX: CE"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://stats.example.com
APP_LOCALE=fr
APP_INSTALLED=true
```

| Variable | Rôle |
|----------|------|
| `APP_DEBUG` | `false` en production |
| `APP_LOCALE` | Langue de repli (`en`, `fr`) quand le navigateur du visiteur n'en indique pas de disponible |
| `APP_INSTALLED` | `true` scelle l'assistant `/install` (voir [Installation](Installation#sceller-lassistant)) |

## Base de données

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=hlstats
DB_USERNAME=hlstats
DB_PASSWORD=secret
```

## Cache, sessions et file

`.env.example` utilise `database` pour les trois ; Redis est optionnel.

```dotenv
CACHE_STORE=redis
SESSION_DRIVER=redis
QUEUE_CONNECTION=database

REDIS_CLIENT=predis
REDIS_HOST=127.0.0.1
REDIS_PORT=6379
REDIS_PASSWORD=null
```

## Steam

```dotenv
STEAM_API_KEY=VOTRE_CLE_STEAM
```

La clé est requise pour la synchronisation des avatars (`hlstats:steam-sync`, table `hlstats_SteamProfiles`). Sans clé, la synchronisation ne fait rien et l'avatar est récupéré à l'ouverture d'un profil, via le profil XML public.

## GeoIP (MaxMind)

```dotenv
MAXMIND_LICENSE_KEY=
MAXMIND_USER_ID=
```

La base GeoLite2-City est lue dans `database/maxmind/GeoLite2-City.mmdb` (fournie avec le dépôt). La commande `location:update` la met à jour (mensuelle via le planificateur) et nécessite la clé de licence MaxMind. `hlstats:update-geoip` résout les IP des joueurs avec ce fichier.

## Options du site

```dotenv
HLSTATS_SITE_NAME="HLstatsX | My Community"
HLSTATS_SITE_SUBTITLE="Statistiques en temps réel"
HLSTATS_HISTORY_DAYS=28
```

Le nom du site défini dans **Admin > Options** (`hlstats_Options`) est prioritaire sur `HLSTATS_SITE_NAME`.

## Mail (optionnel)

Utilisé pour la vérification d'adresse et la suppression de compte des visiteurs Steam.

```dotenv
MAIL_MAILER=smtp        # log | smtp | sendmail | php
MAIL_HOST=smtp.example.com
MAIL_PORT=587
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_FROM_ADDRESS=noreply@example.com
```

> [!TIP]
> `MAIL_MAILER=php` envoie via la fonction `mail()` de PHP (réglée par `sendmail_path` / SMTP dans `php.ini`), sans serveur SMTP dédié.

## Mises à jour intégrées

```dotenv
GITHUB_TOKEN=
```

Optionnel : jeton GitHub utilisé par `/admin/update` et `hlstats:check-update`. Sans jeton, l'API GitHub est limitée à 60 requêtes/heure par IP (5000 avec jeton, aucun scope requis pour les releases publiques).

## Optimisation en production

```bash
php artisan optimize        # config, routes, vues, événements
php artisan optimize:clear  # pour tout vider
```

> [!WARNING]
> Après toute modification de `.env`, relancez `php artisan optimize:clear` puis `php artisan optimize` : la configuration mise en cache n'est plus relue depuis `.env`.

← [Accueil](Home)
