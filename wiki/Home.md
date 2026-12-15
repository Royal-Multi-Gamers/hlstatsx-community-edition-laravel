# HLStatsX Community Edition — Laravel Rebase

🇫🇷 Français · [🇬🇧 English](Home-en)

Réécriture complète du frontend PHP 5 de HLStatsX:CE en **Laravel 13**. Le schéma MySQL et le daemon Perl d'origine restent compatibles : le daemon continue d'alimenter la base, ce frontend l'affiche et l'administre.

Version actuelle : **1.0.0-beta6** — licence **GPL v2**.

> [!NOTE]
> Les scripts du daemon Perl sont ceux de [SnipeZilla/HLSTATS-2](https://github.com/SnipeZilla/HLSTATS-2).

## Stack technique

| Couche   | Technologie |
|----------|-------------|
| Framework | Laravel 13 (PHP 8.3+) |
| Frontend | Blade + Vite 8 + Tailwind CSS 4.3 + Alpine.js 3.15 (routeur SPA maison) |
| Graphiques | Chart.js 4.5 |
| Cartes | Leaflet 1.9 + OpenStreetMap |
| Authentification | Guard `admin` sur `hlstats_Admins` (mot de passe ou compte Steam), guard `web` pour les comptes Steam visiteurs |
| Cache / sessions | Au choix : `database` (défaut de `.env.example`), `file` ou Redis (predis 3.5) |
| GeoIP | MaxMind GeoLite2 (geoip2 3.3, `stevebauman/location`) |
| i18n | Fichiers JSON dans `lang/` (EN / FR), détection automatique |
| Tests | Pest 4.7 |

## Pages du wiki

| Page | Contenu |
|------|---------|
| 🚀 [Installation](Installation) | Prérequis, assistant `/install`, mise à jour |
| ⚙️ [Configuration](Configuration) | Variables `.env` et optimisation de production |
| 🧱 [Architecture](Architecture) | Structure du projet, modèles, services, authentification |
| 🌐 [Pages Frontend](Frontend-Pages) | Pages publiques |
| 🛠️ [Panneau Admin](Admin-Panel) | Gestion via `/admin` |
| 🎨 [Système de Thèmes](Themes) | Thèmes intégrés et personnalisation |
| ⏱️ [Commandes Artisan](Artisan-Commands) | Commandes CLI et tâches planifiées |
| 🔌 [API](API) | Endpoints JSON publics |
| 🎮 [Overlay In-game](Ingame-Overlay) | Interface MOTD/HUD pour les serveurs |
| 📣 [Notifications Discord](Discord-Release-Notifications) | Annonce des GitHub Releases sur Discord |

## Compatibilité avec le daemon Perl

Les tables et colonnes utilisées par le daemon ne sont **jamais renommées ni supprimées**. Le projet ajoute seulement des tables, index et colonnes compatibles (par exemple `hlstats_SteamProfiles`, `hlstats_Pages`, la colonne `steam_id` de `hlstats_Admins`, l'index `(serverId, eventTime)` de `hlstats_Events_Frags`) et convertit les tables MyISAM en InnoDB.

> [!IMPORTANT]
> Après chaque mise à jour, exécutez `php artisan migrate --force` : voir [Installation](Installation#mise-à-jour).
