# Architecture

🇫🇷 Français · [🇬🇧 English](Architecture-en)

Organisation du code, modèles Eloquent, services et authentification. L'application Laravel est à la **racine** du dépôt.

## Structure du projet

```text
hlstatsx-community-edition-laravel/
├── app/
│   ├── Auth/HlstatsAdminProvider.php   # Provider d'authentification admin
│   ├── Console/Commands/               # Commandes Artisan (voir Artisan-Commands)
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/                  # Panneau d'administration
│   │   │   ├── Frontend/               # Pages publiques et API JSON
│   │   │   ├── Auth/                   # Contrôleurs Breeze
│   │   │   ├── InstallController.php   # Assistant /install
│   │   │   └── LocaleController.php
│   │   └── Middleware/                 # SetLocale, SyncSteamAdmin, EnsureNotInstalled,
│   │                                   # EnsureSteamUserAuthenticated, EnsureSuperAdmin
│   ├── Mail/PhpMailTransport.php       # Transport MAIL_MAILER=php
│   ├── Models/                         # Modèles Eloquent
│   ├── Providers/AppServiceProvider.php
│   └── Services/
├── database/
│   ├── install.sql                     # Schéma importé par l'assistant
│   ├── maxmind/                        # GeoLite2-City.mmdb
│   └── migrations/
├── lang/                               # en.json, fr.json
├── resources/
│   ├── css/ js/                        # Tailwind, Alpine, routeur SPA
│   ├── themes/                         # Thèmes intégrés (JSON)
│   └── views/                          # admin, frontend, install, layouts, components
├── routes/                             # web.php, admin.php, auth.php, console.php
├── storage/app/themes/                 # Thèmes personnalisés (runtime)
├── tests/                              # Pest
└── wiki/
```

## Modèles Eloquent

Les modèles mappent les tables `hlstats_*` du daemon.

| Modèle | Table |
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
| `Option` | `hlstats_Options` (paires clé/valeur) |
| `Admin` | `hlstats_Admins` (lié à un SteamID64 via `steam_id`) |
| `Page` | `hlstats_pages` (pages statiques éditables) |
| `User` | `users` (comptes Steam des visiteurs) |

Tables ajoutées par le projet, sans modèle dédié : `hlstats_SteamProfiles` (avatars Steam, voir [Commandes Artisan](Artisan-Commands#hlstatssteam-sync)).

> [!NOTE]
> Les tables et colonnes utilisées par le daemon Perl ne sont jamais renommées ni supprimées. Les migrations ajoutent seulement des tables, index et colonnes compatibles.

## Services

| Service | Rôle |
|---------|------|
| `StatsService` | Requêtes statistiques : classements, profils, activité, live, awards |
| `ThemeService` | Chargement/activation des thèmes, variables CSS, import/export ZIP, duplication (thème actif mis en cache 1 h) |
| `SteamService` | Conversion SteamID32 vers SteamID64, avatars (table `hlstats_SteamProfiles`), pseudo |
| `ServerStatusService` | Ping UDP A2S_INFO, API HTTP personnalisée par jeu |
| `GeoIPService` | Résolution IP vers pays/coordonnées via MaxMind |
| `AdminService` | Bans, fusion de profils, reset du skill |
| `PlayerSignatureService` | Images de signature PNG (extension GD) |

`ThemeService` est un singleton enregistré dans `AppServiceProvider`, qui applique aussi le nom du site défini dans `hlstats_Options`. Le thème est choisi uniquement par l'admin : voir [Système de Thèmes](Themes).

## Authentification

| Guard | Table | Usage |
|-------|-------|-------|
| `web` | `users` | Visiteurs connectés par Steam (`/auth/steam`, `/account`) |
| `admin` | `hlstats_Admins` | Administrateurs du panneau `/admin` |

- Mots de passe admin en **bcrypt**. Les anciens comptes `hlstats_Users` (MD5) se convertissent via `/admin/migrate-password`.
- Un admin peut être lié à un compte Steam : le middleware `SyncSteamAdmin` aligne alors la session admin sur le compte Steam connecté.
- Rôle `superadmin` requis pour les réglages sensibles (middleware `admin.superadmin`) : comptes admin, thèmes, options, pages, outils de données, mise à jour.

## Internationalisation

- Traductions : `lang/en.json`, `lang/fr.json`. Toute nouvelle langue est détectée en ajoutant un fichier `lang/xx.json`.
- Middleware `SetLocale` : paramètre `?lang=xx`, sinon session, sinon en-tête `Accept-Language`, sinon `APP_LOCALE`.
- Changement de langue : `POST /language/{locale}`.

← [Accueil](Home)
